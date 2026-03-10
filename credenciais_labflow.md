# 🔐 Credenciais Oficiais – Laboratório LabFlow

Para o propósito de teste e navegação, os seguintes usuários foram inseridos via [DatabaseSeeder](file:///c:/Projetos/lab-flow/database/seeders/DatabaseSeeder.php#14-66) com a mesma senha padrão garantindo agilidade no Switch de contas nos testes.

Todas as senhas abaixo usam a variável nativa default das factories do framework: `password`

### 🛡️ Administrador (Acesso Total)
- **E-mail:** `admin@labflow.com`
- **Senha:** `password`
- **Perfil:** ADMIN
- **Permissões:** (Acesso completo e irrestrito ao sistema para gerenciamento de Tipos de Exame, Painel Crítico e etc).

### 🩺 Médico (Criador de Requisições / Exames)
- **E-mail:** `medico@labflow.com`
- **Senha:** `password`
- **Perfil:** MEDICO
- **Permissões:** (Recebe alertas e gera as novas Ordens de Requisição dos exames pelo Frontend).

### 👩‍💻 Recepcionista (Triagem de Pacientes)
- **E-mail:** `recepcao@labflow.com`
- **Senha:** `password`
- **Perfil:** RECEPCIONISTA
- **Permissões:** (Acesso restrito para criar as fichas cadastrais na view Pacientes e dar prosseguimento).

### 🧪 Técnico de Laboratório (Coletas e Upsert de Laudos)
- **E-mail:** `tecnico@labflow.com`
- **Senha:** `password`
- **Perfil:** TECNICO
- **Permissões:** (Quem pega a ficha vinda do médico, marca como *Em Análise* e sobe o PDF pelo FilePond Spatie alterando para *Concluído*).

> É possível efetuar login usando qualquer conta gerada dinamicamente pelo `Faker` nas tabelas com a senha universal 'password'. Use o comando docker `php artisan migrate:fresh --seed` sempre que quiser resetar a massa de dados mantendo ativas essas 4 principais intactas.
