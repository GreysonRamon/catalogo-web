<?php
/**
 * Publicar / despublicar um problema (só via POST, com token CSRF).
 * Rascunhos não aparecem no catálogo público.
 */
require_once __DIR__ . '/../src/auth.php';
exigir_login();
require_once __DIR__ . '/../src/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valido()) {
    header('Location: painel.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$publicado = isset($_POST['publicado']) && $_POST['publicado'] === '1' ? 1 : 0;

if ($id > 0) {
    $stmt = db()->prepare('UPDATE problemas SET publicado = ? WHERE id = ?');
    $stmt->execute([$publicado, $id]);
}

header('Location: painel.php?msg=' . urlencode($publicado ? 'Problema publicado.' : 'Problema despublicado (virou rascunho).'));
exit;
