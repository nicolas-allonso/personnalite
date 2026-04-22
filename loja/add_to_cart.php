<?php

session_start();

if (!isset($_SESSION['id_usuario'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Você precisa estar logado para adicionar produto ao carrinho.']);
    exit;
}

$conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');

if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro de conexão com o banco de dados.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_produto'])) {
    
    $id_usuario = $_SESSION["id_usuario"];

    // Buscar o id_carrinho do usuário
    $sql_get_cart_id = "SELECT id_carrinho FROM carrinho WHERE id_usuario = ?";
    $stmt_get_cart_id = mysqli_prepare($conn, $sql_get_cart_id);
    mysqli_stmt_bind_param($stmt_get_cart_id, "i", $id_usuario);
    mysqli_stmt_execute($stmt_get_cart_id);
    $result_cart_id = mysqli_stmt_get_result($stmt_get_cart_id);
    
    if ($row_cart_id = mysqli_fetch_assoc($result_cart_id)) {
        $id_carrinho = $row_cart_id["id_carrinho"];
    } else {
        // Se o usuário não tiver um carrinho, crie um
        $sql_create_cart = "INSERT INTO carrinho (id_usuario) VALUES (?)";
        $stmt_create_cart = mysqli_prepare($conn, $sql_create_cart);
        mysqli_stmt_bind_param($stmt_create_cart, "i", $id_usuario);
        mysqli_stmt_execute($stmt_create_cart);
        $id_carrinho = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt_create_cart);
    }
    mysqli_stmt_close($stmt_get_cart_id);
    $id_produto = (int)$_POST['id_produto'];
    $qtd = isset($_POST['qtd']) ? (int)$_POST['qtd'] : 1;

    if ($qtd <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Quantidade inválida.']);
        exit;
    }

    // Validação: Verificar se o produto existe
    $sql_check_product = "SELECT id_produto, preco FROM produto WHERE id_produto = ?";
    $stmt_product = mysqli_prepare($conn, $sql_check_product);
    mysqli_stmt_bind_param($stmt_product, "i", $id_produto);
    mysqli_stmt_execute($stmt_product);
    $result_product = mysqli_stmt_get_result($stmt_product);

    if (mysqli_num_rows($result_product) == 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Produto não encontrado.']);
        mysqli_stmt_close($stmt_product);
        mysqli_close($conn);
        exit;
    }
    
    $row_product = mysqli_fetch_assoc($result_product);
    $valor_unitario_produto = $row_product['preco'];

    mysqli_stmt_close($stmt_product);

    // Verificar se o produto já está no carrinho
    $sql_check = "SELECT id_item, qtd FROM carrinho_item WHERE id_carrinho = ? AND id_produto = ?";
    $stmt_check = mysqli_prepare($conn, $sql_check);
    mysqli_stmt_bind_param($stmt_check, "ii", $id_carrinho, $id_produto);
    mysqli_stmt_execute($stmt_check);
    $result_check = mysqli_stmt_get_result($stmt_check);

    if (mysqli_num_rows($result_check) > 0) {
        // Produto já está no carrinho, atualizar qtd
        $row = mysqli_fetch_assoc($result_check);
        $nova_qtd = $row['qtd'] + $qtd;
        
        $sql_update = "UPDATE carrinho_item SET qtd = ? WHERE id_item = ?";
        $stmt_update = mysqli_prepare($conn, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "ii", $nova_qtd, $row['id_item']);
        
        if (mysqli_stmt_execute($stmt_update)) {
            echo json_encode(['success' => true, 'message' => 'Quantidade do produto atualizada no carrinho.']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erro ao atualizar o carrinho: ' . mysqli_error($conn)]);
        }
        
        mysqli_stmt_close($stmt_update);
        
    } else {
        // Produto não está no carrinho, inserir novo item
        $sql_insert = "INSERT INTO carrinho_item (id_carrinho, id_produto, qtd, valor_unitario) VALUES (?, ?, ?, ?)";
        $stmt_insert = mysqli_prepare($conn, $sql_insert);
        mysqli_stmt_bind_param($stmt_insert, "iiid", $id_carrinho, $id_produto, $qtd, $valor_unitario_produto);
        
        if (mysqli_stmt_execute($stmt_insert)) {
            echo json_encode(['success' => true, 'message' => 'Produto adicionado ao carrinho com sucesso.']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erro ao adicionar produto ao carrinho: ' . mysqli_error($conn)]);
        }
        
        mysqli_stmt_close($stmt_insert);
    }
    
    mysqli_stmt_close($stmt_check);

} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Requisição inválida.']);
}

mysqli_close($conn);

?>
