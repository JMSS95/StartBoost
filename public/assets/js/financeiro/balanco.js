async function carregarCards() {
  try {
    const res = await fetch(
      "/StartBoost/app/controllers/controllerbalanco.php?action=cards"
    );
    const data = await res.json();

    if (data.erro) {
      return;
    }

    document.querySelector(
      "#ativo-ncorrente"
    ).textContent = `€${data.ativo_nao_corrente.toLocaleString()}`;
    document.querySelector(
      "#ativo-corrente"
    ).textContent = `€${data.ativo_corrente.toLocaleString()}`;
    document.querySelector(
      "#passivo-ncorrente"
    ).textContent = `€${data.passivo_nao_corrente.toLocaleString()}`;
    document.querySelector(
      "#passivo-corrente"
    ).textContent = `€${data.passivo_corrente.toLocaleString()}`;
  } catch (e) {}
}

document.addEventListener("DOMContentLoaded", () => {
  carregarCards();
});
