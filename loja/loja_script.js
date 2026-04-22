document.addEventListener('DOMContentLoaded', function() {
    const backToMenuButton = document.querySelector('.loja_return_button');
    if (backToMenuButton) {
        backToMenuButton.addEventListener('click', () => {
            window.location.href = '../menu/menu.php';
        });
    }

    const postButton = document.getElementById('post_produto_button');
    const makePostDiv = document.getElementById('make_post_produto_div');
    const cancelButton = document.getElementById('make_post_produto_cancel');

    if (postButton && makePostDiv && cancelButton) {
        postButton.addEventListener('click', function() {
            makePostDiv.style.display = 'flex';
        });

        cancelButton.addEventListener('click', function() {
            makePostDiv.style.display = 'none';
        });
    }

    document.querySelectorAll('.produto_image').forEach(image => {
        image.addEventListener('click', function() {
            const wrapper = this.closest('.produto_image_wrapper');
            wrapper.classList.toggle('zoomed');
        });
    });

    document.querySelectorAll('.add_to_cart_button').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.id;
            
            fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id_produto=' + productId
            })
            .then(response => response.json().then(data => ({ status: response.status, body: data })))
            .then(result => {
                if (result.status === 401) {
                    alert('Você precisa estar logado para adicionar produtos ao carrinho.');
                } else if (result.body.success) {
                    alert(result.body.message);
                } else {
                    alert('Erro ao adicionar ao carrinho: ' + result.body.message);
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Ocorreu um erro de comunicação com o servidor.');
            });
        });
    });
});
