<?php
/**
 * Excluir um problema (só via POST, com token CSRF).
 * Depois de excluir, volta ao painel com a confirmação.
 */
require_once __DIR__ . '/../src/auth.php';
exigir_login();
require_once __DIR__ . '/../src/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valido()) {
    header('Location: painel.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id > 0) {
    $stmt = db()->prepare('DELETE FROM problemas WHERE id = ?');
    $stmt->execute([$id]);
}

header('Location: painel.php?msg=' . urlencode('Problema excluído.'));
exit;
