<?php

session_start();

$conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');

if (!$conn) {
  echo json_encode(["status" => "erro", "mensagem" => "Erro na conexão com o banco de dados."]);
  exit;
}

if (isset($_SESSION['username']) && isset($_SESSION['email'])) {
  $exclude_username = $_SESSION['username'];
  $exclude_email = $_SESSION['email'];

  $sql = "DELETE FROM usuarios WHERE username = ? AND email = ?";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, 'ss', $exclude_username, $exclude_email);

  if ($stmt->execute() && mysqli_stmt_affected_rows($stmt) > 0) {
    session_unset();
    session_destroy();  
    header("Location: ../menu/menu.php");
    exit;
  } else {
    echo "Erro deletando o usuário: " . mysqli_error($conn);
  }

  mysqli_stmt_close($stmt);

}

mysqli_close($conn);

?>