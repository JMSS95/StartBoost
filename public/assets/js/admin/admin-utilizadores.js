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

const API_BASE_URL = window.location.origin + "/StartBoostV2/app/controllers";
let gridApi;
let gridData = [];

// Função global para carregar dados (usada por toggleStatus e eliminar)// Função global para carregar dados (usada por toggleStatus e eliminar)
async function carregarDados() {
  try {
    const response = await fetch(`${API_BASE_URL}/UtilizadoresController.php`);

    if (!response.ok) {
      const errorText = await response.text();
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const result = await response.json();

    if (result.success && result.data) {
      gridData = result.data;
      gridApi.setGridOption('rowData', gridData);
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Erro',
        text: result.message || 'Formato de resposta inválido'
      });
    }
  } catch (error) {
    Swal.fire({
      icon: 'error',
      title: 'Erro ao Carregar Dados',
      text: 'Não foi possível carregar a lista de utilizadores: ' + error.message
    });
  }
}

document.addEventListener('DOMContentLoaded', function() {
  // Verificar se Bootstrap está disponível


  const columnDefs = [
    { field: 'id', headerName: 'ID', width: 80, filter: 'agNumberColumnFilter' },
    { field: 'email', headerName: 'Email', flex: 2, filter: 'agTextColumnFilter' },
    { field: 'tipo', headerName: 'Tipo', width: 130, filter: 'agTextColumnFilter' },
    { field: 'nome', headerName: 'Nome', flex: 2, filter: 'agTextColumnFilter' },
    {
      field: 'status_display',
      headerName: 'Status',
      width: 130,
      cellRenderer: (params) => {
        if(params.data.confirmado == 1) {
          return '<span class="badge bg-success">Confirmado</span>';
        } else {
          return '<span class="badge bg-warning">Pendente</span>';
        }
      }
    },
    { field: 'created_at', headerName: 'Data Registo', width: 180 },
    {
      headerName: 'Ações',
      width: 120,
      cellRenderer: (params) => {
        const toggleBtn = params.data.confirmado == 1 ?
          `<button class="btn btn-sm btn-warning" onclick="toggleStatus(${params.data.id}, 0)" title="Desativar"><i class="fa-solid fa-ban"></i></button>` :
          `<button class="btn btn-sm btn-success" onclick="toggleStatus(${params.data.id}, 1)" title="Ativar"><i class="fa-solid fa-check"></i></button>`;

        return `${toggleBtn} <button class="btn btn-sm btn-danger" onclick="eliminar(${params.data.id})" title="Eliminar"><i class="fa-solid fa-trash"></i></button>`;
      }
    }
  ];

  const gridOptions = {
    theme: 'legacy',
    columnDefs: columnDefs,
    rowData: [],
    defaultColDef: {
      sortable: true,
      resizable: true,
      filter: true
    },
    pagination: true,
    paginationPageSize: 20,
    rowHeight: 45,
    headerHeight: 45,
    animateRows: true,
    localeText: {
      page: 'Página',
      to: 'a',
      of: 'de',
      next: 'Próxima',
      last: 'Íšltima',
      first: 'Primeira',
      previous: 'Anterior',
      noRowsToShow: 'Sem dados para mostrar',
      loadingOoo: 'A carregar...'
    },
    onGridReady: (params) => {
      gridApi = params.api;
      carregarDados();
    }
  };

  const gridDiv = document.querySelector('#gridUtilizadores');
  agGrid.createGrid(gridDiv, gridOptions);

  document.getElementById('filterTipo').addEventListener('change', function() {
    gridApi.setGridOption('quickFilterText', '');
    const filterValue = this.value;
    if(filterValue) {
      const filteredData = gridData.filter(row => row.tipo === filterValue);
      gridApi.setGridOption('rowData', filteredData);
    } else {
      gridApi.setGridOption('rowData', gridData);
    }
  });

  document.getElementById('filterStatus').addEventListener('change', function() {
    gridApi.setGridOption('quickFilterText', '');
    const filterValue = this.value;
    if(filterValue === 'Confirmado') {
      const filteredData = gridData.filter(row => row.confirmado == 1);
      gridApi.setGridOption('rowData', filteredData);
    } else if(filterValue === 'Pendente') {
      const filteredData = gridData.filter(row => row.confirmado == 0);
      gridApi.setGridOption('rowData', filteredData);
    } else {
      gridApi.setGridOption('rowData', gridData);
    }
  });

  document.getElementById('searchUtilizadores').addEventListener('input', function() {
    gridApi.setGridOption('quickFilterText', this.value);
  });

  document.getElementById('criarTipo').addEventListener('change', function() {
    document.querySelectorAll('.campos-especificos').forEach(el => el.style.display = 'none');
    const tipo = this.value;

    if (tipo === 'empresa') {
      document.getElementById('camposEmpresa').style.display = 'block';
    } else if (tipo === 'contabilista') {
      document.getElementById('camposContabilista').style.display = 'block';
    } else if (tipo === 'consultor') {
      document.getElementById('camposConsultor').style.display = 'block';
    }
  });

  document.getElementById('formCriarUtilizador').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const btn = this.querySelector('button[type="submit"]');
    const btnText = btn.innerHTML;
    const alertDiv = document.getElementById('alertCriar');

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>A criar...';
    alertDiv.innerHTML = '';

    try {
      const response = await fetch(`${API_BASE_URL}/UtilizadoresController.php`, {
        method: 'POST',
        body: formData
      });

      const result = await response.json();

      if (result.success) {
        // Recarregar dados primeiro
        await carregarDados();

        // Limpar formulário
        this.reset();
        document.querySelectorAll('.campos-especificos').forEach(el => el.style.display = 'none');
        alertDiv.innerHTML = '';

        // Fechar modal usando o botão nativo
        const modalElement = document.getElementById('modalCriarUtilizador');
        const closeButton = modalElement.querySelector('[data-bs-dismiss="modal"]');

        if (closeButton) {
          closeButton.click();
        }

        // Pequeno delay para garantir que o modal fechou
        setTimeout(() => {
          // Limpar qualquer resíduo
          document.querySelectorAll('.modal-backdrop').forEach(backdrop => backdrop.remove());
          document.body.classList.remove('modal-open');
          document.body.style.overflow = '';
          document.body.style.paddingRight = '';
        }, 100);

        // Mostrar alerta de sucesso
        setTimeout(async () => {
          await Swal.fire({
            icon: 'success',
            title: 'Utilizador Criado!',
            text: result.message,
            timer: 2000,
            showConfirmButton: false
          });
        }, 200);
      } else {
        alertDiv.innerHTML = `
          <div class="alert alert-danger alert-dismissible">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <strong>Erro!</strong> ${result.message}
          </div>
        `;
      }
    } catch (error) {
      alertDiv.innerHTML = `
        <div class="alert alert-danger alert-dismissible">
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          <strong>Erro!</strong> Ocorreu um erro ao criar o utilizador: ${error.message}
        </div>
      `;
    } finally {
      btn.disabled = false;
      btn.innerHTML = btnText;
    }
  });

});

async function toggleStatus(id, novoStatus) {
  const acao = novoStatus == 1 ? 'ativar' : 'desativar';
  const result = await Swal.fire({
    icon: 'question',
    title: 'Confirmar',
    text: `Tem certeza que deseja ${acao} este utilizador?`,
    showCancelButton: true,
    confirmButtonText: 'Sim',
    cancelButtonText: 'Cancelar'
  });

  if (result.isConfirmed) {
    try {
      const formData = new FormData();
      formData.append('id', id);
      formData.append('status', novoStatus);

      const response = await fetch(`${API_BASE_URL}/UtilizadoresController.php`, {
        method: 'POST',
        body: formData
      });

      const data = await response.json();

      if (data.success) {
        await Swal.fire({
          icon: 'success',
          title: 'Sucesso',
          text: 'Status alterado!'
        });
        await carregarDados();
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
        text: 'Erro ao alterar status: ' + error.message
      });
    }
  }
}

async function eliminar(id) {
  const result = await Swal.fire({
    icon: 'warning',
    title: 'Confirmar Eliminação',
    text: 'Tem certeza que deseja eliminar este utilizador? Esta ação é irreversível!',
    showCancelButton: true,
    confirmButtonText: 'Sim, eliminar',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#d33'
  });

  if (result.isConfirmed) {
    try {
      const response = await fetch(`${API_BASE_URL}/UtilizadoresController.php/${id}`, {
        method: 'DELETE'
      });

      const data = await response.json();

      if (data.success) {
        await Swal.fire({
          icon: 'success',
          title: 'Sucesso',
          text: 'Utilizador eliminado!'
        });
        await carregarDados();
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
        text: 'Erro ao eliminar utilizador: ' + error.message
      });
    }
  }
}
