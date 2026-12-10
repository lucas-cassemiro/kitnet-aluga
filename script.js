
function filtrar() {
    const busca = document
        .getElementById("busca")
        .value.toLowerCase();

    const preco = document
        .getElementById("preco")
        .value;

    const cards = document.querySelectorAll(".card");

    cards.forEach(card => {
        const local = card
            .dataset.local.toLowerCase();

        const valor = Number(card.dataset.preco);

        const correspondeLocal = local.includes(busca);

        const correspondePreco =
            preco === "" || valor <= Number(preco);

        card.style.display =
            correspondeLocal && correspondePreco
                ? "block"
                : "none";
    });
}