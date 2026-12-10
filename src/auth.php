<?php
/**
 * Autenticação da área do administrador.
 *
 * Login simples com senha única (hash em config.php). A sessão guarda
 * apenas um marcador de "logado" — nenhuma senha fica na sessão.
 */

require_once __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Verdadeiro quando o admin está logado. */
function admin_logado(): bool
{
    return !empty($_SESSION['admin_logado']) && $_SESSION['admin_logado'] === true;
}

/** Encerra a página com redirecionamento ao login se não estiver logado. */
function exigir_login(): void
{
    if (!admin_logado()) {
        header('Location: index.php');
        exit;
    }
}

/**
 * Tenta o login com a senha digitada.
 * Devolve true se a senha confere (e regenera o id da sessão,
 * para ninguém roubar a sessão de login).
 */
function tentar_login(string $senha): bool
{
    if (password_verify($senha, ADMIN_SENHA_HASH)) {
        session_regenerate_id(true);
        $_SESSION['admin_logado'] = true;
        return true;
    }
    return false;
}

/** Sai da área do admin. */
function sair_admin(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/**
 * Token CSRF: um valor aleatório guardado na sessão, que vai dentro de
 * cada formulário do admin como campo escondido. Ao receber o POST, o
 * servidor confere se o token confere — assim um site malicioso não
 * consegue enviar formulários em nome do admin.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Confere o token enviado por um formulário POST. */
function csrf_valido(): bool
{
    $enviado = $_POST['csrf_token'] ?? '';
    return is_string($enviado)
        && hash_equals($_SESSION['csrf_token'] ?? '', $enviado);
}

/** Campo escondido pronto para colocar dentro dos <form> do admin. */
function csrf_campo(): string
{
    return '<input type="hidden" name="csrf_token" value="' . esc(csrf_token()) . '">';
}
