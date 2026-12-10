<?php
/**
 * Contato — cartão com os canais do técnico.
 * Os dados vêm de config/config.php (nunca escritos à mão aqui).
 */
$titulo = 'Contato';
$descricao = 'Não resolveu? Fale com o técnico Greyson Ramon de Abreu Silva — WhatsApp, e-mail, LinkedIn e GitHub.';
$pagina_atual = 'contato';
require __DIR__ . '/src/cabecalho.php';
?>

<section class="contato" id="contato">
  <div class="contato-card">
    <div>
      <p class="quem">Não resolveu? Fale com o técnico</p>
      <h2><?= esc(TECNICO_NOME) ?></h2>
      <p><?= esc(TECNICO_CARGO) ?>. Se o seu problema não está no catálogo ou a correção pede ajuda profissional, entre em contato por um dos canais ao lado.</p>
      <p style="margin-top:12px;">Atendimento em Recife e Jaboatão dos Guararapes/PE.</p>
    </div>
    <div class="contato-links">
      <a href="https://wa.me/<?= esc(WHATSAPP_NUMERO) ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.7l.6-.7c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9a11.6 11.6 0 0 0 4.5 4.2c1.7.8 2.4.9 3.2.7.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.4-.3z"/></svg>
        <span>WhatsApp <span class="sub"><?= esc(WHATSAPP_EXIBICAO) ?></span></span>
      </a>
      <a href="mailto:<?= esc(EMAIL_CONTATO) ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5zm2 .3V19h16V5.3l-8 5.3-8-5.3z"/></svg>
        <span>E-mail <span class="sub"><?= esc(EMAIL_CONTATO) ?></span></span>
      </a>
      <a href="<?= esc(LINKEDIN_URL) ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3zM9 9h3.8v1.7h.1c.5-1 1.8-2 3.7-2 4 0 4.7 2.6 4.7 6V21h-4v-5.5c0-1.3 0-3-1.9-3s-2.2 1.4-2.2 2.9V21H9z"/></svg>
        <span>LinkedIn <span class="sub">linkedin.com/in/greyson-abreu</span></span>
      </a>
      <a href="<?= esc(GITHUB_URL) ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-3.2 19.5c.5.1.7-.2.7-.5v-1.7c-2.8.6-3.4-1.4-3.4-1.4-.5-1.2-1.1-1.5-1.1-1.5-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.6 2.4 1.1 3 .9.1-.7.4-1.1.6-1.4-2.2-.2-4.6-1.1-4.6-4.9 0-1.1.4-2 1-2.7-.1-.2-.4-1.3.1-2.6 0 0 .8-.3 2.7 1a9.4 9.4 0 0 1 5 0c1.9-1.3 2.7-1 2.7-1 .5 1.3.2 2.4.1 2.6.6.7 1 1.6 1 2.7 0 3.8-2.4 4.7-4.6 4.9.4.3.7.9.7 1.9v2.8c0 .3.2.6.7.5A10 10 0 0 0 12 2z"/></svg>
        <span>GitHub <span class="sub">github.com/GreysonRamon</span></span>
      </a>
      <a href="<?= esc(PORTFOLIO_URL) ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 2 7v10l10 5 10-5V7L12 2zm0 2.3 7.4 3.7L12 11.7 4.6 8 12 4.3zM4 9.5l7 3.5v7.2l-7-3.5V9.5zm9 10.7v-7.2l7-3.5v7.2l-7 3.5z"/></svg>
        <span>Portfólio <span class="sub">greysonramon.github.io/portfolio</span></span>
      </a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/src/rodape.php'; ?>
