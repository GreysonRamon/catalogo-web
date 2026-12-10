<?php
/**
 * Sugerir um problema — formulário que SALVA a sugestão no banco
 * (tabela `sugestoes`, status inicial "pendente").
 *
 * O visitante também pode enviar a mesma sugestão pelo WhatsApp ou
 * por e-mail, pelos botões abaixo do formulário.
 */
$titulo = 'Sugerir um problema';
$descricao = 'Encontrou um defeito que ainda não está no catálogo? Sugira um problema — o catálogo cresce com os pedidos.';
$pagina_atual = 'sugerir';
require __DIR__ . '/src/cabecalho.php';

$categorias = listar_categorias();
$mensagem = '';
$erro = '';

// Dados digitados (para devolver ao formulário se der erro).
$valores = [
    'nome'      => '',
    'categoria' => 'PCs',
    'titulo'    => '',
    'descricao' => '',
    'contato'   => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pega os campos enviados; mb_substr limita o tamanho (proteção simples).
    $valores['nome']      = mb_substr(trim((string) ($_POST['nome'] ?? '')), 0, 100);
    $valores['categoria'] = mb_substr(trim((string) ($_POST['categoria'] ?? '')), 0, 60);
    $valores['titulo']    = mb_substr(trim((string) ($_POST['titulo'] ?? '')), 0, 200);
    $valores['descricao'] = mb_substr(trim((string) ($_POST['descricao'] ?? '')), 0, 2000);
    $valores['contato']   = mb_substr(trim((string) ($_POST['contato'] ?? '')), 0, 150);

    // Validação mínima: o problema e a descrição são obrigatórios.
    if ($valores['titulo'] === '' || $valores['descricao'] === '') {
        $erro = 'Conte qual é o problema e descreva o que acontece — esses dois campos são obrigatórios.';
    } else {
        // Categoria precisa ser uma das cadastradas (nada de valor inventado).
        $nomes = array_column($categorias, 'nome');
        if (!in_array($valores['categoria'], $nomes, true)) {
            $valores['categoria'] = 'Outros';
        }
        try {
            $stmt = db()->prepare(
                'INSERT INTO sugestoes (nome, categoria, titulo, descricao, contato)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $valores['nome'] !== '' ? $valores['nome'] : null,
                $valores['categoria'],
                $valores['titulo'],
                $valores['descricao'],
                $valores['contato'] !== '' ? $valores['contato'] : null,
            ]);
            $mensagem = 'Obrigado! Sua sugestão foi registrada e entra na fila de revisão do catálogo.';
            $valores = ['nome' => '', 'categoria' => 'PCs', 'titulo' => '', 'descricao' => '', 'contato' => ''];
        } catch (PDOException $e) {
            error_log('Erro ao salvar sugestão: ' . $e->getMessage());
            $erro = 'Não foi possível registrar sua sugestão agora. Tente de novo, ou envie pelo WhatsApp.';
        }
    }
}
?>

<section class="sugerir">
  <div class="sugerir-card">
    <h2>Sugerir um problema</h2>
    <p class="sec-sub">Encontrou um defeito que ainda não está aqui — ou quer pedir uma ficha nova — preencha abaixo e envie. As sugestões recebidas entram nas próximas atualizações do catálogo.</p>

    <?php if ($mensagem !== ''): ?>
      <p class="msg-ok" role="status"><?= esc($mensagem) ?></p>
    <?php endif; ?>
    <?php if ($erro !== ''): ?>
      <p class="msg-erro" role="alert"><?= esc($erro) ?></p>
    <?php endif; ?>

    <form method="post" action="sugerir.php">
      <div class="sug-grid">
        <div>
          <label for="sug-nome">Seu nome (opcional)</label>
          <input id="sug-nome" name="nome" type="text" placeholder="Como posso te chamar?" autocomplete="name" value="<?= esc($valores['nome']) ?>" />
        </div>
        <div>
          <label for="sug-cat">Categoria</label>
          <select id="sug-cat" name="categoria">
            <?php foreach ($categorias as $c): ?>
              <option value="<?= esc($c['nome']) ?>"<?= $valores['categoria'] === $c['nome'] ? ' selected' : '' ?>><?= esc($c['nome']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="sug-full">
          <label for="sug-titulo">Qual é o problema?</label>
          <input id="sug-titulo" name="titulo" type="text" required placeholder="Ex.: notebook apita e não inicia, Wi-Fi cai à noite…" value="<?= esc($valores['titulo']) ?>" />
        </div>
        <div class="sug-full">
          <label for="sug-desc">Descreva o que acontece</label>
          <textarea id="sug-desc" name="descricao" required placeholder="O que aparece na tela? Quando começou? Acontece sempre ou só às vezes? Quanto mais detalhe, melhor a ficha."><?= esc($valores['descricao']) ?></textarea>
        </div>
        <div class="sug-full">
          <label for="sug-contato">Seu contato para retorno (opcional)</label>
          <input id="sug-contato" name="contato" type="text" placeholder="WhatsApp ou e-mail, se quiser resposta" autocomplete="email" value="<?= esc($valores['contato']) ?>" />
        </div>
      </div>
      <div class="sug-acoes">
        <button class="sug-btn wa" type="submit">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.7l.6-.7c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9a11.6 11.6 0 0 0 4.5 4.2c1.7.8 2.4.9 3.2.7.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.4-.3z"/></svg>
          Enviar sugestão
        </button>
      </div>
    </form>

    <p class="sug-nota">Prefere mandar direto? Use um dos botões — a mensagem já vai com o assunto do catálogo.</p>
    <div class="sug-acoes">
      <a class="sug-btn wa" id="sug-whats" href="https://wa.me/<?= esc(WHATSAPP_NUMERO) ?>?text=<?= urlencode('Olá, Greyson! Quero sugerir um problema para o catálogo de defeitos.') ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4 0-.5.2-.7l.6-.7c.1-.2.1-.4 0-.5l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.9.9-1.1 2.2-.2 3.9a11.6 11.6 0 0 0 4.5 4.2c1.7.8 2.4.9 3.2.7.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.4-.3z"/></svg>
        Enviar pelo WhatsApp
      </a>
      <a class="sug-btn mail" id="sug-mail" href="mailto:<?= esc(EMAIL_CONTATO) ?>?subject=<?= urlencode('Sugestão para o catálogo de defeitos') ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5zm2 .3V19h16V5.3l-8 5.3-8-5.3z"/></svg>
        Enviar por e-mail
      </a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/src/rodape.php'; ?>
