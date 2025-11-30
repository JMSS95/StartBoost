
function showToast(title, message, type = "info") {
  const iconMap = {
    success: "success",
    error: "error",
    warning: "warning",
    info: "info",
  };

  Swal.fire({
    title: title,
    text: message,
    icon: iconMap[type] || "info",
    confirmButtonText: "OK",
    confirmButtonColor: "#206bc4"
  });
}

function showConfirm(title, message, onConfirm, onCancel) {
  Swal.fire({
    title: title,
    html: message,
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
    confirmButtonColor: "#d63939",
    cancelButtonColor: "#6c757d",
    reverseButtons: true
  }).then((result) => {
    if (result.isConfirmed) {
      if (onConfirm) onConfirm();
    } else if (result.isDismissed) {
      if (onCancel) onCancel();
    }
  });
}

function showModal(modalId) {
  const modalEl = document.getElementById(modalId);
  if (modalEl) {
    $(modalEl).modal('show');
  }
}

function hideModal(modalId) {
  const modalEl = document.getElementById(modalId);
  if (modalEl) {
    $(modalEl).modal('hide');
  }
}

let gridComprasArtigo = null;
let gridComprasFornecedor = null;
let gridComprasPeriodo = null;
let gridVendasArtigo = null;
let gridVendasCliente = null;
let gridVendasPeriodo = null;

document.addEventListener("DOMContentLoaded", function () {

  // Configurar event listeners para fechar modais
  document.querySelectorAll('[data-bs-dismiss="modal"]').forEach((btn) => {
    btn.addEventListener('click', function() {
      const modal = this.closest('.modal');
      if (modal) {
        hideModal(modal.id);
      }
    });
  });

  // Inicializar apenas tab ativa
  initComprasArtigoGrid();

  // Carregar dados iniciais
  loadComprasArtigo();

  // Event listener com lazy loading - inicializar grids apenas quando tab é mostrada
  document.querySelectorAll('a[data-bs-toggle="tab"]').forEach((tab) => {
    tab.addEventListener("shown.bs.tab", function (e) {
      const target = e.target.getAttribute("href");

      switch (target) {
        case "#compras-artigo-tab":
          loadComprasArtigo();
          break;
        case "#compras-fornecedor-tab":
          if (!gridComprasFornecedor) {
            initComprasFornecedorGrid();
          }
          loadComprasFornecedor();
          break;
        case "#compras-periodo-tab":
          if (!gridComprasPeriodo) {
            initComprasPeriodoGrid();
          }
          loadComprasPeriodo();
          break;
        case "#vendas-artigo-tab":
          if (!gridVendasArtigo) {
            initVendasArtigoGrid();
          }
          loadVendasArtigo();
          break;
        case "#vendas-cliente-tab":
          if (!gridVendasCliente) {
            initVendasClienteGrid();
          }
          loadVendasCliente();
          break;
        case "#vendas-periodo-tab":
          if (!gridVendasPeriodo) {
            initVendasPeriodoGrid();
          }
          loadVendasPeriodo();
          break;
      }
    });
  });
  setupFormHandlers();

});

function initComprasArtigoGrid() {
  const columnDefs = [
    {
      headerName: "",
      field: "checkbox",
      width: 50,
      checkboxSelection: true,
      headerCheckboxSelection: true,
      pinned: 'left',
      filter: false,
      sortable: false
    },
    {
      field: "id",
      headerName: "ID",
      width: 80,
      hide: true,
    },
    {
      field: "Artigo",
      headerName: "Artigo",
      editable: true,
      flex: 1,
      minWidth: 120,
    },
    {
      field: "Descricao",
      headerName: "Descrição",
      editable: true,
      flex: 2,
      minWidth: 200,
    },
    {
      field: "TotalCompras",
      headerName: "Total Compras",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "TotalComprasHomologas",
      headerName: "Total Homólogo",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "VariacaoCompras",
      headerName: "Variação (%)",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? `${parseFloat(params.value).toFixed(2)}%` : "0,00%",
      cellStyle: (params) => {
        if (params.value > 0) return { color: "#2fb344" };
        if (params.value < 0) return { color: "#d63939" };
        return null;
      },
      flex: 1,
      minWidth: 120,
    },
    {
      headerName: "Ações",
      width: 80,
      filter: false,
      sortable: false,
      cellRenderer: (params) => {
        return `
                    <button class="btn btn-sm btn-icon btn-ghost-primary" onclick="editCompraArtigo(${params.data.id})" title="Editar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </button>
                `;
      },
      pinned: "right",
    },
  ];

  const gridOptions = {
    columnDefs: columnDefs,
    defaultColDef: {
      sortable: true,
      filter: true,
      resizable: true,
    },
    rowData: [],
    animateRows: true,
    onCellValueChanged: onCellValueChanged,
    localeText: getPortugueseLocale(),
    rowSelection: 'multiple',
    suppressRowClickSelection: true,
    onSelectionChanged: onComprasArtigoSelectionChanged
  };

  const gridDiv = document.querySelector("#grid-compras-artigo");
  gridComprasArtigo = agGrid.createGrid(gridDiv, gridOptions);
}

function initComprasFornecedorGrid() {
  const columnDefs = [
    {
      headerName: "",
      field: "checkbox",
      width: 50,
      checkboxSelection: true,
      headerCheckboxSelection: true,
      pinned: 'left',
      filter: false,
      sortable: false
    },
    { field: "id", headerName: "ID", width: 80, hide: true },
    {
      field: "Fornecedor",
      headerName: "Fornecedor",
      editable: true,
      flex: 1,
      minWidth: 120,
    },
    {
      field: "Nome",
      headerName: "Nome",
      editable: true,
      flex: 2,
      minWidth: 200,
    },
    {
      field: "VolumeLiquidoCompras",
      headerName: "Volume Líquido",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "VolumeLiquidoComprasHomologo",
      headerName: "Volume Homólogo",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "Variacao",
      headerName: "Variação (%)",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? `${parseFloat(params.value).toFixed(2)}%` : "0,00%",
      cellStyle: (params) => {
        if (params.value > 0) return { color: "#2fb344" };
        if (params.value < 0) return { color: "#d63939" };
        return null;
      },
      flex: 1,
      minWidth: 120,
    },
    {
      headerName: "Ações",
      width: 80,
      filter: false,
      sortable: false,
      cellRenderer: (params) => {
        return `
                    <button class="btn btn-sm btn-icon btn-ghost-primary" onclick="editCompraFornecedor(${params.data.id})" title="Editar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </button>
                `;
      },
      pinned: "right",
    },
  ];

  const gridOptions = {
    columnDefs: columnDefs,
    defaultColDef: {
      sortable: true,
      filter: true,
      resizable: true,
    },
    rowData: [],
    animateRows: true,
    onCellValueChanged: onCellValueChanged,
    localeText: getPortugueseLocale(),
    rowSelection: 'multiple',
    suppressRowClickSelection: true,
    onSelectionChanged: onComprasFornecedorSelectionChanged
  };

  const gridDiv = document.querySelector("#grid-compras-fornecedor");
  gridComprasFornecedor = agGrid.createGrid(gridDiv, gridOptions);
}

function initComprasPeriodoGrid() {
  const columnDefs = [
    {
      headerName: "",
      field: "checkbox",
      width: 50,
      checkboxSelection: true,
      headerCheckboxSelection: true,
      pinned: 'left',
      filter: false,
      sortable: false
    },
    { field: "id", headerName: "ID", width: 80, hide: true },
    {
      field: "Mes",
      headerName: "Mês",
      editable: true,
      cellEditor: "agSelectCellEditor",
      cellEditorParams: {
        values: [
          "janeiro",
          "fevereiro",
          "março",
          "abril",
          "maio",
          "junho",
          "julho",
          "agosto",
          "setembro",
          "outubro",
          "novembro",
          "dezembro",
        ],
      },
      flex: 1,
      minWidth: 120,
    },
    {
      field: "VolumeLiquidoCompras",
      headerName: "Volume Líquido",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "VolumeLiquidoComprasCorrente",
      headerName: "Volume Corrente",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "Variacao",
      headerName: "Variação (%)",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? `${parseFloat(params.value).toFixed(2)}%` : "0,00%",
      cellStyle: (params) => {
        if (params.value > 0) return { color: "#2fb344" };
        if (params.value < 0) return { color: "#d63939" };
        return null;
      },
      flex: 1,
      minWidth: 120,
    },
    {
      field: "VolumeLiquidoComprasHomologo",
      headerName: "Volume Homólogo",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "VolumeLiquidoComprasCorrenteHomologo",
      headerName: "Volume Corrente Homólogo",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 180,
    },
    {
      headerName: "Ações",
      width: 80,
      filter: false,
      sortable: false,
      cellRenderer: (params) => {
        return `
                    <button class="btn btn-sm btn-icon btn-ghost-primary" onclick="editCompraPeriodo(${params.data.id})" title="Editar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </button>
                `;
      },
      pinned: "right",
    },
  ];

  const gridOptions = {
    columnDefs: columnDefs,
    defaultColDef: {
      sortable: true,
      filter: true,
      resizable: true,
    },
    rowData: [],
    animateRows: true,
    onCellValueChanged: onCellValueChanged,
    localeText: getPortugueseLocale(),
    rowSelection: 'multiple',
    suppressRowClickSelection: true,
    onSelectionChanged: onComprasPeriodoSelectionChanged
  };

  const gridDiv = document.querySelector("#grid-compras-periodo");
  gridComprasPeriodo = agGrid.createGrid(gridDiv, gridOptions);
}

function initVendasArtigoGrid() {
  const columnDefs = [
    {
      headerName: "",
      field: "checkbox",
      width: 50,
      checkboxSelection: true,
      headerCheckboxSelection: true,
      pinned: 'left',
      filter: false,
      sortable: false
    },
    { field: "id", headerName: "ID", width: 80, hide: true },
    {
      field: "Artigo",
      headerName: "Artigo",
      editable: true,
      flex: 1,
      minWidth: 120,
    },
    {
      field: "Descricao",
      headerName: "Descrição",
      editable: true,
      flex: 2,
      minWidth: 200,
    },
    {
      field: "TotalVendas",
      headerName: "Total Vendas",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 120,
    },
    {
      field: "TotalVendasHomologas",
      headerName: "Total Homólogo",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 120,
    },
    {
      field: "VariacaoVendas",
      headerName: "Var. (%)",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? `${parseFloat(params.value).toFixed(2)}%` : "0,00%",
      cellStyle: (params) => {
        if (params.value > 0) return { color: "#2fb344" };
        if (params.value < 0) return { color: "#d63939" };
        return null;
      },
      flex: 1,
      minWidth: 100,
    },
    {
      field: "Margem",
      headerName: "Margem",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 120,
    },
    {
      field: "MargemHomologa",
      headerName: "Margem Homóloga",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "VariacaoMargem",
      headerName: "Var. Margem (%)",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? `${parseFloat(params.value).toFixed(2)}%` : "0,00%",
      cellStyle: (params) => {
        if (params.value > 0) return { color: "#2fb344" };
        if (params.value < 0) return { color: "#d63939" };
        return null;
      },
      flex: 1,
      minWidth: 130,
    },
    {
      headerName: "Ações",
      width: 80,
      filter: false,
      sortable: false,
      cellRenderer: (params) => {
        return `
                    <button class="btn btn-sm btn-icon btn-ghost-primary" onclick="editVendaArtigo(${params.data.id})" title="Editar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </button>
                `;
      },
      pinned: "right",
    },
  ];

  const gridOptions = {
    columnDefs: columnDefs,
    defaultColDef: {
      sortable: true,
      filter: true,
      resizable: true,
    },
    rowData: [],
    animateRows: true,
    onCellValueChanged: onCellValueChanged,
    localeText: getPortugueseLocale(),
    rowSelection: 'multiple',
    suppressRowClickSelection: true,
    onSelectionChanged: onVendasArtigoSelectionChanged
  };

  const gridDiv = document.querySelector("#grid-vendas-artigo");
  gridVendasArtigo = agGrid.createGrid(gridDiv, gridOptions);
}

function initVendasClienteGrid() {
  const columnDefs = [
    {
      headerName: "",
      field: "checkbox",
      width: 50,
      checkboxSelection: true,
      headerCheckboxSelection: true,
      pinned: 'left',
      filter: false,
      sortable: false
    },
    { field: "id", headerName: "ID", width: 80, hide: true },
    {
      field: "Cliente",
      headerName: "Cliente",
      editable: true,
      flex: 1,
      minWidth: 120,
    },
    {
      field: "Nome",
      headerName: "Nome",
      editable: true,
      flex: 2,
      minWidth: 200,
    },
    {
      field: "VolumeLiquidoVendas",
      headerName: "Volume Líquido",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "VolumeLiquidoVendasHomologo",
      headerName: "Volume Homólogo",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "Variacao",
      headerName: "Variação (%)",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? `${parseFloat(params.value).toFixed(2)}%` : "0,00%",
      cellStyle: (params) => {
        if (params.value > 0) return { color: "#2fb344" };
        if (params.value < 0) return { color: "#d63939" };
        return null;
      },
      flex: 1,
      minWidth: 120,
    },
    {
      headerName: "Ações",
      width: 80,
      filter: false,
      sortable: false,
      cellRenderer: (params) => {
        return `
                    <button class="btn btn-sm btn-icon btn-ghost-primary" onclick="editVendaCliente(${params.data.id})" title="Editar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </button>
                `;
      },
      pinned: "right",
    },
  ];

  const gridOptions = {
    columnDefs: columnDefs,
    defaultColDef: {
      sortable: true,
      filter: true,
      resizable: true,
    },
    rowData: [],
    animateRows: true,
    onCellValueChanged: onCellValueChanged,
    localeText: getPortugueseLocale(),
    rowSelection: 'multiple',
    suppressRowClickSelection: true,
    onSelectionChanged: onVendasClienteSelectionChanged
  };

  const gridDiv = document.querySelector("#grid-vendas-cliente");
  gridVendasCliente = agGrid.createGrid(gridDiv, gridOptions);
}

function initVendasPeriodoGrid() {
  const columnDefs = [
    {
      headerName: "",
      field: "checkbox",
      width: 50,
      checkboxSelection: true,
      headerCheckboxSelection: true,
      pinned: 'left',
      filter: false,
      sortable: false
    },
    { field: "id", headerName: "ID", width: 80, hide: true },
    {
      field: "Mes",
      headerName: "Mês",
      editable: true,
      cellEditor: "agSelectCellEditor",
      cellEditorParams: {
        values: [
          "janeiro",
          "fevereiro",
          "março",
          "abril",
          "maio",
          "junho",
          "julho",
          "agosto",
          "setembro",
          "outubro",
          "novembro",
          "dezembro",
        ],
      },
      flex: 1,
      minWidth: 120,
    },
    {
      field: "VolumeLiquidoVendas",
      headerName: "Volume Líquido",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "VolumeLiquidoVendasCorrente",
      headerName: "Volume Corrente",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "Variacao",
      headerName: "Variação (%)",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? `${parseFloat(params.value).toFixed(2)}%` : "0,00%",
      cellStyle: (params) => {
        if (params.value > 0) return { color: "#2fb344" };
        if (params.value < 0) return { color: "#d63939" };
        return null;
      },
      flex: 1,
      minWidth: 120,
    },
    {
      field: "VolumeLiquidoVendasHomologo",
      headerName: "Volume Homólogo",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 140,
    },
    {
      field: "VolumeLiquidoVendasCorrenteHomologo",
      headerName: "Volume Corrente Homólogo",
      editable: true,
      type: "numericColumn",
      valueFormatter: (params) =>
        params.value ? formatCurrency(params.value) : "0,00 €",
      flex: 1,
      minWidth: 180,
    },
    {
      headerName: "Ações",
      width: 80,
      filter: false,
      sortable: false,
      cellRenderer: (params) => {
        return `
                    <button class="btn btn-sm btn-icon btn-ghost-primary" onclick="editVendaPeriodo(${params.data.id})" title="Editar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </button>
                `;
      },
      pinned: "right",
    },
  ];

  const gridOptions = {
    columnDefs: columnDefs,
    defaultColDef: {
      sortable: true,
      filter: true,
      resizable: true,
    },
    rowData: [],
    animateRows: true,
    onCellValueChanged: onCellValueChanged,
    localeText: getPortugueseLocale(),
    rowSelection: 'multiple',
    suppressRowClickSelection: true,
    onSelectionChanged: onVendasPeriodoSelectionChanged
  };

  const gridDiv = document.querySelector("#grid-vendas-periodo");

  if (gridDiv) {
    gridVendasPeriodo = agGrid.createGrid(gridDiv, gridOptions);
  }
}

function loadComprasArtigo() {
  if (!gridComprasArtigo) {
    return;
  }

  $.ajax({
    url: "/StartBoostV2/public/api/comercial/?action=getComprasArtigo",
    method: "GET",
    success: function(data) {
      if (data.success && gridComprasArtigo) {
        gridComprasArtigo.setGridOption("rowData", data.data);
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro ao carregar compras por artigo.", "error");
    }
  });
}

function loadComprasFornecedor() {
  if (!gridComprasFornecedor) {
    return;
  }

  $.ajax({
    url: "/StartBoostV2/public/api/comercial/?action=getComprasFornecedor",
    method: "GET",
    success: function(data) {
      if (data.success && gridComprasFornecedor) {
        gridComprasFornecedor.setGridOption("rowData", data.data);
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro ao carregar compras por fornecedor.", "error");
    }
  });
}

function loadComprasPeriodo() {
  if (!gridComprasPeriodo) {
    return;
  }

  $.ajax({
    url: "/StartBoostV2/public/api/comercial/?action=getComprasPeriodo",
    method: "GET",
    success: function(data) {
      if (data.success && gridComprasPeriodo) {
        gridComprasPeriodo.setGridOption("rowData", data.data);
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro ao carregar compras por período.", "error");
    }
  });
}

function loadVendasArtigo() {
  if (!gridVendasArtigo) {
    return;
  }

  $.ajax({
    url: "/StartBoostV2/public/api/comercial/?action=getVendasArtigo",
    method: "GET",
    success: function(data) {
      if (data.success && gridVendasArtigo) {
        gridVendasArtigo.setGridOption("rowData", data.data);
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro ao carregar vendas por artigo.", "error");
    }
  });
}

function loadVendasCliente() {
  if (!gridVendasCliente) {
    return;
  }

  $.ajax({
    url: "/StartBoostV2/public/api/comercial/?action=getVendasCliente",
    method: "GET",
    success: function(data) {
      if (data.success && gridVendasCliente) {
        gridVendasCliente.setGridOption("rowData", data.data);
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro ao carregar vendas por cliente.", "error");
    }
  });
}

function loadVendasPeriodo() {
  if (!gridVendasPeriodo) {
    return;
  }

  $.ajax({
    url: "/StartBoostV2/public/api/comercial/?action=getVendasPeriodo",
    method: "GET",
    success: function(data) {
      if (data.success && gridVendasPeriodo) {
        gridVendasPeriodo.setGridOption("rowData", data.data);
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro ao carregar vendas por período.", "error");
    }
  });
}

function refreshComprasArtigoGrid() {
  loadComprasArtigo();
  Swal.fire("Sucesso!", "Dados atualizados com êxito.", "success");
}

function refreshComprasFornecedorGrid() {
  loadComprasFornecedor();
  Swal.fire("Sucesso!", "Dados atualizados com êxito.", "success");
}

function refreshComprasPeriodoGrid() {
  loadComprasPeriodo();
  Swal.fire("Sucesso!", "Dados atualizados com êxito.", "success");
}

function refreshVendasArtigoGrid() {
  loadVendasArtigo();
  Swal.fire("Sucesso!", "Dados atualizados com êxito.", "success");
}

function refreshVendasClienteGrid() {
  loadVendasCliente();
  Swal.fire("Sucesso!", "Dados atualizados com êxito.", "success");
}

function refreshVendasPeriodoGrid() {
  loadVendasPeriodo();
  Swal.fire("Sucesso!", "Dados atualizados com êxito.", "success");
}

function onCellValueChanged(params) {
  const data = params.data;
  const field = params.colDef.field;
  const newValue = params.newValue;
  const oldValue = params.oldValue;

  // Não fazer nada se o valor não mudou
  if (newValue === oldValue) return;

  // Determinar o endpoint baseado na coluna
  let endpoint = "";

  if (params.node.gridOptionsWrapper) {
    const gridId = params.node.gridOptionsWrapper.gridOptions.context?.gridId;

    switch (gridId) {
      case "compras-artigo":
        endpoint = "api/comercial/compras-artigo";
        break;
      case "compras-fornecedor":
        endpoint = "api/comercial/compras-fornecedor";
        break;
      case "compras-periodo":
        endpoint = "api/comercial/compras-periodo";
        break;
      case "vendas-artigo":
        endpoint = "api/comercial/vendas-artigo";
        break;
      case "vendas-cliente":
        endpoint = "api/comercial/vendas-cliente";
        break;
      case "vendas-periodo":
        endpoint = "api/comercial/vendas-periodo";
        break;
    }
  }

  // Tentar determinar pelo contexto do grid
  if (!endpoint) {
    if (gridComprasArtigo && params.api === gridComprasArtigo) {
      endpoint = "api/comercial/compras-artigo";
    } else if (gridComprasFornecedor && params.api === gridComprasFornecedor) {
      endpoint = "api/comercial/compras-fornecedor";
    } else if (gridComprasPeriodo && params.api === gridComprasPeriodo) {
      endpoint = "api/comercial/compras-periodo";
    } else if (gridVendasArtigo && params.api === gridVendasArtigo) {
      endpoint = "api/comercial/vendas-artigo";
    } else if (gridVendasCliente && params.api === gridVendasCliente) {
      endpoint = "api/comercial/vendas-cliente";
    } else if (gridVendasPeriodo && params.api === gridVendasPeriodo) {
      endpoint = "api/comercial/vendas-periodo";
    }
  }

  if (!endpoint) {
    return;
  }

  // Atualizar no backend
  const updateData = { ...data };
  updateData[field] = newValue;

  // Determinar action baseado no endpoint
  let action = "";
  if (endpoint.includes("compras-artigo")) action = "saveCompraArtigo";
  else if (endpoint.includes("compras-fornecedor")) action = "saveCompraFornecedor";
  else if (endpoint.includes("compras-periodo")) action = "saveCompraPeriodo";
  else if (endpoint.includes("vendas-artigo")) action = "saveVendaArtigo";
  else if (endpoint.includes("vendas-cliente")) action = "saveVendaCliente";
  else if (endpoint.includes("vendas-periodo")) action = "saveVendaPeriodo";

  updateData.id_original = data.id;

  $.ajax({
    url: `/StartBoostV2/public/api/comercial/?action=${action}`,
    method: "POST",
    contentType: "application/json",
    data: JSON.stringify(updateData),
    success: function(result) {
      if (result.success) {
        showToast("Sucesso!", "Atualizado com êxito.", "success");
      } else {
        showToast("Erro", "Erro ao atualizar: " + result.message, "error");
        params.node.setDataValue(field, oldValue);
      }
    },
    error: function() {
      showToast("Erro", "Erro de ligação ao servidor.", "error");
      params.node.setDataValue(field, oldValue);
    }
  });
}

function setupFormHandlers() {
  // Compras por Artigo
  const formComprasArtigo = document.getElementById("form-compras-artigo");
  if (formComprasArtigo) {
    formComprasArtigo.addEventListener("submit", function (e) {
      e.preventDefault();
      submitForm(this, "api/comercial/compras-artigo", "add", function () {
        loadComprasArtigo();
        hideModal("modal-compras-artigo");
        formComprasArtigo.reset();
      });
    });
  }

  // Compras por Fornecedor
  const formComprasFornecedor = document.getElementById(
    "form-compras-fornecedor"
  );
  if (formComprasFornecedor) {
    formComprasFornecedor.addEventListener("submit", function (e) {
      e.preventDefault();
      submitForm(this, "api/comercial/compras-fornecedor", "add", function () {
        loadComprasFornecedor();
        hideModal("modal-compras-fornecedor");
        formComprasFornecedor.reset();
      });
    });
  }

  // Compras por Período
  const formComprasPeriodo = document.getElementById("form-compras-periodo");
  if (formComprasPeriodo) {
    formComprasPeriodo.addEventListener("submit", function (e) {
      e.preventDefault();
      submitForm(this, "api/comercial/compras-periodo", "add", function () {
        loadComprasPeriodo();
        hideModal("modal-compras-periodo");
        formComprasPeriodo.reset();
      });
    });
  }

  // Vendas por Artigo
  const formVendasArtigo = document.getElementById("form-vendas-artigo");
  if (formVendasArtigo) {
    formVendasArtigo.addEventListener("submit", function (e) {
      e.preventDefault();
      submitForm(this, "api/comercial/vendas-artigo", "add", function () {
        loadVendasArtigo();
        hideModal("modal-vendas-artigo");
        formVendasArtigo.reset();
      });
    });
  }

  // Vendas por Cliente
  const formVendasCliente = document.getElementById("form-vendas-cliente");
  if (formVendasCliente) {
    formVendasCliente.addEventListener("submit", function (e) {
      e.preventDefault();
      submitForm(this, "api/comercial/vendas-cliente", "add", function () {
        loadVendasCliente();
        hideModal("modal-vendas-cliente");
        formVendasCliente.reset();
      });
    });
  }

  // Vendas por Período
  const formVendasPeriodo = document.getElementById("form-vendas-periodo");
  if (formVendasPeriodo) {
    formVendasPeriodo.addEventListener("submit", function (e) {
      e.preventDefault();
      submitForm(this, "api/comercial/vendas-periodo", "add", function () {
        loadVendasPeriodo();
        hideModal("modal-vendas-periodo");
        formVendasPeriodo.reset();
      });
    });
  }

  const formEditarComprasArtigo = document.getElementById(
    "form-editar-compras-artigo"
  );
  if (formEditarComprasArtigo) {
    formEditarComprasArtigo.addEventListener("submit", function (e) {
      e.preventDefault();
      submitForm(this, "api/comercial/compras-artigo", "update", function () {
        loadComprasArtigo();
        hideModal("modal-editar-compras-artigo");
      });
    });
  }

  // Editar Compras por Fornecedor
  const formEditarComprasFornecedor = document.getElementById(
    "form-editar-compras-fornecedor"
  );
  if (formEditarComprasFornecedor) {
    formEditarComprasFornecedor.addEventListener("submit", function (e) {
      e.preventDefault();
      submitForm(
        this,
        "api/comercial/compras-fornecedor",
        "update",
        function () {
          loadComprasFornecedor();
          hideModal("modal-editar-compras-fornecedor");
        }
      );
    });
  }

  // Editar Compras por Período
  const formEditarComprasPeriodo = document.getElementById(
    "form-editar-compras-periodo"
  );
  if (formEditarComprasPeriodo) {
    formEditarComprasPeriodo.addEventListener("submit", function (e) {
      e.preventDefault();
      submitForm(this, "api/comercial/compras-periodo", "update", function () {
        loadComprasPeriodo();
        hideModal("modal-editar-compras-periodo");
      });
    });
  }

  // Editar Vendas por Artigo
  const formEditarVendasArtigo = document.getElementById(
    "form-editar-vendas-artigo"
  );
  if (formEditarVendasArtigo) {
    formEditarVendasArtigo.addEventListener("submit", function (e) {
      e.preventDefault();
      submitForm(this, "api/comercial/vendas-artigo", "update", function () {
        loadVendasArtigo();
        hideModal("modal-editar-vendas-artigo");
      });
    });
  }

  // Editar Vendas por Cliente
  const formEditarVendasCliente = document.getElementById(
    "form-editar-vendas-cliente"
  );
  if (formEditarVendasCliente) {
    formEditarVendasCliente.addEventListener("submit", function (e) {
      e.preventDefault();
      submitForm(this, "api/comercial/vendas-cliente", "update", function () {
        loadVendasCliente();
        hideModal("modal-editar-vendas-cliente");
      });
    });
  }

  // Editar Vendas por Período
  const formEditarVendasPeriodo = document.getElementById(
    "form-editar-vendas-periodo"
  );
  if (formEditarVendasPeriodo) {
    formEditarVendasPeriodo.addEventListener("submit", function (e) {
      e.preventDefault();
      submitForm(this, "api/comercial/vendas-periodo", "update", function () {
        loadVendasPeriodo();
        hideModal("modal-editar-vendas-periodo");
      });
    });
  }
}

function submitForm(form, endpoint, action, callback) {
  const formData = new FormData(form);

  // Converter FormData para JSON
  const data = {};
  formData.forEach((value, key) => {
    data[key] = value;
  });

  // Determinar action do controller baseado no endpoint
  let controllerAction = "";
  if (endpoint.includes("compras-artigo")) controllerAction = "saveCompraArtigo";
  else if (endpoint.includes("compras-fornecedor")) controllerAction = "saveCompraFornecedor";
  else if (endpoint.includes("compras-periodo")) controllerAction = "saveCompraPeriodo";
  else if (endpoint.includes("vendas-artigo")) controllerAction = "saveVendaArtigo";
  else if (endpoint.includes("vendas-cliente")) controllerAction = "saveVendaCliente";
  else if (endpoint.includes("vendas-periodo")) controllerAction = "saveVendaPeriodo";

  // Se for update, adicionar id_original
  const isEdit = action === "update";
  if (isEdit && data.id) {
    data.id_original = data.id;
  }

  const ajaxUrl = `/StartBoostV2/public/api/comercial/?action=${controllerAction}`;

  $.ajax({
    url: ajaxUrl,
    method: "POST",
    contentType: "application/json",
    data: JSON.stringify(data),
    success: function(result) {
      if (result.success) {
        const title = isEdit ? "Atualizado!" : "Adicionado!";
        const message = isEdit
          ? "Registo atualizado com êxito."
          : "Registo adicionado com êxito.";
        showToast(title, message, "success");
        if (callback) callback();
      } else {
        showToast("Erro", result.message || "Erro ao processar pedido.", "error");
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro de ligação ao servidor: " + (xhr.responseText || error), "error");
    }
  });
}

function editCompraArtigo(id) {
  $.ajax({
    url: `/StartBoostV2/public/api/comercial/?action=getComprasArtigo&id=${id}`,
    method: "GET",
    success: function(result) {
      if (result.success && result.data && result.data.length > 0) {
        const data = result.data[0];
        document.getElementById("edit-compra-artigo-id").value = data.id;
        document.getElementById("edit-compra-artigo-artigo").value = data.Artigo || "";
        document.getElementById("edit-compra-artigo-descricao").value = data.Descricao || "";
        document.getElementById("edit-compra-artigo-total").value = data.TotalCompras || "";
        document.getElementById("edit-compra-artigo-homologo").value = data.TotalComprasHomologas || "";
        document.getElementById("edit-compra-artigo-variacao").value = data.VariacaoCompras || "";

        showModal("modal-editar-compras-artigo");
      } else {
        showToast("Erro", "Erro ao carregar dados: " + (result.message || "Dados não encontrados"), "error");
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro ao carregar dados: " + (xhr.responseText || error || "Erro de ligação ao servidor"), "error");
    }
  });
}

function editCompraFornecedor(id) {
  $.ajax({
    url: `/StartBoostV2/public/api/comercial/?action=getComprasFornecedor&id=${id}`,
    method: "GET",
    success: function(result) {
      if (result.success && result.data && result.data.length > 0) {
        const data = result.data[0];
        document.getElementById("edit-compra-fornecedor-id").value = data.id;
        document.getElementById("edit-compra-fornecedor-fornecedor").value = data.Fornecedor || "";
        document.getElementById("edit-compra-fornecedor-nome").value = data.Nome || "";
        document.getElementById("edit-compra-fornecedor-volume").value = data.VolumeLiquidoCompras || "";
        document.getElementById("edit-compra-fornecedor-homologo").value = data.VolumeLiquidoComprasHomologo || "";
        document.getElementById("edit-compra-fornecedor-variacao").value = data.Variacao || "";

        showModal("modal-editar-compras-fornecedor");
      } else {
        showToast("Erro", "Erro ao carregar dados: " + (result.message || "Dados não encontrados"), "error");
      }
    },
    error: function() {
      showToast("Erro", "Erro ao carregar dados", "error");
    }
  });
}

function editCompraPeriodo(id) {
  $.ajax({
    url: `/StartBoostV2/public/api/comercial/?action=getComprasPeriodo&id=${id}`,
    method: "GET",
    success: function(result) {
      if (result.success && result.data && result.data.length > 0) {
        const data = result.data[0];
        document.getElementById("edit-compra-periodo-id").value = data.id;
        document.getElementById("edit-compra-periodo-mes").value = data.Mes || "";
        document.getElementById("edit-compra-periodo-volume").value = data.VolumeLiquidoCompras || "";
        document.getElementById("edit-compra-periodo-corrente").value = data.VolumeLiquidoComprasCorrente || "";
        document.getElementById("edit-compra-periodo-homologo").value = data.VolumeLiquidoComprasHomologo || "";
        document.getElementById("edit-compra-periodo-corrente-homologo").value = data.VolumeLiquidoComprasCorrenteHomologo || "";
        document.getElementById("edit-compra-periodo-variacao").value = data.Variacao || "";

        showModal("modal-editar-compras-periodo");
      } else {
        showToast("Erro", "Erro ao carregar dados: " + (result.message || "Dados não encontrados"), "error");
      }
    },
    error: function() {
      showToast("Erro", "Erro ao carregar dados", "error");
    }
  });
}

function editVendaArtigo(id) {
  $.ajax({
    url: `/StartBoostV2/public/api/comercial/?action=getVendasArtigo&id=${id}`,
    method: "GET",
    success: function(result) {
      if (result.success && result.data && result.data.length > 0) {
        const data = result.data[0];
        document.getElementById("edit-venda-artigo-id").value = data.id;
        document.getElementById("edit-venda-artigo-artigo").value = data.Artigo || "";
        document.getElementById("edit-venda-artigo-descricao").value = data.Descricao || "";
        document.getElementById("edit-venda-artigo-total").value = data.TotalVendas || "";
        document.getElementById("edit-venda-artigo-homologo").value = data.TotalVendasHomologas || "";
        document.getElementById("edit-venda-artigo-variacao-vendas").value = data.VariacaoVendas || "";
        document.getElementById("edit-venda-artigo-margem").value = data.Margem || "";
        document.getElementById("edit-venda-artigo-margem-homologa").value = data.MargemHomologa || "";
        document.getElementById("edit-venda-artigo-variacao-margem").value = data.VariacaoMargem || "";

        showModal("modal-editar-vendas-artigo");
      } else {
        showToast("Erro", "Erro ao carregar dados: " + (result.message || "Dados não encontrados"), "error");
      }
    },
    error: function() {
      showToast("Erro", "Erro ao carregar dados", "error");
    }
  });
}

function editVendaCliente(id) {
  $.ajax({
    url: `/StartBoostV2/public/api/comercial/?action=getVendasCliente&id=${id}`,
    method: "GET",
    success: function(result) {
      if (result.success && result.data && result.data.length > 0) {
        const data = result.data[0];
        document.getElementById("edit-venda-cliente-id").value = data.id;
        document.getElementById("edit-venda-cliente-cliente").value = data.Cliente || "";
        document.getElementById("edit-venda-cliente-nome").value = data.Nome || "";
        document.getElementById("edit-venda-cliente-volume").value = data.VolumeLiquidoVendas || "";
        document.getElementById("edit-venda-cliente-homologo").value = data.VolumeLiquidoVendasHomologo || "";
        document.getElementById("edit-venda-cliente-variacao").value = data.Variacao || "";

        showModal("modal-editar-vendas-cliente");
      } else {
        showToast("Erro", "Erro ao carregar dados: " + (result.message || "Dados não encontrados"), "error");
      }
    },
    error: function() {
      showToast("Erro", "Erro ao carregar dados", "error");
    }
  });
}

function editVendaPeriodo(id) {
  $.ajax({
    url: `/StartBoostV2/public/api/comercial/?action=getVendasPeriodo&id=${id}`,
    method: "GET",
    success: function(result) {
      if (result.success && result.data && result.data.length > 0) {
        const data = result.data[0];
        document.getElementById("edit-venda-periodo-id").value = data.id;
        document.getElementById("edit-venda-periodo-mes").value = data.Mes || "";
        document.getElementById("edit-venda-periodo-volume").value = data.VolumeLiquidoVendas || "";
        document.getElementById("edit-venda-periodo-corrente").value = data.VolumeLiquidoVendasCorrente || "";
        document.getElementById("edit-venda-periodo-variacao").value = data.Variacao || "";
        document.getElementById("edit-venda-periodo-homologo").value = data.VolumeLiquidoVendasHomologo || "";
        document.getElementById("edit-venda-periodo-corrente-homologo").value = data.VolumeLiquidoVendasCorrenteHomologo || "";

        showModal("modal-editar-vendas-periodo");
      } else {
        showToast("Erro", "Erro ao carregar dados: " + (result.message || "Dados não encontrados"), "error");
      }
    },
    error: function() {
      showToast("Erro", "Erro ao carregar dados", "error");
    }
  });
}

function formatCurrency(value) {
  return new Intl.NumberFormat("pt-PT", {
    style: "currency",
    currency: "EUR",
  }).format(value);
}

function getPortugueseLocale() {
  return {
    // Paginação
    page: "Página",
    more: "Mais",
    to: "até",
    of: "de",
    next: "Próximo",
    last: "Último",
    first: "Primeiro",
    previous: "Anterior",

    // Filtros
    loadingOoo: "A carregar...",
    noRowsToShow: "Sem dados para mostrar",

    // Menu
    pinColumn: "Fixar Coluna",
    valueAggregation: "Agregação de Valor",
    autosizeThiscolumn: "Ajustar esta Coluna",
    autosizeAllColumns: "Ajustar todas as Colunas",
    groupBy: "Agrupar por",
    ungroupBy: "Desagrupar por",
    resetColumns: "Resetar Colunas",
    expandAll: "Expandir Tudo",
    collapseAll: "Colapsar Tudo",
    toolPanel: "Painel de Ferramentas",
    export: "Exportar",
    csvExport: "Exportar CSV",
    excelExport: "Exportar Excel",

    // Filtros de texto
    filterOoo: "Filtrar...",
    equals: "Igual",
    notEqual: "Diferente",
    contains: "Contém",
    notContains: "Não contém",
    startsWith: "Começa com",
    endsWith: "Termina com",

    // Filtros numéricos
    lessThan: "Menor que",
    greaterThan: "Maior que",
    lessThanOrEqual: "Menor ou igual",
    greaterThanOrEqual: "Maior ou igual",
    inRange: "No intervalo",

    // Botões
    applyFilter: "Aplicar",
    resetFilter: "Limpar",
    clearFilter: "Limpar",
    cancelFilter: "Cancelar",

    // Outros
    searchOoo: "Pesquisar...",
    selectAll: "Selecionar Tudo",
    selectAllSearchResults: "Selecionar todos os resultados",
    addCurrentSelectionToFilter: "Adicionar seleção ao filtro",
    blanks: "Em branco",
    noMatches: "Sem correspondências",
  };
}

window.pesquisarComprasArtigo = function (searchText) {
  if (gridComprasArtigo) {
    gridComprasArtigo.setGridOption("quickFilterText", searchText);
  }
};

window.pesquisarComprasFornecedor = function (searchText) {
  if (gridComprasFornecedor) {
    gridComprasFornecedor.setGridOption("quickFilterText", searchText);
  }
};

window.pesquisarComprasPeriodo = function (searchText) {
  if (gridComprasPeriodo) {
    gridComprasPeriodo.setGridOption("quickFilterText", searchText);
  }
};

window.pesquisarVendasArtigo = function (searchText) {
  if (gridVendasArtigo) {
    gridVendasArtigo.setGridOption("quickFilterText", searchText);
  }
};

window.pesquisarVendasCliente = function (searchText) {
  if (gridVendasCliente) {
    gridVendasCliente.setGridOption("quickFilterText", searchText);
  }
};

window.pesquisarVendasPeriodo = function (searchText) {
  if (gridVendasPeriodo) {
    gridVendasPeriodo.setGridOption("quickFilterText", searchText);
  }
};

function onComprasArtigoSelectionChanged() {
  const selectedRows = gridComprasArtigo.getSelectedRows();
  const count = selectedRows.length;
  const btn = document.getElementById('btn-delete-selected-compras-artigo');
  const countSpan = document.getElementById('count-selected-compras-artigo');

  if (count > 0) {
    btn.style.display = 'inline-block';
    countSpan.textContent = count;
  } else {
    btn.style.display = 'none';
  }
}

function onComprasFornecedorSelectionChanged() {
  const selectedRows = gridComprasFornecedor.getSelectedRows();
  const count = selectedRows.length;
  const btn = document.getElementById('btn-delete-selected-compras-fornecedor');
  const countSpan = document.getElementById('count-selected-compras-fornecedor');

  if (count > 0) {
    btn.style.display = 'inline-block';
    countSpan.textContent = count;
  } else {
    btn.style.display = 'none';
  }
}

function onComprasPeriodoSelectionChanged() {
  const selectedRows = gridComprasPeriodo.getSelectedRows();
  const count = selectedRows.length;
  const btn = document.getElementById('btn-delete-selected-compras-periodo');
  const countSpan = document.getElementById('count-selected-compras-periodo');

  if (count > 0) {
    btn.style.display = 'inline-block';
    countSpan.textContent = count;
  } else {
    btn.style.display = 'none';
  }
}

function onVendasArtigoSelectionChanged() {
  const selectedRows = gridVendasArtigo.getSelectedRows();
  const count = selectedRows.length;
  const btn = document.getElementById('btn-delete-selected-vendas-artigo');
  const countSpan = document.getElementById('count-selected-vendas-artigo');

  if (count > 0) {
    btn.style.display = 'inline-block';
    countSpan.textContent = count;
  } else {
    btn.style.display = 'none';
  }
}

function onVendasClienteSelectionChanged() {
  const selectedRows = gridVendasCliente.getSelectedRows();
  const count = selectedRows.length;
  const btn = document.getElementById('btn-delete-selected-vendas-cliente');
  const countSpan = document.getElementById('count-selected-vendas-cliente');

  if (count > 0) {
    btn.style.display = 'inline-block';
    countSpan.textContent = count;
  } else {
    btn.style.display = 'none';
  }
}

function onVendasPeriodoSelectionChanged() {
  const selectedRows = gridVendasPeriodo.getSelectedRows();
  const count = selectedRows.length;
  const btn = document.getElementById('btn-delete-selected-vendas-periodo');
  const countSpan = document.getElementById('count-selected-vendas-periodo');

  if (count > 0) {
    btn.style.display = 'inline-block';
    countSpan.textContent = count;
  } else {
    btn.style.display = 'none';
  }
}

function deleteSelectedComprasArtigo() {
  const selectedRows = gridComprasArtigo.getSelectedRows();

  if (selectedRows.length === 0) {
    showToast("Aviso", "Nenhum artigo de compras selecionado.", "warning");
    return;
  }

  const ids = selectedRows.map(row => row.id);
  const count = ids.length;

  showConfirm(
    "Confirmar Remoção em Lote",
    `Tem certeza que deseja remover <strong>${count} artigo(s) de compras</strong>?<br><br><small class="text-muted">Esta ação não pode ser revertida.</small>`,
    () => {
      $.ajax({
        url: '/StartBoostV2/public/api/comercial/?action=deleteMultipleComprasArtigo',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ ids: ids }),
        success: function(data) {
          if (data.success) {
            showToast("Removidos!", `${data.deleted} artigo(s) de compras removido(s) com êxito.`, "success");
            loadComprasArtigo();
          } else {
            showToast("Erro", data.message || "Erro ao remover artigos de compras.", "error");
          }
        },
        error: function() {
          showToast("Erro", "Erro ao comunicar com o servidor.", "error");
        }
      });
    }
  );
}

function deleteSelectedComprasFornecedor() {
  const selectedRows = gridComprasFornecedor.getSelectedRows();

  if (selectedRows.length === 0) {
    showToast("Aviso", "Nenhum fornecedor de compras selecionado.", "warning");
    return;
  }

  const ids = selectedRows.map(row => row.id);
  const count = ids.length;

  showConfirm(
    "Confirmar Remoção em Lote",
    `Tem certeza que deseja remover <strong>${count} fornecedor(es) de compras</strong>?<br><br><small class="text-muted">Esta ação não pode ser revertida.</small>`,
    () => {
      $.ajax({
        url: '/StartBoostV2/public/api/comercial/?action=deleteMultipleComprasFornecedor',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ ids: ids }),
        success: function(data) {
          if (data.success) {
            showToast("Removidos!", `${data.deleted} fornecedor(es) de compras removido(s) com êxito.`, "success");
            loadComprasFornecedor();
          } else {
            showToast("Erro", data.message || "Erro ao remover fornecedores de compras.", "error");
          }
        },
        error: function() {
          showToast("Erro", "Erro ao comunicar com o servidor.", "error");
        }
      });
    }
  );
}

function deleteSelectedComprasPeriodo() {
  const selectedRows = gridComprasPeriodo.getSelectedRows();

  if (selectedRows.length === 0) {
    showToast("Aviso", "Nenhum período de compras selecionado.", "warning");
    return;
  }

  const ids = selectedRows.map(row => row.id);
  const count = ids.length;

  showConfirm(
    "Confirmar Remoção em Lote",
    `Tem certeza que deseja remover <strong>${count} período(s) de compras</strong>?<br><br><small class="text-muted">Esta ação não pode ser revertida.</small>`,
    () => {
      $.ajax({
        url: '/StartBoostV2/public/api/comercial/?action=deleteMultipleComprasPeriodo',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ ids: ids }),
        success: function(data) {
          if (data.success) {
            showToast("Removidos!", `${data.deleted} período(s) de compras removido(s) com êxito.`, "success");
            loadComprasPeriodo();
          } else {
            showToast("Erro", data.message || "Erro ao remover períodos de compras.", "error");
          }
        },
        error: function() {
          showToast("Erro", "Erro ao comunicar com o servidor.", "error");
        }
      });
    }
  );
}

function deleteSelectedVendasArtigo() {
  const selectedRows = gridVendasArtigo.getSelectedRows();

  if (selectedRows.length === 0) {
    showToast("Aviso", "Nenhum artigo de vendas selecionado.", "warning");
    return;
  }

  const ids = selectedRows.map(row => row.id);
  const count = ids.length;

  showConfirm(
    "Confirmar Remoção em Lote",
    `Tem certeza que deseja remover <strong>${count} artigo(s) de vendas</strong>?<br><br><small class="text-muted">Esta ação não pode ser revertida.</small>`,
    () => {
      $.ajax({
        url: '/StartBoostV2/public/api/comercial/?action=deleteMultipleVendasArtigo',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ ids: ids }),
        success: function(data) {
          if (data.success) {
            showToast("Removidos!", `${data.deleted} artigo(s) de vendas removido(s) com êxito.`, "success");
            loadVendasArtigo();
          } else {
            showToast("Erro", data.message || "Erro ao remover artigos de vendas.", "error");
          }
        },
        error: function() {
          showToast("Erro", "Erro ao comunicar com o servidor.", "error");
        }
      });
    }
  );
}

function deleteSelectedVendasCliente() {
  const selectedRows = gridVendasCliente.getSelectedRows();

  if (selectedRows.length === 0) {
    showToast("Aviso", "Nenhum cliente de vendas selecionado.", "warning");
    return;
  }

  const ids = selectedRows.map(row => row.id);
  const count = ids.length;

  showConfirm(
    "Confirmar Remoção em Lote",
    `Tem certeza que deseja remover <strong>${count} cliente(s) de vendas</strong>?<br><br><small class="text-muted">Esta ação não pode ser revertida.</small>`,
    () => {
      $.ajax({
        url: '/StartBoostV2/public/api/comercial/?action=deleteMultipleVendasCliente',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ ids: ids }),
        success: function(data) {
          if (data.success) {
            showToast("Removidos!", `${data.deleted} cliente(s) de vendas removido(s) com êxito.`, "success");
            loadVendasCliente();
          } else {
            showToast("Erro", data.message || "Erro ao remover clientes de vendas.", "error");
          }
        },
        error: function() {
          showToast("Erro", "Erro ao comunicar com o servidor.", "error");
        }
      });
    }
  );
}

function deleteSelectedVendasPeriodo() {
  const selectedRows = gridVendasPeriodo.getSelectedRows();

  if (selectedRows.length === 0) {
    showToast("Aviso", "Nenhum período de vendas selecionado.", "warning");
    return;
  }

  const ids = selectedRows.map(row => row.id);
  const count = ids.length;

  showConfirm(
    "Confirmar Remoção em Lote",
    `Tem certeza que deseja remover <strong>${count} período(s) de vendas</strong>?<br><br><small class="text-muted">Esta ação não pode ser revertida.</small>`,
    () => {
      $.ajax({
        url: '/StartBoostV2/public/api/comercial/?action=deleteMultipleVendasPeriodo',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ ids: ids }),
        success: function(data) {
          if (data.success) {
            showToast("Removidos!", `${data.deleted} período(s) de vendas removido(s) com êxito.`, "success");
            loadVendasPeriodo();
          } else {
            showToast("Erro", data.message || "Erro ao remover períodos de vendas.", "error");
          }
        },
        error: function() {
          showToast("Erro", "Erro ao comunicar com o servidor.", "error");
        }
      });
    }
  );
}
