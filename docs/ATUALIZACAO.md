# Atualizar o site para uma nova versão (migrações do banco)

Use este passo a passo quando receber uma versão nova do código (ex.: da 1.x para a 2.0).
As instalações novas já saem com o banco completo e não precisam disto.

## Passo a passo

1. **Backup**: Painel > Mais opções > **Backup e atualização** > **Baixar backup agora**.
   Guarde o `.zip` (banco + imagens).
2. **Envie os arquivos novos** para a hospedagem, substituindo os antigos, **exceto**:
   - `config/config.php` (suas senhas do banco; nunca vai no repositório);
   - `public/uploads/` (imagens enviadas pelo painel);
   - `storage/` (lock de instalação, logs e backups).
3. Abra **Backup e atualização** no painel. Se aparecer "atualização pendente", clique em
   **Aplicar**. O sistema salva um backup de segurança antes e registra a atualização.
   - Alternativa por SSH: `php bin/migrate.php`.
4. Confira o site e o painel.

## Migrações existentes

| Arquivo | O que faz |
|---|---|
| `database/migrations/002_segunda_etapa.sql` | Campos novos em páginas (`robots_follow`, `focus_keyword`) e planos (`category`, `icon`, `button_text`, `contract_link`, `seo_title`, `meta_description`, preço mensal opcional para "sob consulta"); tabelas `posts` (blog), `leads` (formulário) e `migrations`; troca da URL de Eunápolis para `/rastreador-veicular-em-eunapolis/` com 301 da antiga. |

| `database/migrations/003_artigos_blog.sql` | Publica os 6 artigos iniciais do blog (só se o endereço do artigo ainda não existir). Depois, edite ou despublique pelo painel em Blog. |
| `database/migrations/004_planos_dezembro.sql` | Atualiza os 9 planos (ordem, descrições, benefícios, preços e preço de cliente fibra com R$ 10,00 a menos, editável por plano), ajusta os textos de preço para "a partir de" e tira o formulário de contato do site (religa em Empresa e contato). Substitui os dados atuais desses planos. |
| `database/migrations/005_app_rodape.sql` | Adiciona os links do aplicativo no rodapé (Google Play já preenchido; App Store vazio até ser informado). |
| `database/migrations/006_app_ios.sql` | Preenche o link do aplicativo na App Store (iPhone), se o campo ainda estiver vazio. |
| `database/migrations/007_precos_condicoes.sql` | Cria o módulo Preços e Condições Comerciais (novos campos comerciais dos planos, rascunho, histórico e condições gerais) e troca, nos textos do site, as condições escritas à mão ("não paga instalação", "instalação gratuita", "R$ 0", "Equipamento em comodato") pelos valores automáticos. Só substitui essas frases exatas; o resto dos textos não muda. |
| `database/migrations/008_planos_confirmados.sql` | Tira dos cards os benefícios sem confirmação técnica (bloqueio remoto, cercas eletrônicas, controle de combustível, telemetria/câmeras) e ajusta textos que citavam esses recursos. **Não altera preços.** |
| `database/migrations/009_reativar_modalidades.sql` | Reativa modalidades que uma versão de teste desta atualização deixou desativadas e sem valor. **Não define preços.** |
| `database/migrations/010_precos_painel.sql` | Cria a taxa de adesão por plano, a tabela de outros valores por plano (`plan_price_items`) e a condição "Condições para quem não tem internet OctorLink". **Não define nem altera preços.** |

Cada migração roda uma única vez (fica registrada na tabela `migrations`).

## Restaurar um backup

Painel > **Backup e atualização** > **Restaurar backup**: envie o `.zip` (ou `.sql`), digite sua
senha e confirme. O conteúdo atual é substituído; antes disso o sistema salva automaticamente um
backup de segurança em `storage/backups/` (as 10 cópias mais recentes ficam guardadas e podem ser
baixadas na mesma tela). Se o backup for de uma versão anterior, as atualizações pendentes são
aplicadas em seguida.

Restaurar exige perfil de administrador e a senha do usuário logado.


## Atualizações nunca mexem em preços

A partir da versão 2.5, nenhuma atualização (migração) e nenhum dado inicial define ou altera
mensalidade, instalação, adesão, promoção ou condição comercial. Os valores que estão no banco
continuam exatamente como estão depois de atualizar o sistema. Se o site já estava no ar com
valores antigos da versão 2.4, eles continuam lá até você alterar em **Preços e Condições
Comerciais**.
