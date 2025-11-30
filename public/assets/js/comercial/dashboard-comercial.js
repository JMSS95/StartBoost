(function ($) {
  // Utility formatters
  function formatEuro(value) {
    try {
      return new Intl.NumberFormat("pt-PT", {
        style: "currency",
        currency: "EUR",
      }).format(value);
    } catch (e) {
      return "€0";
    }
  }

  function formatPercentage(value) {
    return `${Number(value).toFixed(2)}%`;
  }

  // Placeholder holders for chart instances
  let comprasVendasChart,
    vendasArtigoChart,
    projecoesReceitaChart,
    fornecedoresChart;
  let comprasGridApi, topClientesGridApi;

  // Column definitions for AG Grid (same as original)
  const topClientesColumnDefs = [
    {
      headerName: "Cliente",
      field: "Cliente",
      flex: 1,
      minWidth: 100,
      cellRenderer: (params) => {
        const codigo =
          params.data &&
          (params.data.Cliente ||
            params.data.codigo ||
            params.data.Cliente ||
            params.data.codigo);
        return `<span style="color: #1e40af; cursor: pointer; text-decoration: underline; font-weight: 600;" onclick="window.showTopClientDetails && window.showTopClientDetails('${codigo}')">#${
          params.value || codigo || ""
        }</span>`;
      },
      filter: "agTextColumnFilter",
    },
    {
      headerName: "Nome da Empresa",
      field: "Nome",
      flex: 2,
      minWidth: 150,
      filter: "agTextColumnFilter",
    },
    {
      headerName: "Volume de Vendas",
      field: "VolumeLiquidoVendas",
      flex: 1,
      minWidth: 130,
      cellClass: "text-end fw-bold text-success",
      valueFormatter: (params) => formatEuro(params.value),
      filter: "agNumberColumnFilter",
    },
  ];

  const comprasColumnDefs = [
    {
      headerName: "Artigo",
      field: "Artigo",
      flex: 1,
      minWidth: 80,
      cellRenderer: (params) =>
        `<span class="badge badge-outline text-primary">${params.value}</span>`,
      filter: "agTextColumnFilter",
      sortable: true,
    },
    {
      headerName: "Descrição",
      field: "Descricao",
      flex: 2,
      minWidth: 200,
      filter: "agTextColumnFilter",
      sortable: true,
    },
    {
      headerName: "Total Compras",
      field: "TotalCompras",
      flex: 1,
      minWidth: 120,
      cellClass: "text-end fw-bold text-danger",
      valueFormatter: (params) => formatEuro(params.value),
      filter: "agNumberColumnFilter",
      sortable: true,
      sort: "desc", // Set this column's default sort
      sortIndex: 0, // Make this the primary sort column
    },
    {
      headerName: "Total Homólogas",
      field: "TotalComprasHomologas",
      flex: 1,
      minWidth: 130,
      cellClass: "text-end",
      valueFormatter: (params) => formatEuro(params.value),
      filter: "agNumberColumnFilter",
    },
    {
      headerName: "Variação",
      field: "VariacaoCompras",
      flex: 1,
      minWidth: 100,
      cellClass: "text-end",
      valueFormatter: (params) => formatEuro(params.value),
      filter: "agNumberColumnFilter",
    },
  ];

  // Expose showTopClientDetails to window so cellRenderer can call it
  window.showTopClientDetails = function (codigo) {
    if (!codigo) return;
    // Try to read from grid data
    let rowData = [];
    if (topClientesGridApi) {
      topClientesGridApi.forEachNode(function (node) {
        rowData.push(node.data);
      });
      const client = rowData.find(
        (r) =>
          r.Cliente == codigo ||
          r.codigo == codigo ||
          r.Cliente == "#" + codigo ||
          r.codigo == "#" + codigo
      );
      if (client) {
        Swal.fire({
          title: `Detalhes - ${client.Nome || client.nome || ""}`,
          html: `
            <div class="row text-start">
              <div class="col-6">
                <strong>Código:</strong> #${
                  client.Cliente || client.codigo || ""
                }<br>
                <strong>Nome da Empresa:</strong> ${
                  client.Nome || client.nome || ""
                }<br>
                <strong>Volume de Vendas:</strong> ${formatEuro(
                  client.VolumeLiquidoVendas || client.vendas || 0
                )}<br>
              </div>
            </div>
          `,
          showConfirmButton: true,
          confirmButtonText: "Fechar",
          width: "550px",
        });
      }
    }
  };

  function initializeGridOptions(data) {
    const topClientesGridOptions = {
      columnDefs: topClientesColumnDefs,
      rowData: data.topClientes || [],
      defaultColDef: {
        sortable: true,
        resizable: true,
        filter: true,
        minWidth: 100,
      },
      rowSelection: "multiple",
      enableCellTextSelection: true,
      suppressMenuHide: true,
      animateRows: true,
      rowHeight: 50,
      headerHeight: 45,
      domLayout: "normal",
      suppressColumnVirtualisation: true,
      includeHiddenColumnsInQuickFilter: true,
      quickFilterText: "",
      onGridReady: function (params) {
        topClientesGridApi = params.api;

        if (topClientesGridApi) {
          // Ensure data is loaded
          if (!params.api.getDisplayedRowCount()) {
            params.api.setRowData(data.topClientes || []);
          }

          topClientesGridApi.sizeColumnsToFit();

          // Connect search input
          const searchInput = document.getElementById("search-top-clientes");
          if (searchInput) {

            searchInput.removeEventListener("input", topClientesSearchHandler);
            searchInput.addEventListener("input", topClientesSearchHandler);

          } else {

          }
        }
      },
      onGridSizeChanged: function (params) {
        if (topClientesGridApi) {
          setTimeout(() => topClientesGridApi.sizeColumnsToFit(), 0);
        }
      },
    };

    const comprasGridOptions = {
      columnDefs: comprasColumnDefs,
      rowData: data.compras || [],
      defaultColDef: { sortable: true, resizable: true, filter: true },
      rowSelection: "multiple",
      enableCellTextSelection: true,
      suppressMenuHide: true,
      animateRows: true,
      rowHeight: 50,
      headerHeight: 45,
      includeHiddenColumnsInQuickFilter: true,
      quickFilterText: "",
      onGridReady: function (params) {
        comprasGridApi = params.api;
        comprasGridApi.sizeColumnsToFit();
        setTimeout(() => {
          const searchInput = document.getElementById("search-compras");
          if (searchInput) {

            searchInput.removeEventListener("input", comprasSearchHandler);
            searchInput.addEventListener("input", comprasSearchHandler);

          } else {

          }
        }, 50);
      },
      onGridSizeChanged: function () {
        if (comprasGridApi) comprasGridApi.sizeColumnsToFit();
      },
    };

    return { topClientesGridOptions, comprasGridOptions };
  }

  function topClientesSearchHandler(event) {
    const filterValue = event.target.value;
    if (topClientesGridApi) {
      topClientesGridApi.setGridOption("quickFilterText", filterValue);

    }
  }

  function comprasSearchHandler(event) {
    const filterValue = event.target.value;
    if (comprasGridApi) {
      comprasGridApi.setGridOption("quickFilterText", filterValue);

    }
  }

  function renderCharts(db) {
    // db contains the tables from the server

    // Prepare data mapping
    // compras_periodo and vendas_periodo expected fields: Mes, VolumeLiquidoCompras, VolumeLiquidoVendas, etc.
    const comprasPeriodo = db.compras_periodo || [];
    const vendasPeriodo = db.vendas_periodo || [];

    // map months to ordered arrays Jan-Jul or Jan-Dec
    const monthOrderJanJul = ["Jan", "Fev", "Mar", "Abr", "Mai", "Jun", "Jul"];
    const monthOrderFull = [
      "Jan",
      "Fev",
      "Mar",
      "Abr",
      "Mai",
      "Jun",
      "Jul",
      "Ago",
      "Set",
      "Out",
      "Nov",
      "Dez",
    ];

    // Normalize month values coming from the DB to short Portuguese month names
    function normalizeMonth(raw) {
      if (raw === null || raw === undefined) return null;
      // If numeric (1..12 or '01')
      const asNum = Number(String(raw).replace(/^0+/, ""));
      const short = [
        "Jan",
        "Fev",
        "Mar",
        "Abr",
        "Mai",
        "Jun",
        "Jul",
        "Ago",
        "Set",
        "Out",
        "Nov",
        "Dez",
      ];
      if (!isNaN(asNum) && asNum >= 1 && asNum <= 12) return short[asNum - 1];

      // If value contains a hyphen like '2024-01' or '01/2024'
      const hyphenMatch = String(raw).match(/-(\d{1,2})(?:$|[^\d])/);
      if (hyphenMatch) {
        const n = Number(hyphenMatch[1]);
        if (!isNaN(n) && n >= 1 && n <= 12) return short[n - 1];
      }

      // Normalize common Portuguese month names and abbreviations
      const s = String(raw).trim().toLowerCase();
      const map = {
        janeiro: "Jan",
        jan: "Jan",
        fevereiro: "Fev",
        fev: "Fev",
        março: "Mar",
        marco: "Mar",
        mar: "Mar",
        abril: "Abr",
        abr: "Abr",
        maio: "Mai",
        mai: "Mai",
        junho: "Jun",
        jun: "Jun",
        julho: "Jul",
        jul: "Jul",
        agosto: "Ago",
        ago: "Ago",
        setembro: "Set",
        set: "Set",
        outubro: "Out",
        out: "Out",
        novembro: "Nov",
        nov: "Nov",
        dezembro: "Dez",
        dez: "Dez",
      };
      if (map[s]) return map[s];

      // Last-resort: try first three letters
      const three = s.substr(0, 3);
      for (const k in map) {
        if (k.substr(0, 3) === three) return map[k];
      }
      return null;
    }

    function extractSeriesForMonths(rows, valueField, months) {
      // Create a map to hold our values
      const mapVal = {};

      // Process each row from the database
      rows.forEach((r) => {
        const raw =
          r.Mes !== undefined ? r.Mes : r.mes !== undefined ? r.mes : null;
        const key = normalizeMonth(raw);
        // Only process if we have a valid month and value
        if (key && key in mapVal) {
          // Add to existing value for the month (accumulate if multiple entries exist)
          mapVal[key] =
            (mapVal[key] || 0) +
            (r[valueField] !== undefined ? Number(r[valueField]) : 0);
        } else if (key) {
          // First entry for this month
          mapVal[key] = r[valueField] !== undefined ? Number(r[valueField]) : 0;
        }
      });

      // Map to the specified months, maintaining order
      return months.map((m) => {
        // Round to 2 decimal places to avoid floating point issues
        return Math.round((mapVal[m] || 0) * 100) / 100;
      });
    }

    // Compras and Vendas series Jan-Jul
    const comprasJanJul = extractSeriesForMonths(
      comprasPeriodo,
      "VolumeLiquidoCompras",
      monthOrderJanJul
    );
    const vendasJanJul = extractSeriesForMonths(
      vendasPeriodo,
      "VolumeLiquidoVendas",
      monthOrderJanJul
    );

    // Margem Bruta approximated as vendas - compras per month
    const margemJanJul = comprasJanJul.map(
      (c, i) => (vendasJanJul[i] || 0) - (c || 0)
    );

    // Destroy existing chart instances if present
    try {
      comprasVendasChart && comprasVendasChart.destroy();
    } catch (e) {}
    try {
      vendasArtigoChart && vendasArtigoChart.destroy();
    } catch (e) {}
    try {
      projecoesReceitaChart && projecoesReceitaChart.destroy();
    } catch (e) {}
    try {
      fornecedoresChart && fornecedoresChart.destroy();
    } catch (e) {}

    const comprasVendasOptions = {
      series: [
        { name: "Compras", data: comprasJanJul },
        { name: "Vendas", data: vendasJanJul },
        { name: "Margem Bruta", data: margemJanJul },
      ],
      chart: { type: "line", height: 400, toolbar: { show: false } },
      colors: ["#2fb344", "#d63384", "#206bc4"],
      stroke: { width: 3, curve: "smooth" },
      markers: { size: 5 },
      dataLabels: { enabled: false },
      xaxis: { categories: monthOrderJanJul },
      yaxis: { labels: { formatter: (val) => formatEuro(val) } },
      legend: { position: "top" },
      grid: { show: true, strokeDashArray: 3, borderColor: "#e2e8f0" },
    };
    const comprasVendasEl = document.querySelector("#compras-vendas-chart");
    if (comprasVendasEl) {
      comprasVendasChart = new ApexCharts(
        comprasVendasEl,
        comprasVendasOptions
      );
      comprasVendasChart.render();
    } else {

    }

    const vendasArtigoRows = (db.vendas_artigo || []).map((r) => {
      const totalVendas = Number(
        r.TotalVendas || r.totalvendas || r.total_vendas || 0
      );
      return {
        Artigo: r.Artigo || r.artigo,
        Descricao: r.Descricao || r.descricao || "",
        TotalVendas: totalVendas,
      };
    });

    // Ensure order: Plano Pro, Plano Premium, Plano Starter
    const planOrderNames = ["Plano Pro", "Plano Premium", "Plano Starter"];

    // First try to match by product name (case-insensitive contains)
    const usedIndexes = new Set();
    // Process values ensuring they are valid numbers
    const vendasByPlan = planOrderNames.map((name) => {
      const idx = vendasArtigoRows.findIndex((r) =>
        (r.Descricao || "").toLowerCase().includes(name.toLowerCase())
      );
      if (idx >= 0) {
        usedIndexes.add(idx);
        const value = parseFloat(vendasArtigoRows[idx].TotalVendas);

        return isNaN(value) ? 0 : value;
      }
      return 0;
    });

    // Verify the final values

    // If any plan is still zero, fallback to top-3 by TotalVendas and assign remaining slots
    const remainingSlots = [];
    vendasByPlan.forEach((v, i) => {
      if (!v) remainingSlots.push(i);
    });
    if (remainingSlots.length > 0 && vendasArtigoRows.length > 0) {
      // build sorted list of indices by TotalVendas desc, excluding already used
      const sorted = vendasArtigoRows
        .map((r, idx) => ({ idx, total: r.TotalVendas || 0 }))
        .filter((x) => !usedIndexes.has(x.idx))
        .sort((a, b) => b.total - a.total);
      // fill remaining slots with top values in order
      for (let s = 0; s < remainingSlots.length && s < sorted.length; s++) {
        vendasByPlan[remainingSlots[s]] = sorted[s].total || 0;
        usedIndexes.add(sorted[s].idx);
      }
    }

    // Log the actual values being passed to the chart

const vendasArtigoOptions = {
      series: vendasByPlan,
      chart: {
        type: "donut",
        height: 400,
      },
      labels: planOrderNames.map((n) => n.toUpperCase()),
      colors: ["#1e3a8a", "#3b82f6", "#60a5fa"],
      plotOptions: {
        pie: {
          donut: {
            size: "65%",
            labels: {
              show: true,
              name: {
                show: true,
              },
              value: {
                show: true,
                formatter: function (val) {
                  return "€" + (val / 1000).toFixed(1) + "k";
                },
              },
              total: {
                show: true,
                label: "Total Vendas",
                formatter: function () {
                  return (
                    "€" +
                    (vendasByPlan.reduce((a, b) => a + b, 0) / 1000).toFixed(
                      1
                    ) +
                    "k"
                  );
                },
              },
            },
          },
        },
      },
      states: {
        hover: {
          filter: { type: "none" },
        },
      },
      dataLabels: {
        enabled: true,
        distributed: true,
        formatter: function (val, opts) {
          const value = opts.w.globals.seriesTotals[opts.seriesIndex];
          return "€" + (value / 1000).toFixed(1) + "k";
        },
        style: {
          fontSize: "14px",
          fontWeight: 600,
          colors: ["#fff"],
        },
        background: {
          enabled: false,
        },
        dropShadow: {
          enabled: false,
        },
      },
      tooltip: {
        enabled: true,
        y: {
          formatter: function (val) {
            return "€" + (val / 1000).toFixed(1) + "k";
          },
        },
      },
      legend: { position: "bottom", fontSize: "14px" },
      responsive: [
        {
          breakpoint: 480,
          options: { chart: { height: 300 }, legend: { position: "bottom" } },
        },
      ],
    };
    const vendasArtigoEl = document.querySelector("#vendas-artigo-chart");
    if (vendasArtigoEl) {
      vendasArtigoChart = new ApexCharts(vendasArtigoEl, vendasArtigoOptions);
      vendasArtigoChart.render();
    } else {

    }

    const vendasJanDec = extractSeriesForMonths(
      vendasPeriodo,
      "VolumeLiquidoVendas",
      monthOrderFull
    );

    // Calculate average growth from May-June for projections
    const maiIndex = monthOrderFull.indexOf("Mai");
    const junIndex = monthOrderFull.indexOf("Jun");
    const julIndex = monthOrderFull.indexOf("Jul");

    // Get May-June values for baseline
    const maiValue = vendasJanDec[maiIndex] || 0;
    const junValue = vendasJanDec[junIndex] || 0;

    // Calculate base value for projections (average of May-June)
    const baselineValue = (maiValue + junValue) / 2;

    // Create projection data arrays
    const realData = vendasJanDec;
    const conservadoraData = new Array(12).fill(0);
    const realistaData = new Array(12).fill(0);
    const otimistaData = new Array(12).fill(0);

    // Fill projections only from July onwards
    for (let i = julIndex; i < 12; i++) {
      conservadoraData[i] = Math.round(baselineValue * 0.8 * 100) / 100;
      realistaData[i] = Math.round(baselineValue * 100) / 100;
      otimistaData[i] = Math.round(baselineValue * 1.2 * 100) / 100;
    }

    const projecoesSeries = [
      { name: "Real", data: realData },
      { name: "Conservadora (-20%)", data: conservadoraData },
      { name: "Realista (atual)", data: realistaData },
      { name: "Otimista (+20%)", data: otimistaData },
    ];

    const projecoesOptions = {
      series: projecoesSeries,
      chart: {
        type: "line",
        height: 400,
        toolbar: { show: false },
        animations: {
          enabled: true,
          easing: "easeinout",
        },
      },
      colors: ["#1e3a8a", "#dc2626", "#10b981", "#f59e0b"],
      stroke: {
        width: [4, 2, 3, 2],
        curve: "smooth",
        dashArray: [0, 5, 0, 5],
      },
      markers: {
        size: [6, 4, 5, 4],
        hover: {
          size: 8,
        },
      },
      xaxis: {
        categories: monthOrderFull,
        axisTicks: {
          show: true,
        },
        axisBorder: {
          show: true,
        },
      },
      yaxis: {
        min: 0,
        labels: {
          formatter: (val) => (val > 0 ? `€${val}k` : "€0"),
          style: {
            colors: "#475569",
          },
        },
        title: {
          text: "Volume de Vendas",
        },
      },
      legend: {
        position: "top",
        horizontalAlign: "center",
        markers: {
          width: 12,
          height: 12,
          strokeWidth: 0,
          radius: 12,
        },
      },
      grid: {
        show: true,
        strokeDashArray: 3,
        borderColor: "#e2e8f0",
        padding: {
          right: 20,
        },
      },
      annotations: {
        xaxis: [
          {
            x: "Jul",
            borderColor: "#999",
            borderWidth: 2,
            label: {
              text: "Início das Projeções",
              style: {
                color: "#fff",
                background: "#999",
              },
            },
            strokeDashArray: 0,
          },
        ],
      },
      tooltip: {
        shared: true,
        intersect: false,
        y: {
          formatter: function (val) {
            return val > 0 ? `€${val}k` : "€0";
          },
        },
      },
      dataLabels: {
        enabled: false,
      },
    };

    const projecoesEl = document.querySelector("#projecoes-receita-chart");
    if (projecoesEl) {
      projecoesReceitaChart = new ApexCharts(projecoesEl, projecoesOptions);
      projecoesReceitaChart.render();
    } else {

    }

    // 5. Fornecedores chart - use compras_fornecedor table
    const comprasFornecedorRows = db.compras_fornecedor || [];
    const fornecedorLabels = comprasFornecedorRows.map(
      (r) => r.Nome || r.Fornecedor || "Sem nome"
    );
    const fornecedorValues = comprasFornecedorRows.map((r) =>
      Number(r.VolumeLiquidoCompras || 0)
    );

      "Fornecedores data:",
      comprasFornecedorRows.map((r) => ({
        nome: r.Nome,
        fornecedor: r.Fornecedor,
        valor: r.VolumeLiquidoCompras,
      }))
    );

    const fornecedoresOptions = {
      series: [
        { name: "Volume de Compras", type: "column", data: fornecedorValues },
      ],
      chart: {
        height: 400,
        type: "line",
        toolbar: { show: false },
      },
      stroke: { width: [0, 4] },
      title: { text: "Fornecedores por Volume" },
      dataLabels: {
        enabled: false, // Disabled data labels, values will only show on hover
      },
      labels: fornecedorLabels,
      xaxis: {
        type: "category",
        labels: {
          trim: true,
          rotate: -45,
          style: {
            fontSize: "12px",
          },
        },
      },
      yaxis: [
        {
          title: { text: "Volume de Compras" },
          labels: {
            formatter: function (val) {
              return formatEuro(val);
            },
          },
        },
      ],
      tooltip: {
        y: {
          formatter: function (val) {
            return formatEuro(val);
          },
        },
      },
      plotOptions: {
        bar: {
          borderRadius: 4,
        },
      },
    };

    const fornecedoresEl = document.querySelector(
      "#compras-vendas-fornecedor-chart"
    );
    if (fornecedoresEl) {
      fornecedoresChart = new ApexCharts(fornecedoresEl, fornecedoresOptions);
      fornecedoresChart.render();
    } else {

    }
  }

  function initGrids(data) {
    // Initialize both top clientes and compras grids

    initTopClientesGrid(data);
    initComprasGrid(data);
  }

  function initComprasGrid(data) {
    // Format compras data
    const comprasRows = (data.compras_artigo || []).map((r) => ({
      Artigo: r.Artigo || r.artigo || "",
      Descricao: r.Descricao || r.descricao || "",
      TotalCompras: Number(r.TotalCompras || r.totalCompras || 0),
      TotalComprasHomologas: Number(
        r.TotalComprasHomologas || r.totalHomologas || 0
      ),
      VariacaoCompras: Number(r.VariacaoCompras || r.variacaoCompras || 0),
    }));

    const comprasParentContainer = document.querySelector("#compras-table");
    if (!comprasParentContainer) {

      return;
    }

    Object.assign(comprasParentContainer.style, {
      width: "100%",
      height: "400px",
      position: "relative",
      display: "block",
    });

    comprasParentContainer.innerHTML = `
      <div id="agGridCompras"
           class="ag-theme-quartz"
           style="width: 100%;
                  height: 100%;
                  display: block;
                  min-height: 400px;
                  border: 1px solid #e2e8f0;
                  border-radius: 4px;
                  overflow: hidden;">
      </div>
    `;

    const comprasGridDiv = document.querySelector("#agGridCompras");
    if (!comprasGridDiv) {

      return;
    }

    const gridOptions = {
      theme: "legacy",
      columnDefs: comprasColumnDefs,
      defaultColDef: {
        sortable: true,
        filter: true,
        resizable: true,
        suppressMovable: true,
        sortingOrder: ["desc", "asc", null],
      },
      rowData: comprasRows,
      pagination: true,
      paginationPageSize: 20,
      rowHeight: 40,
      headerHeight: 45,
      animateRows: true,
      enableCellTextSelection: true,
      suppressMovableColumns: false,
      domLayout: "normal",
      suppressColumnVirtualisation: true,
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

        comprasGridApi = params.api;
        if (params.api) {
          setTimeout(() => {
            params.api.sizeColumnsToFit();
              "Compras grid sizing complete, rows:",
              params.api.getDisplayedRowCount()
            );
          }, 100);
        }
      },
    };

    try {

      const grid = agGrid.createGrid(comprasGridDiv, gridOptions);

      // Initialize search (createGrid retorna a API diretamente no v34)
      const searchInput = document.querySelector("#search-compras");
      if (searchInput && grid) {

        searchInput.addEventListener("input", (e) => {
          const searchText = e.target.value;
          grid.setGridOption("quickFilterText", searchText);

        });

      } else {

      }
    } catch (err) {

    }
  }

  function initTopClientesGrid(data) {
    // Normalize data structure to ensure consistency
    const vendasCliente = (data.vendas_cliente || [])
      .map((r) => ({
        Cliente: String(r.Cliente || r.codigo || "").trim(),
        Nome: String(r.Nome || r.nome || "").trim(),
        VolumeLiquidoVendas: Number(
          r.VolumeLiquidoVendas || r.VolumeLiquidoVendasHomologo || 0
        ),
      }))
      .filter((r) => r.Cliente && r.Nome); // Only include rows with required data

    // Ensure the parent container exists and has proper dimensions
    const parentContainer = document.querySelector("#top-clientes-table");
    if (!parentContainer) {

      return;
    }

    // Set explicit dimensions on parent
    Object.assign(parentContainer.style, {
      width: "100%",
      height: "400px",
      position: "relative",
      display: "block",
    });

    // Create a fresh grid container with explicit styles
    parentContainer.innerHTML = `
      <div id="agGridTopClientes"
           class="ag-theme-quartz"
           style="width: 100%;
                  height: 100%;
                  display: block;
                  min-height: 400px;
                  border: 1px solid #e2e8f0;
                  border-radius: 4px;
                  overflow: hidden;">
      </div>
    `;

    const topClientesGridDiv = document.querySelector("#agGridTopClientes");
    if (!topClientesGridDiv) {

      return;
    }

    // Double check theme classes
    if (!topClientesGridDiv.classList.contains("ag-theme-quartz")) {

      topClientesGridDiv.classList.add("ag-theme-quartz");
    }

    // Configure the grid options
    const gridOptions = {
      theme: "legacy",
      columnDefs: [
        {
          headerName: "Cliente",
          field: "Cliente",
          flex: 1,
          minWidth: 100,
          cellRenderer: (params) => {
            const codigo = params.data?.Cliente || "";
            return `<span style="color: #1e40af; cursor: pointer; text-decoration: underline; font-weight: 600;" onclick="window.showTopClientDetails('${codigo}')">#${codigo}</span>`;
          },
          filter: "agTextColumnFilter",
          sortable: true,
        },
        {
          headerName: "Nome da Empresa",
          field: "Nome",
          flex: 2,
          minWidth: 150,
          filter: "agTextColumnFilter",
          sortable: true,
        },
        {
          headerName: "Volume de Vendas",
          field: "VolumeLiquidoVendas",
          flex: 1,
          minWidth: 130,
          cellClass: "text-end fw-bold text-success",
          valueFormatter: (params) => formatEuro(params.value),
          filter: "agNumberColumnFilter",
          sortable: true,
          sort: "desc",
          sortIndex: 0,
        },
      ],
      defaultColDef: {
        resizable: true,
        sortable: true,
        filter: true,
        suppressMovable: true,
        sortingOrder: ["desc", "asc", null],
      },
      rowData: vendasCliente,
      pagination: true,
      paginationPageSize: 20,
      rowHeight: 40,
      headerHeight: 45,
      animateRows: true,
      enableCellTextSelection: true,
      suppressMovableColumns: false,
      domLayout: "normal",
      suppressColumnVirtualisation: true,
      suppressRowVirtualisation: false,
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

        topClientesGridApi = params.api;
        if (params.api) {
          setTimeout(() => {
            params.api.sizeColumnsToFit();
              "Grid sizing complete, visible rows:",
              params.api.getDisplayedRowCount()
            );
          }, 100);
        }
      },
    };

    try {
      // Verify AG Grid is loaded
      if (typeof agGrid === "undefined") {

        return;
      }

        containerFound: !!topClientesGridDiv,
        containerClasses: topClientesGridDiv.className,
        containerDimensions: topClientesGridDiv.getBoundingClientRect(),
        dataRows: vendasCliente.length,
        columns: gridOptions.columnDefs.length,
      });

      const grid = agGrid.createGrid(topClientesGridDiv, gridOptions);

      // No AG Grid v34, createGrid retorna a API diretamente
      if (grid) {
        topClientesGridApi = grid;
        setTimeout(() => {
          topClientesGridApi.sizeColumnsToFit();
          const displayedRows = topClientesGridApi.getDisplayedRowCount();
            displayedRows,
            containerVisible: topClientesGridDiv.offsetParent !== null,
            containerHeight: topClientesGridDiv.offsetHeight,
            firstRow:
              displayedRows > 0
                ? topClientesGridApi.getDisplayedRowAtIndex(0)
                : null,
          });

          // Initialize search
          const searchInput = document.querySelector("#search-top-clientes");
          if (searchInput) {

            searchInput.addEventListener("input", (e) => {
              const searchText = e.target.value;
              topClientesGridApi.setGridOption("quickFilterText", searchText);

            });

          } else {

          }
        }, 100);
      } else {

      }
    } catch (err) {

    }

    // Initialize search functionality
    const searchInput = document.querySelector("#search-top-clientes");
    if (searchInput && topClientesGridApi) {
      searchInput.addEventListener("input", (e) => {
        topClientesGridApi.setQuickFilter(e.target.value);
      });
    }
  }

  async function fetchDataAndRender() {

    try {

      const response = await fetch("dashboards/comercial.php?action=all", {
        method: "GET",
        headers: {
          "Content-Type": "application/json",
        },
      });

      if (!response.ok) {
        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
      }

      const res = await response.json();

      if (!res) {

        return;
      }

      if (!res.success) {

        return;
      }

      if (!res.data) {

        return;
      }

      // Extrair tables e kpi da estrutura retornada
      const db = res.data.tables || res.data || {};
      const kpiData = res.data.kpi || {};

if (!db.vendas_periodo)

      if (!db.compras_periodo)

// Initialize grids with db
      initGrids(db);
      try {
          "Top clientes rows:",
          (db.vendas_cliente || []).length,
          "Compras rows:",
          (db.compras_artigo || []).length
        );
      } catch (e) {}

      // Render charts
      renderCharts(db);
      try {
          "Compras periodo rows:",
          (db.compras_periodo || []).length,
          "Vendas periodo rows:",
          (db.vendas_periodo || []).length
        );
      } catch (e) {}

      // Set KPI values from backend
      try {
        if (kpiData && Object.keys(kpiData).length > 0) {
          // Novos KPIs baseados em Demonstração de Resultados e Balanço
          $(".kpi-vendas-conta-72").text(
            formatEuro(kpiData.vendas_conta_72 || 0)
          );
          $(".kpi-gastos-conta-62").text(
            formatEuro(kpiData.gastos_conta_62 || 0)
          );
          $(".kpi-dividas-receber").text(
            formatEuro(kpiData.dividas_receber || 0)
          );
          $(".kpi-dividas-pagar").text(formatEuro(kpiData.dividas_pagar || 0));
        } else {
          // Fallback if KPI data is not available
          $(".kpi-vendas-conta-72").text("€0");
          $(".kpi-gastos-conta-62").text("€0");
          $(".kpi-dividas-receber").text("€0");
          $(".kpi-dividas-pagar").text("€0");
        }
      } catch (e) {

      }
    } catch (error) {

    }
  }

  // DOM ready
  $(function () {
    // Delay to allow layout and ag-grid css to load
    setTimeout(function () {
      fetchDataAndRender();
      // Tooltips (bootstrap) initialization if present
      try {
        const tooltipTriggerList = [].slice.call(
          document.querySelectorAll('[data-bs-toggle="tooltip"]')
        );
        tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl);
        });
      } catch (e) {}
    }, 300);

    // Window resize handling
    $(window).on("resize", function () {
      try {
        comprasVendasChart && comprasVendasChart.resize();
      } catch (e) {}
      try {
        vendasArtigoChart && vendasArtigoChart.resize();
      } catch (e) {}
      try {
        projecoesReceitaChart && projecoesReceitaChart.resize();
      } catch (e) {}
      try {
        fornecedoresChart && fornecedoresChart.resize();
      } catch (e) {}
    });
  });
})(jQuery);

async function handleApiResponse(response) {
    if (response.status === 403) {
        alert('â›” Acesso negado. Não tem permissão para esta ação.');
        throw new Error('Forbidden: Insufficient permissions');
    }

    if (response.status === 401) {
        alert('ðŸ”’ Sessão expirada. Por favor, faça login novamente.');
        window.location.href = '/StartBoostV2/app/views/auth/login.php';
        throw new Error('Unauthorized: Session expired');
    }

    if (!response.ok) {
        const data = await response.json().catch(() => ({ message: 'Erro desconhecido' }));
        throw new Error(data.message || `HTTP ${response.status}`);
    }

    return response.json();
}
