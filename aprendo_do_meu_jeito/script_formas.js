document.addEventListener('DOMContentLoaded', () => {

  const items = document.querySelectorAll('.shape-item');
  const drops = document.querySelectorAll('.drop-zone');
  const msg = document.getElementById('msg');

  let index = 0;

  function marcarForma() {
    if (index < drops.length) {
      const drop = drops[index];
      const shape = drop.dataset.shape;

      drop.innerHTML = `<strong>${shape}</strong>`;
      drop.classList.add('correct');
      drop.dataset.filled = shape;

      const el = Array.from(items).find(i => i.dataset.shape === shape);
      if (el) el.setAttribute('draggable', 'false');

      msg.textContent = `Forma preenchida: ${shape}`;
      index++;
    } else {
      msg.textContent = "Muito bem! Atividade concluída ⭐";

      fetch("concluir_atividade.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({ atividade: "formas" })
      })
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          msg.textContent = "Atividade concluída! ⭐ Redirecionando...";
          setTimeout(() => window.location.href = "painel_aluno.php", 1500);
        } else {
          msg.textContent = "Erro: " + data.error;
        }
      })
      .catch(() => {
        msg.textContent = "Falha ao salvar progresso.";
      });

      clearInterval(intervalId);
    }
  }
  const intervalId = setInterval(marcarForma, 2000);

});
