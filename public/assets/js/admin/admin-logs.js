const API_BASE_URL = '/StartBoostV2/app/controllers';

// Garantir que dropdowns funcionam
document.addEventListener('DOMContentLoaded', function() {
  // Inicializar todos os dropdowns manualmente
  const dropdownElementList = document.querySelectorAll('[data-bs-toggle="dropdown"]');

  dropdownElementList.forEach((dropdownToggleEl, index) => {
    if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
      const dropdown = new bootstrap.Dropdown(dropdownToggleEl);

      // Adicionar event listener de clique manual como fallback
      dropdownToggleEl.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        dropdown.toggle();
      });
    }
  });
});

let gridApi;

const columnDefs = [
  {
    headerName: 'ID',
    field: 'id',
    width: 80,
    sortable: true
  },
  {
    headerName: 'Data/Hora',
    field: 'data',
    width: 180,
    sortable: true
  },
  {
    headerName: 'Utilizador',
    field: 'nome_utilizador',
    width: 150,
    sortable: true,
    valueFormatter: params => params.value || 'Sistema'
  },
  {
    headerName: 'Tipo Utilizador',
    field: 'tipo_utilizador',
    width: 130,
    sortable: true,
    cellRenderer: params => {
      if (!params.value) return '<span class="badge bg-secondary">Sistema</span>';
      const badges = {
        'empresa': '<span class="badge bg-primary">Empresa</span>',
        'admin': '<span class="badge bg-danger">Admin</span>',
        'contabilista': '<span class="badge bg-success">Contabilista</span>',
        'consultor': '<span class="badge bg-info">Consultor</span>'
      };
      return badges[params.value] || params.value;
    }
  },
  {
    headerName: 'Ação',
    field: 'acao',
    width: 180,
    sortable: true
  },
  {
    headerName: 'Tipo',
    field: 'tipo',
    width: 100,
    sortable: true,
    cellRenderer: params => {
      const tipo = params.value || 'info';
      return `<span class="log-badge ${tipo}">${tipo.toUpperCase()}</span>`;
    }
  },
  {
    headerName: 'Descrição',
    field: 'descricao',
    flex: 1,
    sortable: true,
    wrapText: true,
    autoHeight: true
  },
  {
    headerName: 'IP',
    field: 'ip_address',
    width: 130,
    sortable: true
  }
];

const gridOptions = {
  theme: agGrid.themeQuartz, // Usar Theming API v34
  columnDefs: columnDefs,
  defaultColDef: {
    resizable: true,
    sortable: true,
    filter: true
  },
  rowHeight: 40,
  pagination: true,
  paginationPageSize: 20,
  paginationPageSizeSelector: [20, 50, 100],
  localeText: {
    page: 'Página',
    to: 'até',
    of: 'de',
    next: 'Próximo',
    last: 'Íšltimo',
    first: 'Primeiro',
    previous: 'Anterior',
    loadingOoo: 'A carregar...',
    noRowsToShow: 'Sem logs para mostrar',
    filterOoo: 'Filtrar...',
    searchOoo: 'Pesquisar...',
    selectAll: 'Selecionar Tudo',
    selectAllSearchResults: 'Selecionar Todos os Resultados',
    addCurrentSelectionToFilter: 'Adicionar Seleção ao Filtro',
    pageSize: 'Tamanho da Página',
    pageSizeSelectorLabel: 'Tamanho da Página:'
  }
};

document.addEventListener('DOMContentLoaded', function() {
  const gridDiv = document.querySelector('#logsGrid');
  gridApi = agGrid.createGrid(gridDiv, gridOptions);
  carregarLogs();
  carregarEstatisticas();

  // Event listeners
  document.getElementById('filtroTipoUtilizador')?.addEventListener('change', carregarLogs);
  document.getElementById('filtroTipoLog')?.addEventListener('change', carregarLogs);
  document.getElementById('btnLimparLogs')?.addEventListener('click', limparLogsAntigos);
  document.getElementById('searchLogs')?.addEventListener('input', pesquisarLogs);
});

async function carregarLogs() {
  try {
    const tipoUtilizador = document.getElementById('filtroTipoUtilizador')?.value;
    const tipoLog = document.getElementById('filtroTipoLog')?.value;

    let url = `${API_BASE_URL}/LogsController.php`;
    const params = [];

    if (tipoUtilizador && tipoUtilizador !== 'todos') {
      params.push(`tipo_utilizador=${tipoUtilizador}`);
    }

    if (tipoLog && tipoLog !== 'todos') {
      params.push(`tipo=${tipoLog}`);
    }

    if (params.length > 0) {
      url += '?' + params.join('&');
    }

    const response = await fetch(url);

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const data = await response.json();

    if (data.success) {
      gridApi.setGridOption('rowData', data.data);
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Erro',
        text: data.message
      });
    }
  } catch (error) {
    Swal.fire({
      icon: 'error',
      title: 'Erro',
      text: 'Erro ao carregar logs: ' + error.message
    });
  }
}

async function carregarEstatisticas() {
  try {
    const response = await fetch(`${API_BASE_URL}/LogsController.php?action=estatisticas`);
    const data = await response.json();

    if (data.success) {
      const stats = data.data;

      document.getElementById('totalLogs').textContent = stats.total || 0;
      document.getElementById('totalLogins').textContent = stats.total_logins || 0;
      document.getElementById('totalUploads').textContent = stats.total_uploads || 0;
      document.getElementById('totalErros').textContent = stats.total_erros || 0;
    }
  } catch (error) {
  }
}

function pesquisarLogs(event) {
  const searchText = event.target.value.toLowerCase();
  gridApi.setGridOption('quickFilterText', searchText);
}

async function limparLogsAntigos() {
  const result = await Swal.fire({
    title: 'Limpar Logs Antigos',
    text: 'Deseja remover logs com mais de 90 dias?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Sim, limpar',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#d33'
  });

  if (result.isConfirmed) {
    try {
      const response = await fetch(`${API_BASE_URL}/LogsController.php?dias=90`, {
        method: 'DELETE'
      });

      const data = await response.json();

      if (data.success) {
        await Swal.fire({
          icon: 'success',
          title: 'Sucesso!',
          text: data.message,
          timer: 2000,
          showConfirmButton: false
        });
        await carregarLogs();
        await carregarEstatisticas();
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Erro',
          text: data.message
        });
      }
    } catch (error) {
      Swal.fire({
        icon: 'error',
        title: 'Erro',
        text: 'Erro ao limpar logs: ' + error.message
      });
    }
  }
}
