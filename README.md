# Gestão Eficiente

Sistema de gestão eficiente municipal em PHP 8 + MySQL, preparado para rodar em ambiente local com XAMPP.

## Acesso padrão

Após importar o arquivo [database/helpdesk_municipal.sql](file:///c:/xampp/htdocs/gestao-eficiente/database/helpdesk_municipal.sql), os usuários de exemplo ficam com a mesma senha:

- Senha padrão: `Admin123!`

Usuários:

- Administrador: `admin@localhost`
- Secretária de Educação: `secretario.educacao@localhost`
- Diretor Escolar: `roberto.souza@localhost`
- Secretário de TI: `secretario.ti@localhost`
- Técnico de TI: `carlos.ti@localhost`

## Como rodar

- URL de login: `http://localhost/gestao-eficiente/login`
- Banco padrão do sistema: `helpdesk_municipal`

## Importação do banco

- Importe o arquivo: [helpdesk_municipal.sql](file:///c:/xampp/htdocs/gestao-eficiente/database/helpdesk_municipal.sql)
- Se o banco já existir e você quiser reaplicar os dados de exemplo, execute novamente o script completo.

## Se a base já existe e você só quer resetar as senhas

Use este SQL:

```sql
UPDATE users
SET password_hash = '$2y$10$EfTlxjAKFKhevhSHej24BedRcnsqgy8M6M.ZJjlsHz273HHrnUmRe'
WHERE email IN (
  'admin@localhost',
  'secretario.educacao@localhost',
  'roberto.souza@localhost',
  'secretario.ti@localhost',
  'carlos.ti@localhost'
);
```

Depois disso, a senha para todos acima será:

```text
Admin123!
```

## Observações

- Se der erro de acesso ao banco, revise [config/database.php](file:///c:/xampp/htdocs/gestao-eficiente/config/database.php)
- Em ambiente XAMPP local, o sistema também tenta fallback de conexão para `root` sem senha
- Para que as rotas funcionem corretamente no Apache, mantenha o `.htaccess` habilitado com `mod_rewrite`

