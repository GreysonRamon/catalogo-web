<?php
/**
 * Login da área do administrador (admin/index.php).
 *
 * A senha é conferida com password_verify() contra o hash de
 * config/config.php. Depois de 3 tentativas erradas seguidas, o
 * formulário trava por 30 segundos (anti-força-bruta simples).
 */
require_once __DIR__ . '/../src/auth.php';

if (admin_logado()) {
    header('Location: painel.php');
    exit;
}

$erro = '';
$bloqueadoAte = (int) ($_SESSION['login_bloqueio'] ?? 0);
$tentativas = (int) ($_SESSION['login_tentativas'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (time() < $bloqueadoAte) {
        $erro = 'Muitas tentativas. Aguarde alguns segundos e tente de novo.';
    } else {
        $senha = (string) ($_POST['senha'] ?? '');
        if (tentar_login($senha)) {
            $_SESSION['login_tentativas'] = 0;
            $_SESSION['login_bloqueio'] = 0;
            header('Location: painel.php');
            exit;
        }
        $tentativas++;
        $_SESSION['login_tentativas'] = $tentativas;
        if ($tentativas >= 3) {
            $_SESSION['login_bloqueio'] = time() + 30;
            $_SESSION['login_tentativas'] = 0;
            $erro = 'Senha incorreta. Por segurança, aguarde 30 segundos antes de tentar de novo.';
        } else {
            $erro = 'Senha incorreta. Tente novamente.';
        }
    }
}

$titulo = 'Entrar';
require __DIR__ . '/../src/admin-cabecalho.php';
?>

<section class="admin-login">
  <h1>Área do administrador</h1>
  <p class="sec-sub">Digite a senha para gerenciar o catálogo: problemas, sugestões e dúvidas.</p>

  <?php if ($erro !== ''): ?>
    <p class="msg-erro" role="alert"><?= esc($erro) ?></p>
  <?php endif; ?>

  <form method="post" action="index.php" class="form-admin">
    <div>
      <label for="senha">Senha</label>
      <input id="senha" name="senha" type="password" required autocomplete="current-password" autofocus />
    </div>
    <div class="sug-acoes">
      <button class="sug-btn wa" type="submit">Entrar</button>
    </div>
  </form>
  <p class="sug-nota">Troque a senha padrão em <code>config/config.php</code> antes de subir o site (veja o README).</p>
</section>

<?php require __DIR__ . '/../src/admin-rodape.php'; ?>
