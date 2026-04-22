<?php
session_start();

$conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');
if (!$conn) {
  die("Erro na conexão: " . mysqli_connect_error());
}

if (!isset($_SESSION['id_usuario'])) {
  die("Usuário não autenticado.");
}

$id_usuario = $_SESSION['id_usuario'];
$acao = $_POST['acao'] ?? '';

if ($acao === 'criar') {
  $titulo = $_POST['titulo'];
  $descricao = $_POST['descricao'] ?? '';
  $status = $_POST['status'];

  $sql = "INSERT INTO projeto (titulo, descricao, status, id_usuario) VALUES (?, ?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param('sssi', $titulo, $descricao, $status, $id_usuario);
  $stmt->execute();

  echo "Projeto adicionado com sucesso!";
}

elseif ($acao === 'listar') {
  $offset = intval($_POST['offset'] ?? 0);
  $sql = "SELECT * FROM projeto WHERE id_usuario = ? ORDER BY data_criacao DESC LIMIT 1 OFFSET ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param('ii', $id_usuario, $offset);
  $stmt->execute();
  $result = $stmt->get_result();

  $projetos = [];
  while ($row = $result->fetch_assoc()) {
    $projetos[] = $row;
  }

  header('Content-Type: application/json');
  echo json_encode($projetos);
}

elseif ($acao === 'editar') {
  $id_projeto = intval($_POST['id_projeto']);
  $titulo = $_POST['titulo'];
  $descricao = $_POST['descricao'] ?? '';
  $status = $_POST['status'];

  $sql = "UPDATE projeto SET titulo = ?, descricao = ?, status = ? WHERE id_projeto = ? AND id_usuario = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param('sssii', $titulo, $descricao, $status, $id_projeto, $id_usuario);
  $stmt->execute();

  echo "Projeto atualizado com sucesso!";
}

elseif ($acao === 'excluir') {
  $id_projeto = intval($_POST['id_projeto']);
  $sql = "DELETE FROM projeto WHERE id_projeto = ? AND id_usuario = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param('ii', $id_projeto, $id_usuario);
  $stmt->execute();

  echo "Projeto excluído com sucesso!";
}

$conn->close();
?>
