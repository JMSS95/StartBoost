function initBalanceteGrid() {
  const gridDiv = document.querySelector("#grid-balancete");

  if (!gridDiv) {
    return;
  }

  const columnDefs = [
    {
      field: "periodo",
      headerName: "Período",
      width: 120,
      filter: "agTextColumnFilter",
    },
    {
      field: "conta",
      headerName: "Conta",
      width: 100,
      filter: "agTextColumnFilter",
    },
    {
      field: "descricao",
      headerName: "Descrição",
      flex: 1,
      filter: "agTextColumnFilter",
    },
    {
      field: "debito",
      headerName: "Débito",
      width: 150,
      filter: "agNumberColumnFilter",
      valueFormatter: (params) => formatCurrency(params.value),
      cellStyle: { textAlign: "right" },
    },
    {
      field: "credito",
      headerName: "Crédito",
      width: 150,
      filter: "agNumberColumnFilter",
      valueFormatter: (params) => formatCurrency(params.value),
      cellStyle: { textAlign: "right" },
    },
    {
      field: "saldo",
      headerName: "Saldo",
      width: 150,
      filter: "agNumberColumnFilter",
      valueFormatter: (params) => formatCurrency(params.value),
      cellStyle: (params) => ({
        textAlign: "right",
        color:
          params.value < 0 ? "#d63939" : params.value > 0 ? "#2fb344" : "#000",
        fontWeight: params.value !== 0 ? "600" : "normal",
      }),
    },
  ];

  const gridOptions = {
    theme: agGrid.themeQuartz,
    columnDefs: columnDefs,
    defaultColDef: {
      sortable: true,
      resizable: true,
      filter: true,
    },
    animateRows: true,
    pagination: true,
    paginationPageSize: 20,
    paginationPageSizeSelector: [10, 20, 50, 100],
    onGridReady: () => {
      loadBalanceteData();
      carregarAnosBalancete();
    },
    localeText: {
      page: "Página",
      of: "de",
      to: "a",
      more: "Mais",
      noRowsToShow: "Sem dados para mostrar",
      loadingOoo: "A carregar...",
      filterOoo: "Filtrar...",
      searchOoo: "Pesquisar...",
      selectAll: "Selecionar Tudo",
      selectAllSearchResults: "Selecionar Todos os Resultados",
      addCurrentSelectionToFilter: "Adicionar Seleção ao Filtro",
      clearSelection: "Limpar Seleção",
      copy: "Copiar",
      copyWithHeaders: "Copiar com Cabeçalhos",
      copyWithGroupHeaders: "Copiar com Cabeçalhos de Grupo",
      paste: "Colar",
      export: "Exportar",
      csvExport: "Exportar CSV",
      excelExport: "Exportar Excel",
    },
  };

  gridBalancete = agGrid.createGrid(gridDiv, gridOptions);
}

function loadBalanceteData() {
  const loader = document.getElementById('loading-balancete');
  const grid = document.getElementById('grid-balancete');

  if (loader) loader.style.display = 'block';
  if (grid) grid.style.display = 'none';

  $.ajax({
    url: "/StartBoostV2/public/api/financeiro/?action=get&tipo=balancete",
    method: "GET",
    dataType: "json"
  }).done(function(data) {
    if (loader) loader.style.display = 'none';
    if (grid) grid.style.display = 'block';

    if (data.success) {
      gridBalancete.setGridOption("rowData", data.data);
    } else {
      showToast("Erro ao carregar dados", data.message || "Erro desconhecido", "error");
    }
  }).fail(function() {
    if (loader) loader.style.display = 'none';
    if (grid) grid.style.display = 'block';
    showToast("Erro de conexão", "Não foi possível carregar os dados do balancete.", "error");
  });
}

function refreshBalanceteGrid() {
  loadBalanceteData();
}

function carregarAnosBalancete() {
  $.ajax({
    url: "/StartBoostV2/public/api/financeiro/?action=anos&tipo=balancete",
    method: "GET",
    dataType: "json"
  }).done(function(data) {
    if (data.success && data.data && data.data.length > 0) {
      const select = document.getElementById("filtro-ano-balancete");
      if (select) {
        select.innerHTML = '<option value="" disabled>Selecionar ano...</option>';

        data.data.forEach((ano) => {
          const option = document.createElement("option");
          option.value = ano;
          option.textContent = ano;
          select.appendChild(option);
        });

        select.value = data.data[0];
        filtrarBalancetePorAno();
      }
    }
  }).fail(function() {});
}

function filtrarBalancetePorAno() {
  const anoSelecionado = document.getElementById("filtro-ano-balancete").value;

  let url = "api/financeiro/?action=get&tipo=balancete";
  if (anoSelecionado) {
    url += `&ano=${anoSelecionado}`;
  }

  $.ajax({
    url: url,
    method: "GET",
    dataType: "json"
  }).done(function(data) {
    if (data.success) {
      gridBalancete.setGridOption("rowData", data.data);
    } else {
      showToast("Erro ao filtrar dados", data.message || "Erro desconhecido", "error");
    }
  }).fail(function() {
    showToast("Erro de conexão", "Não foi possível filtrar os dados.", "error");
  });
}

function eliminarBalanceteAtual() {
  const anoSelecionado = document.getElementById("filtro-ano-balancete").value;

  if (!anoSelecionado) {
    showToast("Selecione um ano", "Por favor, selecione um ano no filtro para eliminar o balancete correspondente.", "warning");
    return;
  }

  showConfirm(
    "Tem certeza?",
    `Vai eliminar TODOS os registos do balancete do ano ${anoSelecionado}. Esta ação não pode ser revertida!`,
    () => {
      $.ajax({
        url: `/StartBoostV2/public/api/financeiro/?action=delete&tipo=balancete&ano=${anoSelecionado}`,
        method: "DELETE",
        dataType: "json",
        xhrFields: { withCredentials: true }
      }).done(function(data) {
        if (data.success) {
          showToast("Eliminado!", `O balancete do ano ${anoSelecionado} foi eliminado com sucesso.`, "success");
          loadBalanceteData();
          carregarAnosBalancete();
          document.getElementById("filtro-ano-balancete").value = "";
        } else {
          showToast("Erro!", data.message, "error");
        }
      }).fail(function() {
        showToast("Erro!", "Não foi possível eliminar o balancete.", "error");
      });
    }
  );
}

function pesquisarBalancete(searchText) {
  if (gridBalancete) {
    gridBalancete.setGridOption("quickFilterText", searchText);
  }
}

function formatCurrency(value) {
  if (value === null || value === undefined) return "€ 0,00";
  return new Intl.NumberFormat("pt-PT", {
    style: "currency",
    currency: "EUR",
  }).format(value);
}
