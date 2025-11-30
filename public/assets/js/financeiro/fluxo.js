async function carregarFluxo() {
  try {
    const res = await fetch(
      "/StartBoost/app/controllers/controllerfluxo.php?action=cards"
    );

    const data = await res.json();

    if (data.erro) {
      return;
    }

    document.querySelector(
      "#fluxo-operacional"
    ).textContent = `€${data.fluxo_operacional.toLocaleString()}`;
    document.querySelector(
      "#fluxo-investimento"
    ).textContent = `€${data.fluxo_investimento.toLocaleString()}`;
    document.querySelector(
      "#fluxo-financiamento"
    ).textContent = `€${data.fluxo_financiamento.toLocaleString()}`;
    document.querySelector("#variacao-caixa").textContent =
      (data.variacao_caixa >= 0 ? "+€" : "-€") +
      Math.abs(data.variacao_caixa).toLocaleString();
  } catch (e) {}
}

document.addEventListener("DOMContentLoaded", () => {
  carregarFluxo();
});
