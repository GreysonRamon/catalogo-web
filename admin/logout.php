<?php
/**
 * Sair da área do administrador.
 */
require_once __DIR__ . '/../src/auth.php';
sair_admin();
header('Location: index.php');
exit;
