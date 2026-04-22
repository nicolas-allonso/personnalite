<?php

  session_start();

  $conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');

  if (!$conn) {
    die("Erro: " . mysqli_connect_error());
  };

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {

      $forma = $_POST['forma'];
      $valor = floatval($_POST['value']);

      if (!isset($_SESSION['id_usuario'])) {
        die("Usuário não autenticado.");
    }

    $id_usuario = $_SESSION['id_usuario'];

    mysqli_begin_transaction($conn);

    try {

        $stmt = $conn->prepare("
            INSERT INTO pedido (total, status, id_usuario)
            VALUES (?, 'pendente', ?)
        ");

        $stmt->bind_param("di", $valor, $id_usuario);
        $stmt->execute();
        $id_pedido = $stmt->insert_id;
        $stmt->close();

        $stmt = $conn->prepare("
            INSERT INTO pagamento (preco_total, forma, status, id_pedido)
            VALUES (?, ?, 'aprovado', ?)
        ");

        $stmt->bind_param("dsi", $valor, $forma, $id_pedido);
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare("
            UPDATE carteira 
            SET dinheiro = dinheiro + ? 
            WHERE id_usuario = ?
        ");
        $stmt->bind_param("di", $valor, $id_usuario);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            $stmt->close();
            $stmt = $conn->prepare("
                INSERT INTO carteira (dinheiro, id_usuario)
                VALUES (?, ?)
            ");
            $stmt->bind_param("di", $valor, $id_usuario);
            $stmt->execute();
        }
        $stmt->close();

        $stmt = $conn->prepare("UPDATE pedido SET status = 'pago' WHERE id_pedido = ?");
        $stmt->bind_param("i", $id_pedido);
        $stmt->execute();
        $stmt->close();

        mysqli_commit($conn);

    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "Erro ao processar recarga: " . $e->getMessage();
    }

    mysqli_close($conn);
};

?>
