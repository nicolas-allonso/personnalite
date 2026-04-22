<?php

session_start();

if (!isset($_SESSION['id_usuario'])) {
    header('Location: ../login/login.html');
    exit;
}

if (!isset($_GET['total']) || !is_numeric($_GET['total'])) {
    header('Location: carrinho.php');
    exit;
}

$total_compra = (float)$_GET['total'];
$id_usuario = $_SESSION['id_usuario'];

$conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');

if (!$conn) {
    die("Erro de conexão: " . mysqli_connect_error());
}

// Iniciar transação
mysqli_begin_transaction($conn);

try {
    // 1. Buscar o saldo atual do usuário (SELECT FOR UPDATE para evitar condição de corrida)
    $sql_saldo = "SELECT DINHEIRO FROM carteira WHERE id_usuario = ? FOR UPDATE";
    $stmt_saldo = mysqli_prepare($conn, $sql_saldo);
    mysqli_stmt_bind_param($stmt_saldo, "i", $id_usuario);
    mysqli_stmt_execute($stmt_saldo);
    $result_saldo = mysqli_stmt_get_result($stmt_saldo);
    
    if (!$row_saldo = mysqli_fetch_assoc($result_saldo)) {
        throw new Exception("Usuário não encontrado.");
    }
    $saldo_atual = $row_saldo['DINHEIRO'];
    mysqli_stmt_close($stmt_saldo);

    // 2. Verificar se o saldo é suficiente
    if ($saldo_atual < $total_compra) {
        throw new Exception("Saldo insuficiente para finalizar a compra.");
    }

    // 3. Atualizar o saldo do usuário
    $novo_saldo = $saldo_atual - $total_compra;
    $sql_update_saldo = "UPDATE carteira SET DINHEIRO = ? WHERE id_usuario = ?";
    $stmt_update_saldo = mysqli_prepare($conn, $sql_update_saldo);
    mysqli_stmt_bind_param($stmt_update_saldo, "di", $novo_saldo, $id_usuario);
    mysqli_stmt_execute($stmt_update_saldo);
    mysqli_stmt_close($stmt_update_saldo);

    // 4. Limpar o carrinho (remover itens)
    $sql_get_cart_id = "SELECT id_carrinho FROM carrinho WHERE id_usuario = ?";
    $stmt_get_cart_id = mysqli_prepare($conn, $sql_get_cart_id);
    mysqli_stmt_bind_param($stmt_get_cart_id, "i", $id_usuario);
    mysqli_stmt_execute($stmt_get_cart_id);
    $result_cart_id = mysqli_stmt_get_result($stmt_get_cart_id);
    
    if ($row_cart_id = mysqli_fetch_assoc($result_cart_id)) {
        $id_carrinho = $row_cart_id["id_carrinho"];
        
        $sql_clear_cart = "DELETE FROM carrinho_item WHERE id_carrinho = ?";
        $stmt_clear_cart = mysqli_prepare($conn, $sql_clear_cart);
        mysqli_stmt_bind_param($stmt_clear_cart, "i", $id_carrinho);
        mysqli_stmt_execute($stmt_clear_cart);
        mysqli_stmt_close($stmt_clear_cart);
    }
    mysqli_stmt_close($stmt_get_cart_id);

    // 5. Commit da transação
    mysqli_commit($conn);
    
    $_SESSION['sucesso_compra'] = "Compra finalizada com sucesso! O valor de R$ " . number_format($total_compra, 2, ',', '.') . " foi debitado do seu saldo.";
    header('Location: carrinho.php');
    exit;

} catch (Exception $e) {
    // Rollback em caso de erro
    mysqli_rollback($conn);
    
    $_SESSION['erro_compra'] = "Erro ao finalizar a compra: " . $e->getMessage();
    header('Location: carrinho.php');
    exit;
}

mysqli_close($conn);

?>
