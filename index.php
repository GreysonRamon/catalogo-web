<?php
/**
 * Home do catálogo: hero, busca, índice por categoria e as fichas
 * organizadas de A a Z dentro de cada categoria.
 *
 * Filtros por URL (formulário GET):
 *   ?q=texto   busca por problema, sintoma, causas, passos ou tags
 *   ?cat=slug  filtra uma categoria (pcs, notebooks, redes, outros)
 */
$titulo = 'Catálogo de Defeitos e Correções';
$descricao = 'Os problemas mais comuns de PCs, notebooks, redes de internet e periféricos — com o sintoma, as causas prováveis, a correção passo a passo e uma ilustração animada do que acontece.';
$pagina_atual = 'inicio';
require __DIR__ . '/src/cabecalho.php';

// --- Entrada do visitante (sempre tratada como texto comum) ---
$busca = trim((string) ($_GET['q'] ?? ''));
$catAtiva = (string) ($_GET['cat'] ?? 'todos');
if ($catAtiva !== 'todos' && categoria_por_slug($catAtiva) === null) {
    $catAtiva = 'todos'; // slug inválido: volta a mostrar tudo
}

$categorias = listar_categorias();
$problemas  = listar_problemas($busca, $catAtiva);
$total      = total_problemas();

// Agrupa os problemas por categoria e, dentro dela, por letra (A–Z).
$porCategoria = [];
foreach ($problemas as $p) {
    $porCategoria[$p['categoria_slug']][] = $p;
}
$buscando = $busca !== '' || $catAtiva !== 'todos';
?>

<header class="hero hero-grid">
  <div class="hero-txt">
    <p class="hero-label">NeutralNet · Guia técnico · organizado de A a Z</p>
    <h1>Catálogo de Defeitos e Correções</h1>
    <p class="lead">Os problemas mais comuns de <strong>PCs, notebooks, redes de internet e periféricos</strong> — com o sintoma, as causas prováveis, a correção passo a passo e uma ilustração animada do que acontece. Use o índice, navegue pelas letras ou busque direto pelo problema. Não achou o seu? <a href="sugerir.php">Sugira um problema</a> — o catálogo cresce com os pedidos.</p>
    <p class="hero-ctas">
      <a class="btn-cta" href="#catalogo">Ver o catálogo</a>
      <a class="btn-cta ghost" href="sugerir.php">Sugerir um problema</a>
    </p>
    <p class="hero-stats"><span><strong><?= $total ?></strong> problemas no catálogo</span><span><strong><?= count($categorias) ?></strong> categorias</span><span>Ordem alfabética A–Z</span></p>
  </div>
  <img class="hero-img" src="assets/img/hero.webp" alt="Ilustração de bancada de manutenção: gabinete aberto com placa-mãe e memória, notebook, roteador Wi-Fi, multímetro e ferramentas" />
</header>

<!-- Barra de busca + filtros por categoria -->
<div class="toolbar">
  <form method="get" action="index.php" role="search">
    <div class="search-box">
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.8-3.8"/></svg>
      <input id="busca" name="q" type="search" placeholder="Buscar por problema ou solução… ex.: tela azul, wi-fi cai, impressora" value="<?= esc($busca) ?>" aria-label="Buscar no catálogo" />
      <?php if ($busca !== ''): ?>
        <a id="limpar" href="index.php<?= $catAtiva !== 'todos' ? '?cat=' . urlencode($catAtiva) : '' ?>" title="Limpar busca" aria-label="Limpar busca" style="display:block;text-decoration:none;">×</a>
      <?php endif; ?>
    </div>
    <input type="hidden" name="cat" value="<?= esc($catAtiva) ?>" />
    <div class="chips" role="group" aria-label="Filtrar por categoria">
      <a class="chip" href="index.php<?= $busca !== '' ? '?q=' . urlencode($busca) : '' ?>" aria-pressed="<?= $catAtiva === 'todos' ? 'true' : 'false' ?>">Todos</a>
      <?php foreach ($categorias as $c): ?>
        <a class="chip" href="index.php?cat=<?= esc($c['slug']) ?><?= $busca !== '' ? '&amp;q=' . urlencode($busca) : '' ?>" aria-pressed="<?= $catAtiva === $c['slug'] ? 'true' : 'false' ?>"><?= esc($c['nome']) ?></a>
      <?php endforeach; ?>
    </div>
  </form>
  <p id="resultado-info">
    <?php if ($buscando): ?>
      <?= count($problemas) ?> problema<?= count($problemas) === 1 ? '' : 's' ?> encontrado<?= count($problemas) === 1 ? '' : 's' ?><?= $busca !== '' ? ' para “' . esc($busca) . '”' : '' ?>.
    <?php else: ?>
      <?= $total ?> problemas no catálogo, em ordem alfabética dentro de cada categoria.
    <?php endif; ?>
  </p>
</div>

<?php if (empty($problemas)): ?>
  <div id="vazio" style="display:block;">
    <h2 class="sec-title">Nenhum problema encontrado</h2>
    <p>Tente outra palavra — por exemplo, “tela”, “wi-fi” ou “bateria” — ou limpe a busca para ver o catálogo inteiro. Se o defeito não está aqui, <a href="sugerir.php">sugira um problema</a>.</p>
  </div>
<?php else: ?>

  <!-- Índice: um cartão por categoria, com atalhos por letra -->
  <section class="indice" aria-label="Índice por categoria">
    <h2 class="sec-title">Índice</h2>
    <p class="sec-sub">Toque numa categoria para ir direto a ela, ou numa letra para pular para os problemas com aquela inicial.</p>
    <div class="indice-grid">
      <?php foreach ($categorias as $c): ?>
        <?php
          // Letras e contagem só com os problemas visíveis no filtro atual.
          $itensCat = array_values(array_filter($problemas, fn($p) => $p['categoria_slug'] === $c['slug']));
          if (empty($itensCat)) { continue; }
          $letras = [];
          foreach ($itensCat as $p) {
              $l = letra_de($p['titulo']);
              if (!in_array($l, $letras, true)) { $letras[] = $l; }
          }
          sort($letras);
        ?>
        <article class="indice-card">
          <img src="assets/img/<?= esc($c['imagem']) ?>" alt="<?= esc($c['alt']) ?>" loading="lazy" />
          <div class="body">
            <h3><a href="#cat-<?= esc($c['slug']) ?>"><?= esc($c['nome']) ?></a></h3>
            <span class="count"><?= count($itensCat) ?> problemas · A–Z</span>
            <div class="letters">
              <?php foreach ($letras as $l): ?>
                <a href="#<?= esc($c['slug']) ?>-<?= esc(mb_strtolower($l, 'UTF-8')) ?>" aria-label="Problemas de <?= esc($c['nome']) ?> com a letra <?= esc($l) ?>"><?= esc($l) ?></a>
              <?php endforeach; ?>
            </div>
            <a class="ver-cat" href="#cat-<?= esc($c['slug']) ?>">Ver os <?= count($itensCat) ?> problemas →</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Ações em massa: abrir ou fechar todas as fichas de uma vez -->
  <div class="exp-col">
    <p class="exp-col-info">Toque num cartão para ver a correção passo a passo.</p>
    <div class="exp-col-btns">
      <button type="button" id="expandir-tudo" class="btn-pequeno">Expandir tudo</button>
      <button type="button" id="recolher-tudo" class="btn-pequeno">Recolher tudo</button>
    </div>
  </div>

  <!-- Fichas, agrupadas por categoria e por letra -->
  <div id="catalogo">
    <?php foreach ($categorias as $c): ?>
      <?php
        $itensCat = $porCategoria[$c['slug']] ?? [];
        if (empty($itensCat)) { continue; }
      ?>
      <section class="cat" id="cat-<?= esc($c['slug']) ?>">
        <div class="cat-head">
          <img src="assets/img/<?= esc($c['imagem']) ?>" alt="<?= esc($c['alt']) ?>" loading="lazy" />
          <div>
            <h2><?= esc($c['nome']) ?></h2>
            <p><?= esc($c['descricao']) ?></p>
          </div>
        </div>

        <?php $letraAtual = null; ?>
        <?php foreach ($itensCat as $p): ?>
          <?php
            $letra = letra_de($p['titulo']);
            if ($letra !== $letraAtual) {
                if ($letraAtual !== null) { echo '</div>'; }
                echo '<div class="letter-group" id="' . esc($c['slug']) . '-' . esc(mb_strtolower($letra, 'UTF-8')) . '"><h3 class="letter">' . esc($letra) . '</h3>';
                $letraAtual = $letra;
            }
            $nivel = NIVEIS[$p['nivel']] ?? NIVEIS['medio'];
            $anim  = anim_de($p);
            $causas = lista_json($p['causas']);
            $passos = lista_json($p['passos']);
            $tags   = array_filter(array_map('trim', explode(',', $p['tags'] ?? '')));
          ?>
          <details class="entry"<?= $buscando ? ' open' : '' ?>>
            <summary>
              <span class="thumb" aria-hidden="true"><?= anim_svg($anim) ?></span>
              <span class="t"><strong><?= esc($p['titulo']) ?></strong><span><?= esc($p['sintoma']) ?></span><span class="dica">Toque para ver a solução</span></span>
              <span class="badge <?= esc($nivel['classe']) ?>"><?= esc($nivel['rotulo']) ?></span>
              <svg class="chev" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
            </summary>
            <div class="entry-body">
              <div class="anim-box">
                <?= anim_svg($anim) ?>
                <span class="anim-legenda"><strong>Como o problema aparece</strong><?= esc(ANIM_LEGENDAS[$anim] ?? '') ?></span>
              </div>
              <h4>Causas prováveis</h4>
              <ul>
                <?php foreach ($causas as $causa): ?><li><?= esc($causa) ?></li><?php endforeach; ?>
              </ul>
              <h4>Como corrigir — passo a passo</h4>
              <ol>
                <?php foreach ($passos as $passo): ?><li><?= esc($passo) ?></li><?php endforeach; ?>
              </ol>
              <?php if (!empty($p['alerta'])): ?>
                <div class="alerta"><strong>Atenção:</strong> <?= esc($p['alerta']) ?></div>
              <?php endif; ?>
              <?php if (!empty($tags)): ?>
                <div class="tags"><?php foreach ($tags as $tag): ?><span><?= esc($tag) ?></span><?php endforeach; ?></div>
              <?php endif; ?>
              <p class="ver-ficha"><a href="problema.php?id=<?= (int) $p['id'] ?>">Ver a ficha completa →</a></p>
            </div>
          </details>
        <?php endforeach; ?>
        <?php if ($letraAtual !== null) { echo '</div>'; } ?>
      </section>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/src/rodape.php'; ?>
