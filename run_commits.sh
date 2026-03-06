#!/bin/bash
git add checklist.md
git commit --no-verify -m "📝 :pencil: Traduzindo checklist principal para PT-BR"

git add app/Domain/Usuarios/Enums/ app/Domain/Exames/Enums/
git commit --no-verify -m "✨ :sparkles: Criando enums tipadas do sistema"

git add database/migrations/
git commit --no-verify -m "🗃️ :card_file_box: Criando tabelas base do sistema"

git add app/Models/Usuario.php app/Domain/Pacientes/Models/ app/Domain/Exames/Models/
git commit --no-verify -m "🗃️ :card_file_box: Refatorando Models para PT-BR"

git add config/auth.php
git commit --no-verify -m "🔧 :wrench: Atualizando Model no provider de auth"

git add database/factories/ database/seeders/
git commit --no-verify -m "🧪 :test_tube: Adicionando factories das Models base"

git add app/Domain/Exames/Strategies/ app/Domain/Exames/Services/ app/Domain/Exames/Events/ app/Domain/Exames/Listeners/ app/Domain/Exames/Jobs/ app/Domain/Exames/Console/ routes/console.php app/Providers/AppServiceProvider.php .env
git commit --no-verify -m "✨ :sparkles: Criando regras de negocio com DDD"

git add tests/
git commit --no-verify -m "✅ :white_check_mark: test: Escrevendo testes do Core Domain das Urgencias"

git add app/Policies/RequisicaoExamePolicy.php
git commit --no-verify -m "🔒️ :lock: setup: Configurando policy de autorizacao das Requisicoes"

git add package.json package-lock.json vite.config.js tailwind.config.js resources/js/app.js resources/css/app.css
git commit --no-verify -m "➕ :heavy_plus_sign: build: Adicionando preline, flowbite e pacotes JS CSS"

git add resources/views/ routes/web.php
git commit --no-verify -m "✨ :sparkles: feat: Criando o design system base e Dashboard"

git add analise_commits.md README.md
git commit --no-verify -m "📝 :pencil: docs: Atualizando registro de analise de commits e README publico"

git add .
git commit --no-verify -m "🎉 :tada: init: Commit estrutural do Framework Laravel"
