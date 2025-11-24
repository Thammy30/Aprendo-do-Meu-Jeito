document.addEventListener("DOMContentLoaded", () => {

    const board = document.getElementById("board");
    const msg = document.getElementById("msg");

    const images = [
        "🐶", "🐶",
        "🐱", "🐱",
        "🐠", "🐠",
        "🐰", "🐰",
        "🦊", "🦊",
        "🐸", "🐸"
    ];

    images.sort(() => Math.random() - 0.5);

    let firstCard = null;
    let secondCard = null;
    let lock = false;
    let pairsFound = 0;

    images.forEach(symbol => {
        const card = document.createElement("div");
        card.classList.add("card");
        card.dataset.symbol = symbol;

        const img = document.createElement("div");
        img.style.fontSize = "60px";
        img.textContent = symbol;
        card.appendChild(img);

        card.addEventListener("click", () => {

            if (lock || card.classList.contains("revealed")) return;

            card.classList.add("revealed");

            if (!firstCard) {
                firstCard = card;
            } else {
                secondCard = card;
                lock = true;

                setTimeout(() => {
                    if (firstCard.dataset.symbol === secondCard.dataset.symbol) {
                        pairsFound++;

                        if (pairsFound === 6) finishGame();

                    } else {
                        firstCard.classList.remove("revealed");
                        secondCard.classList.remove("revealed");
                    }

                    firstCard = null;
                    secondCard = null;
                    lock = false;

                }, 800);
            }
        });

        board.appendChild(card);
    });

    function finishGame() {
        msg.textContent = "Parabéns! Você concluiu o jogo 🎉 Ganhou 1 estrelinha ⭐";

        fetch("concluir_atividade.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({ atividade: "memoria" })
        })
        .then(r => r.json())
        .then(res => {
            if (!res.success) {
                msg.textContent = "Jogo concluído, mas houve erro ao registrar estrela.";
            }
        });
    }

});
