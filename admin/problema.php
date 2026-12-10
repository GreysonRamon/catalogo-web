<?php
/**
 * Novo problema / editar problema (admin/problema.php).
 *
 * Sem ?id= : cria um problema novo.
 * Com ?id=123 : edita o problema 123.
 *
 * Campos: título, categoria, sintoma, causas (uma por linha),
 * passos (um por linha), alerta, nível, ilustração, tags e publicado.
 */
require_once __DIR__ . '/../src/auth.php';
exigir_login();
require_once __DIR__ . '/../src/funcoes.php';

$id = (int) ($_GET['id'] ?? 0);
$categorias = listar_categorias();
$erro = '';

// Valores atuais (edição) ou vazios (novo problema).
$valores = [
    'categoria_id' => (int) ($categorias[0]['id'] ?? 0),
    'titulo'       => '',
    'sintoma'      => '',
    'causas'       => '',
    'passos'       => '',
    'alerta'       => '',
    'nivel'        => 'medio',
    'anim'         => 'fan',
    'tags'         => '',
    'publicado'    => 1,
];
$editando = false;

if ($id > 0) {
    $stmt = db()->prepare('SELECT * FROM problemas WHERE id = ?');
    $stmt->execute([$id]);
    $atual = $stmt->fetch();
    if ($atual === false) {
        header('Location: painel.php?msg=' . urlencode('Problema não encontrado.'));
        exit;
    }
    $editando = true;
    $valores = [
        'categoria_id' => (int) $atual['categoria_id'],
        'titulo'       => $atual['titulo'],
        'sintoma'      => $atual['sintoma'],
        'causas'       => implode("\n", lista_json($atual['causas'])),
        'passos'       => implode("\n", lista_json($atual['passos'])),
        'alerta'       => $atual['alerta'] ?? '',
        'nivel'        => $atual['nivel'],
        'anim'         => $atual['anim'],
        'tags'         => $atual['tags'],
        'publicado'    => (int) $atual['publicado'],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valido()) {
        $erro = 'Sessão expirada. Recarregue a página e tente de novo.';
    } else {
        // Lê os campos enviados.
        $valores['categoria_id'] = (int) ($_POST['categoria_id'] ?? 0);
        $valores['titulo']       = mb_substr(trim((string) ($_POST['titulo'] ?? '')), 0, 200);
        $valores['sintoma']      = mb_substr(trim((string) ($_POST['sintoma'] ?? '')), 0, 2000);
        $valores['alerta']       = mb_substr(trim((string) ($_POST['alerta'] ?? '')), 0, 1000);
        $valores['nivel']        = (string) ($_POST['nivel'] ?? 'medio');
        $valores['anim']         = (string) ($_POST['anim'] ?? 'fan');
        $valores['tags']         = mb_substr(trim((string) ($_POST['tags'] ?? '')), 0, 500);
        $valores['publicado']    = isset($_POST['publicado']) ? 1 : 0;

        // Causas e passos vêm como texto, uma por linha; viram JSON.
        $causasLista = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($_POST['causas'] ?? '')))));
        $passosLista = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($_POST['passos'] ?? '')))));
        $valores['causas'] = implode("\n", $causasLista);
        $valores['passos'] = implode("\n", $passosLista);

        // Validação mínima.
        if ($valores['titulo'] === '' || $valores['sintoma'] === '') {
            $erro = 'Título e sintoma são obrigatórios.';
        } elseif (empty($causasLista) || empty($passosLista)) {
            $erro = 'Informe ao menos uma causa provável e um passo da correção.';
        } elseif (!isset(NIVEIS[$valores['nivel']])) {
            $erro = 'Nível de dificuldade inválido.';
        } elseif (!isset(ANIM_LEGENDAS[$valores['anim']])) {
            $erro = 'Ilustração animada inválida.';
        } else {
            // Categoria precisa existir.
            $idsCat = array_column($categorias, 'id');
            if (!in_array($valores['categoria_id'], $idsCat, true)) {
                $erro = 'Categoria inválida.';
            } else {
                // Slug único: se já existir outro problema com o mesmo slug,
                // acrescenta -2, -3... (nunca deixa dois iguais).
                $slug = slugify($valores['titulo']);
                $base = $slug;
                $n = 2;
                while (true) {
                    $stmt = db()->prepare('SELECT id FROM problemas WHERE slug = ? AND id <> ?');
                    $stmt->execute([$slug, $id]);
                    if ($stmt->fetch() === false) {
                        break;
                    }
                    $slug = $base . '-' . $n++;
                }

                $causasJson = json_encode($causasLista, JSON_UNESCAPED_UNICODE);
                $passosJson = json_encode($passosLista, JSON_UNESCAPED_UNICODE);

                try {
                    if ($editando) {
                        $stmt = db()->prepare(
                            'UPDATE problemas SET categoria_id = ?, titulo = ?, slug = ?, sintoma = ?,
                             causas = ?, passos = ?, alerta = ?, nivel = ?, anim = ?, tags = ?, publicado = ?
                             WHERE id = ?'
                        );
                        $stmt->execute([
                            $valores['categoria_id'], $valores['titulo'], $slug, $valores['sintoma'],
                            $causasJson, $passosJson,
                            $valores['alerta'] !== '' ? $valores['alerta'] : null,
                            $valores['nivel'], $valores['anim'], $valores['tags'],
                            $valores['publicado'], $id,
                        ]);
                        $msg = 'Problema atualizado.';
                    } else {
                        $stmt = db()->prepare(
                            'INSERT INTO problemas (categoria_id, titulo, slug, sintoma, causas, passos, alerta, nivel, anim, tags, publicado)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                        );
                        $stmt->execute([
                            $valores['categoria_id'], $valores['titulo'], $slug, $valores['sintoma'],
                            $causasJson, $passosJson,
                            $valores['alerta'] !== '' ? $valores['alerta'] : null,
                            $valores['nivel'], $valores['anim'], $valores['tags'],
                            $valores['publicado'],
                        ]);
                        $msg = 'Problema criado.';
                    }
                    header('Location: painel.php?msg=' . urlencode($msg));
                    exit;
                } catch (PDOException $e) {
                    error_log('Erro ao salvar problema: ' . $e->getMessage());
                    $erro = 'Não foi possível salvar. Tente de novo.';
                }
            }
        }
    }
}

$titulo = $editando ? 'Editar problema' : 'Novo problema';
require __DIR__ . '/../src/admin-cabecalho.php';
?>

<h1><?= $editando ? 'Editar problema' : 'Novo problema' ?></h1>
<p class="sec-sub"><?= $editando ? 'Altere os campos e salve. As mudanças aparecem no catálogo na hora.' : 'Preencha a ficha. Marque “Publicado” para ela aparecer no catálogo; desmarcado, fica como rascunho.' ?></p>

<?php if ($erro !== ''): ?>
  <p class="msg-erro" role="alert"><?= esc($erro) ?></p>
<?php endif; ?>

<form method="post" action="problema.php<?= $editando ? '?id=' . $id : '' ?>" class="form-admin">
  <?= csrf_campo() ?>
  <div class="form-grid">
    <div class="form-full">
      <label for="titulo">Título do problema *</label>
      <input id="titulo" name="titulo" type="text" required maxlength="200" placeholder="Ex.: Computador não liga (nenhum sinal de vida)" value="<?= esc($valores['titulo']) ?>" />
    </div>
    <div>
      <label for="categoria_id">Categoria *</label>
      <select id="categoria_id" name="categoria_id">
        <?php foreach ($categorias as $c): ?>
          <option value="<?= (int) $c['id'] ?>"<?= (int) $valores['categoria_id'] === (int) $c['id'] ? ' selected' : '' ?>><?= esc($c['nome']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="nivel">Nível de dificuldade *</label>
      <select id="nivel" name="nivel">
        <?php foreach (NIVEIS as $chave => $n): ?>
          <option value="<?= esc($chave) ?>"<?= $valores['nivel'] === $chave ? ' selected' : '' ?>><?= esc($n['rotulo']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="anim">Ilustração animada</label>
      <select id="anim" name="anim">
        <?php foreach (ANIM_LEGENDAS as $chave => $legenda): ?>
          <option value="<?= esc($chave) ?>"<?= $valores['anim'] === $chave ? ' selected' : '' ?>><?= esc(ucfirst($chave)) ?> — <?= esc($legenda) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="tags">Tags (separadas por vírgula)</label>
      <input id="tags" name="tags" type="text" maxlength="500" placeholder="Ex.: tela azul, bsod, travando" value="<?= esc($valores['tags']) ?>" />
    </div>
    <div class="form-full">
      <label for="sintoma">Sintoma *</label>
      <textarea id="sintoma" name="sintoma" required rows="2" placeholder="O que o usuário vê quando o problema acontece?"><?= esc($valores['sintoma']) ?></textarea>
    </div>
    <div class="form-full">
      <label for="causas">Causas prováveis * (uma por linha)</label>
      <textarea id="causas" name="causas" required rows="4" placeholder="Cabo de força solto&#10;Fonte de alimentação queimada"><?= esc($valores['causas']) ?></textarea>
    </div>
    <div class="form-full">
      <label for="passos">Como corrigir — passo a passo * (um passo por linha)</label>
      <textarea id="passos" name="passos" required rows="6" placeholder="Desligue o PC da tomada&#10;Verifique o cabo de força&#10;Teste em outra tomada"><?= esc($valores['passos']) ?></textarea>
    </div>
    <div class="form-full">
      <label for="alerta">Alerta de segurança (opcional)</label>
      <textarea id="alerta" name="alerta" rows="2" placeholder="Ex.: Nunca force os pentes de memória..."><?= esc($valores['alerta']) ?></textarea>
    </div>
    <div class="form-full">
      <label class="check"><input type="checkbox" name="publicado" value="1"<?= $valores['publicado'] ? ' checked' : '' ?> /> Publicado (visível no catálogo)</label>
    </div>
  </div>
  <div class="sug-acoes">
    <button class="sug-btn wa" type="submit">Salvar</button>
    <a class="sug-btn mail" href="painel.php">Cancelar</a>
  </div>
</form>

<?php require __DIR__ . '/../src/admin-rodape.php'; ?>
