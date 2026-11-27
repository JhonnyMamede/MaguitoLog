<?php
$STATUS = [
    'quero_jogar' => 'Quero jogar',
    'jogando'     => 'Jogando',
    'zerado'      => 'Zerado',
    'platinado'   => 'Platinado',
    'abandonado'  => 'Abandonado',
];
// Status e Status_classe mapeiam os valores do banco para o texto exibido pro usuário
// e para a classe CSS correspondente
$STATUS_CLASSE = [
    'quero_jogar' => 'st-quero',
    'jogando'     => 'st-jogando',
    'zerado'      => 'st-zerado',
    'platinado'   => 'st-platinado',
    'abandonado'  => 'st-abandonado',
];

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

function e($valor) { //evita alguém utilizar campos de preenchimento para rodar scripts (conversão em texto sem executar de fato)
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

function redirecionar($url) {
    header("Location: " . $url);
    exit;
}

function exigir_login() { //verifica se se sessão do usuário existe, caso não, manda ele pro login
    if (empty($_SESSION['usuario_logado']) || empty($_SESSION['usuario_id'])) {
        redirecionar('login.php');
    }
    return (int)$_SESSION['usuario_id'];
}

//BLOCO

/** 
 * Gera um token secreto e único na sessão do servidor 
 * e o insere nos formulários oficiais. Como sites externos não conseguem ler 
 * esse token, o servidor valida a origem e bloqueia qualquer envio que não 
 * tenha partido de dentro da própria aplicação.
*/

function csrf_token() { //gera um token aleatório e guardam em SESSION
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function campo_csrf() { // injeta o token em todos os formulários
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function validar_csrf() { //quando o formulário é enviado é feito a verificação com o token da sessão usando hash_equals()
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        flash('danger', 'Sessão expirada ou requisição inválida. Tente novamente.');
        $destino = $_SERVER['REQUEST_URI'] ?? 'index.php';
        redirecionar($destino);
    }
}

//FIM DO BLOCO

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

function todas_linhas($resultado) {
    $linhas = [];
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $linhas[] = $linha;
    }
    return $linhas;
}

function buscar_plataformas($con, $usuario_id = null) {
    $usuario_id = (int)($usuario_id ?? $_SESSION['usuario_id'] ?? 0);
    $stmt = mysqli_prepare($con, "SELECT id, nome FROM plataforma WHERE usuario_id = ? ORDER BY nome");
    mysqli_stmt_bind_param($stmt, "i", $usuario_id);
    mysqli_stmt_execute($stmt);
    return todas_linhas(mysqli_stmt_get_result($stmt));
}

function dados_jogo($post) {
    return [
        'titulo'        => trim($post['titulo'] ?? ''),
        'genero'        => trim($post['genero'] ?? ''),
        'ano'           => trim($post['ano'] ?? ''),
        'capa_url'      => trim($post['capa_url'] ?? ''),
        'status'        => trim($post['status'] ?? 'quero_jogar'),
        'nota'          => str_replace(',', '.', trim($post['nota'] ?? '')),
        'horas_jogadas' => trim($post['horas_jogadas'] ?? ''),
        'comentarios'   => trim($post['comentarios'] ?? ''),
        'plataforma_id' => (int)($post['plataforma_id'] ?? 0),
    ];
}



function validar_jogo($con, $d, $status, $usuario_id) { 
    $erros = [];

    if ($d['titulo'] === '' || mb_strlen($d['titulo']) > 150) { //valida se o titulo tem até 150 caracteres
        $erros[] = 'Informe o título do jogo (até 150 caracteres).';
    }
    if ($d['genero'] !== '' && mb_strlen($d['genero']) > 80) { //genero do jogo até 80 caracteres
        $erros[] = 'O gênero deve ter no máximo 80 caracteres.';
    }
    if (!isset($status[$d['status']])) { //verifica o status no array status
        $erros[] = 'Escolha um status válido.';
    }

    $anoMax = (int)date('Y') + 2; //verifica o intervalo de ano válido
    if ($d['ano'] !== '' && (!ctype_digit($d['ano']) || (int)$d['ano'] < 1970 || (int)$d['ano'] > $anoMax)) {
        $erros[] = 'O ano de lançamento deve estar entre 1970 e ' . $anoMax . '.';
    }

    //verifica se n nota está no intervalo correto
    if ($d['nota'] !== '' && (!is_numeric($d['nota']) || (float)$d['nota'] < 0 || (float)$d['nota'] > 10)) {
        $erros[] = 'A nota deve estar entre 0 e 10.';
    }

    if ($d['horas_jogadas'] !== '' && !ctype_digit($d['horas_jogadas'])) { //verifica se não tem horas negativas
        $erros[] = 'As horas jogadas devem ser um número inteiro (0 ou mais).';
    }

    if ($d['capa_url'] !== '') {
        $esquema = parse_url($d['capa_url'], PHP_URL_SCHEME);
        if (!filter_var($d['capa_url'], FILTER_VALIDATE_URL) || !in_array($esquema, ['http', 'https'], true)) {
            $erros[] = 'O link da capa deve ser uma URL válida iniciada com http:// ou https://.';
        }
    }

    //faz um select verificando a plataforma_id escolhida de fato pertence ao usuário logado
    if ($d['plataforma_id'] !== 0) {
        if ($d['plataforma_id'] < 0) {
            $erros[] = 'Plataforma inválida.';
        } else {
            $stmt = mysqli_prepare($con, "SELECT id FROM plataforma WHERE id = ? AND usuario_id = ?");
            mysqli_stmt_bind_param($stmt, "ii", $d['plataforma_id'], $usuario_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            if (mysqli_stmt_num_rows($stmt) === 0) {
                $erros[] = 'A plataforma selecionada não pertence à sua conta.';
            }
        }
    }

    return $erros;
}
