# Guia de Configuração e Inicialização - LabFlow

Como o sistema LabFlow foi desenhado com uma infraestrutura robusta e moderna via Docker, o processo para subir do absoluto zero (ou rodar agora mesmo na sua máquina) é bem simples.

Aqui está a sequência exata de comandos que você precisa executar no seu terminal, todos separados por etapa:

### 1️⃣ Subir a Infraestrutura (Docker)
No diretório raiz do projeto (`c:/Projetos/lab-flow`), suba todos os serviços (PHP, Nginx, MySQL, Redis e Mailpit) em plano de fundo:

```bash
docker compose up -d
```

### 2️⃣ Acessar o Container da Aplicação (App)
Para rodar os comandos do Laravel e do Node.js, você não deve rodar na sua máquina local, mas sim dentro do container preparado para isso. Entre nele com:

```bash
docker exec -it labflow_app bash
```
*(A partir daqui, todos os comandos abaixo deverão ser rodados DENTRO desse terminal do container que acabou de abrir)*

### 3️⃣ Instalar as Dependências
Caso alguém tenha acabado de clonar o projeto (ou se as pastas `vendor` e `node_modules` não estiverem aí), instale as bibliotecas do backend e do frontend:

```bash
composer install
npm install
```

### 4️⃣ Configurar as Variáveis de Ambiente e a Chave
Gere a chave de criptografia do projeto para ativar mecanismos de segurança e sessão do Laravel:

```bash
php artisan key:generate
```

### 5️⃣ Construir a Base de Dados e Massa de Testes
Este é o comando mais importante. Ele vai limpar qualquer tabela residual, criar as novas em Português-BR (o novo Bounded Context que criamos) e injetar centenas de dados falsos validados com as Factories:

```bash
php artisan migrate:fresh --seed
```

### 6️⃣ Compilar o Front-end (Design & Tailwind v4)
Para juntar os pacotes de Javascript (List.js, Chart.js, Preline, FilePond) com nosso CSS Tailwind, rode um processo de build que empacota e limpa tudo usando o Vite:

```bash
npm run build
```
*(Se no futuro você estiver programando novas telas e quiser que elas atualizem sozinhas na tela, troque o `npm run build` por `npm run dev` e deixe rodando numa janela).*

---

### 🎉 Acessando o Sistema
Tudo pronto! Assim que os comandos rodarem, o seu laboratório clínico estará completamente acessível da máquina local nas seguintes portas configuradas:

- **Sistema LabFlow (Front-end principal):** http://localhost:8000
- **Painel de E-mails Falsos (Mailpit):** http://localhost:8025

Pode rodar tudo! Se der algum bloqueio ao tentar dar migrate, avise, mas como corrigimos tudo nas etapas anteriores, o LabFlow deve rodar liso na sua tela agora mesmo. 🚀
