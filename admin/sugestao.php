<?php
/**
 * Revisar uma sugestão (admin/sugestao.php?id=123).
 *
 * - Aprovar: cria um RASCUNHO de problema com os dados da sugestão
 *   (não publicado) e abre a tela de edição para completar a ficha.
 * - Recusar: marca a sugestão como recusada.
 */
require_once __DIR__ . '/../src/auth.php';
exigir_login();
require_once __DIR__ . '/../src/funcoes.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM sugestoes WHERE id = ?');
$stmt->execute([$id]);
$sugestao = $stmt->fetch();

if ($sugestao === false) {
    header('Location: painel.php?msg=' . urlencode('Sugestão não encontrada.'));
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erro = 'Sessão expirada. Recarregue a página e tente de novo.';
    } else {
        $acao = (string) ($_POST['acao'] ?? '');

        if ($acao === 'recusar') {
            $stmt = db()->prepare("UPDATE sugestoes SET status = 'recusada' WHERE id = ?");
            $stmt->execute([$id]);
            header('Location: painel.php?msg=' . urlencode('Sugestão recusada.'));
            exit;
        }

        if ($acao === 'aprovar') {
            // Acha a categoria pelo nome (a sugestão guarda o nome da
            // categoria). Se não achar, usa "Outros".
            $stmt = db()->prepare('SELECT id, slug FROM categorias WHERE nome = ?');
            $stmt->execute([$sugestao['categoria']]);
            $cat = $stmt->fetch();
            if ($cat === false) {
                $stmt = db()->prepare("SELECT id, slug FROM categorias WHERE slug = 'outros'");
                $stmt->execute();
                $cat = $stmt->fetch();
            }

            // Slug único para o rascunho.
            $slug = slugify($sugestao['titulo']);
            $base = $slug;
            $n = 2;
            while (true) {
                $stmt = db()->prepare('SELECT id FROM problemas WHERE slug = ?');
                $stmt->execute([$slug]);
                if ($stmt->fetch() === false) {
                    break;
                }
                $slug = $base . '-' . $n++;
            }

            // O rascunho nasce com a descrição da sugestão como sintoma;
            // causas e passos ficam vazios para o admin completar.
            $stmt = db()->prepare(
                'INSERT INTO problemas (categoria_id, titulo, slug, sintoma, causas, passos, alerta, nivel, anim, tags, publicado)
                 VALUES (?, ?, ?, ?, ?, ?, NULL, ?, ?, ?, 0)'
            );
            // A ilustração é deduzida do título/tags (mesma lógica do site).
            $anim = anim_de([
                'titulo'         => $sugestao['titulo'],
                'tags'           => '',
                'categoria_slug' => $cat['slug'],
                'anim'           => '',
            ]);
            $stmt->execute([
                (int) $cat['id'],
                $sugestao['titulo'],
                $slug,
                $sugestao['descricao'],
                json_encode([], JSON_UNESCAPED_UNICODE),
                json_encode([], JSON_UNESCAPED_UNICODE),
                'medio',
                $anim,
                '',
            ]);
            $novoId = (int) db()->lastInsertId();

            $stmt = db()->prepare("UPDATE sugestoes SET status = 'aprovada' WHERE id = ?");
            $stmt->execute([$id]);

            // Abre a edição do rascunho para completar a ficha.
            header('Location: problema.php?id=' . $novoId);
            exit;
        }
    }
}

$titulo = 'Revisar sugestão';
require __DIR__ . '/../src/admin-cabecalho.php';
?>

<h1>Revisar sugestão</h1>
<p class="sec-sub">Decida se a sugestão vira um problema do catálogo.</p>

<?php if ($erro !== ''): ?>
  <p class="msg-erro" role="alert"><?= esc($erro) ?></p>
<?php endif; ?>

<div class="sugerir-card">
  <p><strong>Problema sugerido:</strong> <?= esc($sugestao['titulo']) ?></p>
  <p><strong>Categoria:</strong> <?= esc($sugestao['categoria']) ?></p>
  <p><strong>Descrição:</strong></p>
  <p><?= nl2br(esc($sugestao['descricao'])) ?></p>
  <p><strong>Enviado por:</strong> <?= esc($sugestao['nome'] ?: '—') ?></p>
  <p><strong>Contato para retorno:</strong> <?= esc($sugestao['contato'] ?: '—') ?></p>
  <p><strong>Recebida em:</strong> <?= esc(date('d/m/Y H:i', strtotime($sugestao['criado_em']))) ?></p>
  <p><strong>Status:</strong> <?= esc($sugestao['status']) ?></p>
</div>

<?php if ($sugestao['status'] === 'pendente'): ?>
  <form method="post" action="sugestao.php?id=<?= $id ?>" class="sug-acoes" style="margin-top:16px;">
    <?= csrf_campo() ?>
    <button class="sug-btn wa" type="submit" name="acao" value="aprovar">Aprovar e criar rascunho</button>
    <button class="sug-btn mail" type="submit" name="acao" value="recusar" onclick="return confirm('Recusar esta sugestão?');">Recusar</button>
    <a class="sug-btn mail" href="painel.php">Voltar</a>
  </form>
  <p class="sug-nota">Ao aprovar, o problema é criado como <strong>rascunho</strong> (não aparece no catálogo) e você completa a ficha — causas, passos e nível — antes de publicar.</p>
<?php else: ?>
  <p class="sug-acoes" style="margin-top:16px;"><a class="sug-btn mail" href="painel.php">Voltar ao painel</a></p>
<?php endif; ?>

<?php require __DIR__ . '/../src/admin-rodape.php'; ?>
