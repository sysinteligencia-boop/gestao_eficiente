# Guia de Revisão do Sistema — Help Desk

**Objetivo**:
- **Descrição**: Fornecer um roteiro prático e verificável para revisar o código, segurança, arquitetura e qualidade do sistema Help Desk.
- **Resultado esperado**: lista de verificações, comandos reproduzíveis, artefatos (issue/PR checklist, relatórios de análise estática, dumps de banco de dados, testes manuais automatizados).

**Escopo da revisão**:
- Código-fonte em `app/` e `core/`.
- Rotas em `routes/` e entrada `index.php`.
- Configurações em `config/` e `composer.json`.
- Banco de dados e migrações em `database/`.
- Views e assets em `views/` e `public/`.

**Preparação (antes de começar)**:
- Criar branch de revisão: `review/<ticket>-<descrição>`.
- Fazer backup do DB e dos uploads:

```bash
mysqldump -u root -p helpdesk_municipal > backup_helpdesk_$(date +%F).sql
```

- Garantir dependências: executar:

```bash
composer install --no-dev --optimize-autoloader
```

- Preparar ambiente local com dados representativos (não usar dados sensíveis de produção sem anonimização).
- Lembrar da LGPD

**Checklist técnica (por área)**:

- **Core (framework interno)**:
  - **Arquivos**: verificar [app/core/App.php](app/core/App.php), [app/core/Router.php](app/core/Router.php), [app/core/DB.php](app/core/DB.php), [app/core/Autoloader.php](app/core/Autoloader.php)
  - **Verificar**: responsabilidades claras, tratamento de exceções, logging mínimo, entrada única (front controller).
  - **Segurança**: validação central de input, escape de saída em `View`.

- **Controllers**:
  - **Arquivos**: revisar exemplos em [app/Controllers/DemandsController.php](app/Controllers/DemandsController.php) e [app/Controllers/AuthController.php](app/Controllers/AuthController.php)
  - **Verificar**: responsabilidade única, validações antes de chamadas ao Model, proteção de rotas por middleware `Auth`/`Role`.

- **Models / DB**:
  - **Arquivos**: [app/Models/Demanda.php](app/Models/Demanda.php), [app/Models/User.php](app/Models/User.php)
  - **Verificar**: uso seguro de PDO com placeholders, prevenção de SQL injection, transações onde necessário, índices em colunas de busca.
  - **Performance**: analisar queries que paginam grandes volumes; revisar uso de LIMIT/OFFSET.

- **Views / Front-end**:
  - **Arquivos**: `views/layouts/`, `views/partials/` e `public/assets/helpdesk.js`
  - **Verificar**: escaping de variáveis em templates, CSRF token nos formulários, upload sanitization.

- **Rotas / API**:
  - **Arquivos**: [routes/web.php](routes/web.php), [routes/api.php](routes/api.php)
  - **Verificar**: respostas consistentes (HTML vs JSON), status HTTP corretos, versionamento da API se necessário.

- **Segurança e Autenticação**:
  - **Verificar**: [app/core/Auth.php](app/core/Auth.php), [app/core/CSRF.php](app/core/CSRF.php)
  - **Checklist**: hashes de senha com `password_hash()`, políticas de sessão (regenerar id ao login), limites de tentativa de login, validação de arquivos enviados, verificação de permissões por ações.

**Testes e QA**:
- **Análise estática** (sugestões):

```bash
# PHPStan (se instalado via composer)
vendor/bin/phpstan analyse -l 7 app core routes --memory-limit=1G

# PHPCS (PSR-12)
vendor/bin/phpcs --standard=PSR12 app core
```

- **Testes unitários / integração**:
  - Executar `vendor/bin/phpunit` quando houver testes.
  - Caso não existam testes, documentar casos críticos a serem automatizados (login, criação/edição de demanda, upload de anexo, geração de PDF).

- **Testes manuais críticos**:
  - Fluxo completo de criação de demanda com anexos.
  - Permissões: usuário comum não acessar rotas administrativas.
  - Geração de PDF e visualização por perfil.

**Segurança específica a checar**:
- Sanitização de todos os inputs: `Request::input()` usado corretamente.
- Saída escapada em templates (função `e()`/`htmlspecialchars`).
- CSRF em formulários POST.
- Validação de tipo/escopo antes de executar ações (por ex. `assignTechnician`).
- Uploads: limitar MIME types, tamanho, e salvar fora da raiz pública quando aplicável.

**Performance e índices DB**:
- Checar queries pesadas no `Demanda::paginate()` e `ReportsController`.
- Conferir índices para colunas usadas em WHERE/ORDER (status, created_at, secretaria_id).

**Deploy / Rollback**:
- Documentar procedimento de deploy (sincronizar vendor, migrar DB, limpar cache).
- Ter plano de rollback: backup do DB + scripts de reversão das migrations.

**Artefatos esperados (ao terminar a revisão)**:
- PR(s) com pequenas correções e referências de issues.
- Relatório de análise estática (logs/outputs).
- Lista de bugs/risks priorizados (como issues do Git).
- Dump de banco (se testes envolverem dados reais) e passos para reproduzir bugs.

**Comandos úteis**:

```powershell
# Instalar dependências
composer install

# Rodar análise estática (exemplos)
vendor\bin\phpstan analyse app core --level=5
vendor\bin\phpcs --standard=PSR12 app core

# Fazer dump do DB (Windows/Powershell)
mysqldump -u root -p helpdesk_municipal > backup_helpdesk.sql
```

**Como registrar descobertas**:
- Criar issues no repositório com: título claro, passos para reproduzir, severidade, sugestões de correção.
- Para correções simples: abrir PR com descrições, testes manuais realizados e artefatos anexos.

**Prazos e responsabilidades (sugestão curta)**:
- Revisão rápida (2–3 dias): foco em segurança e regressões óbvias.
- Revisão profunda (1–2 semanas): adicionar análise de performance, cobertura de testes e correções críticas.
- Responsáveis: atribuir um revisor principal e um segundo revisor para validação.

**Check final antes de merge**:
- Todos os checks automatizados passam (phpstan/phpcs/phpunit se aplicável).
- Backup realizado e aprovado pelo responsável.
- PR com descrição e referências a issues.

---

Anexos/links rápidos:
- Arquitetura básica: revisar [app/core/](app/core/), [app/Controllers/](app/Controllers/), [app/Models/](app/Models/)
- Rotas: [routes/web.php](routes/web.php)



---
*Maurício Machado*
