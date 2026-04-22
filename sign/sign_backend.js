const form = document.querySelector('.sign_form');
const errorDiv = document.getElementById('error_message');

form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(form);

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            window.location.href = data.redirect;
        } else {
            errorDiv.textContent = data.message;
        }

    } catch (err) {
        errorDiv.textContent = 'Ocorreu um erro no envio. Tente novamente.';
        console.error(err);
    }
});
