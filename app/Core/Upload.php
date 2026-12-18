<?php
namespace App\Core;

/**
 * Envio seguro de imagens:
 * - aceita JPG, PNG, WebP, GIF e SVG (SVG passa por verificação);
 * - confere o conteúdo real do arquivo (não confia na extensão);
 * - reprocessa imagens com GD (remove código embutido e metadados),
 *   redimensiona para no máximo 2000 px e converte para WebP quando possível.
 */
class Upload
{
    const MAX_DIMENSION = 2000;

    private static $allowed = [
        'image/jpeg'    => 'jpg',
        'image/png'     => 'png',
        'image/webp'    => 'webp',
        'image/gif'     => 'gif',
        'image/svg+xml' => 'svg',
    ];

    /**
     * Processa um item de $_FILES. Retorna array com dados do arquivo salvo.
     * Lança \RuntimeException com mensagem amigável em caso de erro.
     */
    public static function image(array $file)
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new \RuntimeException('Envio inválido.');
        }
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            throw new \RuntimeException('Nenhum arquivo selecionado.');
        }
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            throw new \RuntimeException('Arquivo maior que o permitido pela hospedagem.');
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Falha no envio do arquivo (código ' . (int) $file['error'] . ').');
        }
        $maxBytes = (int) config('max_upload_mb', 5) * 1024 * 1024;
        if ($file['size'] > $maxBytes) {
            throw new \RuntimeException('A imagem deve ter no máximo ' . (int) config('max_upload_mb', 5) . ' MB.');
        }
        if (!is_uploaded_file($file['tmp_name']) && !defined('TESTING_UPLOAD')) {
            throw new \RuntimeException('Envio inválido.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if ($mime === 'text/xml' || $mime === 'application/xml' || $mime === 'text/plain') {
            // Alguns servidores identificam SVG como XML
            $head = (string) file_get_contents($file['tmp_name'], false, null, 0, 2048);
            if (stripos($head, '<svg') !== false) {
                $mime = 'image/svg+xml';
            }
        }
        if (!isset(self::$allowed[$mime])) {
            throw new \RuntimeException('Formato não permitido. Envie JPG, PNG, WebP, GIF ou SVG.');
        }

        $dir = date('Y/m');
        $absDir = UPLOAD_PATH . '/' . $dir;
        if (!is_dir($absDir) && !mkdir($absDir, 0755, true)) {
            throw new \RuntimeException('Não foi possível criar a pasta de uploads. Verifique as permissões.');
        }
        $base = slugify(pathinfo((string) $file['name'], PATHINFO_FILENAME));
        $base = substr($base !== '' ? str_replace('/', '-', $base) : 'imagem', 0, 60) . '-' . bin2hex(random_bytes(4));

        if ($mime === 'image/svg+xml') {
            return self::saveSvg($file['tmp_name'], $absDir, $dir, $base, $file['name']);
        }
        return self::saveRaster($file['tmp_name'], $mime, $absDir, $dir, $base, $file['name']);
    }

    private static function saveSvg($tmp, $absDir, $dir, $base, $original)
    {
        $svg = (string) file_get_contents($tmp);
        $bad = '/<script|<foreignObject|\son[a-z]+\s*=|javascript:|data:text\/html|<iframe|<embed|<object|xlink:href\s*=\s*["\']\s*(?!#)/i';
        if (preg_match($bad, $svg) || stripos($svg, '<!ENTITY') !== false) {
            throw new \RuntimeException('Este SVG contém código não permitido. Exporte novamente sem scripts ou envie em PNG.');
        }
        $w = $h = null;
        if (preg_match('/viewBox\s*=\s*["\']\s*[\d.\-]+[\s,]+[\d.\-]+[\s,]+([\d.]+)[\s,]+([\d.]+)/i', $svg, $m)) {
            $w = (int) round((float) $m[1]);
            $h = (int) round((float) $m[2]);
        }
        $name = $base . '.svg';
        file_put_contents($absDir . '/' . $name, $svg);
        return [
            'file' => $dir . '/' . $name, 'original' => mb_substr((string) $original, 0, 255),
            'mime' => 'image/svg+xml', 'width' => $w, 'height' => $h, 'size_bytes' => strlen($svg),
        ];
    }

    private static function saveRaster($tmp, $mime, $absDir, $dir, $base, $original)
    {
        $info = @getimagesize($tmp);
        if (!$info) {
            throw new \RuntimeException('O arquivo enviado não é uma imagem válida.');
        }
        if (!function_exists('imagecreatefromstring')) {
            throw new \RuntimeException('A extensão GD do PHP não está ativa na hospedagem.');
        }
        // GIF animado: mantém original (GD perderia a animação), após validação
        if ($mime === 'image/gif') {
            $name = $base . '.gif';
            move_or_copy($tmp, $absDir . '/' . $name);
            return [
                'file' => $dir . '/' . $name, 'original' => mb_substr((string) $original, 0, 255),
                'mime' => 'image/gif', 'width' => $info[0], 'height' => $info[1], 'size_bytes' => filesize($absDir . '/' . $name),
            ];
        }

        $src = @imagecreatefromstring((string) file_get_contents($tmp));
        if (!$src) {
            throw new \RuntimeException('Não foi possível ler a imagem.');
        }
        // Corrige rotação de fotos de celular
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($tmp);
            $o = $exif['Orientation'] ?? 1;
            if ($o == 3) { $src = imagerotate($src, 180, 0); }
            elseif ($o == 6) { $src = imagerotate($src, -90, 0); }
            elseif ($o == 8) { $src = imagerotate($src, 90, 0); }
        }
        $w = imagesx($src);
        $h = imagesy($src);
        $scale = min(1, self::MAX_DIMENSION / max($w, $h));
        $nw = (int) round($w * $scale);
        $nh = (int) round($h * $scale);

        $dst = imagecreatetruecolor($nw, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefilledrectangle($dst, 0, 0, $nw, $nh, $transparent);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($src);

        if (function_exists('imagewebp')) {
            $name = $base . '.webp';
            $outMime = 'image/webp';
            imagewebp($dst, $absDir . '/' . $name, 85);
        } elseif ($mime === 'image/png') {
            $name = $base . '.png';
            $outMime = 'image/png';
            imagepng($dst, $absDir . '/' . $name, 8);
        } else {
            $name = $base . '.jpg';
            $outMime = 'image/jpeg';
            imagejpeg($dst, $absDir . '/' . $name, 85);
        }
        imagedestroy($dst);

        return [
            'file' => $dir . '/' . $name, 'original' => mb_substr((string) $original, 0, 255),
            'mime' => $outMime, 'width' => $nw, 'height' => $nh, 'size_bytes' => filesize($absDir . '/' . $name),
        ];
    }

    /** Apaga o arquivo físico de uma imagem. */
    public static function deleteFile($relative)
    {
        $relative = (string) $relative;
        if ($relative === '' || str_contains($relative, '..')) {
            return;
        }
        $path = UPLOAD_PATH . '/' . $relative;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}

function move_or_copy($from, $to)
{
    if (!@move_uploaded_file($from, $to)) {
        copy($from, $to);
    }
}
