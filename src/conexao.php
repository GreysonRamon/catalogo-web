<?php
/**
 * Conexão com o banco de dados (PDO).
 *
 * Usa as constantes de config/config.php. Se a conexão falhar, mostra
 * uma mensagem genérica ao visitante e grava o detalhe no log do
 * servidor — nunca expõe o erro do banco na tela.
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Devolve a conexão PDO (uma só por requisição).
 *
 * @return PDO
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $opcoes = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erros viram exceções
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // linhas como array
            PDO::ATTR_EMULATE_PREPARES   => false,                 // prepared statements de verdade
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opcoes);
        } catch (PDOException $e) {
            error_log('Falha na conexão com o banco: ' . $e->getMessage());
            // Mensagem genérica: o visitante não precisa (nem deve) ver o erro real.
            http_response_code(500);
            exit('Não foi possível abrir o catálogo agora. Tente novamente em instantes.');
        }
    }

    return $pdo;
}
