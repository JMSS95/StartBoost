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

// Funções para manipulação de modais (Bootstrap nativo)
function showModal(modalId) {
  const modalEl = document.getElementById(modalId);
  if (!modalEl) return;

  modalEl.classList.add('show');
  modalEl.style.display = 'block';
  modalEl.setAttribute('aria-modal', 'true');
  modalEl.removeAttribute('aria-hidden');

  const backdrop = document.createElement('div');
  backdrop.className = 'modal-backdrop fade show';
  backdrop.id = `${modalId}-backdrop`;
  document.body.appendChild(backdrop);

  document.body.classList.add('modal-open');
}

function hideModal(modalId) {
  const modalEl = document.getElementById(modalId);
  if (!modalEl) return;

  modalEl.classList.remove('show');
  modalEl.style.display = 'none';
  modalEl.setAttribute('aria-hidden', 'true');
  modalEl.removeAttribute('aria-modal');

  const backdrop = document.getElementById(`${modalId}-backdrop`);
  if (backdrop) {
    backdrop.remove();
  }

  document.body.classList.remove('modal-open');
  document.body.style.overflow = '';
  document.body.style.paddingRight = '';
}

// Variáveis globais
let gridColaboradores, gridVencimentos, gridProcessamentos;

// Inicialização
document.addEventListener("DOMContentLoaded", function () {
  // Inicializar apenas o primeiro grid (lazy loading para os outros)
  initializeGrids();

  // Carregar dados imediatamente
  loadColaboradoresData();

  // Carrega dados ao trocar de tab
  document
    .querySelectorAll('.nav-link[data-bs-toggle="tab"]')
    .forEach((tab) => {
      tab.addEventListener("shown.bs.tab", function (e) {
        const targetTab = e.target.getAttribute("href");

        if (targetTab === "#vencimentos-tab") {
          if (!gridVencimentos) {
            initializeVencimentosGrid();
          }
          loadVencimentosData();
        } else if (targetTab === "#processamento-tab") {
          if (!gridProcessamentos) {
            initializeProcessamentosGrid();
          }
          loadProcessamentosData();
        } else if (targetTab === "#colaboradores-tab") {
          if (!gridColaboradores) {
            initializeColaboradoresGrid();
          }
          loadColaboradoresData();
        }
      });
    });

  // Modal de colaborador - limpar estado ao fechar
  const modalColaborador = document.getElementById("modal-colaborador");
  if (modalColaborador) {
    // Usar apenas o evento hidden.bs.modal do Bootstrap
    modalColaborador.addEventListener("hidden.bs.modal", function () {
      const form = document.getElementById("form-colaborador");
      const contratoInput = form.querySelector('[name="contrato_original"]');
      if (contratoInput) {
        contratoInput.remove();
      }
      form.querySelector('[name="contrato"]').readOnly = false;
      const modalTitle = modalColaborador.querySelector(".modal-title");
      if (modalTitle) {
        modalTitle.textContent = "Adicionar Colaborador";
      }
      // Limpar opções dinâmicas do select tipo_contrato
      resetTipoContratoSelect();
      form.reset();
    });
  }

  // Modal de vencimento - limpar estado ao fechar
  const modalVencimento = document.getElementById("modal-vencimento");
  if (modalVencimento) {
    // Usar apenas eventos do Bootstrap
    modalVencimento.addEventListener("show.bs.modal", function (event) {
      // Se for para adicionar (não editar)
      const relatedTarget = event.relatedTarget;
      if (
        relatedTarget &&
        relatedTarget.getAttribute("data-bs-toggle") === "modal"
      ) {
        const form = document.getElementById("form-vencimento");
        const title = modalVencimento.querySelector(".modal-title");
        form.reset();
        title.textContent = "Adicionar Vencimento";
        // Remove campo ID se existir
        const idField = form.querySelector('input[name="id"]');
        if (idField) idField.remove();
      }
    });

    modalVencimento.addEventListener("hidden.bs.modal", function () {
      const form = document.getElementById("form-vencimento");
      const idInput = form.querySelector('[name="id_original"]');
      if (idInput) {
        idInput.remove();
      }
      const modalTitle = modalVencimento.querySelector(".modal-title");
      if (modalTitle) {
        modalTitle.textContent = "Adicionar Vencimento";
      }
      form.reset();
    });
  }

  // Modal de processamento - limpar estado ao fechar
  const modalProcessamento = document.getElementById("modal-processamento");

  if (modalProcessamento) {
    // Usar apenas eventos do Bootstrap
    modalProcessamento.addEventListener("show.bs.modal", function (event) {
      // Se foi clicado no botão "Adicionar" (não no botão de editar)
      const relatedTarget = event.relatedTarget;
      if (
        relatedTarget &&
        relatedTarget.getAttribute("data-bs-toggle") === "modal"
      ) {
        const form = document.getElementById("form-processamento");
        const title = modalProcessamento.querySelector(".modal-title");
        form.reset();
        title.textContent = "Adicionar Processamento";
        // Remover campo ID se existir
        const idField = form.querySelector('input[name="id"]');
        if (idField) idField.remove();

        // Preencher lista de contratos
        populateContratosList();
      }
    });

    modalProcessamento.addEventListener("hidden.bs.modal", function () {
      const form = document.getElementById("form-processamento");
      const idInput = form.querySelector('[name="id_original"]');
      if (idInput) {
        idInput.remove();
      }
      const modalTitle = modalProcessamento.querySelector(".modal-title");
      if (modalTitle) {
        modalTitle.textContent = "Adicionar Processamento";
      }
      form.reset();
    });
  }

  // Auto-calculate custo_total for vencimento form
  const vencimentoForm = document.getElementById("form-vencimento");
  if (vencimentoForm) {
    // Campos de Remunerações
    const retribuicaoInput = vencimentoForm.querySelector('[name="retribuicao_base"]');
    const subsidioAlimentacaoInput = vencimentoForm.querySelector('[name="subsidio_alimentacao"]');
    const trabalhoSuplementarInput = vencimentoForm.querySelector('[name="trabalho_suplementar"]');
    const subsidioFeriasInput = vencimentoForm.querySelector('[name="subsidio_ferias"]');
    const subsidioNatalInput = vencimentoForm.querySelector('[name="subsidio_natal"]');
    const outrasRemuneracoesInput = vencimentoForm.querySelector('[name="outras_remuneracoes"]');
    const totalRemuneracoesInput = vencimentoForm.querySelector('[name="total_remuneracoes"]');

    // Campos de Deduções
    const impostoInput = vencimentoForm.querySelector('[name="imposto"]');
    const contribuicaoInput = vencimentoForm.querySelector('[name="contribuicao"]');
    const quotizacaoInput = vencimentoForm.querySelector('[name="quotizacao"]');
    const seguroInput = vencimentoForm.querySelector('[name="seguro"]');
    const outrasDeducoesInput = vencimentoForm.querySelector('[name="outras_deducoes"]');
    const totalDeducoesInput = vencimentoForm.querySelector('[name="total_deducoes"]');

    // Campos de Encargos
    const encargosContribuicoesInput = vencimentoForm.querySelector('[name="encargos_contribuicoes"]');
    const encargosSegurosInput = vencimentoForm.querySelector('[name="encargos_seguros"]');
    const outrosEncargosInput = vencimentoForm.querySelector('[name="outros_encargos"]');
    const totalEncargosInput = vencimentoForm.querySelector('[name="total_encargos"]');

    // Campos de Totais
    const valorLiquidoInput = vencimentoForm.querySelector('[name="valor_liquido"]');
    const custoTotalInput = vencimentoForm.querySelector('[name="custo_total"]');

    function calculateVencimentoTotals() {
      // Calcular Total de Remunerações
      const retribuicao = parseFloat(retribuicaoInput?.value) || 0;
      const subsidioAlimentacao = parseFloat(subsidioAlimentacaoInput?.value) || 0;
      const trabalhoSuplementar = parseFloat(trabalhoSuplementarInput?.value) || 0;
      const subsidioFerias = parseFloat(subsidioFeriasInput?.value) || 0;
      const subsidioNatal = parseFloat(subsidioNatalInput?.value) || 0;
      const outrasRemuneracoes = parseFloat(outrasRemuneracoesInput?.value) || 0;

      const totalRemuneracoes = retribuicao + subsidioAlimentacao + trabalhoSuplementar +
                                subsidioFerias + subsidioNatal + outrasRemuneracoes;

      if (totalRemuneracoesInput) {
        totalRemuneracoesInput.value = totalRemuneracoes.toFixed(2);
      }

      // Calcular Total de Deduções
      const imposto = parseFloat(impostoInput?.value) || 0;
      const contribuicao = parseFloat(contribuicaoInput?.value) || 0;
      const quotizacao = parseFloat(quotizacaoInput?.value) || 0;
      const seguro = parseFloat(seguroInput?.value) || 0;
      const outrasDeducoes = parseFloat(outrasDeducoesInput?.value) || 0;

      const totalDeducoes = imposto + contribuicao + quotizacao + seguro + outrasDeducoes;

      if (totalDeducoesInput) {
        totalDeducoesInput.value = totalDeducoes.toFixed(2);
      }

      // Calcular Valor Líquido
      const valorLiquido = totalRemuneracoes - totalDeducoes;

      if (valorLiquidoInput) {
        valorLiquidoInput.value = valorLiquido.toFixed(2);
      }

      // Calcular Total de Encargos
      const encargosContribuicoes = parseFloat(encargosContribuicoesInput?.value) || 0;
      const encargosSeguros = parseFloat(encargosSegurosInput?.value) || 0;
      const outrosEncargos = parseFloat(outrosEncargosInput?.value) || 0;

      const totalEncargos = encargosContribuicoes + encargosSeguros + outrosEncargos;

      if (totalEncargosInput) {
        totalEncargosInput.value = totalEncargos.toFixed(2);
      }

      // Calcular Custo Total
      const custoTotal = totalRemuneracoes + totalEncargos;

      if (custoTotalInput) {
        custoTotalInput.value = custoTotal.toFixed(2);
      }
    }

    // Adicionar event listeners para campos de Remunerações
    if (retribuicaoInput) retribuicaoInput.addEventListener("input", calculateVencimentoTotals);
    if (subsidioAlimentacaoInput) subsidioAlimentacaoInput.addEventListener("input", calculateVencimentoTotals);
    if (trabalhoSuplementarInput) trabalhoSuplementarInput.addEventListener("input", calculateVencimentoTotals);
    if (subsidioFeriasInput) subsidioFeriasInput.addEventListener("input", calculateVencimentoTotals);
    if (subsidioNatalInput) subsidioNatalInput.addEventListener("input", calculateVencimentoTotals);
    if (outrasRemuneracoesInput) outrasRemuneracoesInput.addEventListener("input", calculateVencimentoTotals);

    // Adicionar event listeners para campos de Deduções
    if (impostoInput) impostoInput.addEventListener("input", calculateVencimentoTotals);
    if (contribuicaoInput) contribuicaoInput.addEventListener("input", calculateVencimentoTotals);
    if (quotizacaoInput) quotizacaoInput.addEventListener("input", calculateVencimentoTotals);
    if (seguroInput) seguroInput.addEventListener("input", calculateVencimentoTotals);
    if (outrasDeducoesInput) outrasDeducoesInput.addEventListener("input", calculateVencimentoTotals);

    // Adicionar event listeners para campos de Encargos
    if (encargosContribuicoesInput) encargosContribuicoesInput.addEventListener("input", calculateVencimentoTotals);
    if (encargosSegurosInput) encargosSegurosInput.addEventListener("input", calculateVencimentoTotals);
    if (outrosEncargosInput) outrosEncargosInput.addEventListener("input", calculateVencimentoTotals);
  }

  // Auto-preencher colaborador no formulário de processamento quando contrato é selecionado
  const processamentoForm = document.getElementById("form-processamento");
  if (processamentoForm) {
    const contratoInput = processamentoForm.querySelector('[name="contrato"]');
    const colaboradorInput = processamentoForm.querySelector('[name="colaborador"]');

    if (contratoInput && colaboradorInput) {
      contratoInput.addEventListener("input", function() {
        const contratoValue = this.value.trim();

        if (!contratoValue) {
          colaboradorInput.value = "";
          return;
        }

        // Buscar colaborador pelo contrato
        $.ajax({
          url: `/StartBoostV2/public/api/rh/?action=getColaboradores&contrato=${contratoValue}`,
          method: "GET",
          success: function(data) {
            if (data.success && data.data.length > 0) {
              colaboradorInput.value = data.data[0].colaborador || "";
            } else {
              colaboradorInput.value = "";
            }
          },
          error: function() {
            colaboradorInput.value = "";
          }
        });
      });
    }
  }
});

function initializeGrids() {
  initializeColaboradoresGrid();
}

function initializeColaboradoresGrid() {
  if (gridColaboradores) return; // Já inicializada

  // Colaboradores Grid
  const colaboradoresContainer = document.getElementById("grid-colaboradores");

  if (colaboradoresContainer) {
    const colaboradoresColumns = [
      {
        headerName: "",
        field: "checkbox",
        width: 50,
        checkboxSelection: true,
        headerCheckboxSelection: true,
        suppressSizeToFit: true,
        pinned: 'left',
        filter: false,
        sortable: false
      },
      { headerName: "Contrato", field: "contrato", flex: 1 },
      { headerName: "Colaborador", field: "colaborador", flex: 2 },
      { headerName: "Data de Admissão", field: "data_admissao", flex: 1 },
      {
        headerName: "Data Final Prevista",
        field: "data_final_prevista",
        flex: 1,
      },
      { headerName: "Estado", field: "estado", flex: 1 },
      { headerName: "Tipo de Contrato", field: "tipo_contrato", flex: 1 },
      {
        headerName: "Ações",
        field: "contrato",
        width: 80,
        suppressSizeToFit: true,
        filter: false,
        sortable: false,
        cellRenderer: function (params) {
          return `
            <button class="btn btn-sm btn-icon btn-ghost-primary" onclick="editColaborador('${params.value}')" title="Editar">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
              </svg>
            </button>
          `;
        },
      }
    ];

    gridColaboradores = agGrid.createGrid(colaboradoresContainer, {
      theme: agGrid.themeQuartz, // Theming API v34
      columnDefs: colaboradoresColumns,
      defaultColDef: {
        sortable: true,
        filter: true,
        resizable: true,
      },
      rowData: [],
      pagination: true,
      paginationPageSize: 20,
      rowSelection: 'multiple',
      suppressRowClickSelection: true,
      onSelectionChanged: onColaboradoresSelectionChanged
    });
  }
}

function initializeVencimentosGrid() {
  if (gridVencimentos) return; // Já inicializada

  // Vencimentos Grid
  const vencimentosContainer = document.getElementById("grid-vencimentos");

  if (vencimentosContainer) {
    const vencimentosColumns = [
      {
        headerName: "",
        field: "checkbox",
        width: 50,
        checkboxSelection: true,
        headerCheckboxSelection: true,
        suppressSizeToFit: true,
        pinned: 'left',
        filter: false,
        sortable: false
      },
      { headerName: "Período", field: "periodo", flex: 0.6, minWidth: 80 },
      { headerName: "Contrato", field: "contrato", flex: 0.7, minWidth: 90 },
      { headerName: "Colaborador", field: "colaborador", flex: 1, minWidth: 120 },
      {
        headerName: "Retrib. Base",
        field: "retribuicao_base",
        flex: 0.7,
        minWidth: 85,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Sub. Alim.",
        field: "subsidio_alimentacao",
        flex: 0.6,
        minWidth: 85,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Trab. Suplem.",
        field: "trabalho_suplementar",
        flex: 0.7,
        minWidth: 95,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Sub. Férias",
        field: "subsidio_ferias",
        flex: 0.6,
        minWidth: 85,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Sub. Natal",
        field: "subsidio_natal",
        flex: 0.6,
        minWidth: 85,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Outras Remun.",
        field: "outras_remuneracoes",
        flex: 0.7,
        minWidth: 90,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Total Remun.",
        field: "total_remuneracoes",
        flex: 0.7,
        minWidth: 85,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Imposto",
        field: "imposto",
        flex: 0.5,
        minWidth: 75,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Contrib.",
        field: "contribuicao",
        flex: 0.5,
        minWidth: 75,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Quotiz.",
        field: "quotizacao",
        flex: 0.5,
        minWidth: 70,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Seguro",
        field: "seguro",
        flex: 0.5,
        minWidth: 70,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "IVA Colab.",
        field: "iva_colaborador",
        flex: 0.6,
        minWidth: 80,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Outras Deduç.",
        field: "outras_deducoes",
        flex: 0.7,
        minWidth: 90,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Total Deduç.",
        field: "total_deducoes",
        flex: 0.7,
        minWidth: 85,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Valor Líq.",
        field: "valor_liquido",
        flex: 0.7,
        minWidth: 85,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Enc. Contrib.",
        field: "encargos_contribuicoes",
        flex: 0.7,
        minWidth: 95,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Enc. Seguros",
        field: "encargos_seguros",
        flex: 0.7,
        minWidth: 90,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Outros Enc.",
        field: "outros_encargos",
        flex: 0.6,
        minWidth: 85,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Total Enc.",
        field: "total_encargos",
        flex: 0.6,
        minWidth: 85,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Custo Total",
        field: "custo_total",
        flex: 0.7,
        minWidth: 85,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Ações",
        field: "id",
        width: 80,
        suppressSizeToFit: true,
        filter: false,
        sortable: false,
        cellRenderer: function (params) {
          if (!params.data) return '';
          const id = params.data.id;
          if (!id) {
            return '';
          }
          return `
            <button class="btn btn-sm btn-icon btn-ghost-primary" onclick="editVencimento('${id}')" title="Editar">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
              </svg>
            </button>
          `;
        },
      },
    ];

    gridVencimentos = agGrid.createGrid(vencimentosContainer, {
      theme: agGrid.themeQuartz, // Theming API v34
      columnDefs: vencimentosColumns,
      defaultColDef: {
        sortable: true,
        filter: true,
        resizable: true,
      },
      rowData: [],
      pagination: true,
      paginationPageSize: 20,
      suppressHorizontalScroll: false,
      domLayout: 'normal',
      rowSelection: 'multiple',
      suppressRowClickSelection: true,
      onSelectionChanged: onVencimentosSelectionChanged
    });
  }
}

function initializeProcessamentosGrid() {
  if (gridProcessamentos) return; // Já inicializada

  const processamentosContainer = document.getElementById(
    "grid-processamentos"
  );
  if (processamentosContainer) {
    const processamentosColumns = [
      {
        headerName: "",
        field: "checkbox",
        width: 50,
        checkboxSelection: true,
        headerCheckboxSelection: true,
        suppressSizeToFit: true,
        pinned: 'left',
        filter: false,
        sortable: false
      },
      { headerName: "Período", field: "periodo", flex: 0.7, minWidth: 85 },
      { headerName: "Momento", field: "momento_processamento", flex: 0.8, minWidth: 90 },
      {
        headerName: "Data Fecho",
        field: "data_fecho_pagamento",
        flex: 0.8,
        minWidth: 95,
        valueFormatter: (params) => {
          if (!params.value || params.value === "0000-00-00") return "";
          return params.value;
        }
      },
      { headerName: "Contrato", field: "contrato", flex: 0.7, minWidth: 90 },
      { headerName: "Colaborador", field: "colaborador", flex: 1.2, minWidth: 130 },
      { headerName: "Tipo Mov.", field: "tipo_mov", flex: 0.7, minWidth: 85 },
      { headerName: "Movimento", field: "movimento", flex: 1.5, minWidth: 150 },
      {
        headerName: "Classificação",
        field: "classificacao_remuneracao",
        flex: 1,
        minWidth: 120,
      },
      {
        headerName: "Quantidade",
        field: "quantidade",
        flex: 0.7,
        minWidth: 85,
        valueFormatter: (params) =>
          params.value ? parseFloat(params.value).toFixed(2) : "0.00",
      },
      {
        headerName: "Valor Remun.",
        field: "valor_remuneracao",
        flex: 0.9,
        minWidth: 100,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Encargo Remun.",
        field: "encargo_remuneracao",
        flex: 0.9,
        minWidth: 105,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Valor Suj. Ded.",
        field: "valor_sujeito_deducao",
        flex: 1,
        minWidth: 110,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Valor Dedução",
        field: "valor_deducao",
        flex: 0.9,
        minWidth: 100,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Encargo Ded.",
        field: "encargo_deducao",
        flex: 0.9,
        minWidth: 95,
        valueFormatter: (params) =>
          params.value ? `€${parseFloat(params.value).toFixed(2)}` : "€0.00",
      },
      {
        headerName: "Ações",
        field: "id",
        width: 80,
        suppressSizeToFit: true,
        filter: false,
        sortable: false,
        cellRenderer: function (params) {
          if (!params.data) return '';
          const id = params.data.id;
          if (!id) {
            return '';
          }
          return `
            <button class="btn btn-sm btn-icon btn-ghost-primary" onclick="editProcessamento('${id}')" title="Editar">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
              </svg>
            </button>
          `;
        },
      },
    ];

    gridProcessamentos = agGrid.createGrid(processamentosContainer, {
      theme: agGrid.themeQuartz, // Theming API v34
      columnDefs: processamentosColumns,
      defaultColDef: {
        sortable: true,
        filter: true,
        resizable: true,
      },
      rowData: [],
      pagination: true,
      paginationPageSize: 20,
      rowSelection: 'multiple',
      suppressRowClickSelection: true,
      onSelectionChanged: onProcessamentosSelectionChanged
    });
  }
}

function loadColaboradoresData() {
  if (!gridColaboradores) {
    return;
  }
  $.ajax({
    url: "/StartBoostV2/public/api/rh/?action=getColaboradores",
    method: "GET",
    success: function(data) {
      if (data.success && gridColaboradores) {
        gridColaboradores.setGridOption("rowData", data.data);
      } else {
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro ao carregar colaboradores.", "error");
    }
  });
}

function loadVencimentosData() {
  if (!gridVencimentos) {
    return;
  }
  $.ajax({
    url: "/StartBoostV2/public/api/rh/?action=getVencimentos",
    method: "GET",
    success: function(data) {
      if (data.success && gridVencimentos) {
        gridVencimentos.setGridOption("rowData", data.data);
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro ao carregar vencimentos.", "error");
    }
  });
}

function loadProcessamentosData() {
  if (!gridProcessamentos) {
    return;
  }

  $.ajax({
    url: "/StartBoostV2/public/api/rh/?action=getProcessamentos",
    method: "GET",
    success: function(data) {
      if (data.success && gridProcessamentos) {
        gridProcessamentos.setGridOption("rowData", data.data);
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro ao carregar processamentos.", "error");
    }
  });
}

function refreshColaboradoresTable() {
  loadColaboradoresData();
}

function refreshVencimentosTable() {
  loadVencimentosData();
}

function refreshProcessamentosTable() {
  loadProcessamentosData();
}

function populateContratosList() {
  if (!gridColaboradores) return;

  const datalist = document.getElementById("contratos-list");
  if (!datalist) return;

  // Limpar lista
  datalist.innerHTML = "";

  // Obter contratos da grid
  const rowData = [];
  gridColaboradores.forEachNode((node) => rowData.push(node.data));

  rowData.forEach((row) => {
    const option = document.createElement("option");
    option.value = row.contrato;
    option.textContent = `${row.contrato} - ${row.colaborador}`;
    datalist.appendChild(option);
  });
}

function resetTipoContratoSelect() {
  const form = document.getElementById("form-colaborador");
  if (!form) return;

  const tipoContratoSelect = form.querySelector('[name="tipo_contrato"]');
  if (!tipoContratoSelect) return;

  // Opções padrão
  const defaultOptions = [
    { value: "", text: "Selecione..." },
    { value: "Efetivo", text: "Efetivo" },
    { value: "Prazo", text: "Prazo" },
    { value: "Estágio", text: "Estágio" },
    { value: "Trabalho", text: "Trabalho" },
    { value: "Serviço", text: "Serviço" }
  ];

  // Limpar todas as opções
  tipoContratoSelect.innerHTML = "";

  // Recriar opções padrão
  defaultOptions.forEach(opt => {
    const option = document.createElement('option');
    option.value = opt.value;
    option.textContent = opt.text;
    tipoContratoSelect.appendChild(option);
  });
}

function formatPeriodo(periodo) {
  if (!periodo) return periodo;
  // Se já está no formato YYYY/MM, retorna como está
  if (periodo.includes("/")) return periodo;
  // Converte YYYY-MM para YYYY/MM
  return periodo.replace("-", "/");
}

function submitColaborador(event) {
  event.preventDefault();

  const form = document.getElementById("form-colaborador");
  const formData = new FormData(form);

  // Verificar se é edição (existe contrato_original) ou adição
  const contratoOriginal = formData.get("contrato_original");
  const isEdit = !!contratoOriginal;

  const data = {
    colaborador: formData.get("colaborador"),
    tipo_contrato: formData.get("tipo_contrato"),
    data_admissao: formData.get("data_admissao"),
    data_final_prevista: formData.get("data_final_prevista"),
    estado: formData.get("estado"),
    contrato: formData.get("contrato")
  };

  // Se for edição, adicionar contrato_original
  if (isEdit) {
    data.contrato_original = contratoOriginal;
  }

  $.ajax({
    url: "/StartBoostV2/public/api/rh/?action=saveColaborador",
    method: "POST",
    contentType: "application/json",
    data: JSON.stringify(data),
    success: function(response) {
      if (response.success) {
        showToast(
          "Sucesso!",
          isEdit
            ? "Colaborador atualizado com êxito."
            : "Colaborador adicionado com êxito.",
          "success"
        );

        // Fechar modal
        $('#modal-colaborador').modal('hide');
        refreshColaboradoresTable();
      } else {
        showToast(
          "Erro",
          response.message ||
            (isEdit
              ? "Erro ao atualizar colaborador."
              : "Erro ao adicionar colaborador."),
          "error"
        );
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro de ligação ao servidor.", "error");
    }
  });
}

function submitVencimento(event) {
  event.preventDefault();

  const form = document.getElementById("form-vencimento");
  const formData = new FormData(form);

  // Verificar se é edição (existe id_original) ou adição
  const idOriginal = formData.get("id_original");
  const isEdit = !!idOriginal;

  const data = {
    contrato: formData.get("contrato"),
    colaborador: formData.get("colaborador"),
    periodo: formatPeriodo(formData.get("periodo")),
    // Remunerações
    retribuicao_base: parseFloat(formData.get("retribuicao_base")) || 0,
    subsidio_alimentacao: parseFloat(formData.get("subsidio_alimentacao")) || 0,
    trabalho_suplementar: parseFloat(formData.get("trabalho_suplementar")) || 0,
    subsidio_ferias: parseFloat(formData.get("subsidio_ferias")) || 0,
    subsidio_natal: parseFloat(formData.get("subsidio_natal")) || 0,
    outras_remuneracoes: parseFloat(formData.get("outras_remuneracoes")) || 0,
    total_remuneracoes: parseFloat(formData.get("total_remuneracoes")) || 0,
    // Deduções
    imposto: parseFloat(formData.get("imposto")) || 0,
    contribuicao: parseFloat(formData.get("contribuicao")) || 0,
    quotizacao: parseFloat(formData.get("quotizacao")) || 0,
    seguro: parseFloat(formData.get("seguro")) || 0,
    iva_colaborador: parseFloat(formData.get("iva_colaborador")) || 0,
    outras_deducoes: parseFloat(formData.get("outras_deducoes")) || 0,
    total_deducoes: parseFloat(formData.get("total_deducoes")) || 0,
    // Encargos
    encargos_contribuicoes: parseFloat(formData.get("encargos_contribuicoes")) || 0,
    encargos_seguros: parseFloat(formData.get("encargos_seguros")) || 0,
    outros_encargos: parseFloat(formData.get("outros_encargos")) || 0,
    total_encargos: parseFloat(formData.get("total_encargos")) || 0,
    // Totais
    valor_liquido: parseFloat(formData.get("valor_liquido")) || 0,
    custo_total: parseFloat(formData.get("custo_total")) || 0,
  };

  // Se for edição, adicionar id_original
  if (isEdit) {
    data.id_original = idOriginal;
  }

  $.ajax({
    url: "/StartBoostV2/public/api/rh/?action=saveVencimento",
    method: "POST",
    contentType: "application/json",
    data: JSON.stringify(data),
    success: function(response) {
      if (response.success) {
        showToast(
          "Sucesso!",
          isEdit
            ? "Vencimento atualizado com êxito."
            : "Vencimento adicionado com êxito.",
          "success"
        );

        // Fechar modal
        $('#modal-vencimento').modal('hide');
        refreshVencimentosTable();
      } else {
        showToast(
          "Erro",
          response.message ||
            (isEdit
              ? "Erro ao atualizar vencimento."
              : "Erro ao adicionar vencimento."),
          "error"
        );
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro de ligação ao servidor.", "error");
    }
  });
}

function submitProcessamento(event) {
  event.preventDefault();

  const form = document.getElementById("form-processamento");
  const formData = new FormData(form);

  // Verificar se é edição (existe id_original) ou adição
  const idOriginal = formData.get("id_original");
  const isEdit = !!idOriginal;

  const data = {
    contrato: formData.get("contrato"),
    colaborador: formData.get("colaborador"),
    periodo: formatPeriodo(formData.get("periodo")),
    momento_processamento: formData.get("momento_processamento"),
    data_fecho_pagamento: formData.get("data_fecho_pagamento"),
    tipo_mov: formData.get("tipo_mov"),
    movimento: formData.get("movimento"),
    classificacao_remuneracao: formData.get("classificacao_remuneracao"),
    quantidade: parseFloat(formData.get("quantidade") || 0),
    valor_remuneracao: parseFloat(formData.get("valor_remuneracao") || 0),
    encargo_remuneracao: parseFloat(formData.get("encargo_remuneracao") || 0),
    valor_sujeito_deducao: parseFloat(formData.get("valor_sujeito_deducao") || 0),
    valor_deducao: parseFloat(formData.get("valor_deducao") || 0),
    encargo_deducao: parseFloat(formData.get("encargo_deducao") || 0),
  };

  // Se for edição, adicionar id_original
  if (isEdit) {
    data.id_original = idOriginal;
  }

  $.ajax({
    url: "/StartBoostV2/public/api/rh/?action=saveProcessamento",
    method: "POST",
    contentType: "application/json",
    data: JSON.stringify(data),
    success: function(response) {
      if (response.success) {
        showToast(
          "Sucesso!",
          isEdit
            ? "Processamento atualizado com êxito."
            : "Processamento adicionado com êxito.",
          "success"
        );

        // Fechar modal
        $('#modal-processamento').modal('hide');
        refreshProcessamentosTable();
      } else {
        showToast(
          "Erro",
          response.message ||
            (isEdit
              ? "Erro ao atualizar processamento."
              : "Erro ao adicionar processamento."),
          "error"
        );
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro de ligação ao servidor.", "error");
    }
  });
}

function editColaborador(contrato) {
  $.ajax({
    url: `/StartBoostV2/public/api/rh/?action=getColaboradores&contrato=${contrato}`,
    method: "GET",
    success: function(data) {
      if (data.success && data.data.length > 0) {
        const row = data.data[0];

        // Preencher formulário do modal
        const form = document.getElementById("form-colaborador");
        form.querySelector('[name="contrato"]').value = row.contrato;
        form.querySelector('[name="contrato"]').readOnly = true; // Não permitir alterar contrato
        form.querySelector('[name="colaborador"]').value = row.colaborador || "";

        // Tipo de contrato - garantir que o valor existe no select
        const tipoContratoSelect = form.querySelector('[name="tipo_contrato"]');
        const tipoContratoValue = row.tipo_contrato || "";

        // Verificar se o valor existe nas opções
        let optionExists = false;
        for (let i = 0; i < tipoContratoSelect.options.length; i++) {
          if (tipoContratoSelect.options[i].value === tipoContratoValue) {
            optionExists = true;
            break;
          }
        }

        // Se não existir, adicionar a opção
        if (!optionExists && tipoContratoValue) {
          const newOption = document.createElement('option');
          newOption.value = tipoContratoValue;
          newOption.textContent = tipoContratoValue;
          tipoContratoSelect.appendChild(newOption);
        }

        // Definir o valor
        tipoContratoSelect.value = tipoContratoValue;

        form.querySelector('[name="data_admissao"]').value = row.data_admissao || "";
        form.querySelector('[name="data_final_prevista"]').value = row.data_final_prevista || "";
        form.querySelector('[name="estado"]').value = row.estado || "Ativo";

        // Mudar título do modal
        const modalTitle = document.querySelector(
          "#modal-colaborador .modal-title"
        );
        if (modalTitle) {
          modalTitle.textContent = "Editar Colaborador";
        }

        // Adicionar campo hidden para identificar que é edição
        let contratoInput = form.querySelector('[name="contrato_original"]');
        if (!contratoInput) {
          contratoInput = document.createElement("input");
          contratoInput.type = "hidden";
          contratoInput.name = "contrato_original";
          form.appendChild(contratoInput);
        }
        contratoInput.value = contrato;

        // Abrir modal
        $('#modal-colaborador').modal('show');
      } else {
        showToast("Erro", "Colaborador não encontrado.", "error");
      }
    },
    error: function(xhr, status, error) {
      showToast("Erro", "Erro ao carregar dados do colaborador.", "error");
    }
  });
}

function editVencimento(id) {
  if (!id) {
    showToast("Erro", "ID não encontrado para edição.", "error");
    return;
  }

  $.ajax({
    url: `/StartBoostV2/public/api/rh/?action=getVencimentos&id=${id}`,
    method: "GET",
    success: function(data) {
      if (data.success && data.data.length > 0) {
        const row = data.data[0];

        // Preencher formulário do modal
        const form = document.getElementById("form-vencimento");

        // Campos básicos
        form.querySelector('[name="periodo"]').value = row.periodo ? row.periodo.replace("/", "-") : "";
        form.querySelector('[name="contrato"]').value = row.contrato || "";
        form.querySelector('[name="colaborador"]').value = row.colaborador || "";

        // Remunerações
        form.querySelector('[name="retribuicao_base"]').value = row.retribuicao_base || "";
        form.querySelector('[name="subsidio_alimentacao"]').value = row.subsidio_alimentacao || "";
        form.querySelector('[name="trabalho_suplementar"]').value = row.trabalho_suplementar || "";
        form.querySelector('[name="subsidio_ferias"]').value = row.subsidio_ferias || "";
        form.querySelector('[name="subsidio_natal"]').value = row.subsidio_natal || "";
        form.querySelector('[name="outras_remuneracoes"]').value = row.outras_remuneracoes || "";

        // Deduções
        form.querySelector('[name="imposto"]').value = row.imposto || "";
        form.querySelector('[name="contribuicao"]').value = row.contribuicao || "";
        form.querySelector('[name="quotizacao"]').value = row.quotizacao || "";
        form.querySelector('[name="seguro"]').value = row.seguro || "";
        form.querySelector('[name="iva_colaborador"]').value = row.iva_colaborador || "";
        form.querySelector('[name="outras_deducoes"]').value = row.outras_deducoes || "";

        // Encargos
        form.querySelector('[name="encargos_contribuicoes"]').value = row.encargos_contribuicoes || "";
        form.querySelector('[name="encargos_seguros"]').value = row.encargos_seguros || "";
        form.querySelector('[name="outros_encargos"]').value = row.outros_encargos || "";

        // Totais (readonly - serão recalculados automaticamente)
        form.querySelector('[name="total_remuneracoes"]').value = row.total_remuneracoes || "";
        form.querySelector('[name="total_deducoes"]').value = row.total_deducoes || "";
        form.querySelector('[name="valor_liquido"]').value = row.valor_liquido || "";
        form.querySelector('[name="total_encargos"]').value = row.total_encargos || "";
        form.querySelector('[name="custo_total"]').value = row.custo_total || "";

        // Mudar título do modal
        const modalTitle = document.querySelector(
          "#modal-vencimento .modal-title"
        );
        if (modalTitle) {
          modalTitle.textContent = "Editar Vencimento";
        }

        // Adicionar campo hidden para identificar que é edição
        let idInput = form.querySelector('[name="id_original"]');
        if (!idInput) {
          idInput = document.createElement("input");
          idInput.type = "hidden";
          idInput.name = "id_original";
          form.appendChild(idInput);
        }
        idInput.value = id;

        // Abrir modal
        $('#modal-vencimento').modal('show');
      } else {
        showToast("Erro", "Dados do vencimento não encontrados.", "error");
      }
    },
    error: function() {
      showToast("Erro", "Erro ao carregar dados do vencimento.", "error");
    }
  });
}

function editProcessamento(id) {
  if (!id) {
    showToast("Erro", "ID não encontrado para edição.", "error");
    return;
  }

  $.ajax({
    url: `/StartBoostV2/public/api/rh/?action=getProcessamentos&id=${id}`,
    method: "GET",
    success: function(data) {
      if (data.success && data.data && data.data.length > 0) {
        const row = data.data[0];

        // Preencher formulário do modal
        const form = document.getElementById("form-processamento");
        if (!form) {
          showToast("Erro", "Formulário não encontrado.", "error");
          return;
        }

        // Campos básicos
        form.querySelector('[name="contrato"]').value = row.contrato || "";
        form.querySelector('[name="colaborador"]').value = row.colaborador || "";

        // Converter período de YYYY/MM para YYYY-MM (formato do input month)
        const periodo = row.periodo || "";
        form.querySelector('[name="periodo"]').value = periodo.replace("/", "-");

        form.querySelector('[name="momento_processamento"]').value = row.momento_processamento || "";

        // Converter data para formato YYYY-MM-DD se necessário
        const dataFecho = row.data_fecho_pagamento || "";
        if (dataFecho && dataFecho !== "0000-00-00") {
          // Se vier no formato DD/MM/YYYY, converter para YYYY-MM-DD
          if (dataFecho.includes("/")) {
            const partes = dataFecho.split("/");
            if (partes.length === 3) {
              form.querySelector('[name="data_fecho_pagamento"]').value = `${partes[2]}-${partes[1]}-${partes[0]}`;
            }
          } else {
            form.querySelector('[name="data_fecho_pagamento"]').value = dataFecho;
          }
        } else {
          form.querySelector('[name="data_fecho_pagamento"]').value = "";
        }

        // Tipo e classificação
        const tipoMovField = form.querySelector('[name="tipo_mov"]');
        if (tipoMovField) {
          tipoMovField.value = row.tipo_mov || "";
        }

        form.querySelector('[name="classificacao_remuneracao"]').value = row.classificacao_remuneracao || "";
        form.querySelector('[name="movimento"]').value = row.movimento || "";

        // Valores
        form.querySelector('[name="quantidade"]').value = row.quantidade || "";
        form.querySelector('[name="valor_remuneracao"]').value = row.valor_remuneracao || "";
        form.querySelector('[name="encargo_remuneracao"]').value = row.encargo_remuneracao || "";
        form.querySelector('[name="valor_sujeito_deducao"]').value = row.valor_sujeito_deducao || "";
        form.querySelector('[name="valor_deducao"]').value = row.valor_deducao || "";
        form.querySelector('[name="encargo_deducao"]').value = row.encargo_deducao || "";

        // Mudar título do modal
        const modalTitle = document.querySelector(
          "#modal-processamento .modal-title"
        );
        if (modalTitle) {
          modalTitle.textContent = "Editar Processamento";
        }

        // Adicionar campo hidden para identificar que é edição
        let idInput = form.querySelector('[name="id_original"]');
        if (!idInput) {
          idInput = document.createElement("input");
          idInput.type = "hidden";
          idInput.name = "id_original";
          form.appendChild(idInput);
        }
        idInput.value = id;

        // Abrir modal
        $('#modal-processamento').modal('show');
      } else {
        showToast("Erro", "Dados do processamento não encontrados.", "error");
      }
    },
    error: function() {
      showToast("Erro", "Erro ao carregar dados do processamento.", "error");
    }
  });
}

function deleteColaborador(contrato) {
  showConfirm(
    "Confirmar Remoção",
    `Tem certeza que deseja remover o colaborador: ${contrato}?`,
    () => {
      $.ajax({
        url: `/StartBoostV2/public/api/rh/?action=deleteColaborador&contrato=${contrato}`,
        method: "DELETE",
        success: function(data) {
          if (data.success) {
            showToast(
              "Removido!",
              "Colaborador removido com êxito.",
              "success"
            );
            refreshColaboradoresTable();
          } else {
            showToast(
              "Erro",
              data.message || "Erro ao remover colaborador.",
              "error"
            );
          }
        },
        error: function() {
          showToast("Erro", "Erro de ligação ao servidor.", "error");
        }
      });
    }
  );
}

function onColaboradoresSelectionChanged() {
  const selectedRows = gridColaboradores.getSelectedRows();
  const count = selectedRows.length;

  const btn = document.getElementById('btn-delete-selected-colaboradores');
  const countSpan = document.getElementById('count-selected-colaboradores');

  if (count > 0) {
    btn.style.display = 'inline-block';
    countSpan.textContent = count;
  } else {
    btn.style.display = 'none';
  }
}

function deleteSelectedColaboradores() {
  const selectedRows = gridColaboradores.getSelectedRows();

  if (selectedRows.length === 0) {
    showToast("Aviso", "Nenhum colaborador selecionado.", "warning");
    return;
  }

  const contratos = selectedRows.map(row => row.contrato);
  const count = contratos.length;

  showConfirm(
    "Confirmar Remoção em Lote",
    `Tem certeza que deseja remover <strong>${count} colaborador(es)</strong>?<br><br>` +
    `<small class="text-muted">Esta ação não pode ser revertida.</small>`,
    () => {
      $.ajax({
        url: '/StartBoostV2/public/api/rh/?action=deleteMultipleColaboradores',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ contratos: contratos }),
        success: function(data) {
          if (data.success) {
            showToast(
              "Removidos!",
              `${data.deleted} colaborador(es) removido(s) com êxito.`,
              "success"
            );
            refreshColaboradoresTable();
          } else {
            showToast(
              "Erro",
              data.message || "Erro ao remover colaboradores.",
              "error"
            );
          }
        },
        error: function() {
          showToast("Erro", "Erro de ligação ao servidor.", "error");
        }
      });
    }
  );
}

function deleteVencimento(id) {
  showConfirm(
    "Confirmar Remoção",
    `Tem certeza que deseja remover este vencimento?`,
    () => {
      $.ajax({
        url: `/StartBoostV2/public/api/rh/?action=deleteVencimento&id=${id}`,
        method: "DELETE",
        success: function(data) {
          if (data.success) {
            showToast("Removido!", "Vencimento removido com êxito.", "success");
            refreshVencimentosTable();
          } else {
            showToast(
              "Erro",
              data.message || "Erro ao remover vencimento.",
              "error"
            );
          }
        },
        error: function() {
          showToast("Erro", "Erro de ligação ao servidor.", "error");
        }
      });
    }
  );
}

function onVencimentosSelectionChanged() {
  const selectedRows = gridVencimentos.getSelectedRows();
  const count = selectedRows.length;

  const btn = document.getElementById('btn-delete-selected-vencimentos');
  const countSpan = document.getElementById('count-selected-vencimentos');

  if (count > 0) {
    btn.style.display = 'inline-block';
    countSpan.textContent = count;
  } else {
    btn.style.display = 'none';
  }
}

function deleteSelectedVencimentos() {
  const selectedRows = gridVencimentos.getSelectedRows();

  if (selectedRows.length === 0) {
    showToast("Aviso", "Nenhum vencimento selecionado.", "warning");
    return;
  }

  const ids = selectedRows.map(row => row.id);
  const count = ids.length;

  showConfirm(
    "Confirmar Remoção em Lote",
    `Tem certeza que deseja remover <strong>${count} vencimento(s)</strong>?<br><br>` +
    `<small class="text-muted">Esta ação não pode ser revertida.</small>`,
    () => {
      $.ajax({
        url: '/StartBoostV2/public/api/rh/?action=deleteMultipleVencimentos',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ ids: ids }),
        success: function(data) {
          if (data.success) {
            showToast(
              "Removidos!",
              `${data.deleted} vencimento(s) removido(s) com êxito.`,
              "success"
            );
            refreshVencimentosTable();
          } else {
            showToast(
              "Erro",
              data.message || "Erro ao remover vencimentos.",
              "error"
            );
          }
        },
        error: function() {
          showToast("Erro", "Erro de ligação ao servidor.", "error");
        }
      });
    }
  );
}

function deleteProcessamento(id) {
  showConfirm(
    "Confirmar Remoção",
    `Tem certeza que deseja remover este processamento?`,
    () => {
      $.ajax({
        url: `/StartBoostV2/public/api/rh/?action=deleteProcessamento&id=${id}`,
        method: "DELETE",
        success: function(data) {
          if (data.success) {
            showToast(
              "Removido!",
              "Processamento removido com êxito.",
              "success"
            );
            refreshProcessamentosTable();
          } else {
            showToast(
              "Erro",
              data.message || "Erro ao remover processamento.",
              "error"
            );
          }
        },
        error: function() {
          showToast("Erro", "Erro de ligação ao servidor.", "error");
        }
      });
    }
  );
}

function onProcessamentosSelectionChanged() {
  const selectedRows = gridProcessamentos.getSelectedRows();
  const count = selectedRows.length;

  const btn = document.getElementById('btn-delete-selected-processamentos');
  const countSpan = document.getElementById('count-selected-processamentos');

  if (count > 0) {
    btn.style.display = 'inline-block';
    countSpan.textContent = count;
  } else {
    btn.style.display = 'none';
  }
}

function deleteSelectedProcessamentos() {
  const selectedRows = gridProcessamentos.getSelectedRows();

  if (selectedRows.length === 0) {
    showToast("Aviso", "Nenhum processamento selecionado.", "warning");
    return;
  }

  const ids = selectedRows.map(row => row.id);
  const count = ids.length;

  showConfirm(
    "Confirmar Remoção em Lote",
    `Tem certeza que deseja remover <strong>${count} processamento(s)</strong>?<br><br>` +
    `<small class="text-muted">Esta ação não pode ser revertida.</small>`,
    () => {
      $.ajax({
        url: '/StartBoostV2/public/api/rh/?action=deleteMultipleProcessamentos',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ ids: ids }),
        success: function(data) {
          if (data.success) {
            showToast(
              "Removidos!",
              `${data.deleted} processamento(s) removido(s) com êxito.`,
              "success"
            );
            refreshProcessamentosTable();
          } else {
            showToast(
              "Erro",
              data.message || "Erro ao remover processamentos.",
              "error"
            );
          }
        },
        error: function() {
          showToast("Erro", "Erro de ligação ao servidor.", "error");
        }
      });
    }
  );
}

window.pesquisarColaboradores = function (searchText) {
  if (gridColaboradores) {
    gridColaboradores.setGridOption("quickFilterText", searchText);
  }
};

window.pesquisarVencimentos = function (searchText) {
  if (gridVencimentos) {
    gridVencimentos.setGridOption("quickFilterText", searchText);
  }
};

window.pesquisarProcessamentos = function (searchText) {
  if (gridProcessamentos) {
    gridProcessamentos.setGridOption("quickFilterText", searchText);
  }
};
