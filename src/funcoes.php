<?php
/**
 * Funções de apoio do catálogo.
 *
 * - esc(): escapa texto para HTML (proteção contra XSS).
 * - Níveis de dificuldade, ilustrações animadas em SVG e legendas.
 * - Consultas ao banco: categorias, problemas (com busca e filtros),
 *   dúvidas frequentes e sugestões.
 */

require_once __DIR__ . '/conexao.php';

/**
 * Compatibilidade: o XAMPP já traz a extensão mbstring ligada, mas se
 * a hospedagem não tiver mbstring, estas versões simples (ASCII)
 * evitam erro fatal. Elas só são definidas quando a função não existe.
 */
if (!function_exists('mb_strtolower')) {
    function mb_strtolower(string $s, ?string $encoding = null): string { return strtolower($s); }
}
if (!function_exists('mb_strtoupper')) {
    function mb_strtoupper(string $s, ?string $encoding = null): string { return strtoupper($s); }
}
if (!function_exists('mb_substr')) {
    function mb_substr(string $s, int $start, ?int $length = null, ?string $encoding = null): string {
        return $length === null ? substr($s, $start) : substr($s, $start, $length);
    }
}
if (!function_exists('mb_strimwidth')) {
    function mb_strimwidth(string $s, int $start, int $width, string $trimmarker = '', ?string $encoding = null): string {
        $corte = substr($s, $start, $width);
        return (strlen($s) > $start + $width) ? $corte . $trimmarker : $corte;
    }
}

/** Níveis de dificuldade: chave => [rótulo, classe CSS]. */
const NIVEIS = [
    'facil'   => ['rotulo' => 'Fácil · faça você mesmo', 'classe' => 'facil'],
    'medio'   => ['rotulo' => 'Intermediário',           'classe' => 'medio'],
    'dificil' => ['rotulo' => 'Procurar um técnico',     'classe' => 'dificil'],
];

/** Tipos de ilustração animada e a legenda que explica o que ela mostra. */
const ANIM_LEGENDAS = [
    'fan'     => 'A ventoinha gira sem parar ou faz barulho',
    'wifi'    => 'As ondas do Wi-Fi falham ou não chegam',
    'battery' => 'A bateria não segura ou não recebe carga',
    'screen'  => 'A tela pisca, some ou mostra defeito',
    'power'   => 'A energia não chega ou a fonte falha',
    'disk'    => 'O disco trabalha no limite ou não responde',
    'printer' => 'O papel não anda ou a impressão trava',
    'sound'   => 'O som sai com ruído ou não sai',
    'heat'    => 'O calor sobe além do normal',
    'cable'   => 'O cabo ou a conexão está falhando',
];

/**
 * Escapa um texto para exibir em HTML (evita XSS).
 * Use SEMPRE que imprimir qualquer dado vindo do banco ou do usuário.
 */
function esc(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Gera um slug (texto curto para URL) a partir de um título.
 * Ex.: "Computador não liga!" => "computador-nao-liga"
 */
function slugify(string $texto): string
{
    // Transliterator tira os acentos (ç => c, ã => a...).
    $semAcento = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
    $slug = mb_strtolower($semAcento ?: $texto, 'UTF-8');
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-') ?: 'problema';
}

/**
 * Devolve a letra do índice (A–Z) de um título, sem acento.
 * Títulos que começam com número ou símbolo caem em "#".
 */
function letra_de(string $titulo): string
{
    $semAcento = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', trim($titulo));
    $letra = mb_strtoupper(mb_substr($semAcento ?: $titulo, 0, 1, 'UTF-8'), 'UTF-8');
    return preg_match('/[A-Z]/', $letra) ? $letra : '#';
}

/**
 * Escolhe a ilustração animada de um problema.
 * Se o problema já tem um tipo salvo, usa ele; senão, deduz pelo
 * título e pelas tags (mesma lógica da versão estática do catálogo).
 */
function anim_de(array $problema): string
{
    if (!empty($problema['anim'])) {
        return $problema['anim'];
    }
    $texto = mb_strtolower($problema['titulo'] . ' ' . ($problema['tags'] ?? ''), 'UTF-8');
    $texto = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto) ?: $texto;

    $contem = function (array $palavras) use ($texto): bool {
        foreach ($palavras as $p) {
            if (str_contains($texto, $p)) {
                return true;
            }
        }
        return false;
    };

    if (($problema['categoria_slug'] ?? '') === 'redes') {
        return str_contains($texto, 'cabo') ? 'cable' : 'wifi';
    }
    if ($contem(['bateria', 'carregador', 'carga']))   return 'battery';
    if ($contem(['superaquecimento', 'temperatura', 'quente'])) return 'heat';
    if ($contem(['cooler', 'ventoinha']))              return 'fan';
    if ($contem(['impressora', 'papel', 'impress']))   return 'printer';
    if ($contem(['som', 'audio', 'fone']))             return 'sound';
    if ($contem(['hd', 'ssd', 'disco', 'pendrive']))   return 'disk';
    if ($contem(['tela', 'monitor', 'video', 'teclado', 'touchpad'])) return 'screen';
    if ($contem(['nao liga', 'fonte', 'power']))       return 'power';
    if (str_contains($texto, 'usb'))                   return 'cable';

    return match ($problema['categoria_slug'] ?? '') {
        'notebooks' => 'screen',
        'pcs'       => 'fan',
        default     => 'cable',
    };
}

/**
 * Devolve o SVG animado de um tipo de ilustração.
 * As cores usam as variáveis do tema (claro/escuro), então o desenho
 * se adapta ao modo escolhido. As animações são feitas em CSS
 * (classes a-spin, a-wave etc.) e respeitam prefers-reduced-motion.
 */
function anim_svg(string $tipo): string
{
    $cor  = 'stroke="var(--accent)" fill="none" stroke-width="2.4" stroke-linecap="round"';
    $corF = 'fill="var(--accent)"';

    return match ($tipo) {
        'wifi' => '<svg viewBox="0 0 76 56" aria-hidden="true"><circle cx="38" cy="44" r="3.5" ' . $corF . '/><path class="a-wave w1" d="M26 34a17 17 0 0 1 24 0" ' . $cor . '/><path class="a-wave w2" d="M19 26a27 27 0 0 1 38 0" ' . $cor . '/><path class="a-wave w3" d="M12 18a37 37 0 0 1 52 0" ' . $cor . '/></svg>',
        'battery' => '<svg viewBox="0 0 76 56" aria-hidden="true"><rect x="10" y="18" width="52" height="22" rx="4" ' . $cor . '/><rect x="64" y="25" width="5" height="8" rx="2" ' . $corF . '/><rect class="a-charge" x="14" y="22" height="14" rx="2" ' . $corF . '/></svg>',
        'screen' => '<svg viewBox="0 0 76 56" aria-hidden="true"><g class="a-flicker"><rect x="12" y="8" width="52" height="34" rx="4" ' . $cor . '/><path d="M20 32l10-10 7 8 6-5 13 11" ' . $cor . '/></g><path d="M30 50h16M38 42v8" ' . $cor . '/></svg>',
        'power' => '<svg viewBox="0 0 76 56" aria-hidden="true"><path class="a-blink" d="M42 4L20 32h12l-4 20 24-30H39z" fill="var(--amber)" stroke="var(--amber)" stroke-width="2" stroke-linejoin="round"/></svg>',
        'disk' => '<svg viewBox="0 0 76 56" aria-hidden="true"><circle cx="38" cy="28" r="20" ' . $cor . '/><g class="a-spin-lento"><circle cx="38" cy="28" r="13" class="a-dash" ' . $cor . '/></g><circle cx="38" cy="28" r="3.5" ' . $corF . '/></svg>',
        'printer' => '<svg viewBox="0 0 76 56" aria-hidden="true"><rect x="14" y="20" width="48" height="16" rx="4" ' . $cor . '/><rect x="24" y="34" width="28" height="16" rx="2" fill="var(--surface)" ' . $cor . '/><circle cx="55" cy="28" r="2.4" ' . $corF . '/><g class="a-paper"><rect x="24" y="34" width="28" height="16" rx="2" fill="var(--surface)" ' . $cor . '/><path d="M28 40h20M28 45h14" ' . $cor . '/></g></svg>',
        'sound' => '<svg viewBox="0 0 76 56" aria-hidden="true"><rect class="a-bar" x="16" y="18" width="7" height="24" rx="2" ' . $corF . '/><rect class="a-bar b2" x="28" y="12" width="7" height="30" rx="2" ' . $corF . '/><rect class="a-bar b3" x="40" y="20" width="7" height="22" rx="2" ' . $corF . '/><rect class="a-bar b4" x="52" y="15" width="7" height="27" rx="2" ' . $corF . '/></svg>',
        'heat' => '<svg viewBox="0 0 76 56" aria-hidden="true"><path class="a-steam" d="M26 40c-3-5 3-7 0-12" ' . $cor . '/><path class="a-steam s2" d="M38 42c-3-6 3-8 0-14" ' . $cor . '/><path class="a-steam s3" d="M50 40c-3-5 3-7 0-12" ' . $cor . '/><path d="M14 50h48" ' . $cor . '/></svg>',
        'cable' => '<svg viewBox="0 0 76 56" aria-hidden="true"><path class="a-dash" d="M8 28h24" ' . $cor . '/><rect x="32" y="20" width="16" height="16" rx="3" ' . $cor . '/><path d="M48 28h8a8 8 0 0 1 8 8v6" ' . $cor . '/><path class="a-blink" d="M56 14l8 8M64 14l-8 8" stroke="var(--hard)" fill="none" stroke-width="2.4" stroke-linecap="round"/></svg>',
        default => '<svg viewBox="0 0 76 56" aria-hidden="true"><circle cx="38" cy="28" r="22" ' . $cor . '/><g class="a-spin"><path d="M38 28c-1-9 3-14 9-15 1 7-3 13-9 15zm0 0c9-1 14 3 15 9-7 1-13-3-15-9zm0 0c1 9-3 14-9 15-1-7 3-13 9-15zm0 0c-9 1-14-3-15-9 7-1 13 3 15 9z" ' . $corF . ' opacity=".75"/></g><circle cx="38" cy="28" r="4" fill="var(--surface)" ' . $cor . '/></svg>',
    };
}

/**
 * Decodifica um campo JSON do banco (causas/passos) para lista.
 * Se o conteúdo não for JSON válido, devolve uma lista com o texto.
 */
function lista_json(?string $json): array
{
    if ($json === null || trim($json) === '') {
        return [];
    }
    $lista = json_decode($json, true);
    if (is_array($lista)) {
        return array_values(array_filter(array_map('trim', $lista)));
    }
    return [trim($json)];
}

/* ================= Consultas ao banco ================= */

/** Todas as categorias, na ordem do catálogo. */
function listar_categorias(): array
{
    $stmt = db()->query('SELECT * FROM categorias ORDER BY ordem, nome');
    return $stmt->fetchAll();
}

/** Uma categoria pelo slug (ou null se não existir). */
function categoria_por_slug(string $slug): ?array
{
    $stmt = db()->prepare('SELECT * FROM categorias WHERE slug = ?');
    $stmt->execute([$slug]);
    $cat = $stmt->fetch();
    return $cat ?: null;
}

/** Total de problemas publicados no catálogo. */
function total_problemas(): int
{
    return (int) db()->query('SELECT COUNT(*) FROM problemas WHERE publicado = 1')->fetchColumn();
}

/**
 * Lista os problemas publicados, com busca e filtro por categoria.
 *
 * @param string $busca        Texto buscado (vários termos, todos precisam aparecer).
 * @param string $categoriaSlug Slug da categoria ou 'todos'.
 * @return array Lista de problemas, já ordenada por categoria e título (A–Z).
 */
function listar_problemas(string $busca = '', string $categoriaSlug = 'todos'): array
{
    $sql = 'SELECT p.*, c.nome AS categoria_nome, c.slug AS categoria_slug
            FROM problemas p
            JOIN categorias c ON c.id = p.categoria_id
            WHERE p.publicado = 1';
    $params = [];

    if ($categoriaSlug !== 'todos' && $categoriaSlug !== '') {
        $sql .= ' AND c.slug = ?';
        $params[] = $categoriaSlug;
    }

    // A busca divide o texto em termos; cada termo precisa aparecer em
    // título, sintoma, causas, passos ou tags. O collation
    // utf8mb4_unicode_ci ignora acentos e maiúsculas/minúsculas.
    $busca = trim($busca);
    if ($busca !== '') {
        $termos = preg_split('/\s+/', $busca, -1, PREG_SPLIT_NO_EMPTY);
        foreach ($termos as $termo) {
            $sql .= ' AND (p.titulo LIKE ? OR p.sintoma LIKE ? OR p.causas LIKE ? OR p.passos LIKE ? OR p.tags LIKE ?)';
            $like = '%' . $termo . '%';
            array_push($params, $like, $like, $like, $like, $like);
        }
    }

    $sql .= ' ORDER BY c.ordem, p.titulo';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** Um problema publicado pelo id (ou null se não existir / não publicado). */
function problema_por_id(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT p.*, c.nome AS categoria_nome, c.slug AS categoria_slug
         FROM problemas p JOIN categorias c ON c.id = p.categoria_id
         WHERE p.id = ? AND p.publicado = 1'
    );
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    return $p ?: null;
}

/** Outros problemas publicados da mesma categoria (para o "veja também"). */
function outros_da_categoria(int $categoriaId, int $excetoId, int $limite = 4): array
{
    $stmt = db()->prepare(
        'SELECT id, titulo, slug FROM problemas
         WHERE categoria_id = ? AND id <> ? AND publicado = 1
         ORDER BY titulo LIMIT ' . (int) $limite
    );
    $stmt->execute([$categoriaId, $excetoId]);
    return $stmt->fetchAll();
}

/** Todas as dúvidas frequentes, na ordem. */
function listar_duvidas(): array
{
    $stmt = db()->query('SELECT * FROM duvidas ORDER BY ordem, id');
    return $stmt->fetchAll();
}
