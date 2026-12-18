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
| `database/migrations/008_planos_confirmados.sql` | Aplica as condições informadas pela OctorLink a todos os planos: R$ 60,00/mês e instalação de R$ 100,00 para quem não é cliente; R$ 50,00/mês e instalação de R$ 50,00 para cliente fibra OctorLink ativa (todos os valores podem ser ajustados depois em Preços e Condições Comerciais). Remove dos cards bloqueio remoto, cercas eletrônicas, controle de combustível e telemetria/câmeras. **Seguro**: cada valor só muda se ainda for o valor antigo de fábrica; o que foi alterado à mão no painel fica como está. A mudança aparece no histórico de Preços e Condições como "Atualização do sistema". |
| `database/migrations/009_reativar_modalidades.sql` | Para quem já tinha aplicado a primeira versão da 008 (que desativava as outras modalidades): reativa linha pesada, bicicleta e moto elétricas, pessoas, infantil, pets e objetos com R$ 60,00 / R$ 50,00, só se continuarem sem nenhum valor cadastrado. Também troca a instalação de cliente fibra de grátis para R$ 50,00 onde ainda estava o valor de fábrica. |

Cada migração roda uma única vez (fica registrada na tabela `migrations`).

## Restaurar um backup

Painel > **Backup e atualização** > **Restaurar backup**: envie o `.zip` (ou `.sql`), digite sua
senha e confirme. O conteúdo atual é substituído; antes disso o sistema salva automaticamente um
backup de segurança em `storage/backups/` (as 10 cópias mais recentes ficam guardadas e podem ser
baixadas na mesma tela). Se o backup for de uma versão anterior, as atualizações pendentes são
aplicadas em seguida.

Restaurar exige perfil de administrador e a senha do usuário logado.
