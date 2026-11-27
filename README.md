# 💰 Controle Financeiro — Somativa 2 (Fundamentos de Programação Web)

Projeto em dupla da disciplina **Fundamentos de Programação Web** (PUCPR Online · ADS).

| | |
|---|---|
| **Dupla** | Mari (banco de dados + back-end) · Lucas (autenticação + front-end) |
| **Tema (regra de negócio)** | Finanças pessoais |
| **Tecnologias** | HTML · CSS · JavaScript · PHP · MySQL (XAMPP) |
| **Entrega** | `.zip` com os arquivos do site + vídeo de defesa (o vídeo fica para depois) |
| **Data de entrega** | _______ (preencher) |

---

## 📑 Índice

1. [Comece por aqui](#-comece-por-aqui)
2. [Visão geral](#1-visão-geral)
3. [Escopo](#2-escopo)
4. [O que a professora exige](#3-o-que-a-professora-exige)
5. [Banco de dados (visão geral)](#4-banco-de-dados-visão-geral)
6. [Pastas e arquivos (quem é dono de quê)](#5-pastas-e-arquivos)
7. [Divisão de trabalho](#6-divisão-de-trabalho)
8. [Blocos de trabalho](#7-blocos-de-trabalho)
9. [Mapa do material online](#8-mapa-do-material-online)
10. [Fluxo no GitHub](#9-fluxo-no-github)
11. [Decisões em aberto](#10-decisões-em-aberto)
12. [Riscos e alternativas](#11-riscos-e-alternativas)
13. [Checklist final da entrega](#12-checklist-final-da-entrega)

---

## 🚀 Comece por aqui

**Objetivo:** ter o **núcleo** funcionando (login + CRUD de transações + banco), que é o que a professora cobra. O extra das faturas só entra depois.

**Por que isso importa:** o núcleo já garante a nota do que foi pedido. O extra é bônus e não pode atrapalhar a entrega.

**Próximos 3 passos:**

1. **Juntos:** fazer o [Bloco 0](#bloco-0--preparação-juntos) (repositório, XAMPP, pastas, branches).
2. **Mari:** criar a tabela `usuarios` e a conexão com o banco **primeiro**, e dar push. Isso destrava o Lucas na parte de login.
3. **Lucas:** começar o [Bloco 3](#bloco-3--padrão-visual-lucas) (visual padrão) enquanto a Mari termina o banco.

**Depende de pesquisa:** forma de criptografar a senha (ver [Decisões em aberto](#10-decisões-em-aberto)) e, no extra, como funciona upload de PDF e consultas de soma por categoria.

**Riscos e alternativas:** ver [seção 11](#11-riscos-e-alternativas).

**Data para revisar o andamento:** _______ (combinar entre vocês)

---

## 1. Visão geral

Um **sistema web de controle financeiro pessoal**. A pessoa cria uma conta, entra com login e senha e passa a registrar suas **receitas e despesas**, cada uma ligada a uma **categoria** (Alimentação, Transporte, Salário etc.). Tudo fica salvo no MySQL e só pode ser visto por quem está logado.

**Como as peças se conectam:**

```
Navegador (HTML + CSS + JS)  ──►  Servidor Apache (PHP)  ──►  MySQL
   telas, formulários,              login, sessão, CRUD,         tabelas:
   validação                        regras                       usuários, categorias,
                                                                 transações
```

- **Front-end (lado cliente):** o que a pessoa vê e clica.
- **Back-end (lado servidor):** o PHP que recebe os dados dos formulários, conversa com o banco e devolve o resultado.
- **Banco de dados:** onde os dados ficam guardados de forma permanente.

---

## 2. Escopo

### ✅ Núcleo (obrigatório, é o que a professora pede)

- Cadastro de novo usuário (senha criptografada no banco).
- Login e logout; nenhuma página interna abre sem estar logado.
- CRUD completo de **transações** (receitas e despesas):
  - **C**riar uma transação
  - **R**ler (listar) as transações
  - **U**pdate: editar uma transação
  - **D**elete: excluir uma transação
- Cada transação pertence a uma **categoria** (relação 1xN).
- Visual padronizado em todas as páginas (menu, rodapé, cores, fontes, botões, modais).
- Validação de dados nos formulários.

### ⭐ Fase 2 (extra, só depois que o núcleo estiver pronto)

Ideia do Lucas: **subir a fatura do cartão em PDF** de cada mês (até dezembro) e ter um **dashboard** com o total gasto e quanto foi gasto em cada categoria. O detalhe de como fazer está no [Bloco 9](#bloco-9--fase-2-faturas--dashboard-extra).

### 🅿️ Estacionado (ideias futuras, não fazer agora)

- CRUD de categorias pela interface (no núcleo, as categorias vêm prontas no banco).
- Metas de gasto por categoria.
- Exportar relatório.
- Recuperação de senha.

---

## 3. O que a professora exige

(Resumo do enunciado da Atividade Somativa 2, **sem a parte do vídeo**.)

| # | Exigência | Bloco que resolve |
|---|---|---|
| 1 | Definir o domínio da aplicação (finanças) | ✔️ já decidido |
| 2 | Banco MySQL com **pelo menos 2 tabelas com relação 1xN**, preenchidas com dados mínimos | Bloco 1 |
| 3 | Tabela de usuário com **senha criptografada**, preenchida a partir de um cadastro na aplicação | Blocos 1 e 4 |
| 4 | Login: só usuários autenticados acessam | Bloco 4 |
| 5 | Interface padronizada (HTML + CSS + JS), podendo usar framework CSS (W3.CSS ou Bootstrap) | Blocos 3, 6 e 7 |
| 6 | CRUD completo via PHP (INSERT, SELECT, UPDATE, DELETE), tudo pelo navegador e só para logados | Blocos 2, 5 e 6 |
| 7 | Validação de dados nos formulários (regex, JS, tipo de input, campo obrigatório) | Bloco 7 |
| 8 | Página inicial chamada **index.html**, rodando em servidor local (localhost) | Blocos 0 e 3 |
| 9 | Entregar tudo em **um único .zip** | Bloco 8 |

---

## 4. Banco de dados (visão geral)

> Esta é uma **sugestão de partida**. A Mari é quem modela de verdade e pode ajustar nomes e campos (e avisar o Lucas se mudar algo).

### Tabelas do núcleo

**`usuarios`**

| Campo | Tipo (sugestão) | Observação |
|---|---|---|
| id_usuario | INT, **PK**, auto incremento | |
| nome | VARCHAR | |
| login | VARCHAR, **único** | não pode repetir |
| senha | VARCHAR (comprimento folgado) | guarda a senha **criptografada**, nunca a original |
| data_cadastro | DATETIME | opcional |

**`categorias`**

| Campo | Tipo (sugestão) | Observação |
|---|---|---|
| id_categoria | INT, **PK**, auto incremento | |
| nome | VARCHAR | ex.: Alimentação, Salário |
| tipo | VARCHAR ou ENUM | `receita` ou `despesa` |

**`transacoes`**

| Campo | Tipo (sugestão) | Observação |
|---|---|---|
| id_transacao | INT, **PK**, auto incremento | |
| descricao | VARCHAR | |
| valor | DECIMAL(10,2) | dinheiro **nunca** em FLOAT |
| data_transacao | DATE | |
| id_categoria | INT, **FK** → categorias | |
| id_usuario | INT, **FK** → usuarios | para cada pessoa ver só o que é dela |

### Relacionamentos (1xN)

- **1 categoria → N transações** (a relação que a professora pede)
- **1 usuário → N transações**

### Tabela extra da Fase 2

**`faturas`**: id_fatura (PK), id_usuario (FK), mês, ano, valor_total, arquivo_pdf (nome ou caminho), data_envio. A tabela `transacoes` poderia ganhar um campo opcional `id_fatura` (FK). Só decidir isso quando chegar na Fase 2.

### Dados mínimos para demonstrar

- 2 usuários (um para cadastrar pela tela, outro de teste)
- ~5 categorias (misturando receita e despesa)
- ~10 transações espalhadas pelas categorias

---

## 5. Pastas e arquivos

Estrutura sugerida (pode ajustar, mas combinem antes de mexer):

```
financas/
├── index.html                  ← página inicial + formulário de login
├── cadastro.html               ← formulário de cadastro
├── README.md
├── .gitignore
│
├── bd/
│   ├── banco_financas.sql      ← script que cria e preenche o banco
│   └── conectaBD.php           ← conexão com o MySQL (usada por todos)
│
├── auth/
│   ├── cadastro_exe.php        ← grava o novo usuário
│   ├── login_exe.php           ← confere login e senha
│   ├── logout.php              ← encerra a sessão
│   └── verifica_login.php      ← "porteiro": vai no topo de toda página protegida
│
├── transacoes/
│   ├── listar.php              ← tabela com as transações
│   ├── inserir.php             ← formulário de nova transação
│   ├── inserir_exe.php         ← grava no banco
│   ├── editar.php              ← formulário já preenchido
│   ├── editar_exe.php          ← atualiza no banco
│   ├── excluir.php             ← tela de confirmação
│   └── excluir_exe.php         ← apaga no banco
│
├── includes/
│   ├── menu.php                ← menu igual em todas as páginas
│   └── rodape.php              ← rodapé igual em todas as páginas
│
├── css/estilo.css
├── js/validacao.js
│
└── (Fase 2, depois)
    ├── faturas/                ← enviar, listar e abrir faturas
    ├── dashboard.php
    └── uploads/                ← PDFs enviados (NÃO sobe pro GitHub)
```

### Quem é dono de cada arquivo

**Regra:** cada arquivo tem **um dono**. Só o dono edita. Se o outro precisar de uma mudança, pede por mensagem.

| Arquivo | Dono | Observação |
|---|---|---|
| `bd/banco_financas.sql`, `bd/conectaBD.php` | **Mari** | |
| `transacoes/*_exe.php` (3 arquivos) | **Mari** | só PHP, sem visual |
| `transacoes/listar.php` | **Mari → Lucas** | Mari faz primeiro a consulta e uma tabela simples; depois passa para o Lucas deixar bonito |
| `transacoes/inserir.php`, `editar.php`, `excluir.php` | **Lucas** | telas e formulários |
| `auth/*`, `index.html`, `cadastro.html` | **Lucas** | |
| `includes/*`, `css/*`, `js/*` | **Lucas** | |
| `README.md` | **os dois** | editar um de cada vez e avisar |

---

## 6. Divisão de trabalho

| | **Mari** | **Lucas** |
|---|---|---|
| **Foco** | Banco de dados + back-end do CRUD | Login/cadastro + visual + validações |
| **Blocos** | 1, 2, 5 (+ parte do 9) | 3, 4, 6, 7 (+ parte do 9) |
| **Juntos** | Blocos 0, 8 | Blocos 0, 8 |

Se um dos dois ficar sobrecarregado, redistribuam sem drama. A Mari, por exemplo, pode assumir parte do login depois que o banco estiver pronto.

### Ordem sugerida

| Etapa | Mari | Lucas |
|---|---|---|
| 1 | Bloco 0 (juntos) | Bloco 0 (juntos) |
| 2 | Bloco 1 (primeiro `usuarios`) + Bloco 2 (conexão) | Bloco 3 (visual padrão) |
| 3 | Bloco 1 (resto das tabelas e dados) | Bloco 4 (login/cadastro) |
| 4 | Bloco 5 (PHP do CRUD) | Blocos 6 e 7 (telas e validação) |
| 5 | Bloco 8 (juntos: integração e testes) | Bloco 8 (juntos) |
| 6 | Bloco 9 (Fase 2, só se der tempo) | Bloco 9 |

---

## 7. Blocos de trabalho

> **Como ler:** *Semana* = número do material online (`Materiais Online_promweb_0X`) para rever o conteúdo. *Pronto quando* = como saber que o bloco terminou.

---

### Bloco 0 — Preparação (juntos)

**Objetivo:** os dois conseguirem rodar o projeto do mesmo jeito.

- [ ] Criar/organizar o repositório no GitHub e adicionar o Lucas
- [ ] Os dois instalam e abrem o **XAMPP** (Apache + MySQL ligados)
- [ ] Clonar o repositório dentro de `C:\xampp\htdocs\` (para abrir via `localhost`)
- [ ] Criar a estrutura de pastas e os arquivos vazios da [seção 5](#5-pastas-e-arquivos)
- [ ] Criar o `.gitignore` (incluir a pasta `uploads/`)
- [ ] Combinar o **nome do banco** (ex.: `financas`) e criar o mesmo banco no phpMyAdmin dos dois
- [ ] Combinar as [decisões em aberto](#10-decisões-em-aberto) (senha e framework CSS)
- [ ] Cada um cria sua branch (ver [Fluxo no GitHub](#9-fluxo-no-github))

📚 **Semana:** 5 (XAMPP e servidor) · 4 (organização de site e caminhos relativos)

✅ **Pronto quando:** os dois abrem `localhost/financas/` e veem a página inicial vazia.

---

### Bloco 1 — Banco de dados (Mari)

**Objetivo:** modelar e criar o banco que sustenta todo o sistema.

**Por que importa:** todo o resto depende dele. Por isso a tabela `usuarios` vem primeiro.

- [ ] Fechar tabelas, campos, tipos, PKs e FKs (usar a [seção 4](#4-banco-de-dados-visão-geral) como base)
- [ ] Criar o banco e **primeiro a tabela `usuarios`**; dar push e avisar o Lucas
- [ ] Criar `categorias` e `transacoes` com a FK correta
- [ ] Inserir os dados mínimos de exemplo
- [ ] Testar no phpMyAdmin: listar cada tabela e juntar `transacoes` com `categorias`
- [ ] Gerar o **diagrama** no **Desenhador** do phpMyAdmin e tirar print (vai servir no vídeo)
- [ ] Exportar tudo para `bd/banco_financas.sql` e commitar
- [ ] Sempre que mudar a estrutura, atualizar o `.sql` e **avisar o Lucas** para ele recriar o banco

📚 **Semana:** 6 (criar banco e tabelas, PK/FK, INSERT/SELECT/UPDATE/DELETE, JOIN no phpMyAdmin) · 7 (chave estrangeira e JOIN aplicados ao PHP)

✅ **Pronto quando:** qualquer um dos dois importa o `.sql` e fica com banco e dados idênticos; o diagrama mostra a relação 1xN.

---

### Bloco 2 — Conexão PHP ↔ MySQL (Mari)

**Objetivo:** ter **um único arquivo** de conexão que todas as páginas reutilizam.

- [ ] Criar `bd/conectaBD.php` com os dados de conexão (servidor, usuário, senha, nome do banco)
- [ ] Tratar o caso de falha na conexão (mensagem clara)
- [ ] Testar com uma página simples que lê e mostra dados do banco
- [ ] Avisar o Lucas de como incluir o arquivo nas páginas (via `require`)

📚 **Semana:** 7 (conexão `mysqli`, `conectaBD.php`, `require`) · 5 (básico de PHP)

✅ **Pronto quando:** uma página PHP de teste mostra no navegador registros vindos do MySQL.

---

### Bloco 3 — Padrão visual (Lucas)

**Objetivo:** todas as páginas parecerem do mesmo site.

- [ ] Decidir: CSS próprio ou framework (**W3.CSS** ou **Bootstrap**, a professora permite)
- [ ] Definir paleta de cores, fontes e estilo de botões
- [ ] Criar `includes/menu.php` e `includes/rodape.php` (mesmos em todas as páginas)
- [ ] Montar o `index.html` (com o formulário de login) e o `cadastro.html`
- [ ] Criar as telas-esqueleto: listar, inserir, editar, excluir
- [ ] Deixar responsivo (funcionar bem no celular também)
- [ ] Definir um **modal** (janela de confirmação) para usar na exclusão

📚 **Semana:** 1 (HTML) · 2 (CSS, formulários, responsividade) · 4 (juntar tudo em um site) · documentação oficial do framework escolhido (o material não cobre Bootstrap/W3.CSS)

✅ **Pronto quando:** menu, rodapé, cores, fontes e botões iguais em todas as páginas.

---

### Bloco 4 — Autenticação (Lucas)

**Objetivo:** só quem tem conta e está logado acessa o sistema.

**Depende de:** Mari ter entregue a tabela `usuarios` e o `conectaBD.php` (Blocos 1 e 2).

- [ ] **Cadastro:** formulário (com validação) + `cadastro_exe.php` gravando a **senha criptografada**
- [ ] Tratar login já existente (avisar que o nome já está em uso)
- [ ] **Login:** conferir login e senha; se válido, abrir a **sessão**; se inválido, mostrar mensagem
- [ ] **Logout:** encerrar a sessão e voltar para o login
- [ ] **"Porteiro"** (`verifica_login.php`): incluído no topo de **toda** página protegida, redirecionando para o login se não houver sessão
- [ ] Testar: digitar o endereço de uma página interna sem estar logado → deve ser barrado

📚 **Semana:** 5 (`$_POST`, sessões) · 7 (INSERT e SELECT pelo PHP) · 8 (login, senha criptografada, validação de senha com regex)

✅ **Pronto quando:**
- Usuário cadastrado consegue logar e usar o sistema
- Login com dados errados mostra erro
- Depois do logout nenhuma página interna abre
- No banco, a senha aparece **ilegível**, não como foi digitada

---

### Bloco 5 — CRUD no back-end (Mari)

**Objetivo:** o PHP que de fato mexe nas transações no banco.

- [ ] **SELECT:** consulta que traz as transações **com o nome da categoria** (JOIN), só do usuário logado
- [ ] **INSERT:** `inserir_exe.php` grava a nova transação e responde ok ou erro
- [ ] **UPDATE:** carregar os dados do registro escolhido para a tela de edição + `editar_exe.php` atualiza
- [ ] **DELETE:** `excluir_exe.php` apaga o registro escolhido
- [ ] Todos os arquivos incluem o "porteiro" (`verifica_login.php`) do Lucas
- [ ] Usar o **id do usuário logado** (vindo da sessão) para que cada pessoa só mexa nos próprios dados
- [ ] Mensagens claras de sucesso e de erro
- [ ] Combinar com o Lucas **quais nomes de campos** os formulários enviam (`$_POST`)

📚 **Semana:** 7 (INSERT, SELECT, UPDATE, DELETE e JOIN em PHP) · 8 (UPDATE e DELETE pela interface, edição de registro)

✅ **Pronto quando:** cada operação funciona e dá para conferir a mudança no phpMyAdmin.

---

### Bloco 6 — Telas do CRUD (Lucas)

**Objetivo:** a parte que o usuário vê e usa.

- [ ] **Listagem:** tabela bonita com as transações (receitas e despesas diferenciadas)
- [ ] **Formulário de inserir:** com a lista de categorias vinda do banco
- [ ] **Formulário de editar:** já vem preenchido com os dados do registro
- [ ] **Exclusão:** tela ou **modal de confirmação** antes de apagar
- [ ] **Feedback:** mensagens de "salvo com sucesso" / "erro" visíveis
- [ ] Botões de ação (editar/excluir) em cada linha da tabela

📚 **Semana:** 2 (formulários e CSS) · 3 (JavaScript para o modal) · 8 (telas de editar e excluir)

✅ **Pronto quando:** dá para fazer o CRUD inteiro só clicando, sem digitar endereço.

---

### Bloco 7 — Validação de dados (Lucas)

**Objetivo:** impedir dados errados antes de chegarem ao banco.

- [ ] Campos obrigatórios e tipos de input adequados (número, data, texto)
- [ ] Regras: valor maior que zero, descrição não vazia, data válida
- [ ] Regra de senha com **expressão regular** (pattern), como no material
- [ ] JavaScript para mensagens de erro mais amigáveis
- [ ] Aplicar nos formulários de cadastro, login, inserir e editar

📚 **Semana:** 3 (JavaScript, eventos, DOM) · 8 (validação de senha com `pattern`) · 1 e 2 (atributos de formulário)

✅ **Pronto quando:** formulários bloqueiam dados inválidos e mostram o motivo.

---

### Bloco 8 — Integração, testes e entrega (juntos)

**Objetivo:** juntar tudo e conferir contra o enunciado.

- [ ] Merge de todas as branches na `main`
- [ ] Testar o fluxo completo: cadastrar → logar → inserir → editar → excluir → sair
- [ ] Testar com **dois usuários** (um não pode ver os dados do outro)
- [ ] Tentar abrir páginas internas pela URL sem estar logado
- [ ] Testar login errado, campos vazios e valores inválidos
- [ ] Confirmar que `index.html` abre via `localhost`
- [ ] Revisar o [checklist final](#12-checklist-final-da-entrega)
- [ ] Gerar o `.zip` com os arquivos do site (incluir o `.sql`)

✅ **Pronto quando:** o checklist inteiro está marcado e o `.zip` abre e funciona numa pasta nova do XAMPP.

---

### Bloco 9 — Fase 2: faturas + dashboard (extra)

> ⚠️ **Só começa depois dos Blocos 0 a 8.** É bônus: não é exigido pela professora.

**Ideia:** o usuário envia a fatura do cartão de cada mês e vê um dashboard com **total gasto** e **gasto por categoria**.

**Antes de começar, conversem sobre o "como"** (três jeitos, do mais seguro ao mais arriscado):

| Nível | O que faz | Dificuldade |
|---|---|---|
| **A (recomendado)** | O usuário **guarda o PDF** da fatura no sistema (envio e botão para abrir) e **lança as transações** pelo CRUD que já existe, escolhendo a fatura. O dashboard soma essas transações. | Média |
| **B** | Importar um **CSV/planilha** da fatura (muitos bancos exportam) | Média-alta |
| **C** | O sistema **lê o PDF sozinho** e extrai os valores | Alta. Cada banco tem um layout, e precisa de biblioteca externa, fora do conteúdo da matéria |

**Divisão sugerida (nível A):**

- **Mari**
  - [ ] Criar a tabela `faturas` e a ligação com `transacoes`
  - [ ] PHP que recebe o PDF enviado e registra no banco
  - [ ] Consultas de **soma por mês** e **soma por categoria**
- **Lucas**
  - [ ] Tela de envio da fatura e lista de faturas com botão para abrir o PDF
  - [ ] **Dashboard** visual: total do mês, total por categoria (tabela com barras em CSS, ou gráfico com biblioteca de JS)
  - [ ] Seletor de mês (janeiro a dezembro)

📚 **Semana:** 8 (envio de arquivo com `$_FILES`; o exemplo do material é com imagem) · 6 e 7 (SELECT e JOIN) · **depende de pesquisa:** `SUM` e `GROUP BY` no MySQL, biblioteca de gráficos (ex.: Chart.js)

⚠️ **Cuidado:** faturas são dados financeiros reais. **Nunca** suba PDF de verdade para o GitHub (a pasta `uploads/` fica no `.gitignore`). Para testes, usem faturas inventadas.

✅ **Pronto quando:** dá para enviar uma fatura, abrir o PDF e ver os totais por mês e por categoria no dashboard.

---

## 8. Mapa do material online

| Semana | Assunto principal | Usem para os blocos |
|---|---|---|
| **01** | Introdução ao desenvolvimento web, HTML | 3, 7 |
| **02** | CSS (estilo, formulários, responsividade) | 3, 6, 7 |
| **03** | JavaScript (eventos, DOM, validação no navegador) | 6, 7 |
| **04** | Desenvolvimento front-end completo (site, caminhos relativos) | 0, 3 |
| **05** | PHP, servidor (XAMPP), `$_POST`/`$_GET`, **sessões** | 0, 4 |
| **06** | **Banco de dados**: MySQL, phpMyAdmin, SQL, PK/FK, JOIN | 1 |
| **07** | **PHP + banco**: conexão `mysqli`, INSERT/SELECT/UPDATE/DELETE | 2, 4, 5 |
| **08** | **Full stack**: login, senha criptografada, regex, UPDATE/DELETE pela interface, upload | 4, 5, 6, 7, 9 |

💡 **Dica:** as semanas **7 e 8** trazem um exemplo completo (consultório médico com login) que é praticamente o mesmo caminho do nosso projeto. Vale rodar o exemplo no XAMPP para entender o fluxo antes de começar.

---

## 9. Fluxo no GitHub

**Regras simples para não dar conflito:**

1. **Branches separadas:** cada um trabalha na sua (ex.: `mari-banco-backend` e `lucas-front-auth`). Ninguém commita direto na `main`.
2. **Cada um mexe só nos seus arquivos** (ver [tabela de donos](#quem-é-dono-de-cada-arquivo)).
3. **Antes de começar a trabalhar:** puxar as novidades (`pull`).
4. **Commits pequenos e frequentes**, com mensagem clara (ex.: "cria tabela usuarios", "tela de login").
5. **Para juntar na `main`:** abrir um **Pull Request** e o outro dá uma olhada antes de aprovar.
6. **Banco de dados:** qualquer mudança na estrutura vai no `bd/banco_financas.sql` e é avisada no grupo do WhatsApp. O banco em si **não** vai pro Git, só o script.
7. **Nada de dados reais** no repositório (faturas, senhas verdadeiras).

**Ordem de merge sugerida:** (1) base do Bloco 0 → (2) Mari: banco e conexão → (3) Lucas: visual e login → (4) Mari: PHP do CRUD → (5) Lucas: telas e validação.

---

## 10. Decisões em aberto

Combinem estas antes de ir longe:

- [ ] **Como criptografar a senha?** O material da matéria usa **MD5** (função do MySQL). Funciona para a atividade, mas o MD5 é considerado fraco hoje. O PHP tem funções próprias para isso (`password_hash` e `password_verify`), que são o jeito mais usado atualmente, mas **não estão no material** e exigem uma pesquisa rápida. Qualquer que seja a escolha, **cadastro, login e usuários de exemplo do banco precisam usar o mesmo método**.
- [ ] **Framework CSS:** W3.CSS, Bootstrap ou CSS próprio?
- [ ] **Categorias:** iguais para todos os usuários (mais simples) ou cada usuário com as suas?
- [ ] **Página inicial:** o enunciado pede `index.html` (o exemplo do material usa `index.php`). Sugestão: `index.html` com o formulário de login, e as páginas protegidas em `.php`.
- [ ] **Fase 2:** qual nível (A, B ou C) o Lucas imaginou? Ele quer que o sistema leia o PDF sozinho ou só guarde e mostre?
- [ ] **Nome do projeto:** _______

---

## 11. Riscos e alternativas

| Risco | O que fazer |
|---|---|
| O núcleo atrasar por causa da Fase 2 | A Fase 2 só começa com os Blocos 0 a 8 prontos e testados |
| Ler PDF automaticamente é difícil demais | Ficar no nível A (guardar o PDF e lançar as transações) |
| Os dois bancos ficarem diferentes | Sempre atualizar e importar o `banco_financas.sql` |
| Conflito de arquivo no Git | Regra de **um dono por arquivo** e branches separadas |
| O Lucas (login + front) ficar com mais trabalho | Redistribuir: a Mari assume parte do login depois do Bloco 2 |
| Injeção de SQL (o material monta o comando juntando textos) | Pesquisar **consultas preparadas** (`prepare` no `mysqli`), principalmente no login |
| Senha em MD5 ser fraca | Ver decisão sobre `password_hash` |

---

## 12. Checklist final da entrega

(Baseado no roteiro da professora, sem o vídeo.)

### Banco de dados
- [ ] Pelo menos 2 tabelas com relação 1xN
- [ ] Tabelas preenchidas com dados de exemplo
- [ ] Diagrama das tabelas mostrando PKs, FKs e a relação
- [ ] Tabela de usuários com senha **criptografada**
- [ ] Script `.sql` incluído no projeto

### Autenticação
- [ ] Login com usuário válido funciona
- [ ] Login com usuário ou senha inválidos mostra erro
- [ ] Cadastro de novo usuário funciona
- [ ] Novo usuário consegue logar e usar o sistema
- [ ] Logout funciona
- [ ] Sem login, nenhuma página interna abre (nem pela URL)
- [ ] Depois do logout, nenhuma página interna abre

### Interface (front-end)
- [ ] `index.html` abre via `localhost`
- [ ] Visual padronizado: menu, rodapé, cores, fontes, botões e modais
- [ ] Estilo CSS próprio ou framework (W3.CSS/Bootstrap)
- [ ] Validação nos formulários (regex, JS, tipo de input ou campo obrigatório)

### CRUD (back-end), só para logados
- [ ] **SELECT:** lista os dados no navegador
- [ ] **INSERT:** formulário grava, mostra ok ou erro, e o dado aparece no banco
- [ ] **UPDATE:** formulário vem preenchido, atualiza, mostra ok ou erro, e a mudança aparece no banco
- [ ] **DELETE:** seleciona o registro, apaga, mostra ok ou erro, e a mudança aparece no banco

### Entrega
- [ ] Todos os arquivos do site em **um único `.zip`**
- [ ] O `.zip` foi testado numa pasta limpa do XAMPP
- [ ] Sem PDFs ou dados pessoais reais dentro do projeto

### Fase 2 (extra)
- [ ] Envio de fatura em PDF
- [ ] Dashboard com total por mês e por categoria

---

## 🎥 Vídeo de defesa

Fica para depois. Os itens do checklist acima já seguem a ordem do roteiro, então servem de guia quando chegar a hora.

---

_Projeto acadêmico · PUCPR Online · Análise e Desenvolvimento de Sistemas._