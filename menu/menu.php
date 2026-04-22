<?php

session_start();

?>

<!DOCTYPE html>
<html>
  <head>
    <title>Menu Personnalité</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="menu_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
  </head>
  <body>

    <div class="header_div">

      <div class="left_buttons">
        <button class="menu_button_loja"><i class="fa-solid fa-bag-shopping"></i><strong>Loja</strong></button>
        <button class="menu_button_com"><i class="fa-solid fa-user-group"></i><strong>Comunidade</strong></button>
      </div>

      <h1 class="header_title"><strong>Personnalité</strong></h1>

      <div class="right_buttons">
        <?php if (isset($_SESSION['username'])): ?>
            <button class="menu_button_profile">
              <i class="fa-solid fa-person"></i>
              <strong><?php echo htmlspecialchars($_SESSION['username']);?></strong>
            </button>
        <?php else: ?>
          <button class="menu_button_sign"><i class="fa-solid fa-address-card"></i><strong>Cadastro</strong></button>
          <button class="menu_button_log"><i class="fa-solid fa-user"></i><strong>Login</strong></button>
        <?php endif; ?>
      </div>

    </div>

      <?php if (isset($_SESSION['username'])): ?>
        <div class="main_content">
          <div class="presentation_div">
            <h2 class="presentation_header">Você é você. Complete o seu.</h2>
            <p style="text-align:center; margin:10px">"Elegância é como o estilo, não se pode comprar. 
              É o seu gosto pela arte, a maneira como se movimenta. Você não precisa de dinheiro para ser elegante porque isso vem de dentro." - <strong>Carolina Herrera</strong></p>
            <p style="text-align:center; margin:10px">Pronto, agora é só aproveitar tudo de bom que o <strong>Personnalité</strong> tem a oferecer. Visite a comunidade e
            veja quais as últimas postagens de usuários da plataforma, ou visite a loja e descubra qual pode ser o seu próximo investimento. Seja você.</p>
            <button class="presentation_button_com"><i class="fa-solid fa-user-group"></i><strong>Comunidade</strong></button>
            <button class="presentation_button_loja"><i class="fa-solid fa-bag-shopping"></i><strong>Loja</strong></button>
          </div>

          <div class="video_div">
            <video class="menu_video" autoplay loop muted playsinline>
              <source src="log_video.mp4" type="video/mp4">
              Tipo de vídeo não suportado pelo seu navegador.
            </video>
          </div>
        </div>
      <?php else: ?>
        <div class="main_content">
          <div class="presentation_div">
            <h2 class="presentation_header">Seja original, seja sua personalidade.</h2>
            <p style="text-align:center; margin:10px">"A personalidade criadora deve pensar e julgar por si mesma, 
              porque o progresso moral da sociedade depende exclusivamente da sua independência." - <strong>Albert Einstein</strong></p>
            <p style="text-align:center; margin:10px">Encontre a sua nova personalidade aqui no <strong>Personnalité</strong>. Interaja
            com outros entusiastas de moda e visual e mostre ao mundo quem você realmente é. É só fazer seu cadastro clicando no botão
            no topo da página. Ou se já tem uma conta, fazer o login, e aproveitar todo o bem que se expressar pode fazer para você.</p>
            <button class="presentation_button_sign"><i class="fa-solid fa-address-card"></i><strong>Cadastro</strong></button>
            <button class="presentation_button_login"><i class="fa-solid fa-user"></i><strong>Login</strong></button>
          </div>

          <div class="video_div">
            <video class="menu_video" autoplay loop muted playsinline>
              <source src="unlog_video.mp4" type="video/mp4">
              Tipo de vídeo não suportado pelo seu navegador.
            </video>
          </div>
        </div>
      <?php endif; ?>

    <script src="menu_script.js"></script>
  </body>
</html>