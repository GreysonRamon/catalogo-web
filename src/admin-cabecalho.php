<?php
/**
 * Cabeçalho compartilhado da área do administrador.
 *
 * Uso no topo de cada página do admin (depois de definir $titulo):
 *   $titulo = 'Painel';
 *   require __DIR__ . '/../src/admin-cabecalho.php';
 *
 * Os caminhos dos assets usam ../ porque as páginas ficam em /admin.
 */
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/funcoes.php';

$titulo = $titulo ?? 'Admin';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="color-scheme" content="light dark" />
  <title><?= esc($titulo) ?> — Admin · Catálogo de Defeitos</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
  <div class="wrap">
    <div class="topo-acoes">
      <button class="tema-btn" id="tema-btn" type="button" aria-pressed="false">
        <svg class="icone-lua" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8z"/></svg>
        <svg class="icone-sol" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 17a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0-15v2m0 16v2M4.2 4.2l1.4 1.4m13.4 13.4 1.4 1.4M2 12h2m16 0h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></svg>
        <span id="tema-rotulo">Modo escuro</span>
      </button>
    </div>

    <nav class="menu admin-menu" aria-label="Menu do administrador">
      <a href="painel.php">Painel</a>
      <a href="problema.php">Novo problema</a>
      <a href="../index.php" target="_blank" rel="noopener">Ver o catálogo ↗</a>
      <a href="logout.php">Sair</a>
    </nav>
