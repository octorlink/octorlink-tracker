<?php
namespace App\Models;

use App\Core\Auth;
use App\Core\DB;
use App\Core\Settings;

/**
 * Preços e Condições Comerciais.
 *
 * O painel é a única fonte de verdade: mensalidades, instalação e condições
 * ficam no banco (tabela plans + configurações cc_*). Alterações passam por
 * rascunho -> prévia -> publicação, e cada publicação fica no histórico com
 * o administrador responsável e uma cópia completa dos valores.
 */
class Pricing
{
    /** Campos comerciais de cada plano: [tipo, rótulo, ajuda, tamanho máximo]. */
    const PLAN_FIELDS = [
        // Publicação
        'pricing_published'      => ['bool', 'Publicar preços e condições deste plano', 'Desligado: o site não mostra valores deste plano.'],
        'price_on_request'       => ['bool', 'Valor sob consulta', 'Ligado: o site mostra o texto de "sem preço" no lugar dos valores.'],
        'missing_price_mode'     => ['mode', 'Quando este plano estiver sem preço', ''],
        // Mensalidade
        'price_monthly'          => ['money', 'Mensalidade (cliente sem fibra OctorLink)', 'Vazio = sem preço cadastrado.'],
        'price_fiber_client'     => ['money', 'Mensalidade (cliente com fibra OctorLink)', 'Vazio = sem condição para cliente fibra.'],
        'price_promo'            => ['money', 'Mensalidade promocional', 'Vazio = sem promoção.'],
        'promo_label'            => ['text', 'Texto da promoção', 'Ex.: Oferta de lançamento', 80],
        'promo_until'            => ['date', 'Promoção válida até', 'Vazio = sem prazo. Depois da data, volta ao preço normal sozinho.'],
        'special_discount_text'  => ['text', 'Desconto especial', 'Texto exibido no card e na página do plano.', 255],
        'special_conditions'     => ['textarea', 'Condições especiais de contratação', 'Aparece na página do plano.', 500],
        'fiber_conditions'       => ['text', 'Observação para cliente fibra', '', 255],
        // Instalação
        'install_fee'            => ['money', 'Instalação (cliente sem fibra)', 'Use 0 para grátis. Vazio = sem valor cadastrado.'],
        'install_fee_fiber'      => ['money', 'Instalação (cliente com fibra)', 'Use 0 para grátis. Vazio = sem valor cadastrado.'],
        'install_free'           => ['bool', 'Instalação gratuita para todos', 'Ligado: o site mostra instalação grátis, para cliente fibra ou não.'],
        'install_fee_promo'      => ['money', 'Instalação promocional', 'Substitui a instalação de quem não é cliente fibra enquanto valer.'],
        'install_promo_label'    => ['text', 'Texto da instalação promocional', 'Ex.: Instalação promocional', 80],
        'install_promo_until'    => ['date', 'Instalação promocional válida até', 'Vazio = sem prazo.'],
        'extra_fees_text'        => ['text', 'Taxas adicionais', 'Só preencha se existirem.', 255],
        'install_exemption_text' => ['text', 'Condições de isenção da instalação', '', 255],
        // Adesão
        'adhesion_fee'           => ['money', 'Taxa de adesão (cliente sem fibra)', 'Vazio = não há taxa de adesão (nada aparece no site).'],
        'adhesion_fee_fiber'     => ['money', 'Taxa de adesão (cliente com fibra)', 'Vazio = não há taxa de adesão para cliente fibra.'],
        'comodato_text'          => ['text', 'Equipamento em comodato (este plano)', 'Vazio = não mostra no card.', 255],
    ];

    /** Grupos de campos no formulário de cada plano. */
    const PLAN_GROUPS = [
        'Publicação' => ['pricing_published', 'price_on_request', 'missing_price_mode'],
        'Mensalidade' => ['price_monthly', 'price_fiber_client', 'price_promo', 'promo_label', 'promo_until', 'special_discount_text', 'fiber_conditions', 'special_conditions'],
        'Instalação e adesão' => ['install_fee', 'install_fee_fiber', 'install_free', 'install_fee_promo', 'install_promo_label', 'install_promo_until', 'adhesion_fee', 'adhesion_fee_fiber', 'extra_fees_text', 'install_exemption_text', 'comodato_text'],
    ];

    /** Condições comerciais gerais (texto + publicar). */
    const CONDITIONS = [
        'comodato'           => 'Equipamento em comodato',
        'desconto_fibra'     => 'Descontos para clientes de fibra',
        'sem_fibra'          => 'Condições para quem não tem internet OctorLink',
        'elegibilidade'      => 'Regras de elegibilidade',
        'fidelidade'         => 'Fidelidade contratual',
        'prazo_contrato'     => 'Prazo de contrato',
        'cancelamento'       => 'Multas e condições de cancelamento',
        'pagamento'          => 'Condições de pagamento',
        'condicoes_especiais' => 'Condições especiais de contratação',
        'taxas_adicionais'   => 'Taxas adicionais',
        'isencao_instalacao' => 'Condições de isenção da instalação',
        'observacoes'        => 'Observações comerciais',
    ];

    /** Regras gerais (sem publicar/despublicar). */
    const GENERAL = [
        'cc_missing_mode'   => ['mode', 'Plano sem preço cadastrado', 'Regra geral. Cada plano pode ter a sua.'],
        'cc_missing_text'   => ['text', 'Texto quando não há preço', 'Ex.: Consulte condições'],
        'cc_section_title'  => ['text', 'Título do quadro de condições no site', ''],
        'cc_comodato_curto' => ['text', 'Comodato: resumo curto (selo no topo do site)', 'Usado no lugar de {comodato_curto}. Some quando a condição de comodato estiver despublicada.'],
    ];

    const MODES = ['consulte' => 'Mostrar o texto de "sem preço"', 'ocultar' => 'Ocultar o plano nas listas de planos'];

    /** Valores do rascunho em pré-visualização (null = site normal). */
    private static $override = null;
    private static $tokens = null;

    // ------------------------------------------------------------------
    // Leitura
    // ------------------------------------------------------------------

    public static function settingKeys()
    {
        $keys = array_keys(self::GENERAL);
        foreach (array_keys(self::CONDITIONS) as $k) {
            $keys[] = 'cc_' . $k;
            $keys[] = 'cc_' . $k . '_on';
        }
        return $keys;
    }

    /** Valores publicados hoje, no mesmo formato do rascunho. */
    public static function currentState()
    {
        $cols = implode(', ', array_keys(self::PLAN_FIELDS));
        $state = ['plans' => [], 'names' => [], 'settings' => [], 'items' => []];
        foreach (DB::all("SELECT id, name, {$cols} FROM plans ORDER BY sort_order, id") as $r) {
            $id = (int) $r['id'];
            $state['names'][$id] = $r['name'];
            foreach (self::PLAN_FIELDS as $f => $def) {
                $state['plans'][$id][$f] = self::normalize($def[0], $r[$f]);
            }
        }
        foreach (DB::all('SELECT plan_id, label, price, price_fiber, active FROM plan_price_items ORDER BY sort_order, id') as $it) {
            if (isset($state['plans'][(int) $it['plan_id']])) {
                $state['items'][(int) $it['plan_id']][] = [
                    'label' => (string) $it['label'], 'price' => self::normalize('money', $it['price']),
                    'price_fiber' => self::normalize('money', $it['price_fiber']), 'active' => (string) (int) $it['active'],
                ];
            }
        }
        $all = Settings::all();
        foreach (self::settingKeys() as $k) {
            $state['settings'][$k] = (string) ($all[$k] ?? '');
        }
        return $state;
    }

    /** Valores adicionais de um plano no estado (lista vazia se não houver). */
    public static function itemsOf(array $state, $pid)
    {
        return isset($state['items'][$pid]) && is_array($state['items'][$pid]) ? array_values($state['items'][$pid]) : [];
    }

    public static function draft()
    {
        $r = DB::one('SELECT d.*, u.name user_name FROM pricing_drafts d LEFT JOIN users u ON u.id = d.user_id WHERE d.id = 1');
        if (!$r) {
            return null;
        }
        $data = json_decode($r['data'], true);
        if (!is_array($data)) {
            return null;
        }
        $data['_meta'] = ['user_name' => (string) $r['user_name'], 'updated_at' => $r['updated_at']];
        return $data;
    }

    /** Estado para o editor: o rascunho, se existir; senão os valores publicados. */
    public static function editorState()
    {
        $current = self::currentState();
        $draft = self::draft();
        if (!$draft) {
            return [$current, null];
        }
        // Planos criados depois do rascunho entram com os valores atuais
        foreach ($current['plans'] as $id => $vals) {
            if (!isset($draft['plans'][$id])) {
                $draft['plans'][$id] = $vals;
            }
        }
        $draft['plans'] = array_intersect_key($draft['plans'], $current['plans']);
        $draft['names'] = $current['names'];
        if (!isset($draft['items']) || !is_array($draft['items'])) {
            $draft['items'] = $current['items'];
        }
        $draft['items'] = array_intersect_key($draft['items'], $current['plans']);
        $draft['settings'] = $draft['settings'] + $current['settings'];
        return [$draft, $draft['_meta']];
    }

    // ------------------------------------------------------------------
    // Formulário
    // ------------------------------------------------------------------

    /** Lê o formulário do painel. Retorna [estado, erros]. */
    public static function fromPost(array $post)
    {
        $current = self::currentState();
        $state = ['plans' => [], 'names' => $current['names'], 'settings' => [], 'items' => []];
        $errors = [];
        $inPlans = isset($post['plan']) && is_array($post['plan']) ? $post['plan'] : [];
        foreach ($current['plans'] as $id => $vals) {
            $in = isset($inPlans[$id]) && is_array($inPlans[$id]) ? $inPlans[$id] : [];
            foreach (self::PLAN_FIELDS as $f => $def) {
                list($v, $err) = self::readValue($def, $in[$f] ?? null);
                if ($err) {
                    $errors["plan.$id.$f"] = $current['names'][$id] . ' - ' . $def[1] . ': ' . $err;
                }
                $state['plans'][$id][$f] = $v;
            }
            // Valores adicionais (linhas com nome vazio são descartadas)
            $rows = isset($in['items']) && is_array($in['items']) ? $in['items'] : [];
            foreach ($rows as $n => $row) {
                if (!is_array($row) || trim((string) ($row['label'] ?? '')) === '') {
                    continue;
                }
                $item = ['label' => mb_substr(trim((string) $row['label']), 0, 120), 'active' => !empty($row['active']) ? '1' : '0'];
                foreach (['price' => 'valor (sem fibra)', 'price_fiber' => 'valor (com fibra)'] as $k => $lbl) {
                    list($v, $err) = self::readValue(['money'], $row[$k] ?? '');
                    if ($err) {
                        $errors["plan.$id.items.$n"] = $current['names'][$id] . ' - ' . $item['label'] . ' - ' . $lbl . ': ' . $err;
                    }
                    $item[$k] = $v;
                }
                $state['items'][$id][] = $item;
            }
            $p = $state['plans'][$id];
            if ($p['price_promo'] !== null && $p['price_monthly'] !== null && (float) $p['price_promo'] >= (float) $p['price_monthly']) {
                $errors["plan.$id.price_promo"] = $current['names'][$id] . ': a mensalidade promocional precisa ser menor que a mensalidade normal.';
            }
            if ($p['price_promo'] !== null && $p['price_monthly'] === null) {
                $errors["plan.$id.price_promo"] = $current['names'][$id] . ': informe a mensalidade normal para usar a promocional.';
            }
        }
        $inSet = isset($post['cc']) && is_array($post['cc']) ? $post['cc'] : [];
        foreach (self::settingKeys() as $k) {
            if (substr($k, -3) === '_on') {
                $state['settings'][$k] = !empty($inSet[$k]) ? '1' : '0';
            } elseif ($k === 'cc_missing_mode') {
                $v = (string) ($inSet[$k] ?? 'consulte');
                $state['settings'][$k] = isset(self::MODES[$v]) ? $v : 'consulte';
            } else {
                $state['settings'][$k] = mb_substr(trim(str_replace("\r", '', (string) ($inSet[$k] ?? ''))), 0, 2000);
            }
        }
        if ($state['settings']['cc_missing_text'] === '') {
            $errors['cc.cc_missing_text'] = 'Informe o texto exibido quando não há preço (ex.: Consulte condições).';
        }
        foreach (array_keys(self::CONDITIONS) as $c) {
            if ($state['settings']['cc_' . $c . '_on'] === '1' && $state['settings']['cc_' . $c] === '') {
                $errors['cc.cc_' . $c] = self::CONDITIONS[$c] . ': preencha o texto antes de publicar a condição.';
            }
        }
        return [$state, $errors];
    }

    private static function readValue(array $def, $raw)
    {
        $type = $def[0];
        if ($type === 'bool') {
            return [!empty($raw) ? '1' : '0', null];
        }
        $raw = trim((string) $raw);
        if ($type === 'money') {
            if ($raw === '') {
                return [null, null];
            }
            $v = parse_money($raw);
            if ($v === null) {
                return [null, 'valor inválido (use o formato 49,90).'];
            }
            if ($v < 0 || $v > 100000) {
                return [null, 'valor fora do limite.'];
            }
            return [number_format($v, 2, '.', ''), null];
        }
        if ($type === 'date') {
            if ($raw === '') {
                return [null, null];
            }
            $d = \DateTime::createFromFormat('Y-m-d', $raw);
            return ($d && $d->format('Y-m-d') === $raw) ? [$raw, null] : [null, 'data inválida.'];
        }
        if ($type === 'mode') {
            return [isset(self::MODES[$raw]) ? $raw : '', null];
        }
        $max = $def[3] ?? 255;
        return [mb_substr(str_replace("\r", '', $raw), 0, $max), null];
    }

    private static function normalize($type, $v)
    {
        if ($type === 'bool') {
            return (string) (int) $v;
        }
        if ($type === 'money') {
            return ($v === null || $v === '') ? null : number_format((float) $v, 2, '.', '');
        }
        if ($type === 'date') {
            return ($v === null || $v === '' || $v === '0000-00-00') ? null : substr((string) $v, 0, 10);
        }
        return (string) $v;
    }

    // ------------------------------------------------------------------
    // Rascunho, publicação, histórico
    // ------------------------------------------------------------------

    public static function saveDraft(array $state)
    {
        unset($state['_meta']);
        DB::exec(
            'INSERT INTO pricing_drafts (id, data, user_id, updated_at) VALUES (1, ?, ?, NOW())
             ON DUPLICATE KEY UPDATE data = VALUES(data), user_id = VALUES(user_id), updated_at = NOW()',
            [json_encode($state, JSON_UNESCAPED_UNICODE), Auth::id()]
        );
    }

    public static function discardDraft()
    {
        DB::exec('DELETE FROM pricing_drafts WHERE id = 1');
    }

    /** Lista legível do que muda entre dois estados. */
    public static function diff(array $old, array $new)
    {
        $lines = [];
        foreach ($new['plans'] as $id => $vals) {
            $name = $new['names'][$id] ?? ($old['names'][$id] ?? ('#' . $id));
            foreach (self::PLAN_FIELDS as $f => $def) {
                $a = $old['plans'][$id][$f] ?? null;
                $b = $vals[$f] ?? null;
                if ((string) $a !== (string) $b) {
                    $lines[] = $name . ' · ' . $def[1] . ': ' . self::display($def[0], $a) . ' → ' . self::display($def[0], $b);
                }
            }
        }
        foreach ($new['plans'] as $id => $vals) {
            $a = self::itemsText(self::itemsOf($old, $id));
            $b = self::itemsText(self::itemsOf($new, $id));
            if ($a !== $b) {
                $name = $new['names'][$id] ?? ('#' . $id);
                $lines[] = $name . ' · Outros valores: ' . ($a === '' ? '(nenhum)' : $a) . ' → ' . ($b === '' ? '(nenhum)' : $b);
            }
        }
        foreach ($new['settings'] as $k => $b) {
            $a = $old['settings'][$k] ?? '';
            if ((string) $a !== (string) $b) {
                $lines[] = self::settingLabel($k) . ': ' . self::display(substr($k, -3) === '_on' ? 'bool' : 'text', $a) . ' → ' . self::display(substr($k, -3) === '_on' ? 'bool' : 'text', $b);
            }
        }
        return $lines;
    }

    private static function itemsText(array $items)
    {
        return implode('; ', array_map(function ($it) {
            return $it['label'] . ' ' . ($it['price'] !== null ? money($it['price']) : '-') . ' / fibra ' . ($it['price_fiber'] !== null ? money($it['price_fiber']) : '-') . ($it['active'] === '1' ? '' : ' (desativado)');
        }, $items));
    }

    public static function settingLabel($k)
    {
        if (isset(self::GENERAL[$k])) {
            return self::GENERAL[$k][1];
        }
        $base = preg_replace('/^cc_|_on$/', '', $k);
        $label = self::CONDITIONS[$base] ?? $k;
        return substr($k, -3) === '_on' ? $label . ' (publicada)' : $label;
    }

    private static function display($type, $v)
    {
        if ($type === 'bool') {
            return (string) $v === '1' ? 'sim' : 'não';
        }
        if ($v === null || $v === '') {
            return '(vazio)';
        }
        if ($type === 'money') {
            return money($v);
        }
        if ($type === 'date') {
            return date_br($v);
        }
        if ($type === 'mode') {
            return self::MODES[$v] ?? 'regra geral';
        }
        $v = (string) $v;
        return '"' . (mb_strlen($v) > 80 ? mb_substr($v, 0, 77) . '...' : $v) . '"';
    }

    /** Publica um estado: grava no banco, registra o histórico e apaga o rascunho. */
    public static function publish(array $state, $action = 'publish')
    {
        unset($state['_meta']);
        self::ensureBaseline();
        $current = self::currentState();
        $changes = self::diff($current, $state);
        if (!$changes) {
            self::discardDraft();
            return [];
        }
        $pdo = DB::pdo();
        $pdo->beginTransaction();
        try {
            foreach ($state['plans'] as $id => $vals) {
                if (!isset($current['plans'][$id])) {
                    continue;
                }
                $set = [];
                $params = [];
                foreach (self::PLAN_FIELDS as $f => $def) {
                    if ((string) ($current['plans'][$id][$f] ?? '') !== (string) ($vals[$f] ?? '') || ($current['plans'][$id][$f] ?? null) !== ($vals[$f] ?? null)) {
                        $set[] = "{$f} = ?";
                        $params[] = $vals[$f];
                    }
                }
                if ($set) {
                    $params[] = (int) $id;
                    DB::exec('UPDATE plans SET ' . implode(', ', $set) . ', updated_at = NOW() WHERE id = ?', $params);
                }
            }
            foreach (array_keys($current['plans']) as $id) {
                $newItems = self::itemsOf($state, $id);
                if (self::itemsText(self::itemsOf($current, $id)) !== self::itemsText($newItems)) {
                    DB::exec('DELETE FROM plan_price_items WHERE plan_id = ?', [(int) $id]);
                    foreach ($newItems as $i => $it) {
                        DB::insert('plan_price_items', ['plan_id' => (int) $id, 'label' => $it['label'], 'price' => $it['price'],
                            'price_fiber' => $it['price_fiber'], 'active' => (int) $it['active'], 'sort_order' => $i]);
                    }
                }
            }
            foreach ($state['settings'] as $k => $v) {
                if (in_array($k, self::settingKeys(), true) && (string) ($current['settings'][$k] ?? '') !== (string) $v) {
                    Settings::set($k, $v);
                }
            }
            $user = Auth::user();
            $after = self::currentState();
            DB::insert('pricing_history', [
                'action' => $action, 'user_id' => Auth::id(), 'user_name' => (string) ($user['name'] ?? ''),
                'summary' => implode("\n", $changes), 'snapshot' => json_encode($after, JSON_UNESCAPED_UNICODE),
            ]);
            DB::exec('DELETE FROM pricing_drafts WHERE id = 1');
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        audit($action, 'pricing', null, count($changes) . ' alteração(ões)');
        self::$tokens = null;
        self::$itemsCache = null;
        return $changes;
    }

    /** Primeira entrada do histórico: os valores que já existiam antes do módulo. */
    public static function ensureBaseline()
    {
        $current = self::currentState();
        $last = DB::one('SELECT snapshot FROM pricing_history ORDER BY id DESC LIMIT 1');
        if (!$last) {
            DB::insert('pricing_history', [
                'action' => 'baseline', 'user_id' => null, 'user_name' => '',
                'summary' => 'Valores que já estavam no site quando o módulo de preços foi ativado.',
                'snapshot' => json_encode($current, JSON_UNESCAPED_UNICODE),
            ]);
            return;
        }
        // Valores mudados fora deste módulo (ex.: atualização do sistema): registra no histórico
        $snap = json_decode($last['snapshot'], true);
        if (is_array($snap) && isset($snap['plans'])) {
            $snap += ['names' => [], 'settings' => []];
            $changes = self::diff($snap, $current);
            if ($changes) {
                DB::insert('pricing_history', [
                    'action' => 'system', 'user_id' => null, 'user_name' => '',
                    'summary' => implode("\n", $changes),
                    'snapshot' => json_encode($current, JSON_UNESCAPED_UNICODE),
                ]);
            }
        }
    }

    public static function history($limit = 100)
    {
        return DB::all('SELECT id, action, user_id, user_name, summary, created_at FROM pricing_history ORDER BY id DESC LIMIT ' . (int) $limit);
    }

    /** Carrega uma versão do histórico como rascunho (para conferir e publicar). */
    public static function restoreToDraft($id)
    {
        $r = DB::one('SELECT * FROM pricing_history WHERE id = ?', [(int) $id]);
        $snap = $r ? json_decode($r['snapshot'], true) : null;
        if (!is_array($snap) || !isset($snap['plans'])) {
            return false;
        }
        $current = self::currentState();
        $state = ['plans' => [], 'names' => $current['names'], 'settings' => [], 'items' => []];
        foreach ($current['plans'] as $pid => $vals) {
            $state['plans'][$pid] = isset($snap['plans'][$pid]) ? array_merge($vals, array_intersect_key($snap['plans'][$pid], $vals)) : $vals;
        }
        foreach ($current['settings'] as $k => $v) {
            $state['settings'][$k] = array_key_exists($k, $snap['settings'] ?? []) ? (string) $snap['settings'][$k] : $v;
        }
        $state['items'] = [];
        foreach (array_keys($current['plans']) as $pid) {
            $state['items'][$pid] = isset($snap['items']) ? self::itemsOf($snap, $pid) : self::itemsOf($current, $pid);
        }
        self::saveDraft($state);
        audit('restore', 'pricing', (int) $id, 'versão de ' . date_br($r['created_at'], true) . ' carregada como rascunho');
        return true;
    }

    // ------------------------------------------------------------------
    // Pré-visualização
    // ------------------------------------------------------------------

    /** Aplica um rascunho só nesta requisição (nada é gravado). */
    public static function preview(array $state)
    {
        self::$override = $state;
        self::$tokens = null;
        Settings::override($state['settings'] ?? []);
    }

    public static function isPreview()
    {
        return self::$override !== null;
    }

    // ------------------------------------------------------------------
    // Valores efetivos usados pelo site
    // ------------------------------------------------------------------

    /** Completa um plano com os valores que o site deve mostrar. */
    public static function apply(array $p)
    {
        $id = (int) ($p['id'] ?? 0);
        if (self::$override !== null && isset(self::$override['plans'][$id])) {
            $p = array_merge($p, self::$override['plans'][$id]);
        }
        $num = function ($v) { return ($v === null || $v === '') ? null : (float) $v; };
        $today = date('Y-m-d');
        $visible = (int) ($p['pricing_published'] ?? 1) === 1 && (int) ($p['price_on_request'] ?? 0) !== 1;

        $promo = $num($p['price_promo'] ?? null) !== null && (empty($p['promo_until']) || $p['promo_until'] >= $today);
        $monthly = $num($p['price_monthly'] ?? null);
        $p['pricing_visible'] = $visible;
        $p['promo_active'] = $visible && $promo && $monthly !== null;
        $p['price_current'] = $visible ? ($p['promo_active'] ? (float) $p['price_promo'] : $monthly) : null;
        $p['price_fiber'] = $visible ? $num($p['price_fiber_client'] ?? null) : null;

        $instPromo = $num($p['install_fee_promo'] ?? null) !== null && (empty($p['install_promo_until']) || $p['install_promo_until'] >= $today);
        $p['install_promo_active'] = $visible && $instPromo && empty($p['install_free']);
        if (!$visible) {
            $p['install_current'] = null;
            $p['install_fiber_current'] = null;
        } elseif (!empty($p['install_free'])) {
            $p['install_current'] = 0.0;
            $p['install_fiber_current'] = 0.0;
        } else {
            $p['install_current'] = $p['install_promo_active'] ? (float) $p['install_fee_promo'] : $num($p['install_fee'] ?? null);
            $p['install_fiber_current'] = $num($p['install_fee_fiber'] ?? null);
        }
        $p['adhesion_current'] = $visible && ($p['adhesion_fee'] ?? null) !== null && $p['adhesion_fee'] !== '' ? (float) $p['adhesion_fee'] : null;
        $p['adhesion_fiber_current'] = $visible && ($p['adhesion_fee_fiber'] ?? null) !== null && $p['adhesion_fee_fiber'] !== '' ? (float) $p['adhesion_fee_fiber'] : null;
        // Outros valores cadastrados no painel (só os ativos e com algum valor)
        $items = self::$override !== null ? self::itemsOf(self::$override, $id) : self::publishedItems($id);
        $p['price_items'] = [];
        if ($visible) {
            foreach ($items as $it) {
                if ($it['active'] === '1' && ($it['price'] !== null || $it['price_fiber'] !== null)) {
                    $p['price_items'][] = ['label' => $it['label'], 'price' => $num($it['price']), 'price_fiber' => $num($it['price_fiber'])];
                }
            }
        }
        $mode = (string) ($p['missing_price_mode'] ?? '');
        $p['missing_mode'] = isset(self::MODES[$mode]) ? $mode : (setting('cc_missing_mode', 'consulte') === 'ocultar' ? 'ocultar' : 'consulte');
        // "Sob consulta" é uma escolha explícita: o plano continua aparecendo com o texto
        $p['offer_hidden'] = $p['price_current'] === null && $p['missing_mode'] === 'ocultar' && (int) ($p['price_on_request'] ?? 0) !== 1;
        return $p;
    }

    private static $itemsCache = null;

    private static function publishedItems($planId)
    {
        if (self::$itemsCache === null) {
            self::$itemsCache = [];
            try {
                foreach (DB::all('SELECT plan_id, label, price, price_fiber, active FROM plan_price_items ORDER BY sort_order, id') as $it) {
                    self::$itemsCache[(int) $it['plan_id']][] = ['label' => $it['label'], 'price' => self::normalize('money', $it['price']),
                        'price_fiber' => self::normalize('money', $it['price_fiber']), 'active' => (string) (int) $it['active']];
                }
            } catch (\Throwable $e) {
                error_log('plan_price_items: ' . $e->getMessage());
            }
        }
        return self::$itemsCache[(int) $planId] ?? [];
    }

    public static function missingText()
    {
        return setting('cc_missing_text', 'Consulte condições');
    }

    /** "grátis", "R$ 100,00" ou o texto de "sem preço". */
    public static function feeLabel($v)
    {
        if ($v === null) {
            return self::missingText();
        }
        return (float) $v == 0 ? 'grátis' : money($v);
    }

    /** Condições gerais publicadas: [rótulo => texto]. */
    public static function publishedConditions()
    {
        $out = [];
        foreach (self::CONDITIONS as $k => $label) {
            $text = trim((string) setting('cc_' . $k));
            if (setting('cc_' . $k . '_on') === '1' && $text !== '') {
                $text = fill($text); // sem o valor usado no texto, a condição não aparece
                if ($text !== '') {
                    $out[$label] = $text;
                }
            }
        }
        return $out;
    }

    /** Condições do próprio plano: [rótulo => texto]. */
    public static function planConditions(array $p)
    {
        if (empty($p['pricing_visible']) && (int) ($p['price_on_request'] ?? 0) !== 1) {
            return [];
        }
        $out = [];
        foreach (['special_discount_text' => 'Desconto especial', 'special_conditions' => 'Condições especiais', 'fiber_conditions' => 'Cliente fibra OctorLink',
            'extra_fees_text' => 'Taxas adicionais', 'install_exemption_text' => 'Isenção da instalação', 'comodato_text' => 'Equipamento'] as $f => $label) {
            if (trim((string) ($p[$f] ?? '')) !== '') {
                $out[$label] = trim((string) $p[$f]);
            }
        }
        return $out;
    }

    /**
     * Valores para os textos do site. Preço sem valor fica vazio: o texto
     * que usa esse valor some (nunca mostramos um preço inventado).
     */
    public static function tokens()
    {
        if (self::$tokens !== null) {
            return self::$tokens;
        }
        $all = Plan::published('todos');
        $plans = array_values(array_filter($all, function ($p) { return in_array($p['vehicle_type'], ['carro', 'moto', 'todos'], true); }));
        if (!$plans) {
            $plans = $all;
        }
        $regular = $fiber = $inst = $instFiber = $discount = [];
        foreach ($plans as $p) {
            if ($p['price_current'] !== null) { $regular[] = $p['price_current']; }
            if ($p['price_fiber'] !== null) { $fiber[] = $p['price_fiber']; }
            if ($p['install_current'] !== null) { $inst[] = $p['install_current']; }
            if ($p['install_fiber_current'] !== null) { $instFiber[] = $p['install_fiber_current']; }
            if ($p['price_current'] !== null && $p['price_fiber'] !== null && $p['price_current'] > $p['price_fiber']) {
                $discount[] = round($p['price_current'] - $p['price_fiber'], 2);
            }
        }
        $comodatoOn = setting('cc_comodato_on') === '1';
        self::$tokens = [
            '{menor_preco}' => $regular ? money(min($regular)) : '',
            '{preco_fibra}' => $fiber ? money(min($fiber)) : '',
            '{instalacao}' => $inst ? self::feeLabel(min($inst)) : '',
            '{instalacao_fibra}' => $instFiber ? ((float) min($instFiber) == 0 ? 'grátis' : 'de ' . money(min($instFiber))) : '',
            '{instalacao_fibra_valor}' => $instFiber ? money(min($instFiber)) : '',
            '{desconto_fibra}' => $discount ? money(min($discount)) : '',
        ];
        // Opcionais: quando vazios, só o trecho some (o resto do texto continua)
        self::$tokens['{comodato_curto}'] = $comodatoOn ? setting('cc_comodato_curto') : '';
        return self::$tokens;
    }

    /** Tokens de preço: sem valor, o texto inteiro é ocultado. */
    public static function priceTokenNames()
    {
        return ['{menor_preco}', '{preco_fibra}', '{instalacao}', '{instalacao_fibra}', '{instalacao_fibra_valor}', '{desconto_fibra}'];
    }
}
