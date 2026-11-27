<?php

$host   = "localhost";        // InfinityFree: ex. sql210.infinityfree.com
$user   = "root";             // InfinityFree: ex. if0_39176412
$pass   = "";                 // InfinityFree: senha do painel (vPanel)
$dbname = "backlog_jogos";    // InfinityFree: ex. if0_39176412_maguitolog

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); //configuração pra lançar exceções formais (caso ocorra falhas)

try {
    $con = mysqli_connect($host, $user, $pass, $dbname); //abre o canal de comunicação com o MySQL
    mysqli_set_charset($con, "utf8mb4");  //padrão brasileiro
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo "<p>Erro ao conectar no banco de dados. Confira as configuracoes em <code>includes/conexao.php</code>.</p>";
    exit;
}

if (session_status() === PHP_SESSION_NONE) { //garante que a sessão seja iniciada apenas se ela já não está ativa
    session_start(); //inicia a sessão no servidor e envia um cookie (HTTP stateless)
}
