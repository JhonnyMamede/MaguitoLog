<?php
// ---------------------------------------------------------
// conexao.php - conexão com o MySQL usando mysqli_connect
// (mesmo método visto na Aula 6).
//
// LOCAL (WAMP/XAMPP): host "localhost", user "root", senha vazia.
//   No WAMP da aula o host era "localhost:3308"; use a porta do seu MySQL.
// HOSPEDAGEM: troque os 4 valores pelos dados do painel (Aula 8).
// ---------------------------------------------------------
$host   = "sql104.infinityfree.com";        // InfinityFree: ex. sql210.infinityfree.com
$user   = "if0_43502426";             // InfinityFree: ex. if0_39176412
$pass   = "ysxagitS9itHwG";                 // InfinityFree: senha da conta de hospedagem (vPanel)
$dbname = "if0_43502426_maguitolog";    // InfinityFree: ex. if0_39176412_backlog

ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    $con = mysqli_connect($host, $user, $pass, $dbname);
    mysqli_set_charset($con, "utf8mb4");
} catch (mysqli_sql_exception $ex) {
    echo "<p>ERRO ao conectar no banco de dados: " . htmlspecialchars($ex->getMessage()) . "</p>";
    echo "<p>Confira os dados do arquivo includes/conexao.php.</p>";
    exit;
}

// Sessão: usada só para guardar as mensagens de sucesso/erro entre páginas
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
