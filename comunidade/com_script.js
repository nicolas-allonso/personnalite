const com_loja_button = document.querySelector('.com_loja_button');
const com_return_button = document.querySelector('.com_return_button');
const com_sign_button = document.querySelector('.com_sign_button');
const com_log_button = document.querySelector('.com_log_button');
const com_unlog_sign_button = document.querySelector('.com_unlog_button_sign');
const com_unlog_log_button = document.querySelector('.com_unlog_button_login');
const profile_button = document.querySelector('.menu_button_profile');

com_loja_button.addEventListener ('click', () => {
  window.location.href = '../loja/loja.php';
});

com_return_button.addEventListener ('click', () => {
  window.location.href = '../menu/menu.php';
});

if (profile_button) {
  profile_button.addEventListener('click', () => {
    window.location.href = '../perfil/perfil.php';
  });
};

if (com_sign_button) {
  com_sign_button.addEventListener('click', () => {
    window.location.href = '../sign/sign.html';
  });
  com_unlog_sign_button.addEventListener('click', () => {
    window.location.href = '../sign/sign.html';
  });
}

if (com_log_button) {
  com_log_button.addEventListener('click', () => {
    window.location.href = '../login/login.html';
  });
  com_unlog_log_button.addEventListener('click', () => {
    window.location.href = '../sign/sign.html';
  });
}

// SEÇÃO referente ao botão de dar likes ou reposts

const postDiv = document.querySelector('.post_div');

if (postDiv) {
    postDiv.addEventListener('click', e => {
        const btn = e.target.closest('button');
        if (!btn) return;

        if (btn.classList.contains('like_button') || btn.classList.contains('repost_button')) {
            const action = btn.classList.contains('like_button') ? 'like' : 'repost';
            const postId = btn.getAttribute('data-id');

            fetch('update_post.php', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({
                  action: action,
                  id: postId
              })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    if(action === 'like') btn.innerHTML = `<i class="fa-solid fa-heart"></i> ${data.likes}`;
                    else btn.innerHTML = `<i class="fa-solid fa-share"></i> ${data.reposts}`;
                }
            })
            .catch(err => console.error(err));
        }
    });
}

const postButton = document.getElementById('post_button');
const makePostDiv = document.querySelector('.make_post_div');
const cancelButton = document.getElementById('make_post_cancel');

if (postButton && makePostDiv && cancelButton) {
  postButton.addEventListener('click', () => {
    document.body.classList.add('active');
    makePostDiv.classList.add('active');
  });

  cancelButton.addEventListener('click', () => {
    document.body.classList.remove('active');
    makePostDiv.classList.remove('active');
  });
}