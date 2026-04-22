document.addEventListener("DOMContentLoaded", function() {
    const backToStoreButton = document.querySelector(".loja_return_button");
    if (backToStoreButton) {
        backToStoreButton.addEventListener("click", () => {
            window.location.href = "../loja/loja.php";
        });
    }
});
