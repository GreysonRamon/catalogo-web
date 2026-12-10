<?php
/**
 * Dúvidas frequentes — lidas da tabela `duvidas`, na ordem cadastrada.
 */
$titulo = 'Dúvidas frequentes';
$descricao = 'Antes de abrir o equipamento, vale ler isto: conserto sozinho, formatação, backup, manutenção preventiva, SSD e internet lenta.';
$pagina_atual = 'duvidas';
require __DIR__ . '/src/cabecalho.php';

$duvidas = listar_duvidas();
?>

<section class="faq" id="duvidas">
  <h2 class="sec-title">Dúvidas frequentes</h2>
  <p class="sec-sub">Antes de abrir o equipamento, vale ler isto.</p>

  <?php if (empty($duvidas)): ?>
    <p class="sec-sub">Nenhuma dúvida cadastrada ainda.</p>
  <?php endif; ?>

  <?php foreach ($duvidas as $d): ?>
    <details>
      <summary><?= esc($d['pergunta']) ?><svg class="chev" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></summary>
      <div class="resp">
        <?php foreach (preg_split('/\n\s*\n/', trim($d['resposta'])) as $paragrafo): ?>
          <p><?= esc(trim($paragrafo)) ?></p>
        <?php endforeach; ?>
      </div>
    </details>
  <?php endforeach; ?>
</section>

<?php require __DIR__ . '/src/rodape.php'; ?>
