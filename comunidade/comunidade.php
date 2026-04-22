<?php 

session_start(); 

?> 
<!DOCTYPE html> 
<html> 
  <head> 
    <title>Página de Comunidade</title> 
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <link rel="stylesheet" href="com_styles.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer"/> </head> 
  <body> 

    <div class="header_div"> 
      <div class="com_left_div"> 
        <button class="com_return_button"><i class="fa-solid fa-house"></i><strong>Menu</strong></button> 
        <button class="com_loja_button"><i class="fa-solid fa-bag-shopping"></i><strong>Loja</strong></button> 
      </div> <h1 class="header_title"><strong>Comunidade</strong></h1> 
      
        <div class="com_perfil_div"> 

            <?php

            if (isset($_SESSION['username'])): ?> 

              <button class="menu_button_profile"><i class="fa-solid fa-person"></i> 
              <strong><?php echo htmlspecialchars($_SESSION['username']);?></strong> </button> 

            <?php else: ?>

              <button class="com_sign_button"><i class="fa-solid fa-address-card"></i><strong>Cadastro</strong></button> 
              <button class="com_log_button"><i class="fa-solid fa-user"></i><strong>Login</strong></button> 

            <?php endif; 
            
            ?> 
        </div> 
      </div> 

        <div class="body_div"> 
          <?php if (isset($_SESSION['username']) && ($_SESSION['email'])): ?> 

            <div class="logged_div"> 

              <button class="post_button" id="post_button">

                <i class="fa-solid fa-plus"></i>
                <i class="fa-solid fa-comment"></i>

              </button> 

              <div class="make_post_div">

                <button class="make-post_cancel" id="make_post_cancel">✕</button>
                <form action="make_post.php" method="POST" class="make_post_form">
                  <textarea class="make_post_input" maxlength="500" placeholder="Escreva um pensamento..." name='conteudo'></textarea>
                  <button type="submit" class="make_post_confirm" id="make_post_confirm">Postar</button>
                </form>

              </div>

                <div class="post_div"> 
                  
                  <?php 
                  
                    $conn = mysqli_connect('localhost:3307', 'root', '', 'personnalite'); 
                  
                    if ($conn->connect_error) { 
                      die("Erro de conexão: " . mysqli_connect_error()); 
                    } 
                    $sql = "SELECT u.username, p.id_post, p.conteudo, p.data_post, p.likes, p.reposts FROM posts p 
                            INNER JOIN usuarios u ON p.id_usuario = u.id_usuario 
                            ORDER BY p.data_post DESC LIMIT 4"; 
                  
                    $result = $conn->query($sql); if ($result->num_rows > 0) { 
                      while ($row = $result->fetch_assoc()) {
                        echo '<div class="actual_post">'; echo '<header>' . htmlspecialchars($row['username']) . '</header>'; 
                        echo '<p>' . nl2br(htmlspecialchars($row['conteudo'])) . '</p>'; 
                        echo "<button class='like_button' data-id=" . $row['id_post'] . "><i class='fa-solid fa-heart'></i>" . $row['likes'] . "</button>"; 
                        echo "<button class='repost_button' data-id='" . $row['id_post'] . "'><i class='fa-solid fa-share'></i>" . $row['reposts'] . "</button>"; 
                        echo "<span class='data_post'>" . $row['data_post'] . "</span>"; echo "</div>"; } } 
                        
                    ?> 
                  
                </div> 
            
              </div> 
                
              <?php else: ?> 
                  
              <div class="main_content">
                <div class="com_unlog_div">
                  <h2 class="com_unlog_header">Conecte-se a outros usuários.</h2>
                  <p style = "text-align: center; margin: 10px">"Sucesso é um esporte coletivo. 
                    Demonstre gratidão a todos os que colaboram com suas vitórias.." - <strong>Carlos Hilsdorf</strong></p>
                  <p style = "text-align: center; margin: 10px">Descubra a força da comunidade <strong>Personnalité!</strong> 
                  Conecte-se com pessoas que compartilham seu interesse por moda, estilo e expressão pessoal. Troque ideias, 
                  inspire-se com looks criativos e participe de conversas que celebram a sua autenticidade. 
                  É só se cadastrar, e se já faz parte da comunidade, 
                  fazer login e mergulhar nesse espaço feito para quem ama se expressar. 
                  Aqui, você não apenas mostra seu estilo, mas também encontra apoio e inspiração todos os dias.</p>
                  <button class="com_unlog_button_sign"><i class="fa-solid fa-address-card"></i><strong>Cadastro</strong></button>
                  <button class="com_unlog_button_login"><i class="fa-solid fa-user"></i><strong>Login</strong></button>

                </div>

                 <div class ="com_unlog_video_div">
                  <video class="com_unlog_menu_video" autoplay loop muted playsinline>
                    <source src="com_unlog_video.mp4" type="video/mp4">
                    Tipo de vídeo não suportado pelo seu navegador.
                  </video>
                </div>
              </div>

                <?php endif; ?> 
              
              </div>

        <script src="com_script.js"></script> 

      </body> 
</html>