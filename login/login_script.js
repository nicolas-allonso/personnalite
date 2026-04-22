const form = document.getElementById('loginForm');
const msg = document.getElementById('message');

form.addEventListener('submit', e => {

  e.preventDefault();
  msg.textContent = '';
  const email = form.email.value.trim();
  const password = form.password.value.trim();

  if (!email || !password) {
    msg.textContent = 'Preencha todos os campos.';
    return;
  }

  fetch('login.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({email, password}) 
  })
  .then(r => r.json())
  .then(data => {
    if (data.status === 'sucesso') {
      msg.style.color = 'green';
      msg.textContent = data.mensagem;
      setTimeout(() => {
        if (data.redirect) {
          window.location.href = data.redirect;
        } else {
          window.location.href = '../menu/menu.php';
        }
      }, 1000);
    } else {
      msg.style.color = 'red';
      msg.textContent = data.mensagem;
    }
  })
  .catch (err => {
    msg.textContent = 'Erro na comunicação com o servidor.';
  });

});
