document.addEventListener('DOMContentLoaded', () => {
    const draggableItems = document.querySelectorAll('.color-item');
    const dropZones = document.querySelectorAll('.drop-zone');
    const msg = document.getElementById('msg');

    draggableItems.forEach(item => {
        item.addEventListener('dragstart', e => {
            e.dataTransfer.setData('text/plain', item.dataset.color);
            setTimeout(() => item.classList.add('hide'), 0);
        });
    });

    dropZones.forEach(zone => {
        zone.addEventListener('dragenter', e => {
            e.preventDefault();
            zone.classList.add('hover');
        });

        zone.addEventListener('dragover', e => e.preventDefault());

        zone.addEventListener('dragleave', () => zone.classList.remove('hover'));

        zone.addEventListener('drop', e => {
            e.preventDefault();
            zone.classList.remove('hover');

            const draggedColor = e.dataTransfer.getData('text/plain');
            const dropColor = zone.dataset.color;

            if (zone.children.length === 0 && draggedColor === dropColor) {
                const draggedEl = document.querySelector(
                    `.color-item[data-color="${draggedColor}"]`
                );

                zone.appendChild(draggedEl);
                draggedEl.classList.remove('hide');
                draggedEl.setAttribute('draggable', 'false');
                zone.classList.add('correct');

                checkCompletion();
            }
        });
    });

    function checkCompletion() {
        const correctCount = document.querySelectorAll('.drop-zone.correct').length;

        if (correctCount === dropZones.length) {
            msg.textContent = "Ótimo trabalho! Você ganhou 1 estrela ⭐";

            fetch("concluir_atividade.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ atividade: "cores" })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    msg.textContent = "Parabéns! Você ganhou 1 estrela ⭐";
                    setTimeout(() => {
                        window.location.href = "painel_aluno.php";
                    }, 2000); 
                } else {
                    msg.textContent = "Erro: " + data.error;
                }
            })
            .catch(err => {
                console.error("Erro FETCH:", err);
                msg.textContent = "Falha de comunicação com o servidor.";
            });
        }
    }
});
