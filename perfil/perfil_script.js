// Botões pertencentes a <div> de botões
const myprofile_button = document.getElementById('profile_button');
const project_button = document.getElementById('project_button');
const post_button = document.getElementById('post_button');
const cart_button = document.getElementById('cart_button');
const unlog_button = document.getElementById('unlog_button');
const exclude_button = document.getElementById('exclude_button');
const menu_button = document.getElementById('menu_button');

// Função para definir qual seção está sendo mostrada

function showSection(activeSection) {

  const sections = document.querySelectorAll('.perfil_section')

  sections.forEach(section => {
    section.classList.remove('active');
  });

  activeSection.classList.add('active');

};

// Variáveis para definir o conteúdo a ser exibido pela <div> 'perfil_show'
const default_section = document.getElementById('default_section');
const myprofile_section = document.getElementById('myprofile_section');
const project_section = document.getElementById('project_section');
const post_section = document.getElementById('post_section');
const cart_section = document.getElementById('cart_section');
const unlog_section = document.getElementById('unlog_section');
const exclude_section = document.getElementById('exclude_section');


myprofile_button.addEventListener('click', () => {
  showSection(myprofile_section);
});

project_button.addEventListener('click', () => {
  showSection(project_section);
});

post_button.addEventListener('click', () => {
  showSection(post_section);
});

cart_button.addEventListener('click', () => {
  showSection(cart_section);
});

unlog_button.addEventListener('click', () => {
  showSection(unlog_section);
});

menu_button.addEventListener('click', () => {
  window.location.href = '../menu/menu.php';
});

// Botão que realmente desloga o usuário

const true_unlog_button = document.getElementById('true_unlog_button');

true_unlog_button.addEventListener('click', () => {
  window.location.href = 'logout.php';
});

// Botão que muda a tela para a de exclusão da conta

exclude_button.addEventListener('click', () => {
  showSection(exclude_section);
})

// Botão que dá início ao processo de exclusão do usuário

const false_exclude_button = document.getElementById('false_exclude_button');
const final_warning = document.getElementById('final_warning');
const exclude_x_button = document.getElementById('x_button');
const exclude_cancel_button = document.getElementById('cancel_button');
const exclude_confirm_button = document.getElementById('confirm_button');

false_exclude_button.addEventListener('click', () => {
  final_warning.classList.add('true');
});

[exclude_x_button, exclude_cancel_button].forEach(btn => {
  btn.addEventListener('click', () => {
    final_warning.classList.remove('true');
  });
});

exclude_confirm_button.addEventListener('click', () => {
  window.location.href = 'exclude.php';
});

// SEÇÃO para a recarga da carteira

document.getElementById('walletForm').addEventListener('submit', async function(e) {
  e.preventDefault();

  const formData = new FormData(this);

  const resposta = await fetch('recharge.php', {
    method: 'POST',
    body: formData
  });

  const resultado = await resposta.text();

  const msg = document.getElementById('walletMessage');
  msg.textContent = resultado;
  msg.style.color = 'green';
  msg.style.fontWeight = 'bold';

  setTimeout(() => location.reload(), 2000);
});

// SEÇÃO dedicada a projetos

const formProjeto = document.getElementById('formProjeto');
const listaProjetos = document.getElementById('listaProjetos');
const btnVerMais = document.getElementById('btnVerMais');

let offsetProjeto = 0;

async function carregarProjetos() {
  const formData = new FormData();
  formData.append('acao', 'listar');
  formData.append('offset', offsetProjeto);

  const resposta = await fetch('projetos.php', { method: 'POST', body: formData });
  const projetos = await resposta.json();

  if (projetos.length > 0) {
    projetos.forEach(p => {
      const div = document.createElement('div');
      div.className = 'actual_post';
      div.innerHTML = `
        <header>${p.titulo}</header>
        <p>${p.descricao || 'Sem descrição.'}</p>
        <p><strong>Status:</strong> ${p.status}</p>
        <span class="data_post">${p.data_criacao}</span>
        <div style="margin-top:10px;">
          <button class="insert_button" onclick="editarProjeto(${p.id_projeto}, '${p.titulo.replace(/'/g,"&#39;")}', '${(p.descricao || '').replace(/'/g,"&#39;")}', '${p.status}')">Editar</button>
          <button class="insert_button" style="background-color:red" onclick="excluirProjeto(${p.id_projeto})">Excluir</button>
        </div>
      `;
      listaProjetos.appendChild(div);
    });

    offsetProjeto++;
    btnVerMais.style.display = 'inline-block';

    listaProjetos.scrollTop = listaProjetos.scrollHeight;
  } else if (offsetProjeto === 0) {
    listaProjetos.innerHTML = '<p>Você ainda não criou nenhum projeto.</p>';
  } else {
    btnVerMais.style.display = 'none';
  }
}

formProjeto.addEventListener('submit', async e => {
  e.preventDefault();
  const formData = new FormData(formProjeto);
  formData.append('acao', 'criar');

  const resposta = await fetch('projetos.php', { method: 'POST', body: formData });
  const texto = await resposta.text();

  alert(texto);
  formProjeto.reset();
  listaProjetos.innerHTML = '';
  offsetProjeto = 0;
  carregarProjetos();
});

btnVerMais.addEventListener('click', carregarProjetos);

async function editarProjeto(id, titulo, descricao, status) {
  const novoTitulo = prompt("Novo título:", titulo);
  if (novoTitulo === null) return;
  const novaDesc = prompt("Nova descrição:", descricao);
  if (novaDesc === null) return;
  const novoStatus = prompt("Novo status (Privado / Completo / A venda):", status);
  if (novoStatus === null) return;

  const formData = new FormData();
  formData.append('acao', 'editar');
  formData.append('id_projeto', id);
  formData.append('titulo', novoTitulo);
  formData.append('descricao', novaDesc);
  formData.append('status', novoStatus);

  const resp = await fetch('projetos.php', { method: 'POST', body: formData });
  const txt = await resp.text();
  alert(txt);
  listaProjetos.innerHTML = '';
  offsetProjeto = 0;
  carregarProjetos();
}

async function excluirProjeto(id) {
  if (!confirm("Tem certeza que deseja excluir este projeto?")) return;

  const formData = new FormData();
  formData.append('acao', 'excluir');
  formData.append('id_projeto', id);

  const resp = await fetch('projetos.php', { method: 'POST', body: formData });
  const txt = await resp.text();
  alert(txt);
  listaProjetos.innerHTML = '';
  offsetProjeto = 0;
  carregarProjetos();
}

project_button.addEventListener('click', () => {
  showSection(project_section);
  listaProjetos.innerHTML = '';
  offsetProjeto = 0;
  carregarProjetos();
});
