<?php
require_once 'conexao.php';

$mensagem = '';

// Verifica conexão
if (!$conn) {
    die('Erro de conexão: ' . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');

    // Validação dos campos obrigatórios
    if ($nome === '' || $cpf === '') {
        $mensagem = 'Nome e CPF são obrigatórios.';
    } else {
        // Verifica se o CPF já existe
        $cpf = mysqli_real_escape_string($conn, $cpf);
        $sql_check = "SELECT id FROM clientes WHERE cpf = '$cpf'";
        $result = mysqli_query($conn, $sql_check);
        if (!$result) {
            $mensagem = 'Erro na consulta: ' . mysqli_error($conn);
        } elseif (mysqli_num_rows($result) > 0) {
            $mensagem = 'CPF já cadastrado. Informe um CPF único.';
        } else {
            $nome = mysqli_real_escape_string($conn, $nome);
            $sql = "INSERT INTO clientes (nome, cpf) VALUES ('$nome', '$cpf')";
            if (mysqli_query($conn, $sql)) {
                // Registro técnico (exemplo: log)
                // file_put_contents('registro_manutencao.log', date('Y-m-d H:i:s') . " - Cadastro: $nome, CPF: $cpf\n", FILE_APPEND);
                header('Location: index.php?msg=sucesso');
                exit;
            } else {
                $mensagem = 'Erro ao cadastrar cliente: ' . mysqli_error($conn);
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cadastro</title>
</head>
<body>
  <h1>Cadastrar Cliente</h1>
  <?php if ($mensagem) { echo '<p style="color:red;">' . $mensagem . '</p>'; } ?>
  <form method="post">
    <label>Nome:<br><input type="text" name="nome" required></label><br><br>
    <label>CPF:<br><input type="text" name="cpf" required></label><br><br>
    <button type="submit">Salvar</button>
  </form>
  <p><a href="index.php">Voltar</a></p>
</body>
</html>
