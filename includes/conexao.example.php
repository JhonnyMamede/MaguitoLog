<?php
// Preencha com os dados do seu ambiente local ou da hospedagem (InfinityFree)
$host   = "localhost";        // InfinityFree: ex. sql210.infinityfree.com
$user   = "root";             // InfinityFree: ex. if0_39176412
$pass   = "";                 // InfinityFree: senha do painel (vPanel)
$dbname = "backlog_jogos";    // InfinityFree: ex. if0_39176412_maguitolog

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $con = mysqli_connect($host, $user, $pass, $dbname);
    mysqli_set_charset($con, "utf8mb4");
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo "<p>Erro ao conectar no banco de dados. Confira as configuracoes em <code>includes/conexao.php</code>.</p>";
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
