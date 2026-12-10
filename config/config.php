<?php
/**
 * Catálogo de Defeitos e Correções — configurações
 *
 * Todas as configurações do projeto ficam aqui. Nenhuma senha fica
 * escrita diretamente no código: o banco usa variáveis de ambiente
 * quando elas existem e, se não existirem, usa os valores do XAMPP
 * local (usuário root sem senha). Na hospedagem, basta definir as
 * variáveis de ambiente com os dados do banco de lá.
 *
 * Como trocar a senha do admin:
 *   1. Gere um hash novo com:  php -r "echo password_hash('SUA_SENHA', PASSWORD_DEFAULT), PHP_EOL;"
 *   2. Cole o hash em ADMIN_SENHA_HASH abaixo, no lugar do atual.
 * A senha inicial foi informada ao dono do projeto (não fica escrita
 * aqui). Troque-a pela sua assim que subir o site.
 */

// ---------- Banco de dados ----------
// getenv() lê variáveis de ambiente; o segundo valor de cada linha é
// o padrão usado quando a variável não existe (XAMPP local).
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'catalogo_defeitos');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// ---------- Área do administrador ----------
// Hash bcrypt da senha do admin (gerado com password_hash()).
// Senha inicial: informada ao dono do projeto — troque-a pelo passo a passo acima.
define('ADMIN_SENHA_HASH', '$2y$10$qjKCkrMiAq4CL.ZWv4w4puRJRpZdjHktGpCCegzgGuhEYJFUIrxhG');

// ---------- Contatos do técnico (usados no site) ----------
define('TECNICO_NOME', 'Greyson Ramon de Abreu Silva');
define('TECNICO_CARGO', 'Técnico em Informática — suporte, manutenção de PCs e notebooks, redes e desenvolvimento web');
define('WHATSAPP_NUMERO', '5581982661881');          // só números, com DDI + DDD
define('WHATSAPP_EXIBICAO', '+55 81 98266-1881');    // como o número aparece no site
define('EMAIL_CONTATO', 'greyson2006@gmail.com');
define('LINKEDIN_URL', 'https://www.linkedin.com/in/greyson-abreu/');
define('GITHUB_URL', 'https://github.com/GreysonRamon');
define('PORTFOLIO_URL', 'https://greysonramon.github.io/portfolio/');

// ---------- Erros ----------
// Em produção, os erros vão para o log do servidor e nunca aparecem
// na tela do visitante (para não expor detalhes do banco).
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
