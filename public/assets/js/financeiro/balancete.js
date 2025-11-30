// Financeiro - Balancete - carregamento e visualização de dados contabilísticos

// Carrega resumo do balancete
async function carregarBalancete() {
  try {
    const res = await fetch(
      "/StartBoost/app/controllers/controllerbalancete.php?action=resumo"
    );
    const data = await res.json();

    document.querySelector(
      "#ativo-total"
    ).textContent = `€${data.ativo_total.toLocaleString()}`;
    document.querySelector(
      "#capitais-proprios"
    ).textContent = `€${data.capitais_proprios.toLocaleString()}`;
    document.querySelector(
      "#passivo-total"
    ).textContent = `€${data.passivo_total.toLocaleString()}`;
    document.querySelector("#roi").textContent = `${data.roi}%`;
    document.querySelector(
      "#vendas"
    ).textContent = `€${data.volume_vendas.toLocaleString()}`;
    document.querySelector(
      "#compras"
    ).textContent = `€${data.volume_compras.toLocaleString()}`;
    document.querySelector(
      "#depositos"
    ).textContent = `€${data.depositos_bancarios.toLocaleString()}`;
    document.querySelector(
      "#pessoal"
    ).textContent = `€${data.gastos_pessoal.toLocaleString()}`;
  } catch (e) {}
}

// Carrega gráfico de balancete
async function carregarGraficoBalancete() {
  try {
    const res = await fetch(
      "/StartBoost/app/controllers/controllerbalancete.php?action=grafico"
    );
    const data = await res.json();

    // Extrai valores do JSON
    const chartData = [
      data["Ativo Total"],
      data["Capitais Próprios"],
      data["Passivo Total"],
      data["Vendas"],
      data["Compras"],
      data["Depósitos"],
      data["Gastos Pessoal"],
    ];

    const options = {
      chart: { type: "bar", height: 380 },
      series: [{ name: "Valores", data: chartData }],
      xaxis: {
        categories: [
          "Ativo Total",
          "Capitais Próprios",
          "Passivo Total",
          "Vendas",
          "Compras",
          "Depósitos",
          "Gastos Pessoal",
        ],
      },
    };

    const chart = new ApexCharts(
      document.querySelector("#balancete-chart"),
      options
    );
    chart.render();
  } catch (e) {}
}

// Carrega tabela de balancete
async function carregarTabelaBalancete() {
  try {
    const res = await fetch(
      "/StartBoost/app/controllers/controllerbalancete.php?action=tabela"
    );
    const data = await res.json();

    const gridDiv = document.querySelector("#grid-balancete");

    const columnDefs = [
      { headerName: "Conta", field: "Conta" },
      { headerName: "Descrição", field: "Descricao" },
      { headerName: "Débito", field: "TotalADebito" },
      { headerName: "Crédito", field: "TotalACredito" },
      { headerName: "Saldo Período", field: "SaldoPeriodo" },
    ];

    new agGrid.Grid(gridDiv, {
      columnDefs,
      rowData: data,
      pagination: true,
      domLayout: "autoHeight",
      defaultColDef: { resizable: true, sortable: true },
    });
  } catch (e) {}
}

document.addEventListener("DOMContentLoaded", () => {
  carregarBalancete();
  carregarGraficoBalancete();
  carregarTabelaBalancete();
});
