# GameVault - Backlog de Jogos

Sistema web da 2ª avaliação de Desenvolvimento Web (HTML, CSS, Bootstrap 4, JavaScript, PHP e MySQL).

## Estrutura de arquivos

```
backlog_jogos/
├── index.php            Home (resumo da estante)
├── quem_somos.php       Quem somos
├── cadastrar.php        CREATE  (INSERT)
├── listar.php           READ    (consulta com filtros)
├── detalhes.php         READ    (um jogo)
├── editar.php           UPDATE
├── excluir.php          DELETE  (com confirmação)
├── plataformas.php      CRUD da tabela de apoio
├── banco.sql            script das tabelas + dados de exemplo
├── includes/            conexao.php, funcoes.php, header.php, footer.php, card_jogo.php, form_jogo.php
├── css/estilo.css
└── js/script.js
```

## Rodar no seu computador (WAMP ou XAMPP)

1. Copie a pasta `backlog_jogos` para `C:\wamp64\www\` (WAMP) ou `C:\xampp\htdocs\` (XAMPP).
2. Abra o phpMyAdmin (`http://localhost/phpmyadmin`) e crie um banco chamado `backlog_jogos`.
3. Selecione o banco, abra a aba **SQL**, cole o conteúdo de `banco.sql` e clique em **Executar**.
4. Confira `includes/conexao.php`: host `localhost`, usuário `root`, senha vazia. No WAMP da aula o host era `localhost:3308`; use a porta do seu MySQL.
5. Acesse `http://localhost/backlog_jogos/`.

## Hospedar no InfinityFree (Aula 8)

1. Acesse https://www.infinityfree.net, clique em **Register**, crie a conta e confirme o e-mail.
2. Entre no painel, crie uma conta de hospedagem **gratuita** e escolha o subdomínio (ex.: `gamevaultdupla.infinityfreeapp.com`). Defina a senha. Aguarde alguns minutos até a conta ser criada; um nome de usuário `if0_XXXXXXXX` será gerado.
3. (Opcional, ajuda a achar erros) Painel > **Control Panel** > **Alter PHP Config** > **Alter PHP Directives** > `display_errors` = **On** > salvar. Desligue depois de tudo funcionando.
4. No cPanel, abra **MySQL Databases**, dê um nome ao banco e clique em **Create Database**. Anote **host** (ex.: `sql210.infinityfree.com`), **nome do banco** (ex.: `if0_39176412_backlog`), **usuário** e **senha**.
5. Abra o **phpMyAdmin** > **Connect Now** > selecione o banco na esquerda > aba **SQL** > cole o `banco.sql` > **Executar**.
6. Envie os arquivos para a pasta **htdocs**, de um destes jeitos:
   - **File Manager** (no painel): entre em `htdocs`, apague o arquivo padrão que a hospedagem criou (ex.: `index2.html`) e envie todos os arquivos e pastas do projeto.
   - **FileZilla**: no painel, clique em **FTP Details** e copie FTP Hostname, Username e Password. No FileZilla: Gerenciador de Sites > Novo Site > Host = FTP Hostname, Porta = 21, Tipo de Logon = Normal, usuário e senha > Conectar. Arraste o conteúdo da pasta do projeto (lado esquerdo) para `htdocs` (lado direito).
   - Atenção: `index.php` deve ficar **direto dentro de htdocs**, e não dentro de uma subpasta.
7. Edite `htdocs/includes/conexao.php` (pelo File Manager) com host, usuário, senha e nome do banco do passo 4.
8. Acesse o endereço do site. Teste: listar, cadastrar, editar, excluir, plataformas.

### Se der errado
| Sintoma | Causa provável |
|---|---|
| "ERRO ao conectar no banco" | Dados do `conexao.php` errados (o host NÃO é `localhost` no InfinityFree). |
| Tela branca | Ligue `display_errors` (passo 3) para ver a mensagem. |
| Página sem estilo | Pasta `css` não foi enviada ou foi enviada dentro de outra pasta. No servidor, maiúsculas e minúsculas importam. |
| "Table doesn't exist" | O `banco.sql` foi executado em outro banco, ou não foi executado. |
| Aparece a página padrão da hospedagem | `index.php` não está direto em `htdocs`, ou o arquivo padrão não foi apagado. |
| Site não abre logo após criar | A conta/DNS pode levar alguns minutos; tente de novo mais tarde. |

### Alternativa: x10hosting
Cadastro em https://x10hosting.com ("Create Your Free Website"), ative o serviço **Free**, escolha o domínio. Arquivos vão em **public_html** (File Manager). Banco: **Account Manager > Databases**; no `conexao.php` o host é `localhost`, o nome do banco e o usuário geralmente são iguais, e a senha é a definida na criação.

## Para o documento descritivo

**MER (modelo lógico)**
```
PLATAFORMA (1) ────< (N) JOGO

PLATAFORMA: id (PK), nome (UNIQUE)
JOGO: id (PK), titulo, genero, ano, capa_url, status, nota,
      horas_jogadas, comentario, criado_em, plataforma_id (FK)
```
Regras: `status` aceita quero_jogar, jogando, zerado ou abandonado; a FK usa `ON DELETE RESTRICT` (não apaga plataforma que tenha jogos).

**Mapa do site**
```
Início ─┬─ Meus jogos ──── Detalhes ─┬─ Editar
        │                            └─ Excluir (confirmação)
        ├─ Adicionar jogo
        ├─ Plataformas (listar / criar / editar / excluir)
        └─ Quem somos
```
