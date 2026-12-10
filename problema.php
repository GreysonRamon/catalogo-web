<?php
/**
 * Ficha completa de um problema: ?id=123
 *
 * Mostra sintoma, causas prováveis, correção passo a passo, alerta de
 * segurança, tags, nível de dificuldade e a ilustração animada.
 * Se o id não existir (ou o problema não estiver publicado), devolve 404.
 */
$id = (int) ($_GET['id'] ?? 0);
require __DIR__ . '/src/funcoes.php';

$problema = $id > 0 ? problema_por_id($id) : null;
if ($problema === null) {
    http_response_code(404);
    $titulo = 'Problema não encontrado';
    $pagina_atual = 'inicio';
    require __DIR__ . '/src/cabecalho.php';
    echo '<section class="erro404"><h1>Problema não encontrado</h1>'
        . '<p>Essa ficha não existe ou foi removida do catálogo. '
        . '<a href="index.php">Voltar ao catálogo</a> ou use a busca.</p></section>';
    require __DIR__ . '/src/rodape.php';
    exit;
}

$titulo = $problema['titulo'];
$descricao = $problema['sintoma'];
$pagina_atual = 'inicio';
require __DIR__ . '/src/cabecalho.php';

$nivel  = NIVEIS[$problema['nivel']] ?? NIVEIS['medio'];
$anim   = anim_de($problema);
$causas = lista_json($problema['causas']);
$passos = lista_json($problema['passos']);
$tags   = array_filter(array_map('trim', explode(',', $problema['tags'] ?? '')));
$outros = outros_da_categoria((int) $problema['categoria_id'], (int) $problema['id']);
?>

<nav class="migalhas" aria-label="Você está aqui">
  <a href="index.php">Catálogo</a> ›
  <a href="index.php?cat=<?= esc($problema['categoria_slug']) ?>"><?= esc($problema['categoria_nome']) ?></a> ›
  <span><?= esc($problema['titulo']) ?></span>
</nav>

<article class="ficha">
  <p class="hero-label"><?= esc($problema['categoria_nome']) ?></p>
  <h1><?= esc($problema['titulo']) ?></h1>
  <p class="lead"><?= esc($problema['sintoma']) ?></p>
  <p><span class="badge <?= esc($nivel['classe']) ?>"><?= esc($nivel['rotulo']) ?></span></p>

  <div class="anim-box">
    <?= anim_svg($anim) ?>
    <span class="anim-legenda"><strong>Como o problema aparece</strong><?= esc(ANIM_LEGENDAS[$anim] ?? '') ?></span>
  </div>

  <div class="entry-body">
    <h4>Causas prováveis</h4>
    <ul>
      <?php foreach ($causas as $causa): ?><li><?= esc($causa) ?></li><?php endforeach; ?>
    </ul>

    <h4>Como corrigir — passo a passo</h4>
    <ol>
      <?php foreach ($passos as $passo): ?><li><?= esc($passo) ?></li><?php endforeach; ?>
    </ol>

    <?php if (!empty($problema['alerta'])): ?>
      <div class="alerta"><strong>Atenção:</strong> <?= esc($problema['alerta']) ?></div>
    <?php endif; ?>

    <?php if (!empty($tags)): ?>
      <div class="tags"><?php foreach ($tags as $tag): ?><span><?= esc($tag) ?></span><?php endforeach; ?></div>
    <?php endif; ?>
  </div>

  <p class="nao-resolveu">Não resolveu? <a href="contato.php">Fale com o técnico</a> ou <a href="sugerir.php">sugira uma correção</a>.</p>
</article>

<?php if (!empty($outros)): ?>
  <section class="veja-tambem">
    <h2 class="sec-title">Veja também em <?= esc($problema['categoria_nome']) ?></h2>
    <ul>
      <?php foreach ($outros as $o): ?>
        <li><a href="problema.php?id=<?= (int) $o['id'] ?>"><?= esc($o['titulo']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endif; ?>

<?php require __DIR__ . '/src/rodape.php'; ?>
