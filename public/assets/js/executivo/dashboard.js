
// Variáveis globais
let gridBalancete = null;
let gridBalanco = null;
let gridDemonstracao = null;
let gridFluxo = null;
let gridRacios = null;
let chartBalancete = null;

// Armazenar dados para inicialização posterior dos grids
let balanceteData = null;
let balancoData = null;
let demonstracaoData = null;
let fluxoData = null;
let raciosData = null;

// Função auxiliar para obter o ano selecionado
function getSelectedYear() {
  return window.DashboardYearFilter ? window.DashboardYearFilter.getYear() : new Date().getFullYear();
}

// Utilitários de formatação
function formatCurrency(value) {
  if (value === null || value === undefined || isNaN(value)) return "€0,00";
  return new Intl.NumberFormat("pt-PT", {
    style: "currency",
    currency: "EUR",
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(value);
}

// Formatação de números decimais
function formatNumber(value, decimals = 2) {
  if (value === null || value === undefined || isNaN(value)) return "0";
  return new Intl.NumberFormat("pt-PT", {
    minimumFractionDigits: decimals,
    maximumFractionDigits: decimals,
  }).format(value);
}

// Configuração de grids AG-Grid
const gridConfigs = {
  balancete: {
    columnDefs: [
      {
        field: "periodo",
        headerName: "Período",
        width: 120,
        filter: "agTextColumnFilter",
        sortable: true,
      },
      {
        field: "conta",
        headerName: "Conta",
        width: 120,
        filter: "agTextColumnFilter",
        sortable: true,
      },
      {
        field: "descricao",
        headerName: "Descrição",
        flex: 2,
        filter: "agTextColumnFilter",
        sortable: true,
      },
      {
        field: "debito",
        headerName: "Débito",
        width: 150,
        valueFormatter: (params) => formatCurrency(params.value),
        cellClass: "text-end",
        filter: "agNumberColumnFilter",
        sortable: true,
      },
      {
        field: "credito",
        headerName: "Crédito",
        width: 150,
        valueFormatter: (params) => formatCurrency(params.value),
        cellClass: "text-end",
        filter: "agNumberColumnFilter",
        sortable: true,
      },
      {
        field: "saldo",
        headerName: "Saldo",
        width: 150,
        valueFormatter: (params) => formatCurrency(params.value),
        cellClass: (params) =>
          params.value >= 0
            ? "text-end text-success fw-bold"
            : "text-end text-danger fw-bold",
        filter: "agNumberColumnFilter",
        sortable: true,
      },
    ],
    defaultColDef: {
      resizable: true,
      sortable: true,
      filter: true,
    },
  },
};

async function loadBalanceteData() {
  try {
    showLoading("balancete");

    const year = getSelectedYear();
    const response = await fetch(`api/dashboard/executivo?year=${year}`);

    const result = await response.json();

    if (!result.success) {
      throw new Error(result.message || "Erro ao carregar balancete");
    }

    // extrair indicadores_financeiros
    const data = result.data.indicadores_financeiros;

    // Guardar dados globalmente para uso posterior
    balanceteData = data.balancete;

    // Atualizar KPIs/Cards
    updateBalanceteKPIs(data.kpis);

    // Atualizar gráfico
    updateBalanceteChart(data.balancete);

    // Atualizar grid SE JÁ estiver inicializado
    if (gridBalancete) {
      gridBalancete.setGridOption("rowData", data.balancete);
    }

    hideLoading("balancete");
  } catch (error) {
    showError("balancete", error.message);
  }
}

function updateBalanceteKPIs(kpis) {

  const elVendas = document.getElementById("kpi-vendas");
  if (elVendas) {
    elVendas.textContent = formatCurrency(kpis.vendas || 0);
  }

  const elCustos = document.getElementById("kpi-custos");
  if (elCustos) {
    elCustos.textContent = formatCurrency(kpis.custos || 0);
  }

  const elDivReceber = document.getElementById("kpi-dividas-receber");
  if (elDivReceber) {
    elDivReceber.textContent = formatCurrency(kpis.dividas_receber || 0);
  }

  const elDivPagar = document.getElementById("kpi-dividas-pagar");
  if (elDivPagar) {
    elDivPagar.textContent = formatCurrency(kpis.dividas_pagar || 0);
  }

  const elDisp = document.getElementById("kpi-disponibilidades");
  if (elDisp) {
    elDisp.textContent = formatCurrency(kpis.disponibilidades || 0);
  }
}

function updateBalanceteChart(data) {
  if (!data || data.length === 0) {
    return;
  }

  const sortedData = [...data].sort((a, b) => {
    const contaA = parseInt(a.conta) || 0;
    const contaB = parseInt(b.conta) || 0;
    return contaA - contaB;
  });

  const categories = sortedData.map(
    (row) => `${row.conta} - ${row.descricao.substring(0, 25)}`
  );
  const debitos = sortedData.map((row) => parseFloat(row.debito) || 0);
  const creditos = sortedData.map((row) => parseFloat(row.credito) || 0);

  const chartOptions = {
    series: [
      {
        name: "Débito",
        data: debitos,
      },
      {
        name: "Crédito",
        data: creditos,
      },
    ],
    chart: {
      type: "bar",
      height: 400,
      toolbar: {
        show: true,
        tools: {
          download: true,
          selection: false,
          zoom: false,
          zoomin: false,
          zoomout: false,
          pan: false,
        },
      },
    },
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: "70%",
        dataLabels: {
          position: "top",
        },
      },
    },
    dataLabels: {
      enabled: false,
    },
    stroke: {
      show: true,
      width: 2,
      colors: ["transparent"],
    },
    xaxis: {
      categories: categories,
      labels: {
        rotate: -45,
        rotateAlways: true,
        style: {
          fontSize: "10px",
        },
      },
    },
    yaxis: {
      title: {
        text: "Valor (€)",
      },
      labels: {
        formatter: function (value) {
          return new Intl.NumberFormat("pt-PT", {
            style: "currency",
            currency: "EUR",
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
          }).format(value);
        },
      },
    },
    fill: {
      opacity: 1,
    },
    tooltip: {
      y: {
        formatter: function (value) {
          return formatCurrency(value);
        },
      },
    },
    colors: ["#206bc4", "#d63939"],
    legend: {
      position: "top",
      horizontalAlign: "right",
    },
  };

  const chartDiv = document.querySelector("#balancete-chart");
  if (chartDiv) {
    if (chartBalancete) {
      chartBalancete.destroy();
    }
    chartBalancete = new ApexCharts(chartDiv, chartOptions);
    chartBalancete.render();
  } else {
  }
}

function showLoading(tabId) {
  const container = document.querySelector(`#${tabId}-tab`);
  if (container) {
    const loadingDiv =
      container.querySelector(".loading-overlay") || createLoadingOverlay();
    container.style.position = "relative";
    container.appendChild(loadingDiv);
  }
}

function hideLoading(tabId) {
  const container = document.querySelector(`#${tabId}-tab`);
  if (container) {
    const loading = container.querySelector(".loading-overlay");
    if (loading) loading.remove();
  }
}

function showError(tabId, message) {
  hideLoading(tabId);
  const container = document.querySelector(`#${tabId}-tab`);
  if (container) {
    const errorDiv = document.createElement("div");
    errorDiv.className = "alert alert-danger m-3";
    errorDiv.innerHTML = `
      <strong>Erro:</strong> ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    container.insertBefore(errorDiv, container.firstChild);
  }
}

function createLoadingOverlay() {
  const div = document.createElement("div");
  div.className = "loading-overlay";
  div.innerHTML = `
    <div class="spinner-border text-primary" role="status">
      <span class="visually-hidden">A carregar...</span>
    </div>
  `;
  div.style.cssText = `
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255,255,255,0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
  `;
  return div;
}

function initBalanceteGrid() {
  const gridDiv = document.querySelector("#grid-balancete");
  if (!gridDiv || gridBalancete) return;

  const columnDefs = [
    {
      field: "periodo",
      headerName: "Período",
      width: 120,
      filter: true,
      sortable: true,
    },
    {
      field: "conta",
      headerName: "Conta",
      width: 120,
      filter: true,
      sortable: true,
    },
    {
      field: "descricao",
      headerName: "Descrição",
      flex: 2,
      filter: true,
      sortable: true,
    },
    {
      field: "debito",
      headerName: "Débito",
      width: 150,
      valueFormatter: (params) => formatCurrency(params.value),
      cellStyle: { textAlign: "right" },
      filter: "agNumberColumnFilter",
      sortable: true,
    },
    {
      field: "credito",
      headerName: "Crédito",
      width: 150,
      valueFormatter: (params) => formatCurrency(params.value),
      cellStyle: { textAlign: "right" },
      filter: "agNumberColumnFilter",
      sortable: true,
    },
    {
      field: "saldo",
      headerName: "Saldo",
      width: 150,
      valueFormatter: (params) => formatCurrency(params.value),
      cellStyle: (params) => {
        return params.value >= 0
          ? { textAlign: "right", color: "#28a745", fontWeight: "600" }
          : { textAlign: "right", color: "#dc3545", fontWeight: "600" };
      },
      filter: "agNumberColumnFilter",
      sortable: true,
    },
  ];

  const gridOptions = {
    columnDefs: columnDefs,
    defaultColDef: {
      resizable: true,
      sortable: true,
      filter: true,
    },
    pagination: true,
    paginationPageSize: 20,
    domLayout: "normal",
    rowHeight: 40,
    headerHeight: 45,
    animateRows: true,
    enableCellTextSelection: true,
    suppressMovableColumns: false,
    localeText: {
      page: "Página",
      to: "a",
      of: "de",
      next: "Próxima",
      last: "Última",
      first: "Primeira",
      previous: "Anterior",
      noRowsToShow: "Sem dados para mostrar",
      loadingOoo: "A carregar...",
    },
  };

  gridBalancete = agGrid.createGrid(gridDiv, gridOptions);

  if (balanceteData && gridBalancete) {
    gridBalancete.setGridOption("rowData", balanceteData);
  }

  const searchBalancete = document.getElementById("balancete-search");
  if (searchBalancete) {
    searchBalancete.addEventListener("input", function (e) {
      const searchText = e.target.value;
      if (gridBalancete) {
        gridBalancete.setGridOption("quickFilterText", searchText);
      }
    });
  }
}
async function loadBalancoData() {
  try {
    const year = getSelectedYear();
    const response = await fetch(`api/dashboard/executivo?year=${year}`);

    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }

    const result = await response.json();
    if (!result.success) {
      throw new Error(result.message || "Erro ao carregar Balanço");
    }

    const balanco = result.data.balanco || [];

    let ativo = 0, passivo = 0, capitalProprio = 0;
    balanco.forEach(item => {
      const valor = parseFloat(item.exercicio_atual) || 0;
      if (item.codigo.startsWith('1') || item.codigo.startsWith('2')) {
        ativo += valor;
      } else if (item.codigo.startsWith('6') || item.codigo.startsWith('7')) {
        passivo += valor;
      } else if (item.codigo.startsWith('5')) {
        capitalProprio += valor;
      }
    });

    const fundoManeio = ativo - passivo;
    const kpis = { ativo, passivo, capital_proprio: capitalProprio, fundo_maneio: fundoManeio };

    const balancoFormatado = balanco.map(item => ({
      conta: item.codigo,
      descricao: item.descricao,
      tipo: item.codigo.startsWith('1') || item.codigo.startsWith('2') ? 'Ativo' :
            item.codigo.startsWith('6') || item.codigo.startsWith('7') ? 'Passivo' :
            'Capital Próprio',
      valor: parseFloat(item.exercicio_atual) || 0
    }));

    balancoData = balancoFormatado;

    window.updateBalancoKPIs(kpis);

    if (gridBalanco) {
      gridBalanco.setGridOption("rowData", balancoFormatado);
    }

    window.updateBalancoChart(balancoFormatado);
  } catch (error) {
    alert("Erro ao carregar dados do Balanço: " + error.message);
  }
}

async function loadDemonstracaoData() {
  try {
    const year = getSelectedYear();
    const response = await fetch(`api/dashboard/executivo?year=${year}`);

    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }

    const result = await response.json();

    if (!result.success) {
      throw new Error(result.message || "Erro ao carregar Demonstração");
    }

    const dr = result.data.demonstracao_resultados || {};
    if (!dr || Object.keys(dr).length === 0) {
      return;
    }

    const totalRendimentos =
      parseFloat(dr.vendas_servicos_prestados_atual || 0) +
      parseFloat(dr.subsidios_exploracao_atual || 0) +
      parseFloat(dr.variacao_producao_atual || 0) +
      parseFloat(dr.trabalhos_propria_entidade_atual || 0) +
      parseFloat(dr.outros_rendimentos_ganhos_atual || 0);

    const totalGastos =
      Math.abs(parseFloat(dr.cmvmc_atual || 0)) +
      Math.abs(parseFloat(dr.fornecimentos_servicos_externos_atual || 0)) +
      Math.abs(parseFloat(dr.gastos_com_pessoal_atual || 0)) +
      Math.abs(parseFloat(dr.outros_gastos_perdas_atual || 0));

    const kpis = {
      total_rendimentos: totalRendimentos,
      total_gastos: totalGastos,
      resultado_antes_depreciacao: parseFloat(dr.ebitda_atual || 0),
      resultado_liquido: parseFloat(dr.resultado_liquido_periodo_atual || 0),
    };

    // Atualizar KPIs
    window.updateDemonstracaoKPIs(kpis);

    // Transformar DR para formato do gráfico
    const demonstracaoArray = window.transformDRParaGrafico(dr);

    // Guardar dados em cache para uso posterior
    demonstracaoData = demonstracaoArray;

    // Atualizar Grid SE JÁ estiver inicializado
    if (gridDemonstracao) {
      gridDemonstracao.setGridOption("rowData", demonstracaoArray);
    }

    // Atualizar Chart
    window.updateDemonstracaoChart(demonstracaoArray);
  } catch (error) {
    alert("Erro ao carregar dados da Demonstração de Resultados: " + error.message);
  }
}

async function loadFluxoData() {
  try {
    const year = getSelectedYear();
    const response = await fetch(`api/dashboard/executivo?year=${year}`);

    if (!response.ok) {
      throw new Error("Erro na resposta: " + response.statusText);
    }

    const result = await response.json();

    if (!result.success) {
      throw new Error(result.message || "Erro desconhecido");
    }

    // Extrair fluxo_caixa - é um objeto direto, não tem fluxoResult
    const fluxo = result.data.fluxo_caixa || {};
    if (!fluxo || Object.keys(fluxo).length === 0) {
      return;
    }

    // KPIs corretos dos 3 fluxos
    const kpis = {
      fluxo_operacional: parseFloat(fluxo.fluxo_operacional || 0),
      fluxo_investimento: parseFloat(fluxo.fluxo_investimento || 0),
      fluxo_financiamento: parseFloat(fluxo.fluxo_financiamento || 0),
      variacao_caixa: parseFloat(fluxo.variacao_caixa || 0),
    };

    // Criar dados simplificados para a tabela (apenas os totais disponíveis)
    const fluxoTransformado = [
      {
        Categoria: "Operacional",
        Rubrica: "Fluxo das Atividades Operacionais",
        AnoN: parseFloat(fluxo.fluxo_operacional || 0),
        AnoN1: 0
      },
      {
        Categoria: "Investimento",
        Rubrica: "Fluxo das Atividades de Investimento",
        AnoN: parseFloat(fluxo.fluxo_investimento || 0),
        AnoN1: 0
      },
      {
        Categoria: "Financiamento",
        Rubrica: "Fluxo das Atividades de Financiamento",
        AnoN: parseFloat(fluxo.fluxo_financiamento || 0),
        AnoN1: 0
      },
      {
        Categoria: "Final",
        Rubrica: "Variação de Caixa e Equivalentes",
        AnoN: parseFloat(fluxo.variacao_caixa || 0),
        AnoN1: 0
      },
      {
        Categoria: "Final",
        Rubrica: "Saldo Inicial de Caixa",
        AnoN: parseFloat(fluxo.saldo_inicial || 0),
        AnoN1: 0
      },
      {
        Categoria: "Final",
        Rubrica: "Saldo Final de Caixa",
        AnoN: parseFloat(fluxo.saldo_final || 0),
        AnoN1: 0
      }
    ];

    // Guardar dados em cache para uso posterior
    fluxoData = fluxoTransformado;

    // Atualizar KPIs
    window.updateFluxoKPIs(kpis);

    // Atualizar Grid SE JÁ estiver inicializado
    if (gridFluxo) {
      gridFluxo.setGridOption("rowData", fluxoTransformado);
    }

    // Atualizar Chart
    window.updateFluxoChart(fluxoTransformado);
  } catch (error) {
    alert("Erro ao carregar dados do Fluxo de Caixa: " + error.message);
  }
}

document.addEventListener("DOMContentLoaded", function () {
  const btnChartBalancete = document.getElementById("btn-chart-balancete");
  const btnTableBalancete = document.getElementById("btn-table-balancete");
  const chartDivBalancete = document.getElementById("balancete-chart");
  const gridDivBalancete = document.getElementById("grid-balancete");

  if (
    btnChartBalancete &&
    btnTableBalancete &&
    chartDivBalancete &&
    gridDivBalancete
  ) {
    // Botão para mostrar GRÁFICO
    btnChartBalancete.addEventListener("click", function () {
      chartDivBalancete.style.display = "block";
      gridDivBalancete.style.display = "none";
      btnChartBalancete.classList.add("btn-primary");
      btnChartBalancete.classList.remove("btn-outline-primary");
      btnTableBalancete.classList.remove("btn-primary");
      btnTableBalancete.classList.add("btn-outline-primary");
    });

    // Botão para mostrar TABELA
    btnTableBalancete.addEventListener("click", function () {
      chartDivBalancete.style.display = "none";
      gridDivBalancete.style.display = "block";
      btnTableBalancete.classList.add("btn-primary");
      btnTableBalancete.classList.remove("btn-outline-primary");
      btnChartBalancete.classList.remove("btn-primary");
      btnChartBalancete.classList.add("btn-outline-primary");

      // Inicializar grid quando mostrado pela primeira vez
      if (!gridBalancete) {
        initBalanceteGrid();

        // Preencher grid com dados em cache, se disponíveis
        if (balanceteData && gridBalancete) {
          gridBalancete.setGridOption("rowData", balanceteData);
        }
      }

      // Ajustar tamanho do grid quando mostrado
      if (gridBalancete) {
        setTimeout(() => gridBalancete.sizeColumnsToFit(), 50);
      }
    });
  }

  window.initBalancoGrid = function() {
    const gridDiv = document.querySelector("#grid-balanco");
    if (!gridDiv || gridBalanco) return;

    const columnDefs = [
      {
        headerName: "Conta",
        field: "conta",
        width: 100,
        filter: true,
        sortable: true,
      },
      {
        headerName: "Descrição",
        field: "descricao",
        flex: 1,
        filter: true,
        sortable: true,
      },
      {
        headerName: "Tipo",
        field: "tipo",
        width: 150,
        filter: true,
        sortable: true,
        cellStyle: (params) => {
          if (params.value === "Ativo") {
            return {
              backgroundColor: "#e8f5e9",
              color: "#2e7d32",
              fontWeight: "600",
            };
          }
          if (params.value === "Passivo") {
            return {
              backgroundColor: "#fff3e0",
              color: "#e65100",
              fontWeight: "600",
            };
          }
          if (params.value === "Capital Próprio") {
            return {
              backgroundColor: "#e3f2fd",
              color: "#1565c0",
              fontWeight: "600",
            };
          }
          return null;
        },
      },
      {
        headerName: "Valor (€)",
        field: "valor",
        width: 140,
        filter: "agNumberColumnFilter",
        sortable: true,
        valueFormatter: (params) => {
          return formatCurrency(params.value);
        },
        cellStyle: { textAlign: "right", fontWeight: "600" },
      },
    ];

    const gridOptions = {
      columnDefs: columnDefs,
      defaultColDef: {
        resizable: true,
        sortable: true,
        filter: true,
      },
      pagination: true,
      paginationPageSize: 20,
      domLayout: "normal",
      rowHeight: 40,
      headerHeight: 45,
      animateRows: true,
      enableCellTextSelection: true,
      suppressMovableColumns: false,
      localeText: {
        page: "Página",
        to: "a",
        of: "de",
        next: "Próxima",
        last: "Última",
        first: "Primeira",
        previous: "Anterior",
        noRowsToShow: "Sem dados para mostrar",
        loadingOoo: "A carregar...",
      },
    };

    gridBalanco = agGrid.createGrid(gridDiv, gridOptions);

    // Preencher com dados em cache, se disponíveis
    if (balancoData && gridBalanco) {
      gridBalanco.setGridOption("rowData", balancoData);
    }

    // Configurar pesquisa
    const searchBalanco = document.getElementById("balanco-search");
    if (searchBalanco) {
      searchBalanco.addEventListener("input", function (e) {
        const searchText = e.target.value;
        if (gridBalanco) {
          gridBalanco.setGridOption("quickFilterText", searchText);
        }
      });
    }
  }

  window.updateBalancoChart = function(data) {
    const chartDiv = document.querySelector("#balanco-chart");
    if (!chartDiv) {
      return;
    }

    const categories = [];
    const valores = [];
    const coresPorTipo = {
      Ativo: "#2e7d32",
      Passivo: "#e65100",
      "Capital Próprio": "#1565c0",
    };
    const colors = [];

    data.forEach((row) => {
      categories.push(row.descricao);
      valores.push(parseFloat(row.valor) || 0);
      colors.push(coresPorTipo[row.tipo] || "#666666");
    });

    const series = [
      {
        name: "Valor (€)",
        data: valores,
      },
    ];

    const options = {
      chart: {
        type: "bar",
        height: 400,
        toolbar: {
          show: true,
          tools: {
            download: true,
            selection: false,
            zoom: false,
            zoomin: false,
            zoomout: false,
            pan: false,
            reset: false,
          },
        },
        animations: {
          enabled: true,
          speed: 800,
        },
      },
      series: series,
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: "65%",
          distributed: true,
          dataLabels: {
            position: "top",
          },
        },
      },
      colors: colors,
      dataLabels: {
        enabled: false,
      },
      stroke: {
        show: true,
        width: 1,
        colors: ["#fff"],
      },
      tooltip: {
        shared: false,
        y: {
          formatter: function (val) {
            return formatCurrency(val);
          },
        },
      },
      xaxis: {
        categories: categories,
        labels: {
          rotate: -60,
          rotateAlways: true,
          trim: false,
          style: {
            fontSize: "9px",
          },
          offsetY: 5,
        },
        tooltip: {
          enabled: true,
        },
      },
      yaxis: {
        labels: {
          formatter: function (val) {
            return formatCurrency(val);
          },
        },
      },
      legend: {
        show: false,
      },
      grid: {
        borderColor: "#e7e7e7",
        strokeDashArray: 4,
      },
    };

    if (window.balancoChart) {
      window.balancoChart.destroy();
    }

    window.balancoChart = new ApexCharts(chartDiv, options);
    window.balancoChart.render();
  }

  window.updateBalancoKPIs = function(kpis) {
    document.getElementById("kpi-ativo").textContent = formatCurrency(
      kpis.ativo
    );
    document.getElementById("kpi-passivo").textContent = formatCurrency(
      kpis.passivo
    );
    document.getElementById("kpi-capital-proprio").textContent = formatCurrency(
      kpis.capital_proprio
    );
    document.getElementById("kpi-fundo-maneio").textContent = formatCurrency(
      kpis.fundo_maneio
    );
  };

  const btnChartBalanco = document.getElementById("btn-chart-balanco");
  const btnTableBalanco = document.getElementById("btn-table-balanco");
  const chartDivBalanco = document.getElementById("balanco-chart");
  const gridDivBalanco = document.getElementById("grid-balanco");

  if (btnChartBalanco && btnTableBalanco) {
    btnChartBalanco.addEventListener("click", function () {
      chartDivBalanco.style.display = "block";
      gridDivBalanco.style.display = "none";
      btnChartBalanco.classList.add("btn-primary");
      btnChartBalanco.classList.remove("btn-outline-primary");
      btnTableBalanco.classList.remove("btn-primary");
      btnTableBalanco.classList.add("btn-outline-primary");
    });

    btnTableBalanco.addEventListener("click", function () {
      chartDivBalanco.style.display = "none";
      gridDivBalanco.style.display = "block";
      btnTableBalanco.classList.add("btn-primary");
      btnTableBalanco.classList.remove("btn-outline-primary");
      btnChartBalanco.classList.remove("btn-primary");
      btnChartBalanco.classList.add("btn-outline-primary");

      // Inicializar grid se ainda não existir
      if (!gridBalanco) {
        initBalancoGrid();
      }

      // Refresh grid size
      if (gridBalanco) {
        setTimeout(() => {
          gridBalanco.sizeColumnsToFit();
        }, 100);
      }
    });
  }

  window.initDemonstracaoGrid = function() {
    const gridDiv = document.querySelector("#grid-demonstracoes");
    if (!gridDiv || gridDemonstracao) return;

    const columnDefs = [
      {
        headerName: "Categoria",
        field: "Categoria",
        width: 220,
        filter: true,
        sortable: true,
        cellStyle: (params) => {
          if (params.value === "Rendimentos e Gastos") {
            return {
              backgroundColor: "#e8f5e9",
              color: "#2e7d32",
              fontWeight: "600",
            };
          }
          if (params.value === "Resultados Intermédios") {
            return {
              backgroundColor: "#e3f2fd",
              color: "#1565c0",
              fontWeight: "600",
            };
          }
          if (params.value === "Resultado Final") {
            return {
              backgroundColor: "#ffebee",
              color: "#c62828",
              fontWeight: "600",
            };
          }
          return null;
        },
      },
      {
        headerName: "Rubrica",
        field: "Rubrica",
        flex: 1,
        filter: true,
        sortable: true,
      },
      {
        headerName: "Ano N (€)",
        field: "AnoN",
        width: 160,
        filter: "agNumberColumnFilter",
        sortable: true,
        valueFormatter: (params) => {
          return formatCurrency(params.value);
        },
        cellStyle: { textAlign: "right", fontWeight: "600" },
      },
      {
        headerName: "Ano N-1 (€)",
        field: "AnoN1",
        width: 160,
        filter: "agNumberColumnFilter",
        sortable: true,
        valueFormatter: (params) => {
          return formatCurrency(params.value);
        },
        cellStyle: { textAlign: "right", fontWeight: "500", color: "#666" },
      },
    ];

    const gridOptions = {
      columnDefs: columnDefs,
      defaultColDef: {
        resizable: true,
        sortable: true,
        filter: true,
      },
      pagination: true,
      paginationPageSize: 20,
      domLayout: "normal",
      rowHeight: 40,
      headerHeight: 45,
      animateRows: true,
      enableCellTextSelection: true,
      suppressMovableColumns: false,
      localeText: {
        page: "Página",
        to: "a",
        of: "de",
        next: "Próxima",
        last: "Última",
        first: "Primeira",
        previous: "Anterior",
        noRowsToShow: "Sem dados para mostrar",
        loadingOoo: "A carregar...",
      },
    };

    gridDemonstracao = agGrid.createGrid(gridDiv, gridOptions);

    if (demonstracaoData && gridDemonstracao) {
      gridDemonstracao.setGridOption("rowData", demonstracaoData);
    }

    const searchDemonstracao = document.getElementById("demonstracoes-search");
    if (searchDemonstracao) {
      searchDemonstracao.addEventListener("input", function (e) {
        const searchText = e.target.value;
        if (gridDemonstracao) {
          gridDemonstracao.setGridOption("quickFilterText", searchText);
        }
      });
    }
  }

  window.transformDRParaGrafico = function(dr) {
    const allData = [
      // Rendimentos e Gastos
      {
        Rubrica: "Vendas e Serviços Prestados",
        AnoN: parseFloat(dr.vendas_servicos_prestados_atual || 0),
        AnoN1: parseFloat(dr.vendas_servicos_prestados_anterior || 0),
        Categoria: "Rendimentos e Gastos",
      },
      {
        Rubrica: "Subsídios à Exploração",
        AnoN: parseFloat(dr.subsidios_exploracao_atual || 0),
        AnoN1: parseFloat(dr.subsidios_exploracao_anterior || 0),
        Categoria: "Rendimentos e Gastos",
      },
      {
        Rubrica: "Outros Rendimentos",
        AnoN: parseFloat(dr.outros_rendimentos_atual || 0),
        AnoN1: parseFloat(dr.outros_rendimentos_anterior || 0),
        Categoria: "Rendimentos e Gastos",
      },
      {
        Rubrica: "Custo das Mercadorias Vendidas e das Matérias Consumidas",
        AnoN: parseFloat(dr.cmvmc_atual || 0),
        AnoN1: parseFloat(dr.cmvmc_anterior || 0),
        Categoria: "Rendimentos e Gastos",
      },
      {
        Rubrica: "Fornecimentos e Serviços Externos",
        AnoN: parseFloat(dr.fornecimentos_servicos_externos_atual || 0),
        AnoN1: parseFloat(dr.fornecimentos_servicos_externos_anterior || 0),
        Categoria: "Rendimentos e Gastos",
      },
      {
        Rubrica: "Gastos com Pessoal",
        AnoN: parseFloat(dr.gastos_com_pessoal_atual || 0),
        AnoN1: parseFloat(dr.gastos_com_pessoal_anterior || 0),
        Categoria: "Rendimentos e Gastos",
      },
      {
        Rubrica: "Outros Gastos",
        AnoN: parseFloat(dr.outros_gastos_atual || 0),
        AnoN1: parseFloat(dr.outros_gastos_anterior || 0),
        Categoria: "Rendimentos e Gastos",
      },
      {
        Rubrica: "Gastos de Depreciação e Amortização",
        AnoN: parseFloat(dr.gastos_depreciacao_amortizacao_atual || 0),
        AnoN1: parseFloat(dr.gastos_depreciacao_amortizacao_anterior || 0),
        Categoria: "Rendimentos e Gastos",
      },
      {
        Rubrica: "Imparidade de Investimentos Depreciáveis",
        AnoN: parseFloat(dr.imparidade_investimentos_depreciacao_atual || 0),
        AnoN1: parseFloat(dr.imparidade_investimentos_depreciacao_anterior || 0),
        Categoria: "Rendimentos e Gastos",
      },
      {
        Rubrica: "Provisões/Imparidade/Depreciação",
        AnoN: parseFloat(dr.provisoes_imparidade_depreciacao_atual || 0),
        AnoN1: parseFloat(dr.provisoes_imparidade_depreciacao_anterior || 0),
        Categoria: "Rendimentos e Gastos",
      },
      {
        Rubrica: "Aumentos/Reduções de Justo Valor",
        AnoN: parseFloat(dr.aumentos_reducoes_justo_valor_atual || 0),
        AnoN1: parseFloat(dr.aumentos_reducoes_justo_valor_anterior || 0),
        Categoria: "Rendimentos e Gastos",
      },

      // Resultados Intermédios
      {
        Rubrica: "Resultados Antes de Depreciações, Gastos de Financiamento e Impostos",
        AnoN: parseFloat(dr.ebitda_atual || 0),
        AnoN1: parseFloat(dr.ebitda_anterior || 0),
        Categoria: "Resultados Intermédios",
      },
      {
        Rubrica: "Juros e Rendimentos Similares",
        AnoN: parseFloat(dr.juros_rendimentos_similares_atual || 0),
        AnoN1: parseFloat(dr.juros_rendimentos_similares_anterior || 0),
        Categoria: "Resultados Intermédios",
      },
      {
        Rubrica: "Juros e Gastos Similares",
        AnoN: parseFloat(dr.juros_gastos_similares_atual || 0),
        AnoN1: parseFloat(dr.juros_gastos_similares_anterior || 0),
        Categoria: "Resultados Intermédios",
      },
      {
        Rubrica: "Imposto sobre o Rendimento",
        AnoN: parseFloat(dr.imposto_sobre_rendimento_atual || 0),
        AnoN1: parseFloat(dr.imposto_sobre_rendimento_anterior || 0),
        Categoria: "Resultados Intermédios",
      },

      // Resultado Final
      {
        Rubrica: "Resultado Líquido do Período",
        AnoN: parseFloat(dr.resultado_liquido_periodo_atual || 0),
        AnoN1: parseFloat(dr.resultado_liquido_periodo_anterior || 0),
        Categoria: "Resultado Final",
      },
    ];

    return allData;
  }

  window.updateDemonstracaoChart = function(data) {
    const chartDiv = document.querySelector("#demonstracoes-chart");
    if (!chartDiv) return;

    const dataFiltrada = data.filter(item => item.AnoN !== 0 || item.AnoN1 !== 0);

    const allRubricas = dataFiltrada.map((row) => row.Rubrica);

    const dataAnoN = dataFiltrada.map((row) => row.AnoN);
    const dataAnoN1 = dataFiltrada.map((row) => row.AnoN1);

    const barColors = dataFiltrada.map((row) => {
      const categoria = row.Categoria;
      const colorMap = {
        "Rendimentos e Gastos": "#2e7d32", // Verde
        "Resultados Intermédios": "#1565c0", // Azul
        "Resultado Final": "#c62828", // Vermelho
      };
      return colorMap[categoria] || "#666666";
    });

    const barColorsAnterior = barColors.map((color) => color + "80"); // 50% opacity

    const options = {
      chart: {
        type: "bar",
        height: 400,
        toolbar: {
          show: true,
          tools: {
            download: true,
            selection: false,
            zoom: false,
            zoomin: false,
            zoomout: false,
            pan: false,
            reset: false,
          },
        },
        animations: {
          enabled: true,
          speed: 800,
        },
      },
      series: [
        {
          name: "Ano Atual",
          data: dataAnoN,
          colors: barColors,
        },
        {
          name: "Ano Anterior",
          data: dataAnoN1,
          colors: barColorsAnterior,
        },
      ],
      plotOptions: {
        bar: {
          horizontal: false,
          dataLabels: {
            position: "top",
          },
          columnWidth: "70%",
          distributed: false,
        },
      },
      colors: barColors,
      dataLabels: {
        enabled: false,
      },
      stroke: {
        show: true,
        width: 2,
        colors: ["transparent"],
      },
      tooltip: {
        shared: false,
        y: {
          formatter: function (val) {
            return formatCurrency(val);
          },
        },
      },
      xaxis: {
        categories: allRubricas,
        labels: {
          rotate: -45,
          rotateAlways: false,
          hideOverlappingLabels: true,
          trim: true,
          style: {
            fontSize: "11px",
          },
        },
      },
      yaxis: {
        labels: {
          formatter: function (val) {
            return formatCurrency(val);
          },
        },
      },
      legend: {
        position: "top",
        horizontalAlign: "left",
      },
      grid: {
        borderColor: "#e7e7e7",
        strokeDashArray: 4,
      },
    };

    // Destruir chart anterior se existir
    if (window.demonstracaoChart) {
      window.demonstracaoChart.destroy();
    }

    window.demonstracaoChart = new ApexCharts(chartDiv, options);
    window.demonstracaoChart.render();
  }

  window.updateDemonstracaoKPIs = function(kpis) {
    document.getElementById("kpi-total-rendimentos").textContent =
      formatCurrency(kpis.total_rendimentos);
    document.getElementById("kpi-total-gastos").textContent = formatCurrency(
      kpis.total_gastos
    );
    document.getElementById("kpi-resultado-antes-depreciacao").textContent =
      formatCurrency(kpis.resultado_antes_depreciacao);
    document.getElementById("kpi-resultado-liquido").textContent =
      formatCurrency(kpis.resultado_liquido);
  }

  const btnChartDemonstracao = document.getElementById(
    "btn-chart-demonstracoes"
  );
  const btnTableDemonstracao = document.getElementById(
    "btn-table-demonstracoes"
  );
  const chartDivDemonstracao = document.getElementById("demonstracoes-chart");
  const gridDivDemonstracao = document.getElementById("grid-demonstracoes");

  if (btnChartDemonstracao && btnTableDemonstracao) {
    btnChartDemonstracao.addEventListener("click", function () {
      chartDivDemonstracao.style.display = "block";
      gridDivDemonstracao.style.display = "none";
      btnChartDemonstracao.classList.add("btn-primary");
      btnChartDemonstracao.classList.remove("btn-outline-primary");
      btnTableDemonstracao.classList.remove("btn-primary");
      btnTableDemonstracao.classList.add("btn-outline-primary");
    });

    btnTableDemonstracao.addEventListener("click", function () {
      chartDivDemonstracao.style.display = "none";
      gridDivDemonstracao.style.display = "block";
      btnTableDemonstracao.classList.add("btn-primary");
      btnTableDemonstracao.classList.remove("btn-outline-primary");
      btnChartDemonstracao.classList.remove("btn-primary");
      btnChartDemonstracao.classList.add("btn-outline-primary");

      if (!gridDemonstracao) {
        initDemonstracaoGrid();
      }

      if (gridDemonstracao) {
        setTimeout(() => {
          gridDemonstracao.sizeColumnsToFit();
        }, 100);
      }
    });
  }

  window.initFluxoGrid = function() {
    const gridDiv = document.querySelector("#grid-fluxo");
    if (!gridDiv || gridFluxo) return;

    const columnDefs = [
      {
        headerName: "Categoria",
        field: "Categoria",
        width: 250,
        filter: true,
        sortable: true,
        cellStyle: (params) => {
          if (params.value === "Operacional") {
            return {
              backgroundColor: "#e8f5e9",
              color: "#2e7d32",
              fontWeight: "600",
            };
          }
          if (params.value === "Investimento") {
            return {
              backgroundColor: "#e3f2fd",
              color: "#1565c0",
              fontWeight: "600",
            };
          }
          if (params.value === "Financiamento") {
            return {
              backgroundColor: "#ffebee",
              color: "#c62828",
              fontWeight: "600",
            };
          }
          if (params.value === "Final") {
            return {
              backgroundColor: "#f5f5f5",
              color: "#424242",
              fontWeight: "600",
            };
          }
          return null;
        },
      },
      {
        headerName: "Rubrica",
        field: "Rubrica",
        flex: 1,
        filter: true,
        sortable: true,
        cellStyle: (params) => {

          if (params.value && params.value.startsWith("=")) {
            return { fontWeight: "bold", backgroundColor: "#f8f9fa" };
          }
          return null;
        },
      },
      {
        headerName: "Ano N (Atual)",
        field: "AnoN",
        width: 150,
        filter: "agNumberColumnFilter",
        sortable: true,
        cellStyle: (params) => {
          const style = { textAlign: "right" };
          if (params.value < 0) {
            style.color = "#c62828";
          } else if (params.value > 0) {
            style.color = "#2e7d32";
          }
          return style;
        },
        valueFormatter: (params) => formatCurrency(params.value),
      },
      {
        headerName: "Ano N-1 (Anterior)",
        field: "AnoN1",
        width: 150,
        filter: "agNumberColumnFilter",
        sortable: true,
        cellStyle: { textAlign: "right", color: "#6c757d" },
        valueFormatter: (params) => formatCurrency(params.value),
      },
    ];

    const gridOptions = {
      columnDefs: columnDefs,
      defaultColDef: {
        resizable: true,
        sortable: true,
        filter: true,
      },
      pagination: true,
      paginationPageSize: 20,
      domLayout: "normal",
      rowHeight: 40,
      headerHeight: 45,
      animateRows: true,
      enableCellTextSelection: true,
      suppressMovableColumns: false,
      localeText: {
        page: "Página",
        to: "a",
        of: "de",
        next: "Próxima",
        last: "Última",
        first: "Primeira",
        previous: "Anterior",
        noRowsToShow: "Sem dados para mostrar",
        loadingOoo: "A carregar...",
      },
    };

    gridFluxo = agGrid.createGrid(gridDiv, gridOptions);

    // Preencher com dados em cache, se disponíveis
    if (fluxoData && gridFluxo) {
      gridFluxo.setGridOption("rowData", fluxoData);
    }

    // Configurar pesquisa
    const searchFluxo = document.getElementById("fluxo-search");
    if (searchFluxo) {
      searchFluxo.addEventListener("input", function (e) {
        const searchText = e.target.value;
        if (gridFluxo) {
          gridFluxo.setGridOption("quickFilterText", searchText);
        }
      });
    }
  }

  window.updateFluxoChart = function(data) {
    const chartDiv = document.querySelector("#fluxo-chart");
    if (!chartDiv) return;

    const dataFiltrada = data.filter(item => item.AnoN !== 0 || item.AnoN1 !== 0);

    // Extrair todas as rubricas na ordem
    const allRubricas = dataFiltrada.map((row) => row.Rubrica);

    // Criar dados para as séries
    const dataAnoN = dataFiltrada.map((row) => row.AnoN);
    const dataAnoN1 = dataFiltrada.map((row) => row.AnoN1);

    // Criar array de cores baseado na categoria de cada rubrica
    const barColors = dataFiltrada.map((row) => {
      const categoria = row.Categoria;
      const colorMap = {
        Operacional: "#2e7d32", // Verde
        Investimento: "#1565c0", // Azul
        Financiamento: "#c62828", // Vermelho
        Final: "#9e9e9e", // Cinza
      };
      return colorMap[categoria] || "#666666";
    });

    const barColorsAnterior = barColors.map((color) => color + "80"); // 50% opacity

    const options = {
      chart: {
        type: "bar",
        height: 400,
        toolbar: {
          show: true,
          tools: {
            download: true,
            selection: false,
            zoom: false,
            zoomin: false,
            zoomout: false,
            pan: false,
            reset: false,
          },
        },
        animations: {
          enabled: true,
          speed: 800,
        },
      },
      series: [
        {
          name: "Ano Atual",
          data: dataAnoN,
          colors: barColors,
        },
        {
          name: "Ano Anterior",
          data: dataAnoN1,
          colors: barColorsAnterior,
        },
      ],
      plotOptions: {
        bar: {
          horizontal: false,
          dataLabels: {
            position: "top",
          },
          columnWidth: "70%",
          distributed: false,
        },
      },
      colors: barColors,
      dataLabels: {
        enabled: false,
      },
      stroke: {
        show: true,
        width: 2,
        colors: ["transparent"],
      },
      tooltip: {
        shared: false,
        y: {
          formatter: function (val) {
            return formatCurrency(val);
          },
        },
      },
      xaxis: {
        categories: allRubricas,
        labels: {
          rotate: -45,
          rotateAlways: false,
          hideOverlappingLabels: true,
          trim: true,
          style: {
            fontSize: "11px",
          },
        },
      },
      yaxis: {
        labels: {
          formatter: function (val) {
            return formatCurrency(val);
          },
        },
      },
      legend: {
        position: "top",
        horizontalAlign: "left",
      },
      grid: {
        borderColor: "#e7e7e7",
        strokeDashArray: 4,
      },
    };

    // Destruir chart anterior se existir
    if (window.fluxoChart) {
      window.fluxoChart.destroy();
    }

    window.fluxoChart = new ApexCharts(chartDiv, options);
    window.fluxoChart.render();
  }

  window.updateFluxoKPIs = function(kpis) {
    document.getElementById("fluxo-operacional").textContent = formatCurrency(
      kpis.fluxo_operacional
    );
    document.getElementById("fluxo-investimento").textContent = formatCurrency(
      kpis.fluxo_investimento
    );
    document.getElementById("fluxo-financiamento").textContent = formatCurrency(
      kpis.fluxo_financiamento
    );

    const variacaoElem = document.getElementById("variacao-caixa");
    const variacao = kpis.variacao_caixa;
    variacaoElem.textContent =
      (variacao >= 0 ? "+" : "") + formatCurrency(variacao);

    // Colorir baseado em positivo/negativo
    if (variacao > 0) {
      variacaoElem.style.color = "#2e7d32";
    } else if (variacao < 0) {
      variacaoElem.style.color = "#c62828";
    } else {
      variacaoElem.style.color = "#6c757d";
    }
  }

  window.transformarFluxoParaTabela = function(fluxoCaixaData) {
    // Se não houver fluxoResult, retornar array vazio
    if (!fluxoCaixaData.fluxoResult) {
      return [];
    }

    const fluxo = fluxoCaixaData.fluxoResult;

    // Criar array detalhado com TODAS as rubricas do Fluxo de Caixa
    const allData = [
      {
        Categoria: "Operacional",
        Rubrica: "= Fluxo das Atividades Operacionais",
        AnoN: parseFloat(fluxo.fluxo_operacional_liquido || 0),
        AnoN1: parseFloat(fluxo.fluxo_operacional_liquido_anterior || 0),
      },

      {
        Categoria: "Investimento",
        Rubrica: "Compra de Ativos Fixos",
        AnoN: parseFloat(fluxo.compra_ativos_fixos_atual || 0),
        AnoN1: parseFloat(fluxo.compra_ativos_fixos_anterior || 0),
      },
      {
        Categoria: "Investimento",
        Rubrica: "Venda de Ativos",
        AnoN: parseFloat(fluxo.venda_ativos_atual || 0),
        AnoN1: parseFloat(fluxo.venda_ativos_anterior || 0),
      },
      {
        Categoria: "Investimento",
        Rubrica: "= Fluxo das Atividades de Investimento",
        AnoN: parseFloat(fluxo.fluxo_investimento_liquido || 0),
        AnoN1: parseFloat(fluxo.fluxo_investimento_liquido_anterior || 0),
      },

      {
        Categoria: "Financiamento",
        Rubrica: "Obtenção de Empréstimos",
        AnoN: parseFloat(fluxo.obtencao_emprestimos_atual || 0),
        AnoN1: parseFloat(fluxo.obtencao_emprestimos_anterior || 0),
      },
      {
        Categoria: "Financiamento",
        Rubrica: "Pagamento de Empréstimos",
        AnoN: parseFloat(fluxo.pagamento_emprestimos_atual || 0),
        AnoN1: parseFloat(fluxo.pagamento_emprestimos_anterior || 0),
      },
      {
        Categoria: "Financiamento",
        Rubrica: "Entradas de Capital Social",
        AnoN: parseFloat(fluxo.entradas_capital_social_atual || 0),
        AnoN1: parseFloat(fluxo.entradas_capital_social_anterior || 0),
      },
      {
        Categoria: "Financiamento",
        Rubrica: "Distribuição de Dividendos",
        AnoN: parseFloat(fluxo.distribuicao_dividendos_atual || 0),
        AnoN1: parseFloat(fluxo.distribuicao_dividendos_anterior || 0),
      },
      {
        Categoria: "Financiamento",
        Rubrica: "Pagamento de Juros",
        AnoN: parseFloat(fluxo.pagamento_juros_atual || 0),
        AnoN1: parseFloat(fluxo.pagamento_juros_anterior || 0),
      },
      {
        Categoria: "Financiamento",
        Rubrica: "= Fluxo das Atividades de Financiamento",
        AnoN: parseFloat(fluxo.fluxo_financiamento_liquido || 0),
        AnoN1: parseFloat(fluxo.fluxo_financiamento_liquido_anterior || 0),
      },

      {
        Categoria: "Final",
        Rubrica: "= Variação de Caixa e Equivalentes",
        AnoN: parseFloat(fluxo.variacao_caixa || 0),
        AnoN1: parseFloat(fluxo.variacao_caixa_anterior || 0),
      },
      {
        Categoria: "Final",
        Rubrica: "Saldo Inicial de Caixa",
        AnoN: parseFloat(fluxo.saldo_inicial_caixa || 0),
        AnoN1: 0,
      },
      {
        Categoria: "Final",
        Rubrica: "Saldo Final de Caixa",
        AnoN: parseFloat(fluxo.saldo_final_caixa || 0),
        AnoN1: 0,
      },
    ];

    return allData;
  }

  const btnChartFluxo = document.getElementById("btn-chart-fluxo");
  const btnTableFluxo = document.getElementById("btn-table-fluxo");
  const chartDivFluxo = document.getElementById("fluxo-chart");
  const gridDivFluxo = document.getElementById("grid-fluxo");

  if (btnChartFluxo && btnTableFluxo) {
    btnChartFluxo.addEventListener("click", function () {
      chartDivFluxo.style.display = "block";
      gridDivFluxo.style.display = "none";
      btnChartFluxo.classList.add("btn-primary");
      btnChartFluxo.classList.remove("btn-outline-primary");
      btnTableFluxo.classList.remove("btn-primary");
      btnTableFluxo.classList.add("btn-outline-primary");
    });

    btnTableFluxo.addEventListener("click", function () {
      chartDivFluxo.style.display = "none";
      gridDivFluxo.style.display = "block";
      btnTableFluxo.classList.add("btn-primary");
      btnTableFluxo.classList.remove("btn-outline-primary");
      btnChartFluxo.classList.remove("btn-primary");
      btnChartFluxo.classList.add("btn-outline-primary");

      // Inicializar grid se ainda não existir
      if (!gridFluxo) {
        initFluxoGrid();
      }

      // Refresh grid size
      if (gridFluxo) {
        setTimeout(() => {
          gridFluxo.sizeColumnsToFit();
        }, 100);
      }
    });
  }
  const tabTriggers = document.querySelectorAll('a[data-bs-toggle="tab"]');

  tabTriggers.forEach((trigger) => {
    trigger.addEventListener("shown.bs.tab", function (event) {
      const targetId = event.target.getAttribute("href");

      if (targetId === "#tabs-balancete") {
        loadBalanceteData();
      } else if (targetId === "#tabs-balanco") {
        window.initBalancoGrid();
        loadBalancoData();
      } else if (targetId === "#tabs-demonstracoes") {
        window.initDemonstracaoGrid();
        loadDemonstracaoData();
      } else if (targetId === "#tabs-fluxo") {
        window.initFluxoGrid();
        loadFluxoData();
      } else if (targetId === "#tabs-racios") {
        initRaciosGrid();
        loadRaciosData();
      }
    });
  });

  setTimeout(() => {
    const activeTab = document.querySelector('a[data-bs-toggle="tab"].active');
    if (activeTab) {
      const targetId = activeTab.getAttribute("href");
      if (targetId === "#tabs-balancete") {
        loadBalanceteData();
      } else if (targetId === "#tabs-balanco") {
        window.initBalancoGrid();
        loadBalancoData();
      } else if (targetId === "#tabs-demonstracoes") {
        window.initDemonstracaoGrid();
        loadDemonstracaoData();
      } else if (targetId === "#tabs-fluxo") {
        window.initFluxoGrid();
        loadFluxoData();
      } else if (targetId === "#tabs-racios") {
        initRaciosGrid();
        loadRaciosData();
      }
    } else {
      loadBalanceteData();
    }
  }, 100);
});

let raciosGridApi = null;
let raciosChartInstance = null;

function initRaciosGrid() {
  const gridDiv = document.querySelector("#racios-grid");
  if (!gridDiv || gridRacios) return;

  // Determinar ano dinamicamente
  const anoAtual = new Date().getFullYear();
  const anoAnterior = anoAtual - 1;

  const columnDefs = [
    {
      headerName: "Categoria",
      field: "Categoria",
      flex: 1,
      minWidth: 120,
      filter: true,
      sortable: true,
      cellStyle: (params) => {
        const colors = {
          Rentabilidade: {
            background: "#e2d9f3",
            color: "#5a1e8c",
            fontWeight: "600",
          },
          Liquidez: {
            background: "#d4edda",
            color: "#155724",
            fontWeight: "600",
          },
          Estrutura: {
            background: "#d1ecf1",
            color: "#0c5460",
            fontWeight: "600",
          },
        };
        return colors[params.value] || { fontWeight: "600" };
      },
    },
    {
      headerName: "Rubrica",
      field: "Rubrica",
      flex: 2.5,
      minWidth: 250,
      filter: true,
      sortable: true,
      cellStyle: { fontWeight: "500" },
    },
    {
      headerName: `Ano ${anoAtual}`,
      field: `Ano${anoAtual}`,
      flex: 1,
      minWidth: 120,
      type: "numericColumn",
      filter: "agNumberColumnFilter",
      sortable: true,
      valueFormatter: (params) => {
        const formato = params.data.Formato;
        const valor = params.value;

        if (valor === null || valor === undefined) return "—";

        switch (formato) {
          case "percentagem":
            return `${valor.toFixed(2)}%`;
          case "ratio":
            return `${valor.toFixed(2)}x`;
          default:
            return valor.toFixed(2);
        }
      },
      cellStyle: (params) => {
        const valor = params.value;
        if (valor === 0) return { color: "#6c757d", fontWeight: "500" };
        if (params.data.Formato === "percentagem" && valor > 50)
          return { color: "#28a745", fontWeight: "600" };
        return { fontWeight: "600", color: "#212529" };
      },
    },
    {
      headerName: `Ano ${anoAnterior}`,
      field: `Ano${anoAnterior}`,
      flex: 1,
      minWidth: 120,
      type: "numericColumn",
      filter: "agNumberColumnFilter",
      sortable: true,
      valueFormatter: (params) => {
        const formato = params.data.Formato;
        const valor = params.value;

        if (valor === null || valor === undefined) return "—";

        switch (formato) {
          case "percentagem":
            return `${valor.toFixed(2)}%`;
          case "ratio":
            return `${valor.toFixed(2)}x`;
          default:
            return valor.toFixed(2);
        }
      },
      cellStyle: { color: "#6c757d", fontWeight: "500" },
    },
  ];

  const gridOptions = {
    columnDefs: columnDefs,
    defaultColDef: {
      resizable: true,
      sortable: true,
      filter: true,
    },
    pagination: true,
    paginationPageSize: 20,
    domLayout: "normal",
    rowHeight: 40,
    headerHeight: 45,
    animateRows: true,
    enableCellTextSelection: true,
    suppressMovableColumns: false,
    localeText: {
      page: "Página",
      to: "a",
      of: "de",
      next: "Próxima",
      last: "Última",
      first: "Primeira",
      previous: "Anterior",
      noRowsToShow: "Sem dados para mostrar",
      loadingOoo: "A carregar...",
    },
  };

  gridRacios = agGrid.createGrid(gridDiv, gridOptions);

  // Preencher com dados em cache, se disponíveis
  if (raciosData && gridRacios) {
    gridRacios.setGridOption("rowData", raciosData);
  }

  // Configurar pesquisa
  const searchRacios = document.getElementById("racios-search");
  if (searchRacios) {
    searchRacios.addEventListener("input", function (e) {
      const searchText = e.target.value;
      if (gridRacios) {
        gridRacios.setGridOption("quickFilterText", searchText);
      }
    });
  }
}

function transformRaciosParaTabela(raciosData) {
  if (!raciosData || !raciosData.racios) {
    return [];
  }

  const ano = raciosData.exercicio || new Date().getFullYear();
  const anoAnterior = ano - 1;

  // Mapear categorias para cada rácio
  const categoriaMap = {
    'ROE': 'Rentabilidade',
    'ROA': 'Rentabilidade',
    'Margem EBITDA': 'Rentabilidade',
    'Liquidez Geral': 'Liquidez',
    'Autonomia Financeira': 'Estrutura',
    'Endividamento': 'Estrutura',
    'Solvabilidade': 'Estrutura'
  };

  // Converter array de rácios para formato de tabela
  const tabela = raciosData.racios.map(racio => {
    const valor = parseFloat(racio.valor || 0);
    const categoria = categoriaMap[racio.nome] || 'Outro';
    const formato = racio.unidade === '%' ? 'percentagem' : 'ratio';

    return {
      Categoria: categoria,
      Rubrica: racio.nome,
      [`Ano${ano}`]: valor,
      [`Ano${anoAnterior}`]: 0, // Não temos dados anteriores ainda
      Formato: formato
    };
  });
  return tabela;
}

function loadRaciosData() {
  showLoading("racios");

  const year = getSelectedYear();
  fetch(`api/dashboard/executivo?year=${year}`)
    .then((response) => response.json())
    .then((data) => {
      if (data.success && data.data && data.data.racios) {
        const raciosData = data.data.racios;
        const raciosArray = raciosData.racios || [];
        if (!raciosArray || raciosArray.length === 0) {
          hideLoading("racios");
          showError("racios", "Nenhum dado de rácios disponível");
          return;
        }

        // Atualizar KPIs
        updateRaciosKPIs(raciosArray);

        // Transformar para tabela
        const raciosTabela = transformRaciosParaTabela(raciosData);
        // Atualizar grid SE JÁ estiver inicializada
        if (gridRacios) {
          gridRacios.setGridOption("rowData", raciosTabela);
        } else {
        }

        // Atualizar gráfico
        updateRaciosChart(raciosTabela);

        hideLoading("racios");
      } else {
        hideLoading("racios");
        showError("racios", data.message || "Erro ao carregar rácios");
      }
    })
    .catch((error) => {
      hideLoading("racios");
      showError("racios", "Erro ao carregar dados de rácios");
    });
}

function updateRaciosKPIs(raciosArray) {
  // Criar mapa de rácios para fácil acesso
  const raciosMap = {};
  raciosArray.forEach(racio => {
    const nome = racio.nome || '';
    raciosMap[nome] = parseFloat(racio.valor || 0);

    // Criar também entradas simplificadas para busca parcial
    if (nome.includes('ROE')) raciosMap['ROE'] = parseFloat(racio.valor || 0);
    if (nome.includes('ROA')) raciosMap['ROA'] = parseFloat(racio.valor || 0);
    if (nome.includes('Liquidez Geral')) raciosMap['Liquidez Geral'] = parseFloat(racio.valor || 0);
    if (nome.includes('Autonomia Financeira')) raciosMap['Autonomia Financeira'] = parseFloat(racio.valor || 0);
  });
  const roeElement = document.getElementById("rentabilidade-cp");
  if (roeElement) {
    if (raciosMap['ROE'] !== undefined) {
      roeElement.textContent = raciosMap['ROE'].toFixed(2) + "%";
    } else {
    }
  } else {
  }

  const roaElement = document.getElementById("rentabilidade-ativos");
  if (roaElement) {
    if (raciosMap['ROA'] !== undefined) {
      roaElement.textContent = raciosMap['ROA'].toFixed(2) + "%";
    } else {
    }
  } else {
  }

  const liquidezElement = document.getElementById("liquidez-geral");
  if (liquidezElement) {
    if (raciosMap['Liquidez Geral'] !== undefined) {
      liquidezElement.textContent = raciosMap['Liquidez Geral'].toFixed(2) + "x";
    } else {
    }
  } else {
  }

  const autonomiaElement = document.getElementById("autonomia-financeira");
  if (autonomiaElement) {
    if (raciosMap['Autonomia Financeira'] !== undefined) {
      autonomiaElement.textContent = raciosMap['Autonomia Financeira'].toFixed(2) + "%";
    } else {
    }
  } else {
  }
}

function updateRaciosChart(raciosTabela) {
  const chartContainer = document.getElementById("racios-chart");
  if (!chartContainer) return;

  // Destruir gráfico anterior
  if (raciosChartInstance) {
    raciosChartInstance.destroy();
  }

  const anoAtual =
    raciosTabela.length > 0
      ? Object.keys(raciosTabela[0]).find((k) => k.startsWith("Ano"))
      : `Ano${new Date().getFullYear()}`;

  const anoAnterior =
    raciosTabela.length > 0
      ? Object.keys(raciosTabela[0]).find(
          (k) => k.startsWith("Ano") && k !== anoAtual
        )
      : `Ano${new Date().getFullYear() - 1}`;

  const raciosFiltrados = raciosTabela.filter(
    (r) => r[anoAtual] !== 0 || r[anoAnterior] !== 0
  );

  // Agrupar por categoria
  const categorias = {
    Rentabilidade: [],
    Liquidez: [],
    Estrutura: [],
  };

  raciosFiltrados.forEach((racio) => {
    if (categorias[racio.Categoria]) {
      categorias[racio.Categoria].push(racio);
    }
  });

  const labels = raciosFiltrados.map((r) => r.Rubrica);
  const valores = raciosFiltrados.map((r) => Math.abs(r[anoAtual] || 0));
  const cores = raciosFiltrados.map((r) => {
    switch (r.Categoria) {
      case "Rentabilidade":
        return "#6f42c1"; // Roxo
      case "Liquidez":
        return "#28a745"; // Verde
      case "Estrutura":
        return "#17a2b8"; // Azul
      default:
        return "#6c757d"; // Cinza
    }
  });

  const options = {
    series: [
      {
        name: "Valor",
        data: valores,
      },
    ],
    chart: {
      type: "bar",
      height: 400,
      toolbar: {
        show: true,
        tools: {
          download: true,
          zoom: false,
          zoomin: false,
          zoomout: false,
          pan: false,
          reset: false,
        },
      },
    },
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: "70%",
        borderRadius: 6,
        distributed: true, // Cada barra com cor diferente
      },
    },
    dataLabels: {
      enabled: true,
      formatter: function (val, opts) {
        const racio = raciosFiltrados[opts.dataPointIndex];
        if (!racio) return val.toFixed(0);

        switch (racio.Formato) {
          case "percentagem":
            return val.toFixed(1) + "%";
          case "ratio":
            return val.toFixed(2) + "x";
          default:
            return val.toFixed(1);
        }
      },
      offsetY: -20,
      style: {
        fontSize: "11px",
        colors: ["#304758"],
        fontWeight: "600",
      },
    },
    xaxis: {
      categories: labels,
      labels: {
        rotate: -45,
        rotateAlways: true,
        style: {
          fontSize: "10px",
        },
        trim: false,
      },
    },
    yaxis: {
      labels: {
        formatter: function (val) {
          return val.toFixed(0);
        },
      },
      title: {
        text: "Valor",
      },
    },
    colors: cores,
    legend: {
      show: false, // Cores já identificam categorias
    },
    grid: {
      borderColor: "#e7e7e7",
      strokeDashArray: 3,
    },
    tooltip: {
      enabled: true,
      y: {
        formatter: function (val, opts) {
          const racio = raciosTabela[opts.dataPointIndex];
          if (!racio) return val.toFixed(2);

          switch (racio.Formato) {
            case "percentagem":
              return val.toFixed(2) + "%";
            case "ratio":
              return val.toFixed(2) + "x";
            default:
              return val.toFixed(2);
          }
        },
      },
      x: {
        show: true,
        formatter: function (val, opts) {
          const racio = raciosTabela[opts.dataPointIndex];
          return racio ? `${racio.Categoria}: ${racio.Rubrica}` : val;
        },
      },
    },
  };

  raciosChartInstance = new ApexCharts(chartContainer, options);
  raciosChartInstance.render();
}

function setupRaciosToggle() {
  const toggleChart = document.getElementById("btn-chart-racios");
  const toggleGrid = document.getElementById("btn-table-racios");
  const chartView = document.getElementById("racios-chart");
  const gridView = document.getElementById("racios-grid");

  if (toggleChart && toggleGrid && chartView && gridView) {
    toggleChart.addEventListener("click", function () {
      chartView.style.display = "block";
      gridView.style.display = "none";
      toggleChart.classList.add("btn-primary");
      toggleChart.classList.remove("btn-outline-primary");
      toggleGrid.classList.add("btn-outline-primary");
      toggleGrid.classList.remove("btn-primary");
    });

    toggleGrid.addEventListener("click", function () {
      gridView.style.display = "block";
      chartView.style.display = "none";
      toggleGrid.classList.add("btn-primary");
      toggleGrid.classList.remove("btn-outline-primary");
      toggleChart.classList.add("btn-outline-primary");
      toggleChart.classList.remove("btn-primary");

      // Inicializar grid se ainda não existir
      if (!gridRacios) {
        initRaciosGrid();
      }

      // Refresh grid size
      if (gridRacios) {
        setTimeout(() => {
          gridRacios.sizeColumnsToFit();
        }, 100);
      }
    });
  }
}

// Inicializar toggle ao carregar página
document.addEventListener("DOMContentLoaded", function () {
  setupRaciosToggle();
});


async function handleApiResponse(response) {
  if (response.status === 403) {
    alert("â›” Acesso negado. Não tem permissão para esta ação.");
    throw new Error("Forbidden: Insufficient permissions");
  }

  if (response.status === 401) {
    alert("ðŸ”’ Sessão expirada. Por favor, faça login novamente.");
    window.location.href = "/StartBoostV2/app/views/auth/login.php";
    throw new Error("Unauthorized: Session expired");
  }

  if (!response.ok) {
    const data = await response
      .json()
      .catch(() => ({ message: "Erro desconhecido" }));
    throw new Error(data.message || `HTTP ${response.status}`);
  }

  return response.json();
}

window.addEventListener('yearChanged', function(e) {
  // Recarregar todos os dados
  loadBalanceteData();
  loadBalancoData();
  loadDemonstracaoData();
  loadFluxoData();
  loadRaciosData();
});
