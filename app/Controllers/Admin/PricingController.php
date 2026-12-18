<?php
namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\DB;
use App\Core\View;
use App\Models\Plan;
use App\Models\Pricing;

/**
 * Painel > Preços e Condições Comerciais.
 *
 *   GET  /admin/precos                         editor (rascunho ou valores publicados)
 *   POST /admin/precos                         acao = salvar | previa | publicar | descartar
 *   GET  /admin/precos/previa?pagina=...       site com o rascunho aplicado (só para quem está logado)
 *   GET  /admin/precos/historico               versões publicadas
 *   POST /admin/precos/historico/{id}/restaurar  carrega a versão como rascunho
 *
 * Editores salvam rascunhos; só administradores publicam e restauram.
 */
class PricingController
{
    public function handle($method, $a, $b, $c)
    {
        if ($a === '') {
            $method === 'POST' ? $this->save() : $this->editor();
            return;
        }
        if ($a === 'previa' && $method === 'GET') {
            $this->preview();
            return;
        }
        if ($a === 'historico' && $method === 'GET' && $b === '') {
            $this->history();
            return;
        }
        if ($a === 'historico' && $method === 'POST' && ctype_digit($b) && $c === 'restaurar') {
            Auth::requireAdmin();
            if (Pricing::restoreToDraft((int) $b)) {
                flash('success', 'Os valores dessa versão foram carregados como rascunho. Confira, veja a prévia e clique em Publicar para colocar no site.');
            } else {
                flash('error', 'Versão não encontrada.');
            }
            redirect('/admin/precos');
        }
        http_response_code(404);
        View::render('admin/notfound', ['title' => 'Página não encontrada'], 'admin/layout');
    }

    private function editor(array $state = null, array $errors = [], $meta = null)
    {
        Pricing::ensureBaseline();
        if ($state === null) {
            list($state, $meta) = Pricing::editorState();
        }
        $current = Pricing::currentState();
        $plans = DB::all('SELECT id, name, slug, status, vehicle_type FROM plans ORDER BY sort_order, id');
        $pending = $meta ? Pricing::diff($current, $state) : [];
        View::render('admin/pricing', [
            'title' => 'Preços e Condições Comerciais', 'state' => $state, 'errors' => $errors, 'meta' => $meta,
            'plans' => $plans, 'pending' => $pending, 'previewTargets' => $this->previewTargets($plans),
        ], 'admin/layout');
    }

    private function save()
    {
        $action = (string) ($_POST['acao'] ?? 'salvar');
        if ($action === 'descartar') {
            Pricing::discardDraft();
            audit('discard', 'pricing');
            flash('success', 'Rascunho descartado. O editor voltou aos valores publicados no site.');
            redirect('/admin/precos');
        }

        list($state, $errors) = Pricing::fromPost($_POST);
        if ($errors) {
            http_response_code(422);
            $this->editor($state, $errors, ['user_name' => '', 'updated_at' => null, 'unsaved' => true]);
            return;
        }

        if ($action === 'publicar') {
            if (!Auth::isAdmin()) {
                Pricing::saveDraft($state);
                flash('error', 'Rascunho salvo. Só um administrador pode publicar os preços no site.');
                redirect('/admin/precos');
            }
            $changes = Pricing::publish($state);
            flash('success', $changes
                ? 'Publicado. ' . count($changes) . ' alteração(ões) já estão no site: cards, página inicial, banners, páginas dos planos, WhatsApp e dados estruturados.'
                : 'Nenhuma diferença em relação ao que já está no site.');
            redirect('/admin/precos');
        }

        Pricing::saveDraft($state);
        audit('draft', 'pricing');
        if ($action === 'previa') {
            $target = (string) ($_POST['preview_target'] ?? '');
            redirect('/admin/precos/previa' . ($target !== '' ? '?pagina=' . rawurlencode($target) : ''));
        }
        flash('success', 'Rascunho salvo. Nada mudou no site ainda: veja a prévia e clique em Publicar quando estiver tudo certo.');
        redirect('/admin/precos');
    }

    /** Página do site com o rascunho aplicado, sem gravar nada. */
    private function preview()
    {
        $draft = Pricing::draft();
        if (!$draft) {
            flash('error', 'Não há rascunho para pré-visualizar. Altere algum valor e clique em "Salvar e ver prévia".');
            redirect('/admin/precos');
        }
        header_remove('Content-Security-Policy');
        header("Content-Security-Policy: frame-ancestors 'none'");
        Pricing::preview($draft);

        $label = 'Prévia de preços e condições (rascunho de ' . ($draft['_meta']['user_name'] ?: 'administrador') . ', ainda não publicado)';
        $site = new \App\Controllers\Site\SiteController();
        $target = trim((string) ($_GET['pagina'] ?? ''), '/');
        if (strpos($target, 'planos/') === 0) {
            $row = DB::one('SELECT id FROM plans WHERE slug = ?', [substr($target, 7)]);
            $plan = $row ? Plan::find($row['id']) : null;
            if ($plan) {
                list($page, $opt) = $site->planPageData($plan, $label);
                $page['robots_index'] = 0;
                $site->render($page, $opt);
                return;
            }
        }
        $page = DB::one("SELECT * FROM pages WHERE slug = ? AND status = 'published'", [$target]) ?: DB::one("SELECT * FROM pages WHERE slug = ''");
        $page['robots_index'] = 0;
        $site->render($page, ['preview' => $label]);
    }

    private function history()
    {
        Pricing::ensureBaseline();
        View::render('admin/pricing_history', ['title' => 'Histórico de preços e condições', 'rows' => Pricing::history(200)], 'admin/layout');
    }

    private function previewTargets(array $plans)
    {
        $out = ['' => 'Página inicial'];
        foreach (DB::all("SELECT slug, title FROM pages WHERE status = 'published' AND show_plans = 1 AND slug <> '' ORDER BY menu_order, id") as $p) {
            $out[$p['slug']] = 'Página: ' . $p['title'];
        }
        foreach ($plans as $p) {
            $out['planos/' . $p['slug']] = 'Plano: ' . $p['name'];
        }
        return $out;
    }
}
