<?php
/**
 * Painel do administrador: resumo, sugestões pendentes e a lista de
 * problemas com busca, filtro e ações (editar, publicar/despublicar,
 * excluir).
 */
require_once __DIR__ . '/../src/auth.php';
exigir_login();
require_once __DIR__ . '/../src/funcoes.php';

// --- Resumo ---
$totPublicados  = (int) db()->query('SELECT COUNT(*) FROM problemas WHERE publicado = 1')->fetchColumn();
$totRascunhos   = (int) db()->query('SELECT COUNT(*) FROM problemas WHERE publicado = 0')->fetchColumn();
$totPendentes   = (int) db()->query("SELECT COUNT(*) FROM sugestoes WHERE status = 'pendente'")->fetchColumn();

// --- Sugestões pendentes (as 10 mais recentes) ---
$sugestoes = db()->query(
    "SELECT * FROM sugestoes WHERE status = 'pendente' ORDER BY criado_em DESC LIMIT 10"
)->fetchAll();

// --- Lista de problemas (com busca e filtro por categoria) ---
$busca = trim((string) ($_GET['q'] ?? ''));
$catFiltro = (string) ($_GET['cat'] ?? 'todos');
$categorias = listar_categorias();

$sql = 'SELECT p.*, c.nome AS categoria_nome FROM problemas p
        JOIN categorias c ON c.id = p.categoria_id WHERE 1 = 1';
$params = [];
if ($catFiltro !== 'todos' && $catFiltro !== '') {
    $sql .= ' AND c.slug = ?';
    $params[] = $catFiltro;
}
if ($busca !== '') {
    $sql .= ' AND (p.titulo LIKE ? OR p.sintoma LIKE ? OR p.tags LIKE ?)';
    $like = '%' . $busca . '%';
    array_push($params, $like, $like, $like);
}
$sql .= ' ORDER BY c.ordem, p.titulo';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$problemas = $stmt->fetchAll();

$titulo = 'Painel';
require __DIR__ . '/../src/admin-cabecalho.php';
$msg = (string) ($_GET['msg'] ?? '');
?>

<h1>Painel do catálogo</h1>
<p class="sec-sub">Gerencie os problemas do catálogo e as sugestões recebidas.</p>

<?php if ($msg !== ''): ?>
  <p class="msg-ok" role="status"><?= esc($msg) ?></p>
<?php endif; ?>

<div class="resumo">
  <div class="resumo-card"><strong><?= $totPublicados ?></strong><span>problemas publicados</span></div>
  <div class="resumo-card"><strong><?= $totRascunhos ?></strong><span>rascunhos (não publicados)</span></div>
  <div class="resumo-card"><strong><?= $totPendentes ?></strong><span>sugestões pendentes</span></div>
</div>

<section>
  <h2 class="sec-title">Sugestões pendentes</h2>
  <?php if (empty($sugestoes)): ?>
    <p class="sec-sub">Nenhuma sugestão aguardando revisão.</p>
  <?php else: ?>
    <table class="tabela">
      <thead><tr><th>Problema sugerido</th><th>Categoria</th><th>Enviado por</th><th>Data</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($sugestoes as $s): ?>
          <tr>
            <td><strong><?= esc($s['titulo']) ?></strong><br /><span class="muted"><?= esc(mb_strimwidth($s['descricao'], 0, 90, '…')) ?></span></td>
            <td><?= esc($s['categoria']) ?></td>
            <td><?= esc($s['nome'] ?: '—') ?></td>
            <td><?= esc(date('d/m/Y H:i', strtotime($s['criado_em']))) ?></td>
            <td><a class="btn-pequeno" href="sugestao.php?id=<?= (int) $s['id'] ?>">Revisar</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>

<section>
  <h2 class="sec-title">Problemas do catálogo</h2>
  <form method="get" action="painel.php" class="filtro-admin">
    <input type="search" name="q" placeholder="Buscar problema…" value="<?= esc($busca) ?>" aria-label="Buscar problema" />
    <select name="cat" aria-label="Filtrar por categoria">
      <option value="todos"<?= $catFiltro === 'todos' ? ' selected' : '' ?>>Todas as categorias</option>
      <?php foreach ($categorias as $c): ?>
        <option value="<?= esc($c['slug']) ?>"<?= $catFiltro === $c['slug'] ? ' selected' : '' ?>><?= esc($c['nome']) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="sug-btn wa" type="submit">Filtrar</button>
    <a class="sug-btn mail" href="problema.php">+ Novo problema</a>
  </form>

  <?php if (empty($problemas)): ?>
    <p class="sec-sub">Nenhum problema encontrado com esse filtro.</p>
  <?php else: ?>
    <table class="tabela">
      <thead><tr><th>Título</th><th>Categoria</th><th>Nível</th><th>Status</th><th>Ações</th></tr></thead>
      <tbody>
        <?php foreach ($problemas as $p): ?>
          <tr>
            <td><strong><?= esc($p['titulo']) ?></strong></td>
            <td><?= esc($p['categoria_nome']) ?></td>
            <td><?= esc(NIVEIS[$p['nivel']]['rotulo'] ?? $p['nivel']) ?></td>
            <td><?= $p['publicado'] ? '<span class="ok">Publicado</span>' : '<span class="rascunho">Rascunho</span>' ?></td>
            <td class="acoes">
              <a class="btn-pequeno" href="problema.php?id=<?= (int) $p['id'] ?>">Editar</a>
              <form method="post" action="problema-publicar.php" class="inline">
                <?= csrf_campo() ?>
                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>" />
                <input type="hidden" name="publicado" value="<?= $p['publicado'] ? '0' : '1' ?>" />
                <button class="btn-pequeno" type="submit"><?= $p['publicado'] ? 'Despublicar' : 'Publicar' ?></button>
              </form>
              <form method="post" action="problema-excluir.php" class="inline" onsubmit="return confirm('Excluir este problema? Não dá para desfazer.');">
                <?= csrf_campo() ?>
                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>" />
                <button class="btn-pequeno perigo" type="submit">Excluir</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/../src/admin-rodape.php'; ?>
