<?php

  session_start();

?>


<!DOCTYPE html>

  <html>
    <head>
      <title>Página de perfil</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="perfil_styles.css">
      <link  rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    </head>
    <body>

      <div class="father_div">

        <div class="perfil_topo">

          <img src="https://upload.wikimedia.org/wikipedia/commons/a/ac/Default_pfp.jpg" class="perfil_img">
          <strong class="username"><?php echo htmlspecialchars($_SESSION['username']);?></strong>

        </div>

        <div class="perfil_bot">

          <div class="perfil_opt">

            <button class="opt_button" id="profile_button">Meu Perfil</button>
            <button class="opt_button" id="project_button">Projetos</button>
            <button class="opt_button" id="post_button">Posts</button>
            <button class="opt_button" id="cart_button">Carteira</button>
            <button class="opt_button" id="unlog_button">Deslogar</button>
            <button class="exclude_button" id="exclude_button"><i class="fa-solid fa-triangle-exclamation" style="margin-right: 2%"></i>Excluir o Perfil</button>
            <button class="opt_button" id="menu_button">Menu</button>

          </div>

          <div class="perfil_show">
            
            <div class="perfil_section active" id="default_section">
              <p class="show_text">Bem-vindo a tela de perfil, fique a vontade de configurar o que ache necessário.</p>
              <img class="show_img" src="generic_profile_pic.png">
            </div>

            <div class="perfil_section" id="myprofile_section">
              <p class="show_text">Seu Perfil</p>
              <p class="campo_top">Nome de usuário</p>
              <div class="campo">
                <?php echo htmlspecialchars($_SESSION['username']);?>
              </div>
              <p class="campo_top">E-mail</p>
              <div class="campo">
                <?php echo htmlspecialchars($_SESSION['email']);?>
              </div>
                <?php
                  
                  $conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');
                  
                  if (!$conn) {
                    die('Erro na conexão: ' . mysqli_connect_error());
                  }

                  $id_usuario = $_SESSION['id_usuario']; 

                  $sql = "SELECT COALESCE(SUM(p.likes), 0) AS likes_totais, COALESCE(SUM(p.reposts), 0) AS soma_reposts
                          FROM posts p 
                          WHERE p.id_usuario = ?";

                  $stmt = $conn->prepare($sql);
                  $stmt->bind_param('i', $id_usuario);
                  $stmt->execute();
                  $result = $stmt->get_result();

                  if ($result && $row = $result->fetch_assoc()) {
                    echo "<div class='stats_container'>
                            <div class='stat_item like'>
                              <i class='fa-solid fa-heart'></i> " . $row['likes_totais'] . "
                            </div>
                            <div class='stat_item repost'>
                              <i class='fa-solid fa-share'></i> " . $row['soma_reposts'] . "
                            </div>
                          </div>";
                  } else {
                    echo "<div class='stats_container'>
                            <div class='stat_item like'>
                              <i class='fa-solid fa-heart'></i> 0
                            </div>
                            <div class='stat_item repost'>
                              <i class='fa-solid fa-share'></i> 0
                            </div>
                          </div>";
                  }

                  $stmt->close();
                  $conn->close();
                  
                ?>  

            </div>

            <div class="perfil_section" id="project_section">
              <p class="show_text">Seus Projetos</p>

              <form id="formProjeto" class="form_projeto" action='projetos.php' method='POST' style="margin-bottom:20px;">
                <input type="text" name="titulo" placeholder="Título do projeto" required>
                <textarea name="descricao" placeholder="Descrição (opcional)" maxlength="500" style="resize:none;width:100%;height:70px;border-radius:12px;padding:5px;font-size:14px;"></textarea>
                <select name="status" required style="border-radius:8px;padding:5px;">
                  <option value="">Selecione o status</option>
                  <option value="Privado">Privado</option>
                  <option value="Completo">Completo</option>
                  <option value="A venda">A venda</option>
                </select>
                <button type="submit" class="insert_button">Adicionar Projeto</button>
              </form>

              <div id="listaProjetos" style="width:90%;display:flex;flex-direction:column;align-items:center;gap:15px;">
                <p>Carregando seus projetos...</p>
              </div>

              <button id="btnVerMais" class="insert_button" style="margin-top:20px;display:none;">Ver mais projetos</button>
            </div>

            <div class="perfil_section" id="post_section">
              <p class="show_text">Seus 3 últimos posts</p>

               <?php

                  $conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');
                  if (!$conn) {
                    die('Erro na conexão: ' . mysqli_connect_error());
                  }

                  $id_usuario = $_SESSION['id_usuario']; 

                  $sql = "SELECT p.id_post, p.conteudo, p.data_post, p.likes, p.reposts 
                          FROM posts p 
                          WHERE p.id_usuario = ?
                          ORDER BY p.data_post DESC
                          LIMIT 3";

                  $stmt = $conn->prepare($sql);
                  $stmt->bind_param('i', $id_usuario);
                  $stmt->execute();
                  $result = $stmt->get_result();

                  if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      echo '<div class="actual_post">';
                      echo '<header>' . htmlspecialchars($_SESSION['username']) . '</header>';
                      echo '<p>' . nl2br(htmlspecialchars($row['conteudo'])) . '</p>';
                      echo "<button class='like_button' data-id='" . $row['id_post'] . "'><i class='fa-solid fa-heart'></i> " . $row['likes'] . "</button>";
                      echo "<button class='repost_button' data-id='" . $row['id_post'] . "'><i class='fa-solid fa-share'></i> " . $row['reposts'] . "</button>";
                      echo "<span class='data_post'>" . $row['data_post'] . "</span>";
                      echo '</div>';
                    }
                  } else {
                      echo "<p>Você ainda não fez nenhum post.</p>";
                  }

                  $stmt->close();
                  $conn->close();

                ?>
            </div>

            <div class="perfil_section" id="cart_section">
              <p class="show_text">Carteira</p>
              <div class="wallet_container">
                <i class="fa-solid fa-wallet" style="font-size: 2em; margin-right: 10px;"></i>
                <?php
                  $conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite');

                  if ($conn) {
                      $id_usuario = $_SESSION['id_usuario'];
                      $sqlCarteira = "SELECT dinheiro FROM carteira WHERE id_usuario = ?";
                      $stmtCarteira = $conn->prepare($sqlCarteira);
                      $stmtCarteira->bind_param('i', $id_usuario);
                      $stmtCarteira->execute();
                      $resultCarteira = $stmtCarteira->get_result();

                      if ($carteira = $resultCarteira->fetch_assoc()) {
                          $saldoFormatado = number_format($carteira['dinheiro'], 2, ',', '.');
                          echo "<span class='wallet_value'>R$ $saldoFormatado</span>";
                      } else {
                          echo "<span class='wallet_value'>R$ 0,00</span>";
                      }

                      $stmtCarteira->close();
                      $conn->close();
                  } else {
                      echo "<span class='wallet_value'>Erro ao carregar carteira</span>";
                  }
                ?>
              </div>

              <form method='POST' class='form_wallet' id='walletForm'>
                  <input type='text' name='forma' placeholder='Pix, Débito, Crédito, Google Wallet'>
                  <input type='text' name='value' placeholder='Valor a ser inserido'>
                  <button type='submit' class='insert_button'>Inserir novo valor</button>
              </form>

              <p id="walletMessage" style="margin-top:10px;"></p>

            </div>

            <div class="perfil_section" id="unlog_section">
              <p class="show_text" style="color: red; opacity: 1">Atenção!</p>
              <p class="unlog_text">Tenha certeza que você deseja deslogar da sua conta antes de clicar no botão a seguir.</p>
              <button class="true_unlog_button" id="true_unlog_button">Deslogar</button>
              <img class="unlog_img" src="unlog_img.png">
            </div>

            <div class="perfil_section" id="exclude_section">
              <p class="show_text" style="color: red; opacity: 1">Cuidado!</p>
              <p class="exclude_text">Ao clicar no botão abaixo, você estará apagando o seu usuário. 
                Tenha certeza de que quer excluir seu perfil ao clicar no botão a seguir</p>
              <button class="false_exclude_button" id="false_exclude_button">Excluir minha conta</button>
            </div>

          </div>

        </div>

      </div>

      <div class="final_warning" id="final_warning">
        <div class="final_warning_content">
          <button class="x_button" id="x_button">✕</button>
          <p>Tem certeza mesmo que quer excluir sua conta?</p>
          <div class="warning_buttons">
            <button class="cancel_button" id="cancel_button">Cancelar</button>
            <button class="confirm_button" id="confirm_button">Sim, tenho certeza</button>
          </div>
        </div>
      </div>


      <script src="perfil_script.js"></script>
    </body>
  </html>