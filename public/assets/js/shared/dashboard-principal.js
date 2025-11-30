// Global chart instances
let chartVisaoIntegrada = null;
let chartRentabilidade = null;
let chartCashFlow = null;
let chartCustosRH = null;
let gridInsights = null;

// Initialize dashboard on DOM ready
document.addEventListener("DOMContentLoaded", function () {
  // Load all components
  updateKPIs();
  loadAlertasFiscais();
  loadVisaoIntegrada();
  loadRentabilidade();
  loadCashFlow();
  loadCustosRH();

  // Refresh every 5 minutes
  setInterval(() => {
    updateKPIs();
    loadAlertasFiscais();
  }, 300000);

  // Listen for year changes
  window.addEventListener('yearChanged', function(e) {
    // Recarregar todos os dados com o novo ano
    updateKPIs();
    loadAlertasFiscais();
    loadVisaoIntegrada();
    loadRentabilidade();
    loadCashFlow();
    loadCustosRH();
  });
});


function updateKPIs() {
  const year = window.DashboardYearFilter ? window.DashboardYearFilter.getYear() : new Date().getFullYear();
  $.ajax({
    url: 'api/dashboard/principal/',
    method: 'GET',
    data: { action: 'kpis', year: year },
    dataType: 'json',
    success: function(data) {
      if (!data.success) {
        showToast(data.message || "Erro ao carregar KPIs", "error");
        return;
      }

      const kpis = data.data;

    // Receita Total
    const receitaElement = document.querySelector(".kpi-receita-total");
    if (receitaElement) {
      receitaElement.textContent = formatCurrency(kpis.receita_total || 0);
    }

    // Total Vendas
    const vendasElement = document.querySelector(".kpi-total-vendas");
    if (vendasElement) {
      vendasElement.textContent = formatCurrency(kpis.total_vendas || 0);
    }

    // Remunerações Totais
    const remuneracoesElement = document.querySelector(
      ".kpi-remuneracoes-totais"
    );
    if (remuneracoesElement) {
      remuneracoesElement.textContent = formatCurrency(
        kpis.remuneracoes_totais || 0
      );
    }

    // Resultado Líquido
    const resultadoElement = document.querySelector(".kpi-resultado-liquido");
    if (resultadoElement) {
      resultadoElement.textContent = formatCurrency(
        kpis.resultado_liquido || 0
      );
      // Manter cor preta para todos os KPIs
      resultadoElement.style.color = "";
    }
    },
    error: function(xhr, status, error) {
      showToast("Erro ao carregar KPIs", "error");
    }
  });
}


function loadAlertasFiscais() {
  const container = document.getElementById("timeline-alertas-fiscais");
  if (!container) {
    return;
  }

  const year = window.DashboardYearFilter ? window.DashboardYearFilter.getYear() : new Date().getFullYear();

  $.ajax({
    url: 'api/dashboard/principal/',
    method: 'GET',
    data: { action: 'alertas', year: year },
    dataType: 'json',
    success: function(data) {
      if (!data.success) {
        container.innerHTML = `
          <div class="alert alert-danger">
            <strong>Erro!</strong> ${data.message || 'Não foi possível carregar os alertas fiscais.'}
          </div>
        `;
        return;
      }

      const alertas = data.data;

    if (!alertas || alertas.length === 0) {
      container.innerHTML = `
        <div class="timeline-empty">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M9 11l3 3L22 4"></path>
            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
          </svg>
          <div>Sem alertas fiscais próximos</div>
          <small class="text-muted">Todas as obrigações estão em dia</small>
        </div>
      `;
      return;
    }

    // Render timeline
    let timelineHTML = '<ul class="timeline-fiscal">';

    alertas.forEach((alerta) => {
      const diasRestantes = alerta.dias_restantes;
      const estado = alerta.estado;

      // Usar cor e classe retornadas pela API (alinhadas com CalendarioController)
      const badgeClass = alerta.cor_class || "badge-info";

      // Determinar texto dos dias
      let daysClass = "info";
      let daysText = `${diasRestantes} dias`;

      if (estado === "em_atraso" || diasRestantes < 0) {
        daysClass = "urgent";
        daysText = "VENCIDO";
      } else if (diasRestantes <= 3) {
        daysClass = "urgent";
      } else if (diasRestantes <= 7) {
        daysClass = "warning";
      }

      timelineHTML += `
        <li class="timeline-item timeline-item-clickable" data-obrigacao-id="${
          alerta.obrigacao_id
        }" data-data="${alerta.data_limite}">
          <div class="timeline-badge ${badgeClass}"></div>
          <div class="timeline-content">
            <div class="timeline-title">${escapeHtml(
              alerta.tipo_obrigacao
            )}</div>
            <div class="timeline-date">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
              </svg>
              ${formatDate(alerta.data_limite)}
              <span class="timeline-days ${daysClass}">${daysText}</span>
            </div>
          </div>
        </li>
      `;
    });

    timelineHTML += "</ul>";
    container.innerHTML = timelineHTML;

    // Adicionar event listeners aos alertas clicáveis
    document.querySelectorAll(".timeline-item-clickable").forEach((item) => {
      item.addEventListener("click", function () {
        const obrigacaoId = this.dataset.obrigacaoId;
        const data = this.dataset.data;

        // Redirecionar para o calendário com a data selecionada
        window.location.href = `/StartBoostV2/app/views/ferramentas/calendario-fiscal.php?date=${data}&highlight=${obrigacaoId}`;
      });
    });
    },
    error: function(xhr, status, error) {
      container.innerHTML = `
        <div class="alert alert-danger">
          <strong>Erro!</strong> Não foi possível carregar os alertas fiscais.
        </div>
      `;
    }
  });
}

function loadVisaoIntegrada() {
  const year = window.DashboardYearFilter ? window.DashboardYearFilter.getYear() : new Date().getFullYear();

  $.ajax({
    url: 'api/dashboard/principal/',
    method: 'GET',
    data: { action: 'visao-integrada', year: year },
    dataType: 'json',
    success: function(data) {
      if (!data.success) {
        const container = document.getElementById("chart-visao-integrada");
        if (container) {
          container.innerHTML = `
            <div class="alert alert-danger">Erro ao carregar gráfico: ${data.message}</div>
          `;
        }
        return;
      }

      const chartData = data.data;

    // Filtrar apenas valores diferentes de 0
    const indices = [];
    const valoresFiltrados = [];
    const categoriasFiltradas = [];
    const coresFiltradas = [];

    (chartData.valores || []).forEach((valor, index) => {
      if (valor !== 0) {
        valoresFiltrados.push(valor);
        categoriasFiltradas.push(chartData.categorias[index]);
        coresFiltradas.push(chartData.cores[index]);
      }
    });

    const options = {
      series: [
        {
          name: "Valores",
          data: valoresFiltrados,
        },
      ],
      chart: {
        type: "bar",
        height: 420,
        toolbar: {
          show: false,
        },
        animations: {
          enabled: true,
          speed: 800,
        },
      },
      colors: coresFiltradas,
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: "60%",
          borderRadius: 8,
          distributed: true, // Cada barra com cor diferente
          dataLabels: {
            position: "top",
          },
        },
      },
      dataLabels: {
        enabled: true,
        formatter: function (val) {
          return (
            val.toLocaleString("pt-PT", {
              minimumFractionDigits: 0,
              maximumFractionDigits: 0,
            }) + " €"
          );
        },
        offsetY: -20,
        style: {
          fontSize: "12px",
          fontWeight: "bold",
          colors: ["#304758"],
        },
      },
      xaxis: {
        categories: categoriasFiltradas,
        labels: {
          style: {
            fontSize: "11px",
            fontWeight: 600,
          },
        },
      },
      yaxis: {
        labels: {
          formatter: function (value) {
            return formatCurrency(value);
          },
        },
        title: {
          text: "Valores (€)",
          style: {
            fontSize: "12px",
            fontWeight: 600,
          },
        },
      },
      title: {
        text:
          "Performance Financeira - Exercício " +
          (chartData.exercicio || new Date().getFullYear()),
        align: "left",
        style: {
          fontSize: "16px",
          fontWeight: 600,
          color: "#2c3e50",
        },
      },
      legend: {
        show: false, // Não mostrar legenda (cores distribuídas nas barras)
      },
      grid: {
        borderColor: "#f1f1f1",
        strokeDashArray: 4,
        yaxis: {
          lines: {
            show: true,
          },
        },
      },
      tooltip: {
        enabled: true,
        y: {
          formatter: function (val, opts) {
            const categoria = categoriasFiltradas[opts.dataPointIndex];
            return (
              categoria +
              ": " +
              val.toLocaleString("pt-PT", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              }) +
              " €"
            );
          },
        },
      },
    };

    // Destroy previous chart if exists
    if (chartVisaoIntegrada) {
      chartVisaoIntegrada.destroy();
    }

    const chartContainer = document.querySelector("#chart-visao-integrada");
    if (!chartContainer) {
      return;
    }

    chartVisaoIntegrada = new ApexCharts(chartContainer, options);
    chartVisaoIntegrada.render();
    },
    error: function(xhr, status, error) {
      const container = document.getElementById("chart-visao-integrada");
      if (container) {
        container.innerHTML = `
          <div class="alert alert-danger">Erro ao carregar gráfico</div>
        `;
      }
    }
  });

}
function loadRentabilidade() {
  const year = window.DashboardYearFilter ? window.DashboardYearFilter.getYear() : new Date().getFullYear();

  $.ajax({
    url: 'api/dashboard/principal/',
    method: 'GET',
    data: { action: 'rentabilidade', year: year },
    dataType: 'json',
    success: function(data) {
      if (!data.success) {
        const container = document.getElementById("chart-rentabilidade");
        if (container) {
          container.innerHTML = `
            <div class="alert alert-danger">Erro ao carregar gráfico: ${data.message}</div>
          `;
        }
        return;
      }

      const chartData = data.data;

    // Filtrar apenas valores diferentes de 0
    const valoresFiltrados = [];
    const categoriasFiltradas = [];
    const coresFiltradas = [];

    (chartData.valores || []).forEach((valor, index) => {
      if (valor !== 0) {
        valoresFiltrados.push(valor);
        categoriasFiltradas.push(chartData.categorias[index]);
        coresFiltradas.push(chartData.cores[index]);
      }
    });

    const options = {
      series: [
        {
          name: "Margem (%)",
          data: valoresFiltrados,
        },
      ],
      chart: {
        type: "bar",
        height: 320,
        toolbar: {
          show: false,
        },
      },
      colors: coresFiltradas,
      plotOptions: {
        bar: {
          horizontal: true,
          distributed: true, // Cada barra com cor diferente
          borderRadius: 6,
          dataLabels: {
            position: "top",
          },
        },
      },
      dataLabels: {
        enabled: true,
        formatter: function (val) {
          return val.toFixed(2) + "%";
        },
        offsetX: 30,
        style: {
          fontSize: "12px",
          fontWeight: "bold",
          colors: ["#fff"],
        },
        dropShadow: {
          enabled: true,
          top: 1,
          left: 1,
          blur: 1,
          opacity: 0.5,
        },
      },
      xaxis: {
        categories: categoriasFiltradas,
        max: 100,
        labels: {
          formatter: function (val) {
            return val.toFixed(0) + "%";
          },
        },
        title: {
          text: "Percentagem (%)",
          style: {
            fontSize: "11px",
            fontWeight: 600,
          },
        },
      },
      yaxis: {
        labels: {
          style: {
            fontSize: "11px",
            fontWeight: 600,
          },
        },
      },
      title: {
        text:
          "Margens de Rentabilidade - Exercício " +
          (chartData.exercicio || new Date().getFullYear()),
        align: "left",
        style: {
          fontSize: "16px",
          fontWeight: 600,
          color: "#2c3e50",
        },
      },
      legend: {
        show: false,
      },
      grid: {
        borderColor: "#e7e7e7",
        strokeDashArray: 4,
        xaxis: {
          lines: {
            show: true,
          },
        },
      },
      tooltip: {
        enabled: true,
        y: {
          formatter: function (val, opts) {
            const categoria = chartData.categorias[opts.dataPointIndex];
            return categoria + ": " + val.toFixed(2) + "%";
          },
        },
      },
    };

    // Destroy previous chart if exists
    if (chartRentabilidade) {
      chartRentabilidade.destroy();
    }

    const chartContainer = document.querySelector("#chart-rentabilidade");
    if (!chartContainer) {
      return;
    }

    chartRentabilidade = new ApexCharts(chartContainer, options);
    chartRentabilidade.render();
    },
    error: function(xhr, status, error) {
      const container = document.getElementById("chart-rentabilidade");
      if (container) {
        container.innerHTML = `
          <div class="alert alert-danger">Erro ao carregar gráfico</div>
        `;
      }
    }
  });
}

function loadCashFlow() {
  const year = window.DashboardYearFilter ? window.DashboardYearFilter.getYear() : new Date().getFullYear();

  $.ajax({
    url: 'api/dashboard/principal/',
    method: 'GET',
    data: { action: 'cashflow', year: year },
    dataType: 'json',
    success: function(data) {
      if (!data.success) {
        const container = document.getElementById("chart-cashflow");
        if (container) {
          container.innerHTML = `
            <div class="alert alert-danger">Erro ao carregar gráfico: ${data.message}</div>
          `;
        }
        return;
      }

      // Processar dados do fluxoResult
      const fluxoResult = data.data.fluxoResult;

    if (!fluxoResult) {
      const container = document.getElementById("chart-cashflow");
      if (container) {
        container.innerHTML = `
          <div class="alert alert-info">
            <i class="ti ti-info-circle me-2"></i>
            Sem dados de Fluxo de Caixa disponíveis para o ano selecionado.
          </div>
        `;
      }
      return;
    }

    const chartData = {
      categorias: [
        "Fluxo Operacional",
        "Fluxo de Investimento",
        "Fluxo de Financiamento",
      ],
      valores: [
        parseFloat(fluxoResult.fluxo_operacional_liquido || 0),
        parseFloat(fluxoResult.fluxo_investimento_liquido || 0),
        parseFloat(fluxoResult.fluxo_financiamento_liquido || 0),
      ],
      cores: ["#2fb344", "#f59f00", "#0054a6"],
      exercicio: fluxoResult.exercicio_atual || new Date().getFullYear(),
      saldo_final: parseFloat(fluxoResult.saldo_final_caixa || 0),
    };

    const options = {
      series: [
        {
          name: "Fluxo (€)",
          data: chartData.valores,
        },
      ],
      chart: {
        type: "bar",
        height: 320,
        toolbar: {
          show: false,
        },
      },
      colors: chartData.cores || ["#d63939", "#f59f00", "#fd7e14"],
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: "60%",
          borderRadius: 8,
          distributed: true, // Cada barra com cor diferente
          dataLabels: {
            position: "top",
          },
        },
      },
      dataLabels: {
        enabled: true,
        formatter: function (val) {
          return (
            val.toLocaleString("pt-PT", {
              minimumFractionDigits: 0,
              maximumFractionDigits: 0,
            }) + " €"
          );
        },
        offsetY: -20,
        style: {
          fontSize: "12px",
          fontWeight: "bold",
          colors: ["#304758"],
        },
      },
      xaxis: {
        categories: chartData.categorias || [
          "Fluxo Operacional",
          "Fluxo de Investimento",
          "Fluxo de Financiamento",
        ],
        labels: {
          style: {
            fontSize: "11px",
            fontWeight: 600,
          },
        },
      },
      yaxis: {
        labels: {
          formatter: function (val) {
            return (
              val.toLocaleString("pt-PT", {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0,
              }) + " €"
            );
          },
        },
        title: {
          text: "Valores (€)",
          style: {
            fontSize: "12px",
            fontWeight: 600,
          },
        },
      },
      title: {
        text:
          "Fluxo de Caixa - Exercício " +
          (chartData.exercicio || new Date().getFullYear()),
        align: "left",
        style: {
          fontSize: "16px",
          fontWeight: 600,
          color: "#2c3e50",
        },
      },
      subtitle: {
        text: chartData.saldo_final
          ? `Saldo Final: ${chartData.saldo_final.toLocaleString("pt-PT", {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2,
            })} €`
          : "",
        align: "left",
        style: {
          fontSize: "13px",
          fontWeight: 500,
          color: chartData.saldo_final < 0 ? "#d63939" : "#2fb344",
        },
      },
      legend: {
        show: false,
      },
      grid: {
        borderColor: "#e7e7e7",
        strokeDashArray: 4,
        yaxis: {
          lines: {
            show: true,
          },
        },
      },
      tooltip: {
        enabled: true,
        y: {
          formatter: function (val, opts) {
            const categoria = chartData.categorias[opts.dataPointIndex];
            return (
              categoria +
              ": " +
              val.toLocaleString("pt-PT", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              }) +
              " €"
            );
          },
        },
      },
    };

    if (chartCashFlow) {
      chartCashFlow.destroy();
    }

    const chartContainer = document.querySelector("#chart-cashflow");
    if (!chartContainer) {
      return;
    }

    chartCashFlow = new ApexCharts(chartContainer, options);
    chartCashFlow.render();
    },
    error: function(xhr, status, error) {
      const container = document.getElementById("chart-cashflow");
      if (container) {
        container.innerHTML = `
          <div class="alert alert-danger">Erro ao carregar gráfico</div>
        `;
      }
    }
  });
}

function loadCustosRH() {
  const year = window.DashboardYearFilter ? window.DashboardYearFilter.getYear() : new Date().getFullYear();

  $.ajax({
    url: 'api/dashboard/principal/',
    method: 'GET',
    data: { action: 'custos-rh', year: year },
    dataType: 'json',
    success: function(data) {
      if (!data.success) {
        const container = document.getElementById("chart-custos-rh");
        if (container) {
          container.innerHTML = `
            <div class="alert alert-danger">Erro ao carregar gráfico: ${data.message}</div>
          `;
        }
        return;
      }

      const chartData = data.data;

    const options = {
      series: [
        {
          name: "Valores (€)",
          data: [
            chartData.remuneracoes_brutas || 0,
            chartData.encargos_empresa || 0,
            chartData.deducoes || 0,
            chartData.liquido_pago || 0,
          ],
        },
      ],
      chart: {
        type: "bar",
        height: 280,
        toolbar: {
          show: false,
        },
        animations: {
          enabled: true,
          speed: 800,
        },
      },
      colors: ["#10b981", "#f59e0b", "#ef4444", "#3b82f6"],
      plotOptions: {
        bar: {
          horizontal: true,
          borderRadius: 6,
          distributed: true,
          dataLabels: {
            position: "top",
          },
        },
      },
      dataLabels: {
        enabled: true,
        formatter: function (val) {
          return formatCurrency(val);
        },
        offsetX: 30,
        style: {
          fontSize: "12px",
          fontWeight: "bold",
          colors: ["#304758"],
        },
      },
      xaxis: {
        categories: [
          "Remunerações Brutas",
          "Encargos Empresa",
          "Deduções (IRS + SS)",
          "Líquido Pago",
        ],
        labels: {
          formatter: function (value) {
            return formatCurrency(value);
          },
        },
      },
      yaxis: {
        labels: {
          style: {
            fontSize: "11px",
            fontWeight: 600,
          },
        },
      },
      title: {
        text: "Distribuição de Custos com Pessoal",
        align: "left",
        style: {
          fontSize: "14px",
          fontWeight: 600,
          color: "#2c3e50",
        },
      },
      legend: {
        show: false,
      },
      grid: {
        borderColor: "#f1f1f1",
        strokeDashArray: 4,
        xaxis: {
          lines: {
            show: true,
          },
        },
      },
      tooltip: {
        enabled: true,
        y: {
          formatter: function (val) {
            return formatCurrency(val);
          },
        },
      },
    };

    if (chartCustosRH) {
      chartCustosRH.destroy();
    }

    const chartContainer = document.querySelector("#chart-custos-rh");
    if (!chartContainer) {
      return;
    }

    chartCustosRH = new ApexCharts(chartContainer, options);
    chartCustosRH.render();
    },
    error: function(xhr, status, error) {
      const container = document.getElementById("chart-custos-rh");
      if (container) {
        container.innerHTML = `
          <div class="alert alert-danger">Erro ao carregar gráfico</div>
        `;
      }
    }
  });
}

function loadInsights() {
  $.ajax({
    url: 'api/dashboard/principal/',
    method: 'GET',
    data: { action: 'insights' },
    dataType: 'json',
    success: function(data) {

    if (!data.success) {
      throw new Error(data.message || "Erro ao carregar insights");
    }

    const insights = data.data || [];

    const columnDefs = [
      {
        field: "mes",
        headerName: "Mês",
        width: 120,
        sortable: true,
        filter: true,
      },
      {
        field: "area",
        headerName: "Área",
        width: 130,
        sortable: true,
        filter: true,
        cellRenderer: (params) => {
          const colors = {
            Financeiro: "bg-blue-lt",
            Comercial: "bg-green-lt",
            RH: "bg-yellow-lt",
          };
          const color = colors[params.value] || "bg-secondary-lt";
          return `<span class="badge ${color}">${params.value}</span>`;
        },
      },
      {
        field: "kpi",
        headerName: "KPI",
        width: 200,
        sortable: true,
        filter: true,
      },
      {
        field: "variacao",
        headerName: "Variação",
        width: 120,
        sortable: true,
        filter: "agNumberColumnFilter",
        cellRenderer: (params) => {
          const value = params.value;
          const color =
            value > 0
              ? "text-success"
              : value < 0
              ? "text-danger"
              : "text-muted";
          const icon = value > 0 ? "↑" : value < 0 ? "↓" : "→";
          return `<span class="${color}"><strong>${icon} ${
            value > 0 ? "+" : ""
          }${value}%</strong></span>`;
        },
      },
      {
        field: "status",
        headerName: "Status",
        width: 120,
        sortable: true,
        filter: true,
        cellRenderer: (params) => {
          const statusMap = {
            Positivo: { class: "badge-success", icon: "✓" },
            Atenção: { class: "badge-warning", icon: "⚠" },
            Crítico: { class: "badge-danger", icon: "✗" },
          };
          const status = statusMap[params.value] || {
            class: "badge-secondary",
            icon: "?",
          };
          return `<span class="badge ${status.class}">${status.icon} ${params.value}</span>`;
        },
      },
      {
        field: "recomendacao",
        headerName: "Recomendação",
        flex: 1,
        minWidth: 300,
        sortable: false,
        filter: true,
        wrapText: true,
        autoHeight: true,
      },
    ];

    const gridOptions = {
      columnDefs: columnDefs,
      rowData: insights,
      defaultColDef: {
        resizable: true,
        sortable: true,
        filter: true,
      },
      pagination: true,
      paginationPageSize: 10,
      paginationPageSizeSelector: [10, 20, 50],
      domLayout: "autoHeight",
      animateRows: true,
      rowSelection: "single",
      localeText: {
        page: "Página",
        of: "de",
        to: "a",
        noRowsToShow: "Sem insights disponíveis",
        loadingOoo: "A carregar...",
      },
    };

    // Destroy previous grid if exists
    if (gridInsights) {
      gridInsights.destroy();
    }

    const gridDiv = document.querySelector("#grid-insights");
    gridInsights = agGrid.createGrid(gridDiv, gridOptions);
    },
    error: function(xhr, status, error) {
      document.getElementById("grid-insights").innerHTML = `
        <div class="alert alert-danger">Erro ao carregar insights</div>
      `;
    }
  });
}

function formatCurrency(value) {
  if (value === null || value === undefined) return "€0,00";
  return new Intl.NumberFormat("pt-PT", {
    style: "currency",
    currency: "EUR",
  }).format(value);
}

function formatNumber(value) {
  if (value === null || value === undefined) return "0";
  return new Intl.NumberFormat("pt-PT").format(value);
}

function formatDate(dateString) {
  if (!dateString) return "";
  const date = new Date(dateString);
  return date.toLocaleDateString("pt-PT", {
    day: "2-digit",
    month: "2-digit",
    year: "numeric",
  });
}

function escapeHtml(text) {
  if (!text) return "";
  const map = {
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#039;",
  };
  return text.replace(/[&<>"']/g, (m) => map[m]);
}

function showToast(message, type = "info") {

}
