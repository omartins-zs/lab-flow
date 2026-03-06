# Checklist LabFlow

## 1. Configuração de Ambiente e Qualidade (✅ Concluído)
- [x] Gerar o `docker-compose.yml` completo (PHP 8.4, Nginx, MySQL, Redis, Mailpit)
- [x] Criar o `Dockerfile` para PHP 8.4 com as extensões necessárias
- [x] Configuração no Nginx
- [x] Instalar o Laravel 12 e pacotes base
- [x] Configurar ambiente local (`.env`) e português (`pt_BR`)
- [x] Instalar pacotes de Frontend (Preline UI, Flowbite, Chart.js, etc.) e Vite/Tailwind v4
- [x] Configurar o Laravel Pint (strict types) em `pint.json`
- [x] Configurar o LaraStan (nível 9 máximo) em `phpstan.neon`
- [x] Criar scripts de Git Hooks manuais:
  - [x] `.git/hooks/pre-commit` (Pint + LaraStan)
  - [x] `.git/hooks/pre-push` (Pest + LaraStan)

## 2. Estrutura Arquitetural Base (✅ Parcialmente Concluído)
- [x] Definir e listar a estrutura de diretórios ideal (`app/Domain`, Service Layer, etc.)
- [x] Implementar exemplo de Strategy Pattern (Motor de Prioridades) em Português
- [x] Implementar exemplo de Event-Driven Change Status em Português

## 3. Banco de Dados e Modelagem (✅ Concluído - Em Ajuste de Nomes PT-BR)
- [x] Criar Migrations e Models em Português para a estrutura:
  - [x] `usuarios` (id, nome, email, password/senha, perfil)
  - [x] `pacientes` (id, nome, data_nascimento, documento, telefone, email)
  - [x] `exames` (id, nome, tipo, prioridade_base, horas_maximas_processamento)
  - [x] `requisicoes_exames` (paciente_id, exame_id, solicitado_por, nivel_urgencia, prioridade_calculada, status, solicitado_em, coletado_em, finalizado_em)
  - [x] `historicos_status_exames` (requisicao_exame_id, status_anterior, status_novo, alterado_por)
- [x] Criar `Enums` com PHP 8.1+ e Strict Types em Português:
  - [x] `PerfilUsuarioEnum` (admin, medico, recepcionista, tecnico)
  - [x] `TipoExameEnum` (critico, comum, acompanhamento)
  - [x] `NivelUrgenciaEnum` (urgente, rotina, acompanhamento)
  - [x] `StatusExameEnum` (solicitado, coletado, em_analise, concluido)
- [x] Criar Factories / Seeders para popular os dados

## 4. Dependências de Feature Adicionais (✅ Concluído)
- [x] Instalar e configurar `spatie/laravel-medialibrary` (Uploads de laudos)
- [x] Garantir configuração do Redis para Queues (`QUEUE_CONNECTION=redis`) no backend de produção real
- [x] Adicionar Actions e Value Objects base necessários
- [x] Criação de Policies para separar acesso por Perfil

## 5. Implementação das Regras de Negócio Core (✅ Concluído)
- [x] Pacientes acima de 65 anos ganham prioridade automática
- [x] Exames críticos têm prioridade base maior
- [x] Exames estourando SLA têm prioridade incrementada (via Command/Job)
- [x] Listener real de notificação para o Médico na conclusão (Mailpit)
- [x] Notificação para o Administrador se exame urgente passar de 24h retido

## 6. Testes Automatizados (Pest) (✅ Concluído)
- [x] Implementar Unit tests e Feature tests para bater >70% de cobertura
- [x] Configurar o Pest via pre-push

## 7. Interfaces (Frontend TALL & Preline) (⏳ Pendente)
- [x] Construção do Layout Base (App + Header + Sidebar)
- [x] Configuração Vite + Tailwind v4 + Dependências
- [x] Layout do Dashboard (`dashboard.blade.php`)
  - [x] Cards Superiores de Métricas
  - [x] Gráfico com Chart.js
  - [x] Tabela de Fila de Espera com Status
- [x] Interface de Pacientes (CRUD com List.js e Modal)
- [x] Formulário de Requisição (com Tom-Select para autocomplete)
- [x] View de Visualização/Laudos (com FilePond)
