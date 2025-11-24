document.addEventListener("DOMContentLoaded", () => {

    const seletor = document.getElementById("historia");
    const texto = document.getElementById("texto");
    const audio = document.getElementById("audio");
    const msg = document.getElementById("msg");

    const historias = {
        1: { texto: `<h3>O Passarinho que Não Sabia Cantar</h3>
                     <p>Tom era um passarinho que não conseguia cantar como os outros.</p>
                     <p>Mas um dia descobriu que sua voz única era especial!</p>`,
             audio: "audio/passarinho.mp3" },

        2: { texto: `<h3>O Peixinho Brilhante</h3>
                     <p>Tico era um peixinho que brilhava no fundo do mar.</p>
                     <p>Ele iluminava o caminho para todos os amigos marinhos.</p>`,
             audio: "audio/peixinho.mp3" },

        3: { texto: `<h3>A Aventura da Borboletinha Azul</h3>
                     <p>Tina adorava explorar novas flores pelo jardim.</p>
                     <p>Em cada voo, encontrava novos amigos e aventuras.</p>`,
             audio: "audio/borboletinha.mp3" },

        4: { texto: `<h3>O Cachorrinho Corajoso</h3>
                     <p>Bolinha tinha medo do escuro, mas ajudou seu amigo mesmo assim.</p>
                     <p>Ele descobriu que coragem é fazer o bem, mesmo com medo.</p>`,
             audio: "audio/cachorrinho.mp3" },

        5: { texto: `<h3>O Gatinho e as Cores</h3>
                     <p>Lico encontrou flores coloridas no jardim.</p>
                     <p>Ele aprendeu cores brincando e explorando.</p>`,
             audio: "audio/gatinho.mp3" }
    };

    function carregar() {
        const id = seletor.value;
        texto.innerHTML = historias[id].texto;
        audio.src = historias[id].audio;
        msg.textContent = "";
    }

    audio.addEventListener("ended", () => {

        fetch("concluir_atividade.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ atividade: "leitura" })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                msg.textContent = "História concluída! Você ganhou 1 estrelinha ⭐";
            } else {
                msg.textContent = "Erro ao registrar: " + data.error;
            }
        });
    });

    seletor.addEventListener("change", carregar);

    carregar();

});
