<?php
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';
include 'includes/header.php'; // Garante a sessão e traz $usuario_id

$erros = [];

// Cadastrar nova plataforma para o utilizador logado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btCadastrar'])) {
    $nome = trim($_POST['nome'] ?? '');

    if ($nome === '' || mb_strlen($nome) > 60) {
        $erros[] = 'Informe o nome da plataforma (até 60 caracteres).';
    } else {
        // Verifica se este utilizador já tem uma plataforma com esse nome
        $stmtCheck = mysqli_prepare($con, "SELECT id FROM plataforma WHERE nome = ? AND usuario_id = ?");
        mysqli_stmt_bind_param($stmtCheck, "si", $nome, $usuario_id);
        mysqli_stmt_execute($stmtCheck);
        mysqli_stmt_store_result($stmtCheck);

        if (mysqli_stmt_num_rows($stmtCheck) > 0) {
            $erros[] = 'Você já cadastrou esta plataforma.';
        } else {
            $stmtInsert = mysqli_prepare($con, "INSERT INTO plataforma (nome, usuario_id) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmtInsert, "si", $nome, $usuario_id);
            
            try {
                mysqli_stmt_execute($stmtInsert);
                flash('success', 'Plataforma "' . $nome . '" cadastrada com sucesso!');
                redirecionar('plataformas.php');
            } catch (mysqli_sql_exception $ex) {
                $erros[] = 'Não foi possível cadastrar a plataforma. Tente novamente.';
            }
        }
    }
}

// Excluir plataforma do utilizador logado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btExcluir'])) {
    $plat_id = (int)($_POST['id'] ?? 0);

    // Verifica se existem jogos associados a esta plataforma
    $stmtJogos = mysqli_prepare($con, "SELECT COUNT(*) AS qtd FROM jogo WHERE plataforma_id = ? AND usuario_id = ?");
    mysqli_stmt_bind_param($stmtJogos, "ii", $plat_id, $usuario_id);
    mysqli_stmt_execute($stmtJogos);
    $qtdJogos = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($stmtJogos))['qtd'];

    if ($qtdJogos > 0) {
        flash('warning', 'Não é possível excluir esta plataforma porque existem jogos cadastrados nela.');
    } else {
        try {
            $stmtDel = mysqli_prepare($con, "DELETE FROM plataforma WHERE id = ? AND usuario_id = ?");
            mysqli_stmt_bind_param($stmtDel, "ii", $plat_id, $usuario_id);
            mysqli_stmt_execute($stmtDel);
            flash('success', 'Plataforma excluída com sucesso.');
        } catch (mysqli_sql_exception $ex) {
            flash('danger', 'Não foi possível excluir a plataforma.');
        }
    }
    redirecionar('plataformas.php');
}

// Listar apenas as plataformas deste utilizador
$stmtList = mysqli_prepare($con, "SELECT p.id, p.nome, COUNT(j.id) AS total_jogos 
                                  FROM plataforma p 
                                  LEFT JOIN jogo j ON j.plataforma_id = p.id AND j.usuario_id = p.usuario_id 
                                  WHERE p.usuario_id = ? 
                                  GROUP BY p.id, p.nome 
                                  ORDER BY p.nome");
mysqli_stmt_bind_param($stmtList, "i", $usuario_id);
mysqli_stmt_execute($stmtList);
$plataformas = todas_linhas(mysqli_stmt_get_result($stmtList));

$titulo_pagina = 'Plataformas';
$pagina = 'plataformas';
?>

<h1 class="mb-4">Minhas plataformas</h1>

<?php foreach ($erros as $erro): ?>
  <div class="alert alert-danger"><?= e($erro) ?></div>
<?php endforeach; ?>

<div class="row">
  <div class="col-md-5 mb-4">
    <div class="painel">
      <h2 class="h5 mb-3">Nova plataforma</h2>
      <form method="post">
        <div class="form-group">
          <label for="nome">Nome da plataforma</label>
          <input type="text" class="form-control" id="nome" name="nome" maxlength="60" required placeholder="Ex: PC, PlayStation 2, Switch...">
        </div>
        <button type="submit" name="btCadastrar" class="btn btn-gv btn-block">Adicionar</button>
      </form>
    </div>
  </div>

  <div class="col-md-7">
    <div class="painel">
      <h2 class="h5 mb-3">Cadastradas (<?= count($plataformas) ?>)</h2>
      <?php if (count($plataformas) === 0): ?>
        <p class="text-muted mb-0">Você ainda não cadastrou nenhuma plataforma.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-dark table-hover mb-0">
            <thead>
              <tr>
                <th>Nome</th>
                <th class="text-center">Jogos</th>
                <th class="text-right">Ações</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($plataformas as $p): ?>
                <tr>
                  <td class="align-middle"><?= e($p['nome']) ?></td>
                  <td class="text-center align-middle"><?= (int)$p['total_jogos'] ?></td>
                  <td class="text-right align-middle">
                    <form method="post" class="d-inline" onsubmit="return confirm('Excluir a plataforma <?= e($p['nome']) ?>?');">
                      <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                      <button type="submit" name="btExcluir" class="btn btn-sm btn-outline-danger">Excluir</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>