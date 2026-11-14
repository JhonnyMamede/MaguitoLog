<?php
// ---------------------------------------------------------
// funcoes.php - funções reutilizadas pelas páginas
// ---------------------------------------------------------

// Status do jogo: valor salvo no banco => texto mostrado na tela
$STATUS = [
    'quero_jogar' => 'Quero jogar',
    'jogando'     => 'Jogando',
    'zerado'      => 'Zerado',
    'platinado'   => 'Platinado', // <--- Novo status adicionado
    'abandonado'  => 'Abandonado',
];

// Classe CSS de cada status
$STATUS_CLASSE = [
    'quero_jogar' => 'st-quero',
    'jogando'     => 'st-jogando',
    'zerado'      => 'st-zerado',
    'platinado'   => 'st-platinado', // <--- Nova classe CSS adicionada
    'abandonado'  => 'st-abandonado', // (ou mantem 'st-abandonado')
];

// Funções de reserva: se a hospedagem não tiver a extensão mbstring,
// estas versões simples evitam erro fatal (funcionam com acentos).
if (!function_exists('mb_strlen')) {
    function mb_strlen($s) { return preg_match_all('/./us', (string)$s); }
}
if (!function_exists('mb_substr')) {
    function mb_substr($s, $inicio, $tamanho = null) {
        $letras = preg_split('//u', (string)$s, -1, PREG_SPLIT_NO_EMPTY);
        return implode('', array_slice($letras, $inicio, $tamanho));
    }
}
if (!function_exists('mb_strtolower')) {
    function mb_strtolower($s) { return strtolower((string)$s); }
}
if (!function_exists('mb_strtoupper')) {
    function mb_strtoupper($s) { return strtoupper((string)$s); }
}

// e() = escapa o texto antes de imprimir no HTML (evita XSS)
function e($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

// esc() = escapa o texto antes de colocar dentro de um comando SQL
function esc($con, $valor) {
    return mysqli_real_escape_string($con, (string)$valor);
}

// Devolve o texto pronto para o SQL: 'texto' ou NULL quando vazio
function sql_texto($con, $valor) {
    if ($valor === null || $valor === '') {
        return "NULL";
    }
    return "'" . esc($con, $valor) . "'";
}

// Devolve um inteiro pronto para o SQL ou NULL quando vazio
function sql_inteiro($valor) {
    if ($valor === null || $valor === '') {
        return "NULL";
    }
    return (string)(int)$valor;
}

// Devolve a nota (decimal) pronta para o SQL ou NULL quando vazia
function sql_nota($valor) {
    if ($valor === null || $valor === '') {
        return "NULL";
    }
    return number_format((float)$valor, 1, '.', '');
}

// Vai para outra página e encerra o script
function redirecionar($url) {
    header("Location: " . $url);
    exit;
}

// Mensagem que aparece uma única vez na próxima página
function flash($tipo, $mensagem) {
    $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $mensagem];
}

function mostrar_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($f['tipo']) . ' alert-dismissible fade show" role="alert">';
        echo e($f['msg']);
        echo '<button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>';
        echo '</div>';
    }
}

// Transforma o resultado de um SELECT em um array de linhas
function todas_linhas($resultado) {
    $linhas = [];
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $linhas[] = $linha;
    }
    return $linhas;
}

// Lista de plataformas (usada nos selects)
function buscar_plataformas($con, $usuario_id = null) {
    $usuario_id = (int)($usuario_id ?? $_SESSION['usuario_id'] ?? 0);
    $stmt = mysqli_prepare($con, "SELECT id, nome FROM plataforma WHERE usuario_id = ? ORDER BY nome");
    mysqli_stmt_bind_param($stmt, "i", $usuario_id);
    mysqli_stmt_execute($stmt);
    return todas_linhas(mysqli_stmt_get_result($stmt));
}

// Lê os campos do formulário de jogo e remove espaços extras
function dados_jogo($post) {
    return [
        'titulo'        => trim($post['titulo'] ?? ''),
        'genero'        => trim($post['genero'] ?? ''),
        'ano'           => trim($post['ano'] ?? ''),
        'capa_url'      => trim($post['capa_url'] ?? ''),
        'status'        => $post['status'] ?? '',
        'nota'          => trim($post['nota'] ?? ''),
        'horas_jogadas' => trim($post['horas_jogadas'] ?? '0'),
        'comentario'    => trim($post['comentario'] ?? ''),
        'plataforma_id' => (int)($post['plataforma_id'] ?? 0),
    ];
}

// Validação feita no servidor (a do JavaScript é só um conforto extra)
function validar_jogo($d, $status) {
    $erros = [];
    if ($d['titulo'] === '' || mb_strlen($d['titulo']) > 120) {
        $erros[] = 'Informe o título do jogo (até 120 caracteres).';
    }
    if ($d['plataforma_id'] <= 0) {
        $erros[] = 'Escolha uma plataforma.';
    }
    if (!isset($status[$d['status']])) {
        $erros[] = 'Escolha um status válido.';
    }
    $anoMax = (int)date('Y') + 2;
    if ($d['ano'] !== '' && (!ctype_digit($d['ano']) || (int)$d['ano'] < 1970 || (int)$d['ano'] > $anoMax)) {
        $erros[] = 'O ano deve estar entre 1970 e ' . $anoMax . '.';
    }
    if ($d['nota'] !== '' && (!is_numeric($d['nota']) || $d['nota'] < 0 || $d['nota'] > 10)) {
        $erros[] = 'A nota deve estar entre 0 e 10.';
    }
    if (!ctype_digit($d['horas_jogadas'])) {
        $erros[] = 'As horas jogadas devem ser um número inteiro (0 ou mais).';
    }
    if ($d['capa_url'] !== '' && !filter_var($d['capa_url'], FILTER_VALIDATE_URL)) {
        $erros[] = 'O link da capa não é uma URL válida.';
    }
    return $erros;
}
