# Padrão de Análise de Commits

## 1ª Parte — Análise de Commits

Este documento define o **padrão oficial para análise de commits** do projeto.

O objetivo é:
- Analisar **todos os arquivos modificados**
- Identificar corretamente o **tipo de alteração**
- Gerar **mensagens de commit padronizadas**
- Organizar tudo em um único arquivo para revisão antes da aplicação dos commits

---

## Fluxo de Trabalho

1. Analisar todos os arquivos alterados
2. Descrever claramente o que mudou em cada arquivo
3. Classificar a mudança (simples ou complexa)
4. Sugerir o commit adequado seguindo o padrão abaixo
5. Consolidar tudo neste arquivo para validação

---

## Padrão de Commits (iuricode)

Referência oficial:
- https://github.com/iuricode/padroes-de-commits

## Histórico Recente de Commits Corrigidos (Sem duplicidade)

```text
d435be2 (HEAD -> master) :bookmark: docs: Criando guia oficial COMO_RODAR_PROJETO.md e centralizando hooks em .githooks
0fce9b9 :sparkles: feat: Adicionando Meu Perfil, Configuracoes e Notificacoes interativas
4c9aa5d :sparkles: feat: Implementando sistema de Auth, CRUDs de Exames e Gestao de Equipes
0a91ea2 :sparkles: feat: Finalizando comportamentos javascript do Layout App
9ed8f70 :bug: fix: Removendo uso de x-heroicon-o-flask quebrado no dashboard logo apos recompilar assets
74617f3 :bug: fix: Resolvendo resolucao global das factories do Bounded Context
1e400ac :sparkles: feat: Modulo de Upload Spatie e Tom-select
95e7eb4 :sparkles: feat: Modulo completo de Pacientes com List.js e Modal Preline
1885079 :tada: init: Commit estrutural do Framework Laravel
7ac9094 :pencil: docs: Atualizando registro de analise de commits e README publico
f7134e6 :sparkles: feat: Criando o design system base e Dashboard
06d7376 :heavy_plus_sign: build: Adicionando preline, flowbite e pacotes JS CSS
1e28fdc :lock: setup: Configurando policy de autorizacao das Requisicoes
9b1ee0b :white_check_mark: test: Escrevendo testes do Core Domain das Urgencias
4fa362d :sparkles: feat: Criando regras de negocio com DDD
00d32be :test_tube: test: Adicionando factories das Models base
2befd20 :wrench: chore: Atualizando Model no provider de auth
```
