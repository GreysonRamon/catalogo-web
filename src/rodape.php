<?php
/**
 * Rodapé compartilhado das páginas públicas.
 * Fecha o .wrap aberto no cabeçalho e carrega o JavaScript.
 * O rodapé é em largura total (azul-marinho), com a marca NeutralNet,
 * navegação, contatos do técnico e a linha de base com o admin.
 */
?>
  </div>
  <footer class="site-footer">
    <div class="wrap footer-grid">
      <div class="f-col">
        <p class="f-brand">
          <span class="brand-logo"><img src="assets/img/logo-neutralnet-n.png" alt="Logotipo NeutralNet" /></span>
          <span><strong>NeutralNet</strong><small>Catálogo de Defeitos e Correções</small></span>
        </p>
        <p class="f-desc">Guia técnico de PCs, notebooks, redes de internet e periféricos — com sintoma, causas prováveis e correção passo a passo.</p>
      </div>
      <nav class="f-col" aria-label="Navegação do rodapé">
        <p class="f-titulo">Navegação</p>
        <a href="index.php">Catálogo</a>
        <a href="duvidas.php">Dúvidas frequentes</a>
        <a href="sugerir.php">Sugerir um problema</a>
        <a href="contato.php">Contato</a>
      </nav>
      <div class="f-col">
        <p class="f-titulo">Contato</p>
        <a href="https://wa.me/<?= WHATSAPP_NUMERO ?>" target="_blank" rel="noopener">WhatsApp <?= esc(WHATSAPP_EXIBICAO) ?></a>
        <a href="mailto:<?= esc(EMAIL_CONTATO) ?>"><?= esc(EMAIL_CONTATO) ?></a>
        <a href="<?= esc(LINKEDIN_URL) ?>" target="_blank" rel="noopener">LinkedIn</a>
        <a href="<?= esc(GITHUB_URL) ?>" target="_blank" rel="noopener">GitHub</a>
      </div>
    </div>
    <div class="wrap f-base">
      <span>NeutralNet — <?= esc(TECNICO_NOME) ?> · Técnico em Informática · Recife e Jaboatão dos Guararapes/PE</span>
      <a href="admin/">Área do administrador</a>
    </div>
  </footer>
  <script src="assets/js/script.js"></script>
</body>
</html>
