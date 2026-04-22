<?php

session_start();

$conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');

if (!$conn) {
  $_SESSION['erro_produto'] = "Erro de conexão com o banco de dados.";
  header("Location: loja.php");
  exit;
}

if (!isset($_SESSION['id_usuario'])) {
  $_SESSION['erro_produto'] = "Você precisa estar logado para postar produto.";
  header("Location: loja.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome']) && isset($_POST['descricao']) && isset($_POST['valor'])) {
  
  
  $nome = trim($_POST['nome']);

  // 1. Verificar se o nome do produto já existe
  $sql_check_name = "SELECT nome FROM produto WHERE nome = ?";
  $stmt_check_name = mysqli_prepare($conn, $sql_check_name);
  mysqli_stmt_bind_param($stmt_check_name, "s", $nome);
  mysqli_stmt_execute($stmt_check_name);
  $result_check_name = mysqli_stmt_get_result($stmt_check_name);

  if (mysqli_num_rows($result_check_name) > 0) {
    $_SESSION['erro_produto'] = "Já existe um produto com o nome '{$nome}'. Por favor, escolha outro nome.";
    mysqli_stmt_close($stmt_check_name);
    header("Location: loja.php");
    exit;
  }
  mysqli_stmt_close($stmt_check_name);
  $descricao = trim($_POST['descricao']);
  $valor = floatval(str_replace(',', '.', $_POST['valor']));

  // Validação de valor
  if ($valor <= 0) {
    $_SESSION['erro_produto'] = "O valor do produto deve ser maior que zero.";
    header("Location: loja.php");
    exit;
  }

  
  

  
      $estoque = 1;
  if ($nome !== '' && $valor > 0) {
    $sql = "INSERT INTO produto (nome, descricao, preco, estoque) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    
    mysqli_stmt_bind_param($stmt, "ssdi", $nome, $descricao, $valor, $estoque);

    if (mysqli_stmt_execute($stmt)) {
      $_SESSION['sucesso_produto'] = "Produto postado com sucesso!";
      mysqli_stmt_close($stmt);
      mysqli_close($conn);
      header("Location: loja.php");
      exit;
    } else {
      $_SESSION['erro_produto'] = "Erro ao salvar produto: " . mysqli_error($conn);
      mysqli_stmt_close($stmt);
      mysqli_close($conn);
      header("Location: loja.php");
      exit;
    }
  } else {
    $_SESSION['erro_produto'] = "Todos os campos obrigatórios devem ser preenchidos corretamente.";
    header("Location: loja.php");
    exit;
  }
}

mysqli_close($conn);
header("Location: loja.php");
exit;

?>
