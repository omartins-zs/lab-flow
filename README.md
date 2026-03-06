# 🔬 LabFlow

O LabFlow é um sistema realista de gestão e priorização inteligente de exames laboratoriais voltado para clínicas e laboratórios de pequeno e médio porte.

## 🎯 Problema que o Sistema Resolve
### 🏥 Problema Real em Clínicas e Laboratórios

Em clínicas pequenas e médias, o controle de exames muitas vezes é feito com planilhas, sistemas muito simples, anotações manuais ou ERPs genéricos. 
Isso gera vários problemas operacionais:
* Falta de controle inteligente sobre a prioridade.
* Falta de clareza do tempo de processamento de exames laboratoriais.

Na prática:
- Exames urgentes se misturam com exames comuns.
- Não existe controle ativo de tempo de processamento de SLA.
- Médicos não sabem quando um exame urgente fica pronto e aguardam demasiadamente.
- A equipe perde muito tempo operacional cruzando dados para priorizar a fila.

### 📉 Consequências Reais
Sem um sistema adequado, as seguintes situações acontecem:

1️⃣ **Exames urgentes podem atrasar**
Exemplo: Um paciente idoso faz um exame cardíaco, o pedido fica perdido no meio de exames de rotina comuns, o laboratório demora e isso impacta negativamente o tratamento ou diagnóstico.

2️⃣ **Falta de rastreabilidade**
Não se sabe com facilidade e precisão quem solicitou, quando de fato foi coletado e quanto tempo ficou na fila. 

3️⃣ **Falta de prioridade automática**
Hoje muitos laboratórios priorizam manualmente.
Exemplo real: Exame A (paciente 30 anos, rotina) e Exame B (paciente 75 anos, risco cardíaco) entram rigorosamente na mesma fila se o recepcionista errar a cor da etiqueta. O sistema do LabFlow foi feito para ser aprova de falhas e priorizar isso nativamente e automaticamente de forma matemática.

4️⃣ **Comunicação ruim com médicos**
O Médico precisa ligar para o laboratório, perguntar para a recepção e esperar. Quando o sistema poderia simplesmente notificar magicamente o seu dispositivo ou e-mail.

## 💡 Solução do LabFlow

O LabFlow resolve isso criando as seguintes engines:

### 🧠 Motor Inteligente de Prioridade
O sistema calcula matematicamente e automaticamente a prioridade do exame na fila através de estratégias isoladas considerando:
- Idade do paciente
- Tipo de exame (rotina vs. risco de vida)
- Nível de urgência da solicitação
- Tempo já gasto em espera / Atraso recorrente

Exemplo de regra:
_Se paciente > 65 anos_ + _exame crítico_ + _mais de 24h em espera_ = **Prioridade Máxima (Fura fila)**

### ⏱️ Monitoramento de Tempo
O sistema monitora o status do ponto de vista cronológico de:
- Tempo corrido desde a solicitação
- Tempo corrido desde a coleta física
- Threshold do SLA atingido

### 🔔 Notificações Automáticas
O sistema conecta-se ao servidor de e-mail e mensageria disparando push nas seguintes situações:
- Exame fica pronto (Notifica Médico)
- Exame urgente atrasa (Notifica Administrador)
- Mutação de status importantes

### 📊 Dashboard Operacional
Mostra as visões operacionais rápidas de:
- Fila Crítica de Testes (Ordernada de forma inteligente)
- Volume de Exames
- Métricas de Atraso Geral

## 🧑‍⚕️ Perfis de Usuários
- **Recepcionista**: cadastra pacientes e registra e agenda a solicitação do tubo.
- **Médico**: solicita exames específicos e acompanha resultado com notificação em tempo real.
- **Técnico de laboratório**: coleta os tubos, atualiza os status nos equipamentos e processa exame.
- **Administrador**: monitora atrasos que ferem os SLAs de entrega e gerencia completamente a operação da clínica.

## 🧩 O diferencial técnico do projeto

O sistema NÃO É só mais um "CRUD" convencional. O LabFlow é complexo e detém características avançadas como:
- ✔️ **Motor de Prioridade via Design Patterns** (Strategy Pattern garantindo open-closed para cálculos de fila do sus ou convenios)
- ✔️ **Eventos Automáticos** (Event-Driven Architecture logando o historico e mutações de estados confiaveis)
- ✔️ **Filas de Processamento** e workers integrados no background usando Redis
- ✔️ **Notificações Inteligentes** isoladas das requests principais
- ✔️ **Monitoramento e disparo via CRON Job** dos Cronogramas de SLA (Services)

## 🚀 Por que esse projeto é ótimo para portfólio?

A arquitetura dessa API com seu Design Pattern, separações em sub-Domains (Bounded Contexts) demonstra a capacidade robusta do fluxo de trabalho:
- Arquitetura Bounded Context e forte padronização do Laravel TALL
- Regra de Negócio desacoplada e limpa (SOLID)
- Trabalhando com mensageria e eventos no Redis
- Qualidade e testes atestados usando suites do Pest Test
- Rigorosidade tipificada provida pelo Larastan Max Level
- Continous Integration simulado com Git Hooks automatizados nativamente pre-push/pre-commit
- Containers robustos simulando o setup da AWS ou digital ocean (Docker PHP 8.4, Nginx, MySQL, Redis)

## Stack Utilizada
- PHP 8.4 | Laravel 12
- Preline UI, TailwindCSS v4
- Chart.js e FilePond
- Spatie Media Library para gestão de laudos e exames PDF
- Containerização (Docker-compose completo)
- Pest, LaraStan, Pint
