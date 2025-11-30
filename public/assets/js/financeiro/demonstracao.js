async function carregarDemonstracao() {
  try {
    const res = await fetch(
      "/StartBoost/app/controllers/controllerdemonstracao.php?action=cards"
    );
    const data = await res.json();

    if (data.erro) {
      return;
    }

    document.querySelector(
      "#total-rendimentos"
    ).textContent = `€${data.total_rendimentos.toLocaleString()}`;
    document.querySelector(
      "#total-gastos"
    ).textContent = `€${data.total_gastos.toLocaleString()}`;
    document.querySelector(
      "#resultados-ajuros"
    ).textContent = `€${data.resultado_antes_juros.toLocaleString()}`;
    document.querySelector(
      "#resultado-liquido"
    ).textContent = `€${data.resultado_liquido.toLocaleString()}`;
  } catch (e) {}
}

document.addEventListener("DOMContentLoaded", () => {
  carregarDemonstracao();
});
