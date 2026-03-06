# Análise de Commits — LabFlow (Tradução e Models PT-BR)

Este documento centraliza a análise e sugestão de **commits padronizados** para todas as alterações recentes, onde adaptamos a arquitetura do sistema completamente para a linguagem e nomenclatura em **Português**, conforme requisitado.

---

### Commit 1 — Tradução da base do sistema
**Arquivos analisados:** 
- `checklist.md`

**Análise:** Ajuste nas descrições e nomes de tabelas no checklist para refletir a nova estrutura `PT-BR`.

**Commit sugerido:**
```text
📝 :pencil: Traduzindo checklist principal para PT-BR
```

---

### Commit 2 — Criação de Enumeradores
**Arquivos analisados:** 
- `app/Domain/Usuarios/Enums/PerfilUsuarioEnum.php`
- `app/Domain/Exames/Enums/TipoExameEnum.php`
- `app/Domain/Exames/Enums/NivelUrgenciaEnum.php`
- `app/Domain/Exames/Enums/StatusExameEnum.php`

**Análise:** Criação de enums fortemente tipados e nativos do PHP (8.1+) para todas as regras base e estados da requisição sob domínios organizados.

**Commit sugerido:**
```text
✨ :sparkles: Criando enums tipadas do sistema
```

---

### Commit 3 — Modelagem do Banco de Dados
**Arquivos analisados:** 
- `database/migrations/0001_01_01_000000_create_usuarios_table.php`
- `database/migrations/2026_03_05_000001_create_pacientes_table.php`
- `database/migrations/2026_03_05_000002_create_exames_table.php`
- `database/migrations/2026_03_05_000003_create_requisicoes_exames_table.php`
- `database/migrations/2026_03_05_000004_create_historicos_status_exames_table.php`

**Análise:** Removidas as migrations antigas em inglês; criadas todas as migrations correspondentes à modelagem proposta no checklist: `usuarios`, `pacientes`, `exames`, `requisicoes_exames`, e `historicos_status_exames`.

**Commit sugerido:**
```text
🗃️ :card_file_box: Criando tabelas base do sistema
```

---

### Commit 4 — Mapeamento Eloquent (Models)
**Arquivos analisados:** 
- `app/Models/Usuario.php`
- `app/Domain/Pacientes/Models/Paciente.php`
- `app/Domain/Exames/Models/Exame.php`
- `app/Domain/Exames/Models/RequisicaoExame.php`
- `app/Domain/Exames/Models/HistoricoStatusExame.php`

**Análise:** Criação de classes Model com relacionamentos (`BelongsTo`, `HasMany`), fillables e conversões de *Casts* utilizando nossas `Enums`. Houve também a troca e validação da variável password (`senha`) no Auth model.

**Commit sugerido:**
```text
🗃️ :card_file_box: Refatorando Models para PT-BR
```

---

### Commit 5 — Configuração de Auth
**Arquivos analisados:** 
- `config/auth.php`

**Análise:** Alteração no provider oficial para refletir o usuário e apontá-lo para a nova entidade `App\Models\Usuario`.

**Commit sugerido:**
```text
🔧 :wrench: Atualizando Model no provider de auth
```

---

### Commit 6 — Factories e Massa de Testes
**Arquivos analisados:** 
- `database/factories/UsuarioFactory.php`
- `database/factories/PacienteFactory.php`
- `database/factories/ExameFactory.php`
- `database/factories/RequisicaoExameFactory.php`
- `database/factories/HistoricoStatusExameFactory.php`
- `database/seeders/DatabaseSeeder.php`

**Análise:** Criação de dados robustos atrelados ao Faker gerando as entidades completas e a carga inicial unificada do sistema via DatabaseSeeder.

**Commit sugerido:**
```text
🧪 :test_tube: Adicionando factories das Models base
```

---

### Commit 7 — Regras de Negócio e Design Patterns
**Arquivos analisados:** 
- `app/Domain/Exames/Strategies/*`
- `app/Domain/Exames/Services/ServicoCalculadoraPrioridade.php`
- `app/Domain/Exames/Events/StatusExameAlterado.php`
- `app/Domain/Exames/Listeners/*`
- `app/Domain/Exames/Jobs/NotificarAtrasoCriticoAdministradoresJob.php`
- `app/Domain/Exames/Console/VerificarExamesEmAtrasoCommand.php`
- `app/Providers/AppServiceProvider.php`

**Análise:** Refatoração de todo o core do sistema para Português, aplicando Strategy Pattern puro para o Cálculo de Prioridades e Event-Driven para Escuta de Mudança de Status. Também foi criado Job e Task Scheduler para checagem em background dos SLAs e conexão do Redis configurada.

**Commit sugerido:**
```text
✨ :sparkles: Criando regras de negócio com DDD
```

---

> 💡 Seguindo o "Um commit por responsabilidade", você poderá usar estes comandos e mensagens diretamente de forma semântica ao versionar a nova arquitetura que aplicamos.

---

### Commit 8 — Testes Automatizados do Core (Pest)
**Arquivos analisados:** 
- `tests/Unit/Domain/Exames/Strategies/EstrategiaPacienteIdosoTest.php`
- `tests/Unit/Domain/Exames/Strategies/EstrategiaExameCriticoTest.php`
- `tests/Unit/Domain/Exames/Strategies/EstrategiaAtrasoTest.php`
- `tests/Unit/Domain/Exames/Services/ServicoCalculadoraPrioridadeTest.php`
- `tests/Pest.php`

**Análise:** Instalação do Pest no ambiente de Testes. Criação das suítes de teste de unidade abrangendo as diretrizes de Domínio e de Estratégia garantindo os cenários das regras de priorização da clínica: validando pacientes velhos, exames críticos adicionando bônus dobrado e também bônus por sobrecarga de horas passadas do SLA. Além disso criamos o Service de motor utilizando Mock de DI.

**Commit sugerido:**
```text
✅ :white_check_mark: test: Escrevendo testes do Core Domain das Urgências
```

---

### Commit 9 — Políticas de Acesso
**Arquivos analisados:** 
- `app/Policies/RequisicaoExamePolicy.php`

**Análise:** Criação de Policy acoplada ao Perfil do usuário. Configuramos Admin com bypass para tudo, Médicos e Recepcionistas com acesso as criações, e proteções para evitar edição em Exames já coletados.

**Commit sugerido:**
```text
���️ :lock: setup: Configurando policy de autorização das Requisicões
```

---

### Commit 10 — Dependências Frontend
**Arquivos analisados:** 
- `package.json` e `package-lock.json`
- `vite.config.js` e `tailwind.config.js`
- `resources/js/app.js` e `resources/css/app.css`

**Análise:** Instalação e configuração do stack TALL e Flowbite UI / Preline. Inicialização de módulos em JavaScript com suporte nativo TailwindCSS v4.

**Commit sugerido:**
```text
➕ :heavy_plus_sign: build: Adicionando preline, flowbite e pacotes JS CSS
```

---

### Commit 11 — Tela de Dashboard
**Arquivos analisados:** 
- `resources/views/partials/` e `layouts/`
- `resources/views/dashboard.blade.php`
- `routes/web.php`

**Análise:** Criação de Master Layout responsivo para Mobile/Desktop contendo Navbar superior com DarkMode integrado, Sidebar expansível e roteamento primário à tela de Dashboard exibindo métricas em tempo real e Canvas de Chart.js.

**Commit sugerido:**
```text
✨ :sparkles: feat: Criando o design system base e Dashboard
```

---

### Commit 12 — Relatório e Base
**Arquivos analisados:** 
- `analise_commits.md` e Root Directory Files

**Análise:** Registro analítico oficial e subida dos arquivos estáticos base do Framework Laravel após aplicar toda a hierarquia de Service Layer.

**Commit sugerido:**
```text
��� :pencil: docs: Atualizando registro de analise de commits
```

---

### Commit 13 — Tela de Cadastro e Listagem de Pacientes
**Arquivos analisados:** 
- `app/Http/Controllers/PacienteController.php`
- `resources/views/pacientes/index.blade.php`
- `resources/views/partials/sidebar.blade.php`
- `routes/web.php`

**Análise:** Construção do controlador gerenciador de tráfego HTTP para listar e processar cadastros de Pacientes. Implementação full-stack no frontend usando `List.js` para ordenar cabeçalhos e buscar clientes em tempo real no Javascript. Desenvolvido também o modal `Preline` interativo para inclusão com notificação responsiva (`SweetAlert2`) capturando o Flash Session do server-side.

**Commit sugerido:**
```text
✨ :sparkles: feat: Modulo completo de Pacientes com List.js e Modal Preline
```

---

### Commit 14 — Processamento de Laudos e Uploads
**Arquivos analisados:** 
- `routes/web.php`
- `app/Http/Controllers/RequisicaoExameController.php`
- `resources/views/requisicoes/create.blade.php`
- `resources/views/requisicoes/show.blade.php`

**Análise:** Integração do Upload Manager com FilePond drag-n-drop salvando diretamente via Spatie Media Library. Interpolação de campos associativos de Pacientes e Exames no DB com o Plugin Tom-Select no Tailwind CSS.

**Commit sugerido:**
```text
✨ :sparkles: feat: Modulo de Upload Spatie e Tom-select
```
