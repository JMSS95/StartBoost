function showModal(modalId) {
  const modalEl = document.getElementById(modalId);
  if (!modalEl) return;

  modalEl.classList.add('show');
  modalEl.style.display = 'block';
  modalEl.setAttribute('aria-modal', 'true');
  modalEl.removeAttribute('aria-hidden');

  // Adicionar backdrop
  const backdrop = document.createElement('div');
  backdrop.className = 'modal-backdrop fade show';
  backdrop.id = `${modalId}-backdrop`;
  document.body.appendChild(backdrop);

  // Adicionar classe ao body
  document.body.classList.add('modal-open');
}

function hideModal(modalId) {
  const modalEl = document.getElementById(modalId);
  if (!modalEl) return;

  modalEl.classList.remove('show');
  modalEl.style.display = 'none';
  modalEl.setAttribute('aria-hidden', 'true');
  modalEl.removeAttribute('aria-modal');

  // Remover backdrop
  const backdrop = document.getElementById(`${modalId}-backdrop`);
  if (backdrop) {
    backdrop.remove();
  }

  // Remover classe do body e resetar estilos
  document.body.classList.remove('modal-open');
  document.body.style.overflow = '';
  document.body.style.paddingRight = '';
}

// Funções helper para notificações usando SweetAlert2
function showToast(title, message, type = 'info') {
  const iconMap = {
    success: 'success',
    error: 'error',
    warning: 'warning',
    info: 'info'
  };

  Swal.fire({
    title: title,
    text: message,
    icon: iconMap[type] || 'info',
    confirmButtonText: 'OK',
    confirmButtonColor: '#206bc4'
  });
}

function showConfirm(title, message, onConfirm, onCancel) {
  Swal.fire({
    title: title,
    html: message,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Confirmar',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#d63939',
    cancelButtonColor: '#6c757d',
    reverseButtons: true
  }).then((result) => {
    if (result.isConfirmed) {
      if (onConfirm) onConfirm();
    } else if (result.isDismissed) {
      if (onCancel) onCancel();
    }
  });
}

let gridBalancete, gridBalanco, gridDR;

// Inicialização
document.addEventListener("DOMContentLoaded", function () {
  // Event listeners para botões de fechar modais
  document.querySelectorAll('[data-bs-dismiss="modal"]').forEach((btn) => {
    btn.addEventListener('click', function() {
      const modal = this.closest('.modal');
      if (modal) {
        hideModal(modal.id);
      }
    });
  });

  // Grids serão inicializadas quando tabs forem mostradas

  // Configurar handlers dos formulários
  setupFormHandlers();

  // Modal de Demonstração de Resultados
  const modalDR = document.getElementById("modal-dr");
  if (modalDR) {
    modalDR.addEventListener("show.bs.modal", function (event) {
      // Carregar períodos disponíveis
      carregarPeriodosDR();

      // Verifica se está em modo edição
      const form = document.getElementById("form-dr");
      if (form) {
        const drIdInput = form.querySelector('[name="dr_id"]');

        // Se não tem ID, é modo adicionar
        if (!drIdInput || !drIdInput.value) {
          form.reset();
          // Garantir que não há dr_id
          if (drIdInput) {
            drIdInput.remove();
          }
          const modalTitle = modalDR.querySelector(".modal-title");
          if (modalTitle) {
            modalTitle.textContent = "Adicionar Demonstração de Resultados";
          }
        }
      }
    });
  }

  // Modal de Balanço
  const modalBalanco = document.getElementById("modal-balanco");
  if (modalBalanco) {
    modalBalanco.addEventListener("show.bs.modal", function (event) {
      const button = event.relatedTarget;
      if (
        !button ||
        !button.onclick ||
        !button.onclick.toString().includes("editBalanco")
      ) {
        const form = document.getElementById("form-balanco");
        if (form) {
          form.reset();
          const balancoIdInput = document.querySelector('[name="balanco_id"]');
          if (balancoIdInput) {
            balancoIdInput.remove();
          }
          document.querySelector("#modal-balanco .modal-title").textContent =
            "Adicionar Balanço";
        }
      }
    });
  }

  // Event listeners para tabs
  document.querySelectorAll('a[data-bs-toggle="tab"]').forEach((tab) => {
    tab.addEventListener("shown.bs.tab", function (e) {
      const target = e.target.getAttribute("href");

      switch (target) {
        case "#balancete-tab":
          if (!gridBalancete) initBalanceteGrid();
          loadBalanceteData();
          carregarAnosBalancete();
          break;
        case "#balanco-tab":
          if (!gridBalanco) initBalancoGrid();
          loadBalancoData();
          carregarAnosBalanco();
          break;
        case "#dr-tab":
          if (!gridDR) initDRGrid();
          loadDRData();
          carregarAnosDR();
          break;
      }
    });
  });

  // Event listener para filtro de ano do balancete
  const filtroAnoBalancete = document.getElementById("filtro-ano-balancete");
  if (filtroAnoBalancete) {
    filtroAnoBalancete.addEventListener("change", filtrarBalancetePorAno);
  }

  // Inicializar a tab ativa ao carregar
  setTimeout(() => {
    const activeTab = document.querySelector('a[data-bs-toggle="tab"].active');

    if (activeTab) {
      const target = activeTab.getAttribute("href");

      switch (target) {
        case "#balancete-tab":
          initBalanceteGrid();
          loadBalanceteData();
          carregarAnosBalancete();
          break;
        case "#balanco-tab":
          initBalancoGrid();
          loadBalancoData();
          carregarAnosBalanco();
          break;
        case "#dr-tab":
          initDRGrid();
          loadDRData();
          carregarAnosDR();
          break;
      }
    } else {
    }
  }, 100);

  // Event listener para botão Editar DR no cabeçalho
  const btnEditarDRHeader = document.getElementById("btn-editar-dr-header");
  if (btnEditarDRHeader) {
    btnEditarDRHeader.addEventListener("click", function () {
      // r a primeira DR disponível
      fetch("api/financeiro/demonstracao-resultados")
        .then((response) => response.json())
        .then((data) => {
          if (data.success && data.data.length > 0) {
            // Editar a primeira DR encontrada
            editDR(data.data[0].id);
          } else {
            showToast("Sem Dados", "Nenhuma Demonstração de Resultados encontrada para editar.", "info");
          }
        })
        .catch((error) => {
          showToast("Erro", "Erro ao buscar Demonstração de Resultados.", "error");
        });
    });
  }
});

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
  fetch("api/financeiro/balancete")
    .then((response) => {
      return response.json();
    })
    .then((data) => {
      if (data.success) {
        gridBalancete.setGridOption("rowData", data.data);
      } else {
        showToast("Erro ao carregar dados", data.message || "Erro desconhecido", "error");
      }
    })
    .catch((error) => {
      showToast("Erro de conexão", "Não foi possível carregar os dados do balancete.", "error");
    });
}

function refreshBalanceteGrid() {
  loadBalanceteData();
}

function carregarAnosBalancete() {
  fetch("api/financeiro/balancete/anos")
    .then((response) => response.json())
    .then((data) => {
      if (data.success && data.data && data.data.length > 0) {
        const select = document.getElementById("filtro-ano-balancete");
        if (select) {
          // Limpar opções existentes e adicionar placeholder
          select.innerHTML =
            '<option value="" disabled>Selecionar ano...</option>';

          // Adicionar anos disponíveis
          data.data.forEach((ano) => {
            const option = document.createElement("option");
            option.value = ano;
            option.textContent = ano;
            select.appendChild(option);
          });

          select.value = data.data[0];

          // Filtrar automaticamente
          filtrarBalancetePorAno();
        }
      }
    })
    .catch((error) => {});
}

function filtrarBalancetePorAno() {
  const anoSelecionado = document.getElementById("filtro-ano-balancete").value;

  let url = "api/financeiro/balancete";
  if (anoSelecionado) {
    url += `?ano=${anoSelecionado}`;
  }

  fetch(url)
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        gridBalancete.setGridOption("rowData", data.data);
      } else {
        showToast("Erro ao filtrar dados", data.message || "Erro desconhecido", "error");
      }
    })
    .catch((error) => {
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
      // Confirmado
      fetch(`api/financeiro/balancete/ano/${anoSelecionado}`, {
        method: "DELETE",
        credentials: "include",
      })
        .then((response) => {
          if (!response.ok) {
            return response.text().then((text) => {
              throw new Error(
                `Erro ${response.status}: ${text || response.statusText}`
              );
            });
          }
          return response.json();
        })
        .then((data) => {
          if (data.success) {
            showToast(
              "Eliminado!",
              `O balancete do ano ${anoSelecionado} foi eliminado com sucesso.`,
              "success"
            );
            // Recarregar dados e anos
            loadBalanceteData();
            carregarAnosBalancete();
            // Resetar filtro
            document.getElementById("filtro-ano-balancete").value = "";
          } else {
            showToast("Erro!", data.message, "error");
          }
        })
        .catch((error) => {
          showToast(
            "Erro!",
            error.message || "Não foi possível eliminar o balancete.",
            "error"
          );
        });
    }
  );
}

async function carregarAnosBalanco() {
  try {
    const response = await fetch("api/financeiro/balanco/anos");
    const data = await response.json();

    if (data.success && data.data) {
      const select = document.getElementById("filtro-ano-balanco");
      select.innerHTML = '<option value="">Selecionar ano...</option>';

      data.data.forEach((ano) => {
        const option = document.createElement("option");
        option.value = ano;
        option.textContent = ano;
        select.appendChild(option);
      });

      // Auto-selecionar o último ano (mais recente)
      if (data.data.length > 0) {
        select.value = data.data[0];
        filtrarBalancoPorAno();
      }
    }
  } catch (error) {}
}

async function filtrarBalancoPorAno() {
  const ano = document.getElementById("filtro-ano-balanco").value;

  if (!ano) {
    loadBalancoData();
    return;
  }

  try {
    const response = await fetch(`api/financeiro/balanco?ano=${ano}`);
    const data = await response.json();

    if (data.success) {
      if (gridBalanco) {
        const linhas = transformarBalancosEmLinhas(data.data);

        gridBalanco.setGridOption("rowData", linhas);
      }
    } else {
      showToast("Erro!", data.message, "error");
    }
  } catch (error) {
    showToast("Erro!", "Não foi possível filtrar o balanço.", "error");
  }
}

async function eliminarBalancoAtual() {
  const ano = document.getElementById("filtro-ano-balanco").value;

  if (!ano) {
    showToast("Atenção!", "Por favor, selecione um ano primeiro.", "warning");
    return;
  }

  showConfirm(
    "Tem a certeza?",
    `Todos os registos de balanço do ano ${ano} serão eliminados permanentemente!`,
    async () => {
      // Confirmado
      try {
        const response = await fetch(`api/financeiro/balanco/ano/${ano}`, {
          method: "DELETE",
          headers: {
            "Content-Type": "application/json",
          },
        });

        if (!response.ok) {
          const errorText = await response.text();

          throw new Error(`Erro HTTP ${response.status}`);
        }

        const data = await response.json();

        if (data.success) {
          showToast("Eliminado!", data.message, "success");

          // Resetar filtro
          document.getElementById("filtro-ano-balanco").value = "";

          // Recarregar lista de anos
          carregarAnosBalanco();

          // IMPORTANTE: Recarregar dados da grid
          loadBalancoData();
        } else {
          showToast("Erro!", data.message, "error");
        }
      } catch (error) {
        showToast(
          "Erro!",
          error.message || "Não foi possível eliminar o balanço.",
          "error"
        );
      }
    }
  );
}

function pesquisarBalancete(searchText) {
  if (gridBalancete) {
    gridBalancete.setGridOption("quickFilterText", searchText);
  }
}

function pesquisarBalanco(searchText) {
  if (gridBalanco) {
    gridBalanco.setGridOption("quickFilterText", searchText);
  }
}

function pesquisarDR(searchText) {
  if (gridDR) {
    gridDR.setGridOption("quickFilterText", searchText);
  }
}

function formatCurrency(value) {
  if (value === null || value === undefined) return "€ 0,00";
  return new Intl.NumberFormat("pt-PT", {
    style: "currency",
    currency: "EUR",
  }).format(value);
}

function initBalancoGrid() {
  const gridDiv = document.querySelector("#grid-balanco");

  if (!gridDiv) {
    return;
  }

  const columnDefs = [
    {
      field: "exercicio_atual",
      headerName: "Período",
      width: 110,
      filter: "agTextColumnFilter",
      cellStyle: { fontWeight: "600" },
    },
    {
      field: "tipo",
      headerName: "Tipo",
      width: 150,
      filter: "agTextColumnFilter",
      cellStyle: (params) => {
        if (params.value === "Ativo")
          return { backgroundColor: "#e8f5e9", fontWeight: "600" };
        if (params.value === "Passivo")
          return { backgroundColor: "#fff3e0", fontWeight: "600" };
        if (params.value === "Capital Próprio")
          return { backgroundColor: "#e3f2fd", fontWeight: "600" };
        return {};
      },
    },
    {
      field: "subtipo",
      headerName: "Subtipo",
      width: 180,
      filter: "agTextColumnFilter",
    },
    {
      field: "descricao",
      headerName: "Descrição",
      flex: 1,
      filter: "agTextColumnFilter",
    },
    {
      field: "valor_atual",
      headerName: "Valor Atual (€)",
      width: 150,
      valueFormatter: (params) => formatCurrency(params.value),
      cellStyle: { textAlign: "right", fontWeight: "600" },
      filter: "agNumberColumnFilter",
    },
    {
      field: "valor_anterior",
      headerName: "Valor Anterior (€)",
      width: 160,
      valueFormatter: (params) => formatCurrency(params.value),
      cellStyle: { textAlign: "right" },
      filter: "agNumberColumnFilter",
    },
  ];

  const gridOptions = {
    theme: agGrid.themeQuartz,
    columnDefs: columnDefs,
    defaultColDef: {
      sortable: true,
      filter: true,
      resizable: true,
    },
    rowData: [],
    animateRows: true,
    pagination: true,
    paginationPageSize: 50,
    suppressHorizontalScroll: true,
    rowSelection: {
      mode: "singleRow",
      checkboxes: false,
      headerCheckbox: false,
    },
    onGridReady: (params) => {
      params.api.sizeColumnsToFit();
    },
  };

  gridBalanco = agGrid.createGrid(gridDiv, gridOptions);
}

function loadBalancoData() {
  fetch("api/financeiro/balanco")
    .then((response) => {
      return response.json();
    })
    .then((data) => {
      if (data.success) {
        // Transformar balanços completos em linhas detalhadas
        const linhas = transformarBalancosEmLinhas(data.data);

        // Verificar se grid existe
        if (!gridBalanco) {
          initBalancoGrid();

          // Aguardar um momento para grid inicializar
          setTimeout(() => {
            if (gridBalanco) {
              gridBalanco.setGridOption("rowData", linhas);
            } else {
            }
          }, 100);
        } else {
          gridBalanco.setGridOption("rowData", linhas);
        }
      } else {
      }
    })
    .catch((error) => {});
}

// Transformar balanços completos em linhas detalhadas para a tabela
function transformarBalancosEmLinhas(balancos) {
  const linhas = [];

  balancos.forEach((balanco) => {
    const exercicio = balanco.exercicio_atual;

    // ATIVO NÍO CORRENTE
    linhas.push(
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Não Corrente",
        descricao: "Ativos Fixos Tangíveis",
        valor_atual: parseFloat(balanco.ativo_nao_corrente_aft_atual || 0),
        valor_anterior: parseFloat(
          balanco.ativo_nao_corrente_aft_anterior || 0
        ),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Não Corrente",
        descricao: "Ativos Intangíveis",
        valor_atual: parseFloat(balanco.ativo_nao_corrente_ai_atual || 0),
        valor_anterior: parseFloat(balanco.ativo_nao_corrente_ai_anterior || 0),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Não Corrente",
        descricao: "Investimentos Financeiros",
        valor_atual: parseFloat(balanco.ativo_nao_corrente_if_atual || 0),
        valor_anterior: parseFloat(balanco.ativo_nao_corrente_if_anterior || 0),
      }
    );

    // ATIVO CORRENTE
    linhas.push(
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Corrente",
        descricao: "Inventários",
        valor_atual: parseFloat(balanco.ativo_corrente_inventarios_atual || 0),
        valor_anterior: parseFloat(
          balanco.ativo_corrente_inventarios_anterior || 0
        ),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Corrente",
        descricao: "Clientes",
        valor_atual: parseFloat(balanco.ativo_corrente_clientes_atual || 0),
        valor_anterior: parseFloat(
          balanco.ativo_corrente_clientes_anterior || 0
        ),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Corrente",
        descricao: "Estado e Outros Entes Públicos",
        valor_atual: parseFloat(balanco.ativo_corrente_estado_atual || 0),
        valor_anterior: parseFloat(balanco.ativo_corrente_estado_anterior || 0),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Corrente",
        descricao: "Outras Contas a Receber",
        valor_atual: parseFloat(
          balanco.ativo_corrente_outras_contas_receber_atual || 0
        ),
        valor_anterior: parseFloat(
          balanco.ativo_corrente_outras_contas_receber_anterior || 0
        ),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Corrente",
        descricao: "Diferimentos",
        valor_atual: parseFloat(balanco.ativo_corrente_diferimentos_atual || 0),
        valor_anterior: parseFloat(
          balanco.ativo_corrente_diferimentos_anterior || 0
        ),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Corrente",
        descricao: "Caixa e Depósitos Bancários",
        valor_atual: parseFloat(
          balanco.ativo_corrente_caixa_depositos_atual || 0
        ),
        valor_anterior: parseFloat(
          balanco.ativo_corrente_caixa_depositos_anterior || 0
        ),
      }
    );

    linhas.push(
      {
        exercicio_atual: exercicio,
        tipo: "Capital Próprio",
        subtipo: "Capital",
        descricao: "Capital Realizado",
        valor_atual: parseFloat(
          balanco.capital_proprio_capital_realizado_atual || 0
        ),
        valor_anterior: parseFloat(
          balanco.capital_proprio_capital_realizado_anterior || 0
        ),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Capital Próprio",
        subtipo: "Reservas",
        descricao: "Reservas",
        valor_atual: parseFloat(balanco.capital_proprio_reservas_atual || 0),
        valor_anterior: parseFloat(
          balanco.capital_proprio_reservas_anterior || 0
        ),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Capital Próprio",
        subtipo: "Resultados",
        descricao: "Resultados Transitados",
        valor_atual: parseFloat(
          balanco.capital_proprio_resultados_transitados_atual || 0
        ),
        valor_anterior: parseFloat(
          balanco.capital_proprio_resultados_transitados_anterior || 0
        ),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Capital Próprio",
        subtipo: "Resultados",
        descricao: "Resultado Líquido do Período",
        valor_atual: parseFloat(
          balanco.capital_proprio_resultado_liquido_periodo_atual || 0
        ),
        valor_anterior: parseFloat(
          balanco.capital_proprio_resultado_liquido_periodo_anterior || 0
        ),
      }
    );

    // PASSIVO NÍO CORRENTE
    linhas.push(
      {
        exercicio_atual: exercicio,
        tipo: "Passivo",
        subtipo: "Não Corrente",
        descricao: "Provisões",
        valor_atual: parseFloat(
          balanco.passivo_nao_corrente_provisoes_atual || 0
        ),
        valor_anterior: parseFloat(
          balanco.passivo_nao_corrente_provisoes_anterior || 0
        ),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Passivo",
        subtipo: "Não Corrente",
        descricao: "Financiamentos Obtidos",
        valor_atual: parseFloat(
          balanco.passivo_nao_corrente_financiamentos_obtidos_atual || 0
        ),
        valor_anterior: parseFloat(
          balanco.passivo_nao_corrente_financiamentos_obtidos_anterior || 0
        ),
      }
    );

    // PASSIVO CORRENTE
    linhas.push(
      {
        exercicio_atual: exercicio,
        tipo: "Passivo",
        subtipo: "Corrente",
        descricao: "Fornecedores",
        valor_atual: parseFloat(
          balanco.passivo_corrente_fornecedores_atual || 0
        ),
        valor_anterior: parseFloat(
          balanco.passivo_corrente_fornecedores_anterior || 0
        ),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Passivo",
        subtipo: "Corrente",
        descricao: "Estado e Outros Entes Públicos",
        valor_atual: parseFloat(balanco.passivo_corrente_estado_atual || 0),
        valor_anterior: parseFloat(
          balanco.passivo_corrente_estado_anterior || 0
        ),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Passivo",
        subtipo: "Corrente",
        descricao: "Financiamentos Obtidos",
        valor_atual: parseFloat(
          balanco.passivo_corrente_financiamentos_obtidos_atual || 0
        ),
        valor_anterior: parseFloat(
          balanco.passivo_corrente_financiamentos_obtidos_anterior || 0
        ),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Passivo",
        subtipo: "Corrente",
        descricao: "Outras Contas a Pagar",
        valor_atual: parseFloat(
          balanco.passivo_corrente_outras_contas_pagar_atual || 0
        ),
        valor_anterior: parseFloat(
          balanco.passivo_corrente_outras_contas_pagar_anterior || 0
        ),
      }
    );
  });

  return linhas;
}

function editarBalancoRow(balancoId) {
  fetch(`api/financeiro/balanco/${balancoId}`)
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        // Abrir modal e preencher campos
        const modal = new bootstrap.Modal(
          document.getElementById("modal-balanco-editar")
        );
        preencherFormularioBalanco(data.data);
        modal.show();
      } else {
        showToast("Erro ao carregar balanço", "error");
      }
    })
    .catch((error) => {
      showToast("Erro ao carregar dados", "error");
    });
}

function eliminarBalanco(balancoId) {
  showConfirm(
    "Tem a certeza?",
    "Esta ação não pode ser revertida!",
    () => {
      fetch(`api/financeiro/balanco/${balancoId}`, {
        method: "DELETE",
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            showToast("Balanço eliminado com sucesso", "success");
            loadBalancoData(); // Recarregar tabela
          } else {
            showToast(data.message || "Erro ao eliminar", "error");
          }
        })
        .catch((error) => {
          showToast("Erro ao eliminar balanço", "error");
        });
    }
  );
}

// Editar Balanço Completo
function editBalancoCompleto() {
  // Verificar se grid existe
  if (!gridBalanco) {
    showToast("Erro", "Grid não está carregada. Recarregue a página.", "error");
    return;
  }

  // Verificar se há linha selecionada
  const selectedRows = gridBalanco.getSelectedRows();

  if (selectedRows.length === 0) {
    showToast("Atenção", "Por favor, clique numa linha da tabela para selecionar o balanço que deseja editar.", "warning");
    return;
  }

  const record = selectedRows[0];

  const id = record.id;

  // Preencher formulário PRINCIPAL (form-balanco) com TODOS os campos
  const form = document.getElementById("form-balanco");
  if (!form) {
    return;
  }

  // Função auxiliar para preencher campos com segurança
  const setFieldValue = (name, value) => {
    const field = form.querySelector(`[name="${name}"]`);
    if (field) {
      field.value = value || "";
    } else {
    }
  };

  // Adicionar campo hidden para indicar modo edição
  let balancoIdInput = form.querySelector('[name="balanco_id"]');
  if (!balancoIdInput) {
    balancoIdInput = document.createElement("input");
    balancoIdInput.type = "hidden";
    balancoIdInput.name = "balanco_id";
    form.appendChild(balancoIdInput);
  }
  balancoIdInput.value = record.id;

  // Preencher exercícios
  setFieldValue("exercicio_atual", record.exercicio_atual);
  setFieldValue("exercicio_anterior", record.exercicio_anterior);

  // Preencher Ativo Não Corrente
  setFieldValue(
    "aft_atual",
    record.ativo_nao_corrente_ativos_fixos_tangiveis_atual
  );
  setFieldValue(
    "aft_anterior",
    record.ativo_nao_corrente_ativos_fixos_tangiveis_anterior
  );
  setFieldValue("ai_atual", record.ativo_nao_corrente_goodwill_atual);
  setFieldValue("ai_anterior", record.ativo_nao_corrente_goodwill_anterior);
  setFieldValue("if_atual", record.ativo_nao_corrente_ativos_financeiros_atual);
  setFieldValue(
    "if_anterior",
    record.ativo_nao_corrente_ativos_financeiros_anterior
  );

  // Preencher Ativo Corrente
  setFieldValue("inventarios_atual", record.ativo_corrente_inventarios_atual);
  setFieldValue(
    "inventarios_anterior",
    record.ativo_corrente_inventarios_anterior
  );
  setFieldValue("clientes_atual", record.ativo_corrente_clientes_atual);
  setFieldValue("clientes_anterior", record.ativo_corrente_clientes_anterior);
  setFieldValue("estado_ativo_atual", record.ativo_corrente_estado_atual);
  setFieldValue("estado_ativo_anterior", record.ativo_corrente_estado_anterior);
  setFieldValue(
    "outras_contas_receber_atual",
    record.ativo_corrente_outras_contas_receber_atual
  );
  setFieldValue(
    "outras_contas_receber_anterior",
    record.ativo_corrente_outras_contas_receber_anterior
  );
  setFieldValue(
    "caixa_atual",
    record.ativo_corrente_caixa_depositos_bancarios_atual
  );
  setFieldValue(
    "caixa_anterior",
    record.ativo_corrente_caixa_depositos_bancarios_anterior
  );

  // Preencher Capital Próprio
  setFieldValue(
    "capital_realizado_atual",
    record.capital_proprio_capital_realizado_atual
  );
  setFieldValue(
    "capital_realizado_anterior",
    record.capital_proprio_capital_realizado_anterior
  );
  setFieldValue("reservas_atual", record.capital_proprio_reservas_atual);
  setFieldValue("reservas_anterior", record.capital_proprio_reservas_anterior);
  setFieldValue(
    "resultados_transitados_atual",
    record.capital_proprio_resultados_transitados_atual
  );
  setFieldValue(
    "resultados_transitados_anterior",
    record.capital_proprio_resultados_transitados_anterior
  );
  setFieldValue(
    "resultado_liquido_atual",
    record.capital_proprio_resultado_liquido_periodo_atual
  );
  setFieldValue(
    "resultado_liquido_anterior",
    record.capital_proprio_resultado_liquido_periodo_anterior
  );

  // Preencher Passivo Não Corrente
  setFieldValue("provisoes_atual", record.passivo_nao_corrente_provisoes_atual);
  setFieldValue(
    "provisoes_anterior",
    record.passivo_nao_corrente_provisoes_anterior
  );
  setFieldValue(
    "financiamentos_nc_atual",
    record.passivo_nao_corrente_financiamentos_obtidos_atual
  );
  setFieldValue(
    "financiamentos_nc_anterior",
    record.passivo_nao_corrente_financiamentos_obtidos_anterior
  );

  // Preencher Passivo Corrente
  setFieldValue(
    "fornecedores_atual",
    record.passivo_corrente_fornecedores_atual
  );
  setFieldValue(
    "fornecedores_anterior",
    record.passivo_corrente_fornecedores_anterior
  );
  setFieldValue("estado_passivo_atual", record.passivo_corrente_estado_atual);
  setFieldValue(
    "estado_passivo_anterior",
    record.passivo_corrente_estado_anterior
  );
  setFieldValue(
    "financiamentos_c_atual",
    record.passivo_corrente_financiamentos_obtidos_atual
  );
  setFieldValue(
    "financiamentos_c_anterior",
    record.passivo_corrente_financiamentos_obtidos_anterior
  );
  setFieldValue(
    "outras_contas_pagar_atual",
    record.passivo_corrente_outras_contas_pagar_atual
  );
  setFieldValue(
    "outras_contas_pagar_anterior",
    record.passivo_corrente_outras_contas_pagar_anterior
  );

  // Alterar título do modal
  const modalTitle = document.querySelector("#modal-balanco .modal-title");
  if (modalTitle) {
    modalTitle.textContent = "Editar Balanço";
  }

  // Abrir modal PRINCIPAL
  showModal("modal-balanco");
}

function resetarModalBalanco() {
  // Esconder seletor de período
  const selector = document.getElementById("balanco-periodo-selector");
  if (selector) {
    selector.style.display = "none";
  }

  // Alterar título
  const modalTitle = document.querySelector("#modal-balanco .modal-title");
  if (modalTitle) {
    modalTitle.textContent = "Adicionar Balanço";
  }

  // Limpar formulário
  const form = document.getElementById("form-balanco");
  if (form) {
    form.reset();
    // Remover campo hidden de ID se existir
    const balancoIdInput = form.querySelector('[name="balanco_id"]');
    if (balancoIdInput) {
      balancoIdInput.remove();
    }
  }
}

// Expor função globalmente para onclick
window.resetarModalBalanco = resetarModalBalanco;

function carregarPeriodosBalanco() {
  const url = "api/financeiro/balanco/periodos";

  fetch(url, {
    credentials: "include",
  })
    .then((response) => {
      return response.json();
    })
    .then((data) => {
      if (data.success && data.data) {
        const select = document.getElementById("select-periodo-balanco");

        if (!select) {
          return;
        }

        select.innerHTML = '<option value="">Selecione um período...</option>';

        data.data.forEach((item) => {
          const option = document.createElement("option");
          option.value = item.periodo;
          option.textContent = item.periodo;
          select.appendChild(option);
        });
      } else {
      }
    })
    .catch((error) => {});
}

function carregarBalancoPorPeriodo() {
  const select = document.getElementById("select-periodo-balanco");
  const exercicio = select.value;

  if (!exercicio) {
    // Período vazio = limpar formulário
    const form = document.getElementById("form-balanco");
    if (form) {
      form.reset();
      const balancoIdInput = form.querySelector('[name="balanco_id"]');
      if (balancoIdInput) {
        balancoIdInput.remove();
      }
    }
    return;
  }

  fetch(`api/financeiro/balanco/periodo/${exercicio}`, {
    credentials: "include",
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success && data.data) {
        preencherFormularioBalanco(data.data);
      } else {
        showToast("Erro", data.message || "Erro ao carregar balanço.", "error");
      }
    })
    .catch((error) => {
      showToast("Erro", "Erro ao carregar dados do balanço.", "error");
    });
}

function preencherFormularioBalanco(record) {
  const form = document.getElementById("form-editar-balanco");
  if (!form) {
    return;
  }

  // Função auxiliar para preencher campos
  const setFieldValue = (name, value) => {
    const field = form.querySelector(`[name="${name}"]`);
    if (field) {
      field.value = value || "";
    }
  };

  // Adicionar campo hidden para indicar modo edição
  let balancoIdInput = form.querySelector('[name="id"]');
  if (!balancoIdInput) {
    balancoIdInput = document.createElement("input");
    balancoIdInput.type = "hidden";
    balancoIdInput.name = "id";
    form.appendChild(balancoIdInput);
  }
  balancoIdInput.value = record.id;

  // ATIVO NÍO CORRENTE
  setFieldValue("ativo_nao_corrente_aft_atual", record.ativo_nao_corrente_aft_atual);
  setFieldValue("ativo_nao_corrente_aft_anterior", record.ativo_nao_corrente_aft_anterior);
  setFieldValue("ativo_nao_corrente_ai_atual", record.ativo_nao_corrente_ai_atual);
  setFieldValue("ativo_nao_corrente_ai_anterior", record.ativo_nao_corrente_ai_anterior);

  // ATIVO CORRENTE
  setFieldValue("ativo_corrente_clientes_atual", record.ativo_corrente_clientes_atual);
  setFieldValue("ativo_corrente_clientes_anterior", record.ativo_corrente_clientes_anterior);
  setFieldValue("ativo_corrente_estado_atual", record.ativo_corrente_estado_atual);
  setFieldValue("ativo_corrente_estado_anterior", record.ativo_corrente_estado_anterior);
  setFieldValue("ativo_corrente_diferimentos_atual", record.ativo_corrente_diferimentos_atual);
  setFieldValue("ativo_corrente_diferimentos_anterior", record.ativo_corrente_diferimentos_anterior);
  setFieldValue("ativo_corrente_caixa_depositos_atual", record.ativo_corrente_caixa_depositos_atual);
  setFieldValue("ativo_corrente_caixa_depositos_anterior", record.ativo_corrente_caixa_depositos_anterior);

  // CAPITAL PRÓPRIO
  setFieldValue("capital_proprio_capital_realizado_atual", record.capital_proprio_capital_realizado_atual);
  setFieldValue("capital_proprio_capital_realizado_anterior", record.capital_proprio_capital_realizado_anterior);
  setFieldValue("capital_proprio_resultado_liquido_periodo_atual", record.capital_proprio_resultado_liquido_periodo_atual);
  setFieldValue("capital_proprio_resultado_liquido_periodo_anterior", record.capital_proprio_resultado_liquido_periodo_anterior);

  // PASSIVO NÍO CORRENTE
  setFieldValue("passivo_nao_corrente_financiamentos_obtidos_atual", record.passivo_nao_corrente_financiamentos_obtidos_atual);
  setFieldValue("passivo_nao_corrente_financiamentos_obtidos_anterior", record.passivo_nao_corrente_financiamentos_obtidos_anterior);

  // PASSIVO CORRENTE
  setFieldValue("passivo_corrente_fornecedores_atual", record.passivo_corrente_fornecedores_atual);
  setFieldValue("passivo_corrente_fornecedores_anterior", record.passivo_corrente_fornecedores_anterior);
}

function carregarPeriodosDR() {
  const select = document.getElementById("select-dr-periodo");
  if (!select) {
    return;
  }

  // Limpar opções exceto a primeira
  select.innerHTML = '<option value="">-- Selecione um período --</option>';

  fetch("api/financeiro/demonstracao-resultados/periodos", {
    credentials: "include",
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success && data.data) {
        data.data.forEach((item) => {
          const option = document.createElement("option");
          option.value = item.exercicio_atual;
          option.textContent = `${item.exercicio_atual} (vs ${item.exercicio_anterior})`;
          select.appendChild(option);
        });
      } else {
      }
    })
    .catch((error) => {});
}

function carregarDRPorPeriodo() {
  const select = document.getElementById("select-dr-periodo");
  const exercicio = select.value;

  if (!exercicio) {
    // Período vazio
    const form = document.getElementById("form-editar-dr");
    if (form) {
      form.reset();
      const drIdInput = form.querySelector('[name="dr_id"]');
      if (drIdInput) {
        drIdInput.remove();
      }
    }
    return;
  }

  fetch(`api/financeiro/demonstracao-resultados/periodo/${exercicio}`, {
    credentials: "include",
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success && data.data) {
        preencherFormularioDR(data.data);
      } else {
        showToast("Erro", data.message || "Erro ao carregar DR.", "error");
      }
    })
    .catch((error) => {
      showToast("Erro", "Erro ao carregar dados da DR.", "error");
    });
}

// Expor função globalmente para onchange
window.carregarDRPorPeriodo = carregarDRPorPeriodo;

function preencherFormularioDR(record) {
  const form = document.getElementById("form-editar-dr");
  if (!form) {
    return;
  }

  // Função auxiliar para preencher campos
  const setFieldValue = (name, value) => {
    const field = form.querySelector(`[name="${name}"]`);
    if (field) {
      field.value = value || "";
    } else {
    }
  };

  // Adicionar campo hidden para indicar modo edição
  let drIdInput = form.querySelector('[name="dr_id"]');
  if (!drIdInput) {
    drIdInput = document.createElement("input");
    drIdInput.type = "hidden";
    drIdInput.name = "dr_id";
    form.appendChild(drIdInput);
  }
  drIdInput.value = record.id;

  let exercicioAtualInput = form.querySelector('[name="exercicio_atual"]');
  if (!exercicioAtualInput) {
    exercicioAtualInput = document.createElement("input");
    exercicioAtualInput.type = "hidden";
    exercicioAtualInput.name = "exercicio_atual";
    form.appendChild(exercicioAtualInput);
  }
  exercicioAtualInput.value = record.exercicio_atual;

  let exercicioAnteriorInput = form.querySelector(
    '[name="exercicio_anterior"]'
  );
  if (!exercicioAnteriorInput) {
    exercicioAnteriorInput = document.createElement("input");
    exercicioAnteriorInput.type = "hidden";
    exercicioAnteriorInput.name = "exercicio_anterior";
    form.appendChild(exercicioAnteriorInput);
  }
  exercicioAnteriorInput.value = record.exercicio_anterior || "";

  // Vendas e Serviços
  setFieldValue("vendas_atual", record.vendas_servicos_prestados_atual);
  setFieldValue("vendas_anterior", record.vendas_servicos_prestados_anterior);

  // Subsídios
  setFieldValue("subsidios_atual", record.subsidios_exploracao_atual);
  setFieldValue("subsidios_anterior", record.subsidios_exploracao_anterior);

  // Outros Rendimentos
  setFieldValue("outros_rendimentos_atual", record.outros_rendimentos_atual);
  setFieldValue(
    "outros_rendimentos_anterior",
    record.outros_rendimentos_anterior
  );

  // CMVMC
  setFieldValue("cmvmc_atual", record.cmvmc_atual);
  setFieldValue("cmvmc_anterior", record.cmvmc_anterior);

  // Fornecimentos e Serviços Externos (FSE)
  setFieldValue("fse_atual", record.fornecimentos_servicos_externos_atual);
  setFieldValue(
    "fse_anterior",
    record.fornecimentos_servicos_externos_anterior
  );

  // Gastos com Pessoal
  setFieldValue("gastos_pessoal_atual", record.gastos_com_pessoal_atual);
  setFieldValue("gastos_pessoal_anterior", record.gastos_com_pessoal_anterior);

  // Outros Gastos
  setFieldValue("outros_gastos_atual", record.outros_gastos_atual);
  setFieldValue("outros_gastos_anterior", record.outros_gastos_anterior);

  // EBITDA
  setFieldValue("ebitda_atual", record.ebitda_atual);
  setFieldValue("ebitda_anterior", record.ebitda_anterior);

  // Depreciações e Amortizações
  setFieldValue(
    "depreciacao_atual",
    record.gastos_depreciacao_amortizacao_atual
  );
  setFieldValue(
    "depreciacao_anterior",
    record.gastos_depreciacao_amortizacao_anterior
  );

  // Imparidade
  setFieldValue(
    "imparidade_atual",
    record.imparidade_investimentos_depreciacao_atual
  );
  setFieldValue(
    "imparidade_anterior",
    record.imparidade_investimentos_depreciacao_anterior
  );

  // Provisões
  setFieldValue(
    "provisoes_atual",
    record.provisoes_imparidade_depreciacao_atual
  );
  setFieldValue(
    "provisoes_anterior",
    record.provisoes_imparidade_depreciacao_anterior
  );

  // Justo Valor
  setFieldValue(
    "justo_valor_atual",
    record.aumentos_reducoes_justo_valor_atual
  );
  setFieldValue(
    "justo_valor_anterior",
    record.aumentos_reducoes_justo_valor_anterior
  );

  // Juros e Rendimentos
  setFieldValue(
    "juros_rendimentos_atual",
    record.juros_rendimentos_similares_atual
  );
  setFieldValue(
    "juros_rendimentos_anterior",
    record.juros_rendimentos_similares_anterior
  );

  // Juros e Gastos
  setFieldValue("juros_gastos_atual", record.juros_gastos_similares_atual);
  setFieldValue(
    "juros_gastos_anterior",
    record.juros_gastos_similares_anterior
  );

  // Imposto
  setFieldValue("imposto_atual", record.imposto_sobre_rendimento_atual);
  setFieldValue("imposto_anterior", record.imposto_sobre_rendimento_anterior);

  // Resultado Líquido
  setFieldValue(
    "resultado_liquido_atual",
    record.resultado_liquido_periodo_atual
  );
  setFieldValue(
    "resultado_liquido_anterior",
    record.resultado_liquido_periodo_anterior
  );
}

function abrirModalEditarDR() {
  // Verificar se modal existe
  const modalElement = document.getElementById("modal-editar-dr");
  if (!modalElement) {
    alert("Erro: Modal não encontrado!");
    return;
  }

  // Carregar períodos
  carregarPeriodosDR();

  // Mostrar modal
  showModal("modal-editar-dr");
}

// Expor função globalmente para onclick
window.abrirModalEditarDR = abrirModalEditarDR;

function abrirModalEditarBalanco() {
  // Mostrar seletor de período
  const selector = document.getElementById("balanco-periodo-selector");
  if (selector) {
    selector.style.display = "block";
  } else {
  }

  // Alterar título
  const modalTitle = document.querySelector("#modal-balanco .modal-title");
  if (modalTitle) {
    modalTitle.textContent = "Editar Balanço";
  }

  // Carregar períodos disponíveis
  carregarPeriodosBalanco();

  // Abrir modal
  showModal("modal-balanco");
}

// Expor função globalmente para onclick
window.abrirModalEditarBalanco = abrirModalEditarBalanco;

function editBalanco(id) {
  fetch("api/financeiro/balanco")
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        const record = data.data.find((r) => r.id == id);

        if (!record) {
          showToast("Erro", "Balanço não encontrado.", "error");
          return;
        }

        // Preencher formulário de edição SIMPLES (modal-editar-balanco)
        const form = document.getElementById("form-editar-balanco");
        if (!form) {
          return;
        }

        // Função auxiliar para preencher campos
        const setFieldValue = (id, value) => {
          const field = document.getElementById(id);
          if (field) {
            field.value = value || "";
          } else {
          }
        };

        // Preencher campos do formulário simples
        setFieldValue("edit-balanco-id", record.id);
        setFieldValue(
          "edit-balanco-periodo",
          record.periodo || record.exercicio_atual
        );
        setFieldValue("edit-balanco-conta", record.Conta || "");
        setFieldValue("edit-balanco-descricao", record.Descricao || "");
        setFieldValue("edit-balanco-tipo", record.Tipo || "");
        setFieldValue("edit-balanco-subtipo", record.Subtipo || "");
        setFieldValue("edit-balanco-valor", record.Valor || "");

        // Alterar título do modal
        const modalTitle = document.querySelector(
          "#modal-editar-balanco .modal-title"
        );
        if (modalTitle) {
          modalTitle.textContent = "Editar Balanço";
        }

        // Abrir modal
        showModal("modal-editar-balanco");
      } else {
        showToast("Erro", "Não foi possível carregar os dados do balanço.", "error");
      }
    })
    .catch((error) => {
      showToast("Erro", "Não foi possível comunicar com o servidor.", "error");
    });
}

function initDRGrid() {
  const gridDiv = document.querySelector("#grid-dr");

  if (!gridDiv) {
    return;
  }

  const columnDefs = [
    {
      field: "campo",
      headerName: "Campo",
      flex: 2, // Mais espaço para o nome do campo
      cellClass: (params) => {
        if (params.data.isGroup) return "fw-bold";
        return "";
      },
      cellStyle: (params) => {
        const style = { paddingLeft: params.data.indent || "8px" };
        if (params.data.isGroup) {
          style.backgroundColor = params.data.bgColor || "#e7f5ff";
          style.fontWeight = "bold";
          if (params.data.textColor) {
            style.color = params.data.textColor;
          }
        }
        if (params.data.isTotal) {
          style.fontWeight = "bold";
        }
        return style;
      },
    },
    {
      field: "valor",
      headerName: "Valor",
      flex: 1, // Coluna de valores com flex
      cellStyle: (params) => {
        const style = { textAlign: "right" };
        if (params.data.isGroup) {
          style.backgroundColor = params.data.bgColor || "#e7f5ff";
          style.fontWeight = "bold";
          if (params.data.textColor) {
            style.color = params.data.textColor;
          }
        }
        if (params.data.isTotal) {
          style.fontWeight = "bold";
          style.color = params.value < 0 ? "#d63939" : "#2fb344";
        }
        return style;
      },
      valueFormatter: (params) => {
        if (params.data.isGroup && !params.value) return "";
        return formatCurrency(params.value);
      },
    },
  ];

  const gridOptions = {
    theme: agGrid.themeQuartz,
    columnDefs: columnDefs,
    defaultColDef: {
      sortable: false,
      resizable: true,
      filter: false,
    },
    domLayout: "normal", // Layout normal para ocupar 100% da altura
    suppressHorizontalScroll: false,
    localeText: {
      noRowsToShow: "Nenhuma Demonstração de Resultados encontrada.",
      loadingOoo: "A carregar...",
    },
  };

  gridDR = agGrid.createGrid(gridDiv, gridOptions);
}

function loadDRData() {
  fetch("api/financeiro/demonstracao-resultados")
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        renderDRGrid(data.data);
        popularFiltroAnoDR(data.data);
      } else {
      }
    })
    .catch((error) => {});
}

function popularFiltroAnoDR(drList) {
  const selectFiltro = document.getElementById("filtro-ano-dr");
  if (!selectFiltro) return;

  // Extrair anos únicos
  const anos = [...new Set(drList.map((dr) => dr.exercicio_atual))]
    .sort()
    .reverse();

  // Limpar opções existentes
  selectFiltro.innerHTML = '<option value="">-- Selecione um ano --</option>';

  // Adicionar anos como opções
  anos.forEach((ano) => {
    const option = document.createElement("option");
    option.value = ano;
    option.textContent = ano;
    selectFiltro.appendChild(option);
  });

  // Guardar lista completa de DRs para filtro
  selectFiltro.dataset.drList = JSON.stringify(drList);

  // Remover listeners antigos (se existirem)
  const novoSelect = selectFiltro.cloneNode(true);
  selectFiltro.parentNode.replaceChild(novoSelect, selectFiltro);

  // Adicionar listener ÍšNICO para filtrar quando mudar seleção
  novoSelect.addEventListener("change", function () {
    const anoSelecionado = this.value;
    const todasDRs = JSON.parse(this.dataset.drList || "[]");

    if (anoSelecionado === "") {
      // Limpar grid se nenhum ano selecionado
      renderDRGrid([]);
    } else {
      // Filtrar por ano EXATO
      const drsFiltradas = todasDRs.filter(
        (dr) => dr.exercicio_atual === anoSelecionado
      );
      renderDRGrid(drsFiltradas);
    }
  });

  // Por padrão, selecionar o ano mais recente
  if (anos.length > 0) {
    novoSelect.value = anos[0];
    const drInicial = drList.filter((dr) => dr.exercicio_atual === anos[0]);
    renderDRGrid(drInicial);
  }
}

function renderDRGrid(drList) {
  if (!gridDR) {
    return;
  }

  if (drList.length === 0) {
    gridDR.setGridOption("rowData", []);
    return;
  }

  // Converter cada DR em múltiplas linhas verticais
  const allRows = [];

  drList.forEach((dr, drIndex) => {
    const drRows = [
      // RENDIMENTOS E GASTOS
      {
        campo: "RENDIMENTOS E GASTOS",
        valor: null,
        isGroup: true,
        bgColor: "#d0ebff",
        indent: "8px",
      },
      {
        campo: "Vendas e serviços prestados",
        valor: dr.vendas_servicos_prestados_atual,
        indent: "24px",
      },
      {
        campo: "Subsídios à exploração",
        valor: dr.subsidios_exploracao_atual,
        indent: "24px",
      },
      {
        campo: "Outros rendimentos e ganhos",
        valor: dr.outros_rendimentos_atual,
        indent: "24px",
      },
      {
        campo: "Custo das mercadorias vendidas e das matérias consumidas",
        valor: dr.cmvmc_atual,
        indent: "24px",
      },
      {
        campo: "Fornecimentos e serviços externos",
        valor: dr.fornecimentos_servicos_externos_atual,
        indent: "24px",
      },
      {
        campo: "Gastos com o pessoal",
        valor: dr.gastos_com_pessoal_atual,
        indent: "24px",
      },
      {
        campo: "Outros gastos e perdas",
        valor: dr.outros_gastos_atual,
        indent: "24px",
      },

      {
        campo:
          "RESULTADO ANTES DE DEPRECIAÇÕES, GASTOS DE FINANCIAMENTO E IMPOSTOS",
        valor: null,
        isGroup: true,
        bgColor: "#d3f9d8",
        indent: "8px",
      },
      {
        campo:
          "Resultado antes de depreciações, gastos de financiamento e impostos",
        valor: dr.ebitda_atual,
        isTotal: true,
        indent: "24px",
      },

      {
        campo: "GASTOS/REVERSÕES DE DEPRECIAÇÍO E DE AMORTIZAÇÍO",
        valor: null,
        isGroup: true,
        bgColor: "#d0ebff",
        indent: "8px",
      },
      {
        campo: "Gastos/reversões de depreciação e de amortização",
        valor: dr.gastos_depreciacao_amortizacao_atual,
        indent: "24px",
      },
      {
        campo:
          "Imparidade de investimentos depreciáveis/amortizáveis (perdas/reversões)",
        valor: dr.imparidade_investimentos_depreciacao_atual,
        indent: "24px",
      },
      {
        campo: "Provisões (aumentos/reduções)",
        valor: dr.provisoes_imparidade_depreciacao_atual,
        indent: "24px",
      },
      {
        campo: "Aumentos/reduções de justo valor",
        valor: dr.aumentos_reducoes_justo_valor_atual,
        indent: "24px",
      },

      {
        campo: "Provisões (aumentos/reduções)",
        valor: dr.provisoes_imparidade_depreciacao_atual,
        indent: "24px",
      },
      {
        campo: "Aumentos/reduções de justo valor",
        valor: dr.aumentos_reducoes_justo_valor_atual,
        indent: "24px",
      },

      {
        campo: "RESULTADOS FINANCEIROS",
        valor: null,
        isGroup: true,
        bgColor: "#d0ebff",
        indent: "8px",
      },
      {
        campo: "Juros e rendimentos similares obtidos",
        valor: dr.juros_rendimentos_similares_atual,
        indent: "24px",
      },
      {
        campo: "Juros e gastos similares suportados",
        valor: dr.juros_gastos_similares_atual,
        indent: "24px",
      },

      {
        campo: "RESULTADO FINAL",
        valor: null,
        isGroup: true,
        bgColor: "#d0ebff",
        indent: "8px",
      },
      {
        campo: "Imposto sobre o rendimento do período",
        valor: dr.imposto_sobre_rendimento_atual,
        indent: "24px",
      },
      {
        campo: "Resultado líquido do período",
        valor: dr.resultado_liquido_periodo_atual,
        isTotal: true,
        bgColor: "#e7f5ff",
        indent: "24px",
      },

      {
        campo: "",
        valor: null,
        isSeparator: true,
      },
    ];

    allRows.push(...drRows);
  });

  gridDR.setGridOption("rowData", allRows);
}

// Função para carregar DR na modal de edição ao clicar na linha
function carregarDRParaEdicao(drData) {
  // Se clicou no header, usar o drData guardado
  const dadosDR = drData.drData || drData;

  if (!dadosDR.id) {
    return;
  }

  // Abrir modal de edição
  const modalEditar = new bootstrap.Modal(
    document.getElementById("modal-editar-dr")
  );
  modalEditar.show();

  // Preencher o formulário com os dados
  preencherFormularioDR(dadosDR);
}

// Função auxiliar para formatação de moeda
function formatCurrency(value) {
  if (value === null || value === undefined || value === "") return "0,00 €";
  return (
    parseFloat(value).toLocaleString("pt-PT", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    }) + " €"
  );
}

// Editar DR
function editDR(id) {
  fetch("api/financeiro/demonstracao-resultados")
    .then((response) => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
    })
    .then((data) => {
      if (data.success) {
        const record = data.data.find((r) => r.id == id);

        if (!record) {
          showToast("Erro!", "Registo não encontrado.", "error");
          return;
        }

        // Verificar se existe o modal e formulário
        const modal = document.getElementById("modal-dr");
        const form = document.getElementById("form-dr");

        if (!modal || !form) {
          showToast("Erro!", "Formulário não encontrado na página.", "error");
          return;
        }

        // Preencher formulário com dados existentes - usando try/catch para cada campo
        try {
          const setFieldValue = (selector, value) => {
            const field = form.querySelector(selector);
            if (field) {
              field.value = value || "";
            } else {
            }
          };

          setFieldValue('[name="exercicio_atual"]', record.exercicio_atual);
          setFieldValue(
            '[name="exercicio_anterior"]',
            record.exercicio_anterior
          );
          setFieldValue(
            '[name="vendas_atual"]',
            record.vendas_servicos_prestados_atual
          );
          setFieldValue(
            '[name="vendas_anterior"]',
            record.vendas_servicos_prestados_anterior
          );
          setFieldValue(
            '[name="subsidios_atual"]',
            record.subsidios_exploracao_atual
          );
          setFieldValue(
            '[name="subsidios_anterior"]',
            record.subsidios_exploracao_anterior
          );
          setFieldValue(
            '[name="outros_rendimentos_atual"]',
            record.outros_rendimentos_atual
          );
          setFieldValue(
            '[name="outros_rendimentos_anterior"]',
            record.outros_rendimentos_anterior
          );
          setFieldValue('[name="cmvmc_atual"]', record.cmvmc_atual);
          setFieldValue('[name="cmvmc_anterior"]', record.cmvmc_anterior);
          setFieldValue(
            '[name="fse_atual"]',
            record.fornecimentos_servicos_externos_atual
          );
          setFieldValue(
            '[name="fse_anterior"]',
            record.fornecimentos_servicos_externos_anterior
          );
          setFieldValue(
            '[name="gastos_pessoal_atual"]',
            record.gastos_com_pessoal_atual
          );
          setFieldValue(
            '[name="gastos_pessoal_anterior"]',
            record.gastos_com_pessoal_anterior
          );
          setFieldValue(
            '[name="outros_gastos_atual"]',
            record.outros_gastos_atual
          );
          setFieldValue(
            '[name="outros_gastos_anterior"]',
            record.outros_gastos_anterior
          );
          setFieldValue('[name="ebitda_atual"]', record.ebitda_atual);
          setFieldValue('[name="ebitda_anterior"]', record.ebitda_anterior);
          setFieldValue(
            '[name="depreciacao_atual"]',
            record.gastos_depreciacao_amortizacao_atual
          );
          setFieldValue(
            '[name="depreciacao_anterior"]',
            record.gastos_depreciacao_amortizacao_anterior
          );
          setFieldValue(
            '[name="imparidade_atual"]',
            record.imparidade_investimentos_depreciacao_atual
          );
          setFieldValue(
            '[name="imparidade_anterior"]',
            record.imparidade_investimentos_depreciacao_anterior
          );
          setFieldValue(
            '[name="provisoes_atual"]',
            record.provisoes_imparidade_depreciacao_atual
          );
          setFieldValue(
            '[name="provisoes_anterior"]',
            record.provisoes_imparidade_depreciacao_anterior
          );
          setFieldValue(
            '[name="justo_valor_atual"]',
            record.aumentos_reducoes_justo_valor_atual
          );
          setFieldValue(
            '[name="justo_valor_anterior"]',
            record.aumentos_reducoes_justo_valor_anterior
          );
          setFieldValue(
            '[name="juros_rendimentos_atual"]',
            record.juros_rendimentos_similares_atual
          );
          setFieldValue(
            '[name="juros_rendimentos_anterior"]',
            record.juros_rendimentos_similares_anterior
          );
          setFieldValue(
            '[name="juros_gastos_atual"]',
            record.juros_gastos_similares_atual
          );
          setFieldValue(
            '[name="juros_gastos_anterior"]',
            record.juros_gastos_similares_anterior
          );
          setFieldValue(
            '[name="imposto_atual"]',
            record.imposto_sobre_rendimento_atual
          );
          setFieldValue(
            '[name="imposto_anterior"]',
            record.imposto_sobre_rendimento_anterior
          );
          setFieldValue(
            '[name="resultado_liquido_atual"]',
            record.resultado_liquido_periodo_atual
          );
          setFieldValue(
            '[name="resultado_liquido_anterior"]',
            record.resultado_liquido_periodo_anterior
          );

          // Guardar ID para modo UPDATE
          let drIdInput = form.querySelector('[name="dr_id"]');
          if (!drIdInput) {
            drIdInput = document.createElement("input");
            drIdInput.type = "hidden";
            drIdInput.name = "dr_id";
            form.appendChild(drIdInput);
          } else {
          }
          drIdInput.value = id;

          // Atualizar título do modal
          const modalTitle = modal.querySelector(".modal-title");
          if (modalTitle) {
            modalTitle.textContent = "Editar Demonstração de Resultados";
          }

          // Abrir modal
          showModal("modal-dr");
        } catch (error) {
          showToast("Erro!", "Erro ao preencher o formulário: " + error.message, "error");
        }
      } else {
        showToast("Erro!", data.message || "Não foi possível carregar os dados.", "error");
      }
    })
    .catch((error) => {
      showToast("Erro!", "Não foi possível carregar os dados: " + error.message, "error");
    });
}

function carregarAnosDR() {
  fetch("api/financeiro/demonstracao-resultados/anos")
    .then((response) => response.json())
    .then((data) => {
      if (data.success && data.data && data.data.length > 0) {
        const select = document.getElementById("filtro-ano-dr");
        if (select) {
          // Limpar opções existentes e adicionar placeholder
          select.innerHTML =
            '<option value="" disabled>Selecionar ano...</option>';

          // Adicionar anos disponíveis
          data.data.forEach((ano) => {
            const option = document.createElement("option");
            option.value = ano;
            option.textContent = ano;
            select.appendChild(option);
          });

          // Selecionar automaticamente o último ano (primeiro da lista, pois vem DESC)
          select.value = data.data[0];

          // Filtrar automaticamente
          filtrarDRPorAno();
        }
      }
    })
    .catch((error) => {});
}

async function filtrarDRPorAno() {
  const ano = document.getElementById("filtro-ano-dr").value;

  // Se não há ano selecionado, carregar todos
  if (!ano) {
    loadDRData();
    return;
  }

  try {
    const response = await fetch(
      `api/financeiro/demonstracao-resultados?ano=${ano}`
    );
    const data = await response.json();

    if (data.success) {
      if (gridDR) {
        renderDRGrid(data.data);
      }
    } else {
      showToast("Erro!", data.message, "error");
    }
  } catch (error) {
    showToast("Erro!", "Não foi possível filtrar a DR.", "error");
  }
}

async function eliminarDRAtual() {
  const ano = document.getElementById("filtro-ano-dr").value;

  if (!ano) {
    showToast("Atenção!", "Por favor, selecione um ano primeiro.", "warning");
    return;
  }

  showConfirm(
    "Tem a certeza?",
    `Todos os registos de DR do ano ${ano} serão eliminados permanentemente!`,
    async () => {
      try {
        const response = await fetch(
          `api/financeiro/demonstracao-resultados/ano/${ano}`,
          {
            method: "DELETE",
            headers: {
              "Content-Type": "application/json",
            },
          }
        );

        if (!response.ok) {
          const errorText = await response.text();

          throw new Error(`Erro HTTP ${response.status}`);
        }

        const data = await response.json();

        if (data.success) {
          showToast("Eliminado!", data.message, "success");

          // Resetar filtro
          document.getElementById("filtro-ano-dr").value = "";

          // Recarregar lista de anos
          carregarAnosDR();

          // IMPORTANTE: Recarregar dados da grid
          loadDRData();
        } else {
          showToast("Erro!", data.message, "error");
        }
      } catch (error) {
        showToast(
          "Erro!",
          error.message || "Não foi possível eliminar a DR.",
          "error"
        );
      }
    }
  );
}

function setupFormHandlers() {
  // Balanço
  const formBalanco = document.getElementById("form-balanco");
  if (formBalanco) {
    formBalanco.addEventListener("submit", async function (e) {
      e.preventDefault();

      const formData = new FormData(this);

      const balancoId = formData.get("balanco_id");
      const action = balancoId ? "update" : "add";

      if (balancoId) {
        formData.append("id", balancoId);
      }

      for (let [key, value] of formData.entries()) {
      }

      try {
        const url = balancoId
          ? `api/financeiro/balanco/${balancoId}`
          : "api/financeiro/balanco";
        const method = balancoId ? "PUT" : "POST";

        // Converter FormData para JSON ou manter FormData conforme método
        let requestBody;
        let requestHeaders = {};

        if (method === "PUT") {
          // PUT: Converter para JSON
          const jsonData = {};
          for (let [key, value] of formData.entries()) {
            jsonData[key] = value;
          }
          requestBody = JSON.stringify(jsonData);
          requestHeaders["Content-Type"] = "application/json";
        } else {
          // POST: Manter FormData (para suporte de upload de ficheiros)
          requestBody = formData;
        }

        const response = await fetch(url, {
          method: method,
          credentials: "include",
          headers: requestHeaders,
          body: requestBody,
        });

        const text = await response.text();

        const result = JSON.parse(text);

        if (result.success) {
          // Fechar modal usando jQuery (Tabler)
          const modalElement = document.getElementById("modal-balanco");
          if (modalElement) {
            // Fechar modal
            hideModal("modal-balanco");
          } else {
          }

          // Mostrar alerta de sucesso
          showToast(
            balancoId ? "Balanço atualizado!" : "Balanço adicionado!",
            "Os dados foram guardados com sucesso.",
            "success"
          );

          // Limpar formulário e recarregar grid

          this.reset();
          // Limpar o campo hidden balanco_id
          const balancoIdInput = document.querySelector('[name="balanco_id"]');
          if (balancoIdInput) {
            balancoIdInput.remove();
          }
          document.querySelector("#modal-balanco .modal-title").textContent =
            "Adicionar Balanço";

          if (gridBalanco) {
            loadBalancoData();
          } else {
          }
        } else {
          showToast("Erro", result.message || "Erro ao guardar balanço.", "error");
        }
      } catch (error) {
        showToast("Erro de conexão", "Não foi possível comunicar com o servidor: " + error.message, "error");
      }
    });
  } else {
  }

  const formEditarBalanco = document.getElementById("form-editar-balanco");
  if (formEditarBalanco) {
    formEditarBalanco.addEventListener("submit", async function (e) {
      e.preventDefault();

      const formData = new FormData(this);
      const id = formData.get("id");

      // Converter FormData para JSON (PUT não suporta multipart/form-data no PHP)
      const jsonData = {};
      for (let [key, value] of formData.entries()) {
        jsonData[key] = value;
      }

      try {
        const response = await fetch(`api/financeiro/balanco/${id}`, {
          method: "PUT",
          credentials: "include", // Enviar cookies de sessão
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify(jsonData),
        });

        const result = await response.json();

        if (result.success) {
          // Fechar modal
          hideModal("modal-editar-balanco");

          showToast("Balanço atualizado!", "Os dados foram guardados com sucesso.", "success");

          // Limpar formulário e recarregar grid
          this.reset();
          if (gridBalanco) {
            loadBalancoData();
          }
        } else {
          showToast("Erro", result.message || "Erro ao atualizar balanço.", "error");
        }
      } catch (error) {
        showToast("Erro de conexão", "Não foi possível comunicar com o servidor.", "error");
      }
    });
  }

  const formDR = document.getElementById("form-dr");
  if (formDR) {
    formDR.addEventListener("submit", async function (e) {
      e.preventDefault();

      const formData = new FormData(this);

      // Converter FormData para objeto JSON
      formData.forEach((value, key) => {
        jsonData[key] = value;
      });

      try {
        // POST sempre
        const url = "api/financeiro/demonstracao-resultados";
        const method = "POST";

        const response = await fetch(url, {
          method: method,
          credentials: "include",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify(jsonData), // Enviar como JSON
        });

        const result = await response.json();

        if (result.success) {
          // Fechar modal
          hideModal("modal-dr");

          showToast("DR adicionada!", "Os dados foram guardados com sucesso.", "success");

          this.reset();

          if (gridDR) {
            loadDRData();
          }
        } else {
          showToast("Erro", result.message || "Erro ao guardar DR.", "error");
        }
      } catch (error) {
        showToast("Erro de conexão", "Não foi possível comunicar com o servidor: " + error.message, "error");
      }
    });
  }

  const formEditarDR = document.getElementById("form-editar-dr");
  if (formEditarDR) {
    formEditarDR.addEventListener("submit", async function (e) {
      e.preventDefault();

      const formData = new FormData(this);
      const drId = formData.get("dr_id");

      if (!drId) {
        showToast("Erro", "ID da DR não encontrado.", "error");
        return;
      }

      // Converter FormData para JSON para PUT
      const jsonData = {};
      for (let [key, value] of formData.entries()) {
        jsonData[key] = value;
      }

      try {
        const url = `api/financeiro/demonstracao-resultados/${drId}`;
        const method = "PUT";

        const response = await fetch(url, {
          method: method,
          credentials: "include",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify(jsonData),
        });

        const result = await response.json();

        if (result.success) {
          // Fechar modal
          hideModal("modal-editar-dr");

          showToast("DR atualizada!", "Os dados foram guardados com sucesso.", "success");

          this.reset();
          // Limpar o campo hidden dr_id
          const drIdInput = this.querySelector('[name="dr_id"]');
          if (drIdInput) {
            drIdInput.remove();
          }

          if (gridDR) {
            loadDRData();
          }
        } else {
          showToast("Erro", result.message || "Erro ao atualizar DR.", "error");
        }
      } catch (error) {
        showToast("Erro de conexão", "Não foi possível comunicar com o servidor: " + error.message, "error");
      }
    });
  }
}

// Funções de delete
function deleteBalanco(id) {
  showConfirm(
    "Tem certeza?",
    "Esta ação não pode ser revertida!",
    () => {
      fetch(`api/financeiro/balanco/${id}`, {
        method: "DELETE",
        credentials: "include",
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            showToast("Eliminado!", "O registo foi eliminado.", "success");
            loadBalancoData();
          } else {
            showToast("Erro!", data.message, "error");
          }
        })
        .catch((error) => {
          showToast("Erro!", "Não foi possível eliminar o registo.", "error");
        });
    }
  );
}

function deleteDR(id) {
  showConfirm(
    "Tem certeza?",
    "Esta ação não pode ser revertida!",
    () => {
      fetch(`api/financeiro/demonstracao-resultados/${id}`, {
        method: "DELETE",
        credentials: "include",
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            showToast("Eliminado!", "O registo foi eliminado.", "success");
            loadDRData();
          } else {
            showToast("Erro!", data.message, "error");
          }
        })
        .catch((error) => {
          showToast("Erro!", "Não foi possível eliminar o registo.", "error");
        });
    }
  );
}
