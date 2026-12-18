<?php
namespace App\Models;

use App\Core\DB;

/**
 * Regras de negócio dos planos. O site nunca tem preços no código:
 * tudo vem da tabela plans.
 */
class Plan
{
    const VEHICLE_TYPES = [
        'todos' => 'Carro e moto', 'carro' => 'Carro', 'moto' => 'Moto', 'frota' => 'Frota',
        'linha-pesada' => 'Linha pesada (caminhões)', 'bike-eletrica' => 'Bicicleta elétrica', 'moto-eletrica' => 'Moto elétrica',
        'pessoas' => 'Pessoas (idosos)', 'infantil' => 'Infantil', 'pets' => 'Pets', 'objetos' => 'Objetos',
    ];

    /** Categorias (agrupamento editorial e dados estruturados). */
    const CATEGORIES = ['veiculos' => 'Veículos', 'pessoas' => 'Pessoas', 'pets' => 'Pets', 'objetos' => 'Objetos'];

    /** Ícones disponíveis para os cards (emoji). */
    const ICON_CHOICES = ['' => 'Automático (pelo tipo)', '🚗' => '🚗 Carro', '🏍️' => '🏍️ Moto', '🚚' => '🚚 Furgão', '🚛' => '🚛 Caminhão',
        '🚲' => '🚲 Bicicleta', '🛵' => '🛵 Scooter', '🚜' => '🚜 Trator', '🚤' => '🚤 Barco', '🧓' => '🧓 Pessoa idosa', '🧒' => '🧒 Criança',
        '🐶' => '🐶 Pet', '🎒' => '🎒 Objeto', '📦' => '📦 Carga', '📍' => '📍 Localização', '🛡️' => '🛡️ Proteção', '⭐' => '⭐ Destaque'];

    /** Ícone (emoji) de cada categoria nos cards de planos. */
    const VEHICLE_EMOJI = [
        'todos' => '📍', 'carro' => '🚗', 'moto' => '🏍️', 'frota' => '🚚', 'linha-pesada' => '🚛', 'bike-eletrica' => '🚲',
        'moto-eletrica' => '🛵', 'pessoas' => '🧓', 'infantil' => '🧒', 'pets' => '🐶', 'objetos' => '🎒',
    ];
    const STATUSES = ['published' => 'Publicado', 'draft' => 'Rascunho', 'inactive' => 'Inativo'];

    /** Planos publicados para exibir no site, filtrados por tipo de veículo. */
    public static function published($filter = 'todos')
    {
        $sql = "SELECT * FROM plans WHERE status = 'published'";
        $params = [];
        if ($filter && $filter !== 'todos') {
            $sql .= ' AND (vehicle_type = ? OR vehicle_type = ?)';
            $params = [$filter, 'todos'];
        }
        $sql .= ' ORDER BY sort_order ASC, id ASC';
        return self::attachBenefits(DB::all($sql, $params));
    }

    public static function find($id)
    {
        $p = DB::one('SELECT * FROM plans WHERE id = ?', [(int) $id]);
        if (!$p) {
            return null;
        }
        $list = self::attachBenefits([$p]);
        return $list[0];
    }

    public static function attachBenefits(array $plans)
    {
        if (!$plans) {
            return [];
        }
        $ids = array_map(function ($p) { return (int) $p['id']; }, $plans);
        $rows = DB::all('SELECT plan_id, text FROM plan_benefits WHERE plan_id IN (' . implode(',', $ids) . ') ORDER BY sort_order, id');
        $map = [];
        foreach ($rows as $r) {
            $map[$r['plan_id']][] = $r['text'];
        }
        foreach ($plans as &$p) {
            $p['benefits'] = $map[$p['id']] ?? [];
            $p['promo_active'] = self::promoActive($p);
            $p['price_current'] = $p['promo_active'] ? (float) $p['price_promo'] : (($p['price_monthly'] === null || $p['price_monthly'] === '') ? null : (float) $p['price_monthly']);
        }
        return $plans;
    }

    /** A promoção vale se houver preço promocional e a data não tiver passado. */
    public static function promoActive(array $p)
    {
        if ($p['price_promo'] === null || $p['price_promo'] === '') {
            return false;
        }
        if (!empty($p['promo_until']) && $p['promo_until'] < date('Y-m-d')) {
            return false;
        }
        return true;
    }

    /** Valores usados em textos dinâmicos ({preco_fibra}, {menor_preco}). */
    public static function priceTokens()
    {
        static $tokens = null;
        if ($tokens === null) {
            // Valores de referência: planos de carro e moto (o produto principal).
            // Sem eles publicados, usa todos os planos.
            $all = self::published('todos');
            $plans = array_values(array_filter($all, function ($p) { return in_array($p['vehicle_type'], ['carro', 'moto', 'todos'], true); }));
            if (!$plans) {
                $plans = $all;
            }
            $regular = [];
            $fiber = [];
            $inst = [];
            $instFiber = [];
            foreach ($plans as $p) {
                if ($p['price_current'] !== null) {
                    $regular[] = $p['price_current'];
                }
                if ($p['install_fee'] !== null && $p['install_fee'] !== '') {
                    $inst[] = (float) $p['install_fee'];
                }
                if ($p['install_fee_fiber'] !== null && $p['install_fee_fiber'] !== '') {
                    $instFiber[] = (float) $p['install_fee_fiber'];
                }
                if ($p['price_fiber_client'] !== null && $p['price_fiber_client'] !== '') {
                    $fiber[] = (float) $p['price_fiber_client'];
                }
            }
            $min = $regular ? min($regular) : null;
            $minFiber = $fiber ? min($fiber) : $min;
            $tokens = [
                '{menor_preco}' => $min !== null ? money($min) : '',
                '{preco_fibra}' => $minFiber !== null ? money($minFiber) : '',
                '{instalacao}' => $inst ? money(min($inst)) : '',
                '{instalacao_fibra}' => $instFiber ? (min($instFiber) == 0 ? 'grátis' : money(min($instFiber))) : '',
            ];
        }
        return $tokens;
    }

    /** Endereço da página do plano. */
    public static function url(array $p, $absolute = false)
    {
        return page_url('planos/' . $p['slug'], $absolute);
    }

    /** Emoji exibido no card. */
    public static function icon(array $p)
    {
        return ($p['icon'] ?? '') !== '' ? $p['icon'] : (self::VEHICLE_EMOJI[$p['vehicle_type']] ?? '📍');
    }

    public static function findPublishedBySlug($slug)
    {
        $p = DB::one("SELECT * FROM plans WHERE slug = ? AND status = 'published'", [$slug]);
        return $p ? self::attachBenefits([$p])[0] : null;
    }

    public static function uniqueSlug($name, $ignoreId = 0)
    {
        $base = str_replace('/', '-', slugify($name)) ?: 'plano';
        $slug = $base;
        $i = 2;
        while (DB::value('SELECT id FROM plans WHERE slug = ? AND id <> ?', [$slug, (int) $ignoreId])) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
