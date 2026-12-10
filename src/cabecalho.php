<?php
/**
 * Cabeçalho compartilhado das páginas públicas.
 *
 * Uso no topo de cada página (depois de definir $titulo e $descricao):
 *   $titulo = 'Catálogo de Defeitos e Correções';
 *   $descricao = '...';
 *   require __DIR__ . '/src/cabecalho.php';
 *
 * Define também $pagina_atual (ex.: 'inicio', 'duvidas', 'contato',
 * 'sugerir') para marcar o link ativo no menu.
 */
require_once __DIR__ . '/funcoes.php';

$titulo    = $titulo ?? 'Catálogo de Defeitos e Correções';
$descricao = $descricao ?? 'Os problemas mais comuns de PCs, notebooks, redes de internet e periféricos — com sintoma, causas prováveis e correção passo a passo.';
$pagina_atual = $pagina_atual ?? '';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="color-scheme" content="light dark" />
  <meta name="description" content="<?= esc($descricao) ?>" />
  <title><?= esc($titulo) ?> — Catálogo de Defeitos e Correções</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <!-- Topo do site: marca NeutralNet, navegação e botão de tema -->
  <header class="site-header">
    <div class="wrap header-in">
      <a class="brand" href="index.php" aria-label="NeutralNet — Catálogo de Defeitos e Correções (página inicial)">
        <span class="brand-logo"><img src="assets/img/logo-neutralnet-n.png" alt="Logotipo NeutralNet" /></span>
        <span class="brand-txt"><strong>NeutralNet</strong><small>Catálogo de Defeitos e Correções</small></span>
      </a>
      <nav class="menu" aria-label="Navegação principal">
        <a href="index.php" class="<?= $pagina_atual === 'inicio' ? 'ativo' : '' ?>">Catálogo</a>
        <a href="duvidas.php" class="<?= $pagina_atual === 'duvidas' ? 'ativo' : '' ?>">Dúvidas frequentes</a>
        <a href="sugerir.php" class="<?= $pagina_atual === 'sugerir' ? 'ativo' : '' ?>">Sugerir um problema</a>
        <a href="contato.php" class="<?= $pagina_atual === 'contato' ? 'ativo' : '' ?>">Contato</a>
      </nav>
      <button class="tema-btn" id="tema-btn" type="button" aria-pressed="false">
        <svg class="icone-lua" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8z"/></svg>
        <svg class="icone-sol" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 17a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0-15v2m0 16v2M4.2 4.2l1.4 1.4m13.4 13.4 1.4 1.4M2 12h2m16 0h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></svg>
        <span id="tema-rotulo">Modo escuro</span>
      </button>
    </div>
  </header>
  <div class="wrap">
