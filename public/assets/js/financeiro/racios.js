
async function carregarRacios() {
  try {
    const res = await fetch(
      "/StartBoost/app/controllers/controllerracios.php?action=cards"
    );
    const data = await res.json();

    if (data.erro) {
      return;
    }

    document.querySelector(
      "#rentabilidade-cp"
    ).textContent = `${data.rentabilidade_cp.toLocaleString()}%`;
    document.querySelector(
      "#rentabilidade-ativos"
    ).textContent = `${data.rentabilidade_ativos.toLocaleString()}%`;
    document.querySelector("#liquidez-geral").textContent =
      data.liquidez_geral.toLocaleString();
    document.querySelector(
      "#autonomia-financeira"
    ).textContent = `${data.autonomia_financeira.toLocaleString()}%`;
  } catch (e) {}
}

document.addEventListener("DOMContentLoaded", () => {
  carregarRacios();
});
