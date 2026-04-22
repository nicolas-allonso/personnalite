<?php

session_start();

if (!isset($_SESSION['id_usuario'])) {
    header('Location: ../login/login.html');
    exit;
}

$conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');

if (!$conn) {
    die("Erro de conexão: " . mysqli_connect_error());
}

$id_usuario = $_SESSION['id_usuario'];

// Buscar o id_carrinho do usuário
$sql_get_cart_id = "SELECT id_carrinho FROM carrinho WHERE id_usuario = ?";
$stmt_get_cart_id = mysqli_prepare($conn, $sql_get_cart_id);
mysqli_stmt_bind_param($stmt_get_cart_id, "i", $id_usuario);
mysqli_stmt_execute($stmt_get_cart_id);
$result_cart_id = mysqli_stmt_get_result($stmt_get_cart_id);

if ($row_cart_id = mysqli_fetch_assoc($result_cart_id)) {
    $id_carrinho = $row_cart_id["id_carrinho"];
} else {
    // Se o usuário não tiver um carrinho, o carrinho está vazio
    $id_carrinho = 0; // Um valor que não deve existir na tabela carrinho
}
mysqli_stmt_close($stmt_get_cart_id);

if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id_item'])) {
	    $id_item = (int)$_GET['id_item'];
	
	    $sql_remove = "DELETE FROM carrinho_item WHERE id_item = ? AND id_carrinho = ?";
	    $stmt_remove = mysqli_prepare($conn, $sql_remove);
	    mysqli_stmt_bind_param($stmt_remove, "ii", $id_item, $id_carrinho);
	    mysqli_stmt_execute($stmt_remove);
	    mysqli_stmt_close($stmt_remove);
	
	    header('Location: carrinho.php');
	    exit;
	}

$sql_cart = "SELECT p.nome, c.valor_unitario, 'imagens/sem-imagem.png' AS imagem, c.qtd, p.id_produto, c.id_item FROM carrinho_item c
	             INNER JOIN produto p ON c.id_produto = p.id_produto
	             WHERE c.id_carrinho = ?";

$stmt_cart = mysqli_prepare($conn, $sql_cart);
mysqli_stmt_bind_param($stmt_cart, "i", $id_carrinho);
mysqli_stmt_execute($stmt_cart);
$result_cart = mysqli_stmt_get_result($stmt_cart);

$total_carrinho = 0;

// Buscar o saldo do usuário
$sql_saldo = "SELECT DINHEIRO FROM carteira WHERE id_usuario = ?";
$stmt_saldo = mysqli_prepare($conn, $sql_saldo);
mysqli_stmt_bind_param($stmt_saldo, "i", $id_usuario);
mysqli_stmt_execute($stmt_saldo);
$result_saldo = mysqli_stmt_get_result($stmt_saldo);
$saldo_usuario = 0;
if ($row_saldo = mysqli_fetch_assoc($result_saldo)) {
    $saldo_usuario = $row_saldo['DINHEIRO'];
}
mysqli_stmt_close($stmt_saldo);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Carrinho de Compras</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="carrinho_styles.css?v=2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
</head>
<body>

    <div class="header_div">
        <div class="loja_left_div">
            <button class="loja_return_button" onclick="window.location.href='../loja/loja.php'"><i class="fa-solid fa-store"></i><strong>Voltar para Loja</strong></button>
        </div>
        <h1 class="header_title"><strong>Seu Carrinho</strong></h1>
        <div class="loja_perfil_div">
            <button class="menu_button_profile" onclick="window.location.href='../perfil/perfil.php'"><i class="fa-solid fa-person"></i>
            <strong><?php echo htmlspecialchars($_SESSION['username']);?></strong> </button>
        </div>
    </div>

    <div class="body_div">
        <div class="carrinho_container">
            <?php if (isset($_SESSION['erro_compra'])): ?>
                <div style="background-color: #f44336; color: white; padding: 15px; margin-bottom: 20px; border-radius: 5px; text-align: center; font-weight: bold;">
                    <?php echo htmlspecialchars($_SESSION['erro_compra']); unset($_SESSION['erro_compra']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['sucesso_compra'])): ?>
                <div style="background-color: #4CAF50; color: white; padding: 15px; margin-bottom: 20px; border-radius: 5px; text-align: center; font-weight: bold;">
                    <?php echo htmlspecialchars($_SESSION['sucesso_compra']); unset($_SESSION['sucesso_compra']); ?>
                </div>
            <?php endif; ?>
            <?php if ($result_cart->num_rows > 0): ?>
                <?php while ($item = $result_cart->fetch_assoc()): 
                    $subtotal = $item['valor_unitario'] * $item['qtd'];
                    $total_carrinho += $subtotal;
                ?>
                    <div class="carrinho_item">
                        
                        <div class="item_detalhes">
                            <p class="item_nome"><?php echo htmlspecialchars($item['nome']); ?></p>
                            <p class="item_preco">Preço Unitário: R$ <?php echo number_format($item['valor_unitario'], 2, ',', '.'); ?></p>
                            <p class="item_quantidade">Quantidade: <?php echo $item['qtd']; ?></p>
                        </div>
                        <span class="item_subtotal">Subtotal: R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></span>
                        <a href="carrinho.php?action=remove&id_item=<?php echo $item['id_item']; ?>" class="remover_button">Remover</a>
                    </div>
                <?php endwhile; ?>

                <div class="carrinho_total">
                    Total: R$ <?php echo number_format($total_carrinho, 2, ',', '.'); ?>
                </div>

                <a href="#" class="checkout_button" id="finalizar_compra_button">Finalizar Compra</a>

            <?php else: ?>
                <div class="carrinho_vazio_mensagem"><p>Seu carrinho está vazio.</p></div>
            <?php endif; ?>
        </div>
    </div>

    <script src="carrinho_script.js"></script>
    <script>
        document.getElementById('finalizar_compra_button')?.addEventListener('click', function(e) {
            e.preventDefault();
            
            const totalCompra = <?php echo $total_carrinho; ?>;
            const saldoUsuario = <?php echo $saldo_usuario; ?>;
            const totalFormatado = totalCompra.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
            const saldoFormatado = saldoUsuario.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

            const mensagem = `Confirma a compra no valor de ${totalFormatado}?
Seu saldo atual é de ${saldoFormatado}.`;

            if (confirm(mensagem)) {
                window.location.href = 'finalizar_compra.php?total=' + totalCompra;
            }
        });
    </script>

</body>
</html>
