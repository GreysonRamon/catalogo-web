# Catálogo de Defeitos e Correções — versão web (PHP + MySQL)

Catálogo digital de defeitos e correções para PCs, notebooks, redes de internet e periféricos, com busca, índice de A a Z, dúvidas frequentes, contato e formulário de sugestões. É a versão com banco de dados do catálogo estático — os problemas ficam no MySQL, não fixos no código.

**Conteúdo inicial:** 53 problemas (PCs 16, Notebooks 13, Redes e Internet 12, Outros 12), 4 categorias e 6 dúvidas frequentes, extraídos da versão estática do catálogo.

## Como rodar no XAMPP (Windows)

1. **Copie a pasta** `catalogo-web` para dentro de `C:\xampp\htdocs` (o caminho final fica `C:\xampp\htdocs\catalogo-web`).

2. **Ligue o Apache e o MySQL** no painel do XAMPP (botões *Start* nas duas linhas).

3. **Importe o banco:**
   - Abra o phpMyAdmin: http://localhost/phpmyadmin
   - Aba **Importar** → **Escolher arquivo** → selecione `banco.sql` (dentro da pasta do projeto).
   - Clique em **Executar**. Isso cria o banco `catalogo_defeitos` com as tabelas `categorias`, `problemas`, `sugestoes` e `duvidas`, já com os 53 problemas.

4. **Abra o catálogo:** http://localhost/catalogo-web

Pronto — sem nenhuma configuração extra. O projeto já vem apontando para o banco do XAMPP (usuário `root`, sem senha, só no computador local).

> Se o Apache ou o MySQL não ligarem, veja se outra instalação já está usando as portas 80/443 (Apache) ou 3306 (MySQL) e feche o programa conflitante.

## Estrutura do projeto

```
catalogo-web/
├── index.php              Home: hero, busca, índice por categoria, fichas A–Z
├── problema.php?id=123    Ficha completa de um problema
├── duvidas.php            Dúvidas frequentes (lidas do banco)
├── contato.php            Cartão de contato do técnico
├── sugerir.php            Formulário "Sugerir um problema" (salva no banco)
├── admin/
│   ├── index.php          Login do admin
│   ├── painel.php         Resumo, sugestões pendentes e lista de problemas
│   ├── problema.php       Criar / editar problema
│   ├── problema-excluir.php   Excluir problema (POST)
│   ├── problema-publicar.php  Publicar / despublicar (POST)
│   ├── sugestao.php       Revisar sugestão: aprovar (vira rascunho) ou recusar
│   └── logout.php
├── config/
│   └── config.php         Credenciais do banco, contatos e senha do admin
├── src/
│   ├── conexao.php        Conexão PDO com o MySQL
│   ├── funcoes.php        Busca, categorias, níveis, ilustrações SVG animadas
│   ├── auth.php           Login, sessão e token CSRF
│   ├── cabecalho.php      Cabeçalho das páginas públicas
│   ├── rodape.php         Rodapé das páginas públicas
│   ├── admin-cabecalho.php  Cabeçalho da área do admin
│   └── admin-rodape.php     Rodapé da área do admin
├── assets/
│   ├── css/style.css      Paleta acessível (claro/escuro) e animações
│   ├── js/script.js       Alternador de tema
│   └── img/               hero.webp e imagens das 4 categorias
├── banco.sql              Cria o banco, as tabelas e insere os 53 problemas
├── README.md
└── .gitignore
```

## Área do administrador

- **Endereço:** http://localhost/catalogo-web/admin/
- **Senha inicial:** informada ao dono do projeto (troque pela sua assim que possível).

**O que dá para fazer no painel:**
- Ver sugestões pendentes e **aprovar** (a sugestão vira um rascunho de problema, que você completa — causas, passos, nível — antes de publicar) ou **recusar**.
- **Criar, editar, publicar/despublicar e excluir** problemas. Rascunhos não aparecem no catálogo público.
- As dúvidas frequentes ficam na tabela `duvidas` (edite pelo phpMyAdmin por enquanto).

**Como trocar a senha do admin:**

1. Gere um hash novo no terminal do PHP:
   ```
   php -r "echo password_hash('SUA_NOVA_SENHA', PASSWORD_DEFAULT), PHP_EOL;"
   ```
2. Abra `config/config.php` e cole o hash no lugar do valor de `ADMIN_SENHA_HASH`.
3. Pronto — a senha antiga deixa de funcionar na hora.

## Fluxo das sugestões

1. O visitante preenche o formulário em **Sugerir um problema** (ou usa os botões de WhatsApp/e-mail).
2. A sugestão é salva na tabela `sugestoes` com status `pendente`.
3. No painel do admin, você revisa: **aprovar** cria um rascunho do problema (título e descrição da sugestão, sem publicar) e abre a edição para completar a ficha; **recusar** só marca como recusada.
4. Depois de completar e marcar **Publicado**, o problema aparece no catálogo.

## Como subir para uma hospedagem depois

1. **Banco de dados:** no painel da hospedagem, crie um banco MySQL e um usuário com senha. Importe o `banco.sql` pelo phpMyAdmin da hospedagem (aba Importar).
2. **Credenciais:** defina as variáveis de ambiente no painel da hospedagem (ou no `.htaccess`/configuração do servidor):
   - `DB_HOST` — endereço do banco (ex.: `localhost` ou o host informado pela hospedagem)
   - `DB_NAME` — nome do banco criado (ex.: `catalogo_defeitos`)
   - `DB_USER` — usuário do banco
   - `DB_PASS` — senha do banco
   - Se a hospedagem não permitir variáveis de ambiente, edite os valores padrão em `config/config.php`.
3. **Arquivos:** envie a pasta `catalogo-web` por FTP ou pelo gerenciador de arquivos da hospedagem (para a pasta pública, ex.: `public_html/catalogo-web`).
4. **Senha do admin:** troque a senha inicial pelo passo a passo acima — nunca suba o site com a senha padrão.
5. **Teste:** abra `https://seudominio.com.br/catalogo-web` e confira o catálogo, a busca e o login do admin.

## Segurança

- PDO com *prepared statements* em todas as consultas (nada de SQL montado com texto do usuário).
- Saída escapada com `htmlspecialchars()` em todo dado vindo do banco ou do visitante (proteção contra XSS).
- Senha do admin guardada como hash bcrypt, com trava de 30 segundos após 3 tentativas erradas.
- Formulários do admin protegidos com token CSRF.
- Erros de banco vão para o log do servidor e nunca aparecem na tela.
- Credenciais do banco por variável de ambiente, com fallback só para o XAMPP local.
