<?php
session_start();

$conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');

if (!$conn) {
    die("Erro de conexão: " . mysqli_connect_error());
}

$limit = 4;
$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;

$sql_products = "SELECT id_produto, nome, descricao, preco FROM produto 
		                 ORDER BY id_produto DESC 
		                 LIMIT ? OFFSET ?";

$stmt = mysqli_prepare($conn, $sql_products);
mysqli_stmt_bind_param($stmt, "ii", $limit, $offset);
mysqli_stmt_execute($stmt);
$result_products = mysqli_stmt_get_result($stmt);
$sql_count = "SELECT COUNT(id_produto) AS total FROM produto";
$result_count = mysqli_query($conn, $sql_count);
$total_products = mysqli_fetch_assoc($result_count)['total'];

$has_more_products = ($offset + $limit) < $total_products;

// Lógica para verificar produtos no carrinho do usuário
$produtos_no_carrinho = [];
if (isset($_SESSION['id_usuario'])) {
    $id_usuario = $_SESSION['id_usuario'];
    
    // 1. Buscar o id_carrinho do usuário
    $sql_get_cart_id = "SELECT id_carrinho FROM carrinho WHERE id_usuario = ?";
    $stmt_get_cart_id = mysqli_prepare($conn, $sql_get_cart_id);
    mysqli_stmt_bind_param($stmt_get_cart_id, "i", $id_usuario);
    mysqli_stmt_execute($stmt_get_cart_id);
    $result_cart_id = mysqli_stmt_get_result($stmt_get_cart_id);
    
    if ($row_cart_id = mysqli_fetch_assoc($result_cart_id)) {
        $id_carrinho = $row_cart_id["id_carrinho"];
        
        // 2. Buscar os produtos no carrinho
        $sql_cart_items = "SELECT id_produto FROM carrinho_item WHERE id_carrinho = ?";
        $stmt_cart_items = mysqli_prepare($conn, $sql_cart_items);
        mysqli_stmt_bind_param($stmt_cart_items, "i", $id_carrinho);
        mysqli_stmt_execute($stmt_cart_items);
        $result_cart_items = mysqli_stmt_get_result($stmt_cart_items);
        
        while ($row_item = mysqli_fetch_assoc($result_cart_items)) {
            $produtos_no_carrinho[] = $row_item['id_produto'];
        }
        mysqli_stmt_close($stmt_cart_items);
    }
    mysqli_stmt_close($stmt_get_cart_id);
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Loja</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="loja_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
</head>
<body>

    <div class="header_div">
        <div class="loja_left_div">
            <button class="loja_return_button" onclick="window.location.href='../menu/menu.php'"><i class="fa-solid fa-house"></i><strong>Voltar</strong></button>
            <button class="loja_comunidade_button" onclick="window.location.href='../comunidade/comunidade.php'"><i class="fa-solid fa-users"></i><strong>Comunidade</strong></button>
        </div>
        <h1 class="header_title"><strong>Loja</strong></h1>

        <div class="loja_perfil_div">
            <button class="loja_carrinho_button" id="carrinho_button" onclick="window.location.href='../carrinho/carrinho.php'"><i class="fa-solid fa-cart-shopping"></i><strong>Carrinho</strong></button>
            <?php if (isset($_SESSION['username'])): ?>
                <button class="menu_button_profile" onclick="window.location.href='../perfil/perfil.php'"><i class="fa-solid fa-person"></i>
                <strong><?php echo htmlspecialchars($_SESSION['username']);?></strong> </button>
            <?php else: ?>
                <button class="loja_sign_button" onclick="window.location.href='../sign/sign.html'"><i class="fa-solid fa-address-card"></i><strong>Cadastro</strong></button>
                <button class="loja_log_button" onclick="window.location.href='../login/login.html'"><i class="fa-solid fa-user"></i><strong>Login</strong></button>
            <?php endif; ?>
        </div>
    </div>

    <div class="body_div">

        <?php if (isset($_SESSION['username'])): ?>

            <?php if (isset($_SESSION['erro_produto'])): ?>
                <div style="background-color: #f44336; color: white; padding: 15px; margin: 10px; border-radius: 5px; text-align: center;">
                    <?php echo htmlspecialchars($_SESSION['erro_produto']); unset($_SESSION['erro_produto']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['sucesso_produto'])): ?>
                <div style="background-color: #4CAF50; color: white; padding: 15px; margin: 10px; border-radius: 5px; text-align: center;">
                    <?php echo htmlspecialchars($_SESSION['sucesso_produto']); unset($_SESSION['sucesso_produto']); ?>
                </div>
            <?php endif; ?>

            <div class="logged_div">
                <button class="post_button" id="post_produto_button">
                    <i class="fa-solid fa-plus"></i>
                    <i class="fa-solid fa-box"></i>
                </button>

                <div class="make_post_div" id="make_post_produto_div">
                    <button class="make-post_cancel" id="make_post_produto_cancel">✕</button>
                    <form action="post_produto.php" method="POST" class="make_post_form" enctype="multipart/form-data">
                        <input type="text" name="nome" placeholder="Nome do Produto" required>
                        <textarea class="make_post_input" maxlength="500" placeholder="Descrição do Produto..." name='descricao' required></textarea>
                        <input type="number" step="0.01" name="valor" placeholder="Valor (ex: 19.99)" required>
                        
                        <button type="submit" class="make_post_confirm">Postar Produto</button>
                    </form>
                </div>
            </div>

            <div class="produtos_container">
                <?php if ($result_products && $result_products->num_rows > 0): ?>
                    <?php while ($row = $result_products->fetch_assoc()): ?>
                        <div class="produto_card" data-id="<?php echo $row['id_produto']; ?>">

                            <div class="produto_info">
                                <h3 class="produto_nome"><?php echo htmlspecialchars($row['nome']); ?></h3>
                                <p class="produto_descricao"><?php echo nl2br(htmlspecialchars($row['descricao'])); ?></p>
                                <p class="produto_valor">R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?></p>
                                
                                <?php 
                                    $is_in_cart = in_array($row['id_produto'], $produtos_no_carrinho);
                                    
                                    if (isset($_SESSION['username'])):
                                        if ($is_in_cart): ?>
                                            <button class="add_to_cart_button disabled" disabled>
                                                <i class="fa-solid fa-check"></i> No Carrinho
                                            </button>
                                        <?php else: ?>
                                            <button class="add_to_cart_button" data-id="<?php echo $row['id_produto']; ?>">
                                                <i class="fa-solid fa-cart-plus"></i> Adicionar ao Carrinho
                                            </button>
                                        <?php endif; 
                                    else: ?>
                                        <button class="add_to_cart_button disabled" disabled>
                                            <i class="fa-solid fa-cart-plus"></i> Faça Login
                                        </button>
                                    <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Nenhum produto encontrado.</p>
                <?php endif; ?>
            </div>

            <?php if ($has_more_products): ?>
                <div class="ver_mais_div">
                    <a href="loja.php?offset=<?php echo $offset + $limit; ?>" class="ver_mais_button">Ver Mais produto</a>
                </div>
            <?php endif; ?>

        <?php else: ?>

            <div class="not_logged_div">
                <p>Para visualizar os produtos e adicionar ao carrinho, faça login ou cadastre-se.</p>
                <button class="loja_sign_button" onclick="window.location.href='../sign/sign.html'"><i class="fa-solid fa-address-card"></i><strong>Cadastro</strong></button>
                <button class="loja_log_button" onclick="window.location.href='../login/login.html'"><i class="fa-solid fa-user"></i><strong>Login</strong></button>
            </div>

        <?php endif; ?>

    </div>

    <script src="loja_script.js"></script>
    <script>
        document.getElementById('post_produto_button')?.addEventListener('click', function() {
            document.getElementById('make_post_produto_div').style.display = 'flex';
        });

        document.getElementById('make_post_produto_cancel')?.addEventListener('click', function() {
            document.getElementById('make_post_produto_div').style.display = 'none';
        });

    </script>

</body>
</html>
