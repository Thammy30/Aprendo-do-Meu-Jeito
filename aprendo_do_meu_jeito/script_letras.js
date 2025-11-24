document.addEventListener("DOMContentLoaded", () => {

    const letters = document.querySelectorAll(".letter-item");
    const drops = document.querySelectorAll(".drop-zone");
    const msg = document.getElementById("msg");

    letters.forEach(l => {
        l.addEventListener("dragstart", e => {
            e.dataTransfer.setData("text/plain", l.dataset.letter);
            setTimeout(() => l.classList.add("hide"), 0);
        });

        l.addEventListener("dragend", e => {
            l.classList.remove("hide");
        });
    });

    drops.forEach(zone => {

        zone.addEventListener("dragover", e => e.preventDefault());
        zone.addEventListener("dragenter", () => zone.classList.add("hover"));
        zone.addEventListener("dragleave", () => zone.classList.remove("hover"));

        zone.addEventListener("drop", e => {
            e.preventDefault();
            zone.classList.remove("hover");

            const dragged = e.dataTransfer.getData("text/plain");

            if (zone.dataset.letter === dragged) {

                zone.classList.add("correct");

                const item = document.querySelector(`[data-letter='${dragged}']`);
                if (item) item.remove();

                const letraDiv = document.createElement("div");
                letraDiv.classList.add("letter-on-drop");
                letraDiv.textContent = dragged;
                zone.appendChild(letraDiv);

                checkCompletion();
            }
        });
    });

    function checkCompletion() {
        const completed = document.querySelectorAll(".drop-zone.correct").length;

        if (completed === drops.length) {
            msg.textContent = "Muito bem! Você completou a atividade! ⭐";

            fetch("concluir_atividade.php", {
                method: "POST",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify({ atividade: "letras" })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    msg.textContent = "Parabéns! Você ganhou 1 estrelinha ⭐";
                    setTimeout(() => {
                        window.location.href = "painel_aluno.php";
                    }, 2000);
                } else {
                    msg.textContent = "Erro: " + data.error;
                }
            });
        }
    }

});
