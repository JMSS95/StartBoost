
let gridApiMapa = null;
let gridApiProcessamentos = null;
let top5Chart, pesoRelativoChart;

// Definição das colunas - Mapa Vencimentos
const colunasMapaVencimentos = [
  {
    headerName: "Colaborador",
    field: "colaborador",
    minWidth: 180,
    flex: 2,
    pinned: "left",
  },
  {
    headerName: "Contrato",
    field: "contrato",
    minWidth: 110,
    flex: 1,
  },
  {
    headerName: "Tipo",
    field: "tipo_contrato",
    minWidth: 110,
    flex: 1,
  },
  {
    headerName: "Venc. Base",
    field: "vencimento_base",
    minWidth: 120,
    flex: 1,
    valueFormatter: (params) => formatEuro(params.value),
  },
  {
    headerName: "Sub. Alimentação",
    field: "subsidio_alimentacao",
    minWidth: 130,
    flex: 1,
    valueFormatter: (params) => formatEuro(params.value),
  },
  {
    headerName: "Líquido",
    field: "valor_liquido",
    minWidth: 120,
    flex: 1,
    valueFormatter: (params) => formatEuro(params.value),
  },
  {
    headerName: "Encargos",
    field: "total_encargos",
    minWidth: 120,
    flex: 1,
    valueFormatter: (params) => formatEuro(params.value),
  },
  {
    headerName: "Custo Total",
    field: "custo_total",
    minWidth: 130,
    flex: 1,
    valueFormatter: (params) => formatEuro(params.value),
  },
];

// Definição das colunas - Processamentos
const colunasProcessamentos = [
  {
    headerName: "Período",
    field: "periodo",
    minWidth: 90,
    flex: 0.8,
    pinned: "left",
  },
  {
    headerName: "Colaborador",
    field: "colaborador",
    minWidth: 160,
    flex: 1.5,
  },
  {
    headerName: "Tipo Mov.",
    field: "tipo_mov",
    minWidth: 110,
    flex: 1,
  },
  {
    headerName: "Movimento",
    field: "movimento",
    minWidth: 180,
    flex: 2,
  },
  {
    headerName: "Quantidade",
    field: "quantidade",
    minWidth: 100,
    flex: 0.8,
    valueFormatter: (params) => {
      const val = parseFloat(params.value);
      return !isNaN(val) && val > 0 ? val.toFixed(2) : "—";
    },
  },
  {
    headerName: "Valor Remun.",
    field: "valor_remuneracao",
    minWidth: 120,
    flex: 1,
    valueFormatter: (params) => formatEuro(params.value),
  },
  {
    headerName: "Encargo Remun.",
    field: "encargo_remuneracao",
    minWidth: 130,
    flex: 1,
    valueFormatter: (params) => formatEuro(params.value),
  },
  {
    headerName: "Valor Dedução",
    field: "valor_deducao",
    minWidth: 120,
    flex: 1,
    valueFormatter: (params) => formatEuro(params.value),
  },
];

function formatEuro(value) {
  const num = parseFloat(value);
  if (isNaN(num)) return "€0.00";
  return new Intl.NumberFormat("pt-PT", {
    style: "currency",
    currency: "EUR",
  }).format(num);
}

document.addEventListener("DOMContentLoaded", function () {
  inicializarGrids();

  inicializarGraficos();

  carregarDados();

  setupTabEvents();

  setupSearchListeners();
});

function inicializarGrids() {
  // Grid Mapa Vencimentos
  const divMapa = document.querySelector("#grid-mapa-vencimentos");
  if (divMapa) {
    const gridMapa = agGrid.createGrid(divMapa, {
      theme: "legacy",
      columnDefs: colunasMapaVencimentos,
      rowData: [],
      defaultColDef: {
        sortable: true,
        filter: true,
        resizable: true,
      },
      pagination: true,
      paginationPageSize: 20,
      rowHeight: 40,
      headerHeight: 45,
      animateRows: true,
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
      onGridReady: (params) => {
        gridApiMapa = params.api;

        // Ajustar colunas à largura disponível
        setTimeout(() => {
          if (gridApiMapa) {
            gridApiMapa.sizeColumnsToFit();
          }
        }, 100);
      },
    });
  }

  // Grid Processamentos
  const divProcessamentos = document.querySelector("#grid-processamentos");
  if (divProcessamentos) {
    const gridProcessamentos = agGrid.createGrid(divProcessamentos, {
      theme: "legacy",
      columnDefs: colunasProcessamentos,
      rowData: [],
      defaultColDef: {
        sortable: true,
        filter: true,
        resizable: true,
      },
      pagination: true,
      paginationPageSize: 20,
      rowHeight: 40,
      headerHeight: 45,
      animateRows: true,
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
      onGridReady: (params) => {
        gridApiProcessamentos = params.api;

        // Ajustar colunas à largura disponível
        setTimeout(() => {
          if (gridApiProcessamentos) {
            gridApiProcessamentos.sizeColumnsToFit();
          }
        }, 100);
      },
    });
  }
}

function inicializarGraficos() {
  const divTop5 = document.querySelector("#top5-colaboradores-chart");
  if (divTop5) {
    top5Chart = new ApexCharts(divTop5, {
      chart: { type: "bar", height: 350 },
      series: [{ name: "Custo Total", data: [] }],
      xaxis: { categories: [] },
    });
    top5Chart.render();
  }

  // Peso Relativo Chart
  const divPeso = document.querySelector("#peso-relativo-chart");
  if (divPeso) {
    pesoRelativoChart = new ApexCharts(divPeso, {
      chart: { type: "pie", height: 350 },
      series: [],
      labels: [],
    });
    pesoRelativoChart.render();
  }
}

function carregarDados() {
  $.ajax({
    url: "/StartBoostV2/public/api/dashboard/rh/index.php",
    method: "GET",
    dataType: "json",
    success: function(data) {
      if (data.success && data.data) {
        // Carregar dados nos grids
        if (data.data.tables) {
          // Mapa Vencimentos
          if (data.data.tables.mapa_vencimentos && gridApiMapa) {
            gridApiMapa.setGridOption(
              "rowData",
              data.data.tables.mapa_vencimentos
            );
          }

          // Processamentos
          if (data.data.tables.processamentos && gridApiProcessamentos) {
            gridApiProcessamentos.setGridOption(
              "rowData",
              data.data.tables.processamentos
            );
          }
        }

        // Atualizar KPIs
        if (data.data.kpi) {
          atualizarKPIs(data.data.kpi);
        }

        // Atualizar gráficos
        if (data.data.charts) {
          atualizarGraficos(data.data.charts);
        }
      }
    },
    error: function(xhr, status, error) {
    }
  });
}

function atualizarKPIs(kpiData) {
  // Total Remunerações
  const elemRemuneracoes = document.querySelector(".kpi-total-remuneracoes");
  if (elemRemuneracoes && kpiData.total_remuneracoes !== undefined) {
    const valor = formatEuro(kpiData.total_remuneracoes);
    elemRemuneracoes.textContent = valor;
  } else {
  }

  // Total Líquido
  const elemLiquido = document.querySelector(".kpi-total-liquido");
  if (elemLiquido && kpiData.total_liquido !== undefined) {
    const valor = formatEuro(kpiData.total_liquido);
    elemLiquido.textContent = valor;
  } else {
  }

  // Custo Total
  const elemCusto = document.querySelector(".kpi-cost-total");
  if (elemCusto && kpiData.custo_total !== undefined) {
    const valor = formatEuro(kpiData.custo_total);
    elemCusto.textContent = valor;
  } else {
  }

  // Total Colaboradores
  const elemColaboradores = document.querySelector(".kpi-total-colaboradores");
  if (elemColaboradores && kpiData.total_colaboradores !== undefined) {
    elemColaboradores.textContent = kpiData.total_colaboradores;
  } else {
  }
}

function atualizarGraficos(chartsData) {
  // Top 5 Colaboradores
  if (chartsData.top5_colaboradores && top5Chart) {
    const { labels, values } = chartsData.top5_colaboradores;

    top5Chart.updateOptions({
      series: [{ name: "Custo Total", data: values }],
      xaxis: { categories: labels },
    });
  } else {
  }

  // Peso Relativo
  if (chartsData.peso_relativo_top5 && pesoRelativoChart) {
    const { labels, values } = chartsData.peso_relativo_top5;

    pesoRelativoChart.updateOptions({
      series: values,
      labels: labels,
    });
  } else {
  }
}

function setupTabEvents() {
  const tabLinks = document.querySelectorAll('a[data-bs-toggle="tab"]');
  tabLinks.forEach((link) => {
    link.addEventListener("shown.bs.tab", function (event) {
      const targetId = event.target.getAttribute("href");

      // Redimensionar grid da tab ativa
      if (targetId === "#tab-mapa-vencimentos" && gridApiMapa) {
        setTimeout(() => gridApiMapa.sizeColumnsToFit(), 100);
      } else if (targetId === "#tab-processamentos" && gridApiProcessamentos) {
        setTimeout(() => gridApiProcessamentos.sizeColumnsToFit(), 100);
      }
    });
  });
}

function setupSearchListeners() {
  // Pesquisa no Mapa de Vencimentos
  const searchMapa = document.getElementById("search-mapa-vencimentos");
  if (searchMapa) {
    searchMapa.addEventListener("input", function (e) {
      const searchText = e.target.value;
      if (gridApiMapa) {
        gridApiMapa.setGridOption("quickFilterText", searchText);
      }
    });
  }

  // Pesquisa nos Processamentos
  const searchProcessamentos = document.getElementById("search-processamentos");
  if (searchProcessamentos) {
    searchProcessamentos.addEventListener("input", function (e) {
      const searchText = e.target.value;
      if (gridApiProcessamentos) {
        gridApiProcessamentos.setGridOption("quickFilterText", searchText);
      }
    });
  }
}

async function handleApiResponse(response) {
  if (response.status === 403) {
    alert("â›” Acesso negado. Não tem permissão para esta ação.");
    throw new Error("Forbidden: Insufficient permissions");
  }

  if (response.status === 401) {
    alert("ðŸ”’ Sessão expirada. Por favor, faça login novamente.");
    window.location.href = "/auth/login";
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
