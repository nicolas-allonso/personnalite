const loja_button = document.querySelector('.menu_button_loja');
const community_button = document.querySelector('.menu_button_com');
const sign_button = document.querySelector('.menu_button_sign');
const login_button = document.querySelector('.menu_button_log');
const profile_button = document.querySelector('.menu_button_profile');
const p_sign_button = document.querySelector('.presentation_button_sign');
const p_login_button = document.querySelector('.presentation_button_login');
const p_com_button = document.querySelector('.presentation_button_com');
const p_loja_button = document.querySelector('.presentation_button_loja');

loja_button.addEventListener('click', () => {
  window.location.href = '../loja/loja.php';
});

community_button.addEventListener('click', () => {
  window.location.href = '../comunidade/comunidade.php';
});

if (sign_button) {
  sign_button.addEventListener('click', () => {
    window.location.href = '../sign/sign.html';
  });
  p_sign_button.addEventListener('click', () => {
    window.location.href = '../sign/sign.html';
  });
}

if (login_button) {
  login_button.addEventListener('click', () => {
    window.location.href = '../login/login.html';
  });
  p_login_button.addEventListener('click', () => {
    window.location.href = '../login/login.html';
  });
}

if (profile_button) {
    profile_button.addEventListener('click', () => {
    window.location.href = '../perfil/perfil.php';
  });
    p_com_button.addEventListener('click', () => {
      window.location.href= '../comunidade/comunidade.php';
  });
    p_loja_button.addEventListener('click', () => {
      window.location.href= '../loja/loja.php';
  });
}

