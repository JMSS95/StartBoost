function initDRGrid() {
  const gridDiv = document.querySelector("#grid-dr");
  if (!gridDiv) {
    return;
  }
  // Garantir altura mínima
  if (!gridDiv.style.height) {
    gridDiv.style.height = '600px';
  }

  const columnDefs = [
    {
      field: "campo",
      headerName: "Campo",
      flex: 2,
      cellClass: (params) => params.data.isGroup ? "fw-bold" : "",
      cellStyle: (params) => {
        const style = { paddingLeft: params.data.indent || "8px" };
        if (params.data.isGroup) {
          style.backgroundColor = params.data.bgColor || "#e7f5ff";
          style.fontWeight = "bold";
          if (params.data.textColor) style.color = params.data.textColor;
        }
        if (params.data.isTotal) style.fontWeight = "bold";
        return style;
      },
    },
    {
      field: "valor",
      headerName: "Valor",
      flex: 1,
      cellStyle: (params) => {
        const style = { textAlign: "right" };
        if (params.data.isGroup) {
          style.backgroundColor = params.data.bgColor || "#e7f5ff";
          style.fontWeight = "bold";
          if (params.data.textColor) style.color = params.data.textColor;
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
    domLayout: "normal",
    suppressHorizontalScroll: false,
    onGridReady: () => {
      loadDRData();
      carregarAnosDR();
    },
    localeText: {
      noRowsToShow: "Nenhuma Demonstração de Resultados encontrada.",
      loadingOoo: "A carregar...",
    },
  };

  gridDR = agGrid.createGrid(gridDiv, gridOptions);
}

function loadDRData() {
  const loader = document.getElementById('loading-dr');
  const grid = document.getElementById('grid-dr');

  if (loader) loader.style.display = 'block';
  if (grid) grid.style.display = 'none';

  $.ajax({
    url: "/StartBoostV2/public/api/financeiro/?action=get&tipo=dr",
    method: "GET",
    dataType: "json"
  }).done(function(data) {
    if (loader) loader.style.display = 'none';
    if (grid) grid.style.display = 'block';

    if (data.success && gridDR) {
      renderDRGrid(data.data);
      popularFiltroAnoDR(data.data);
    }
  }).fail(function(xhr, status, error) {
    if (loader) loader.style.display = 'none';
    if (grid) grid.style.display = 'block';
    debugError('Erro ao carregar DR:', error);
  });
}

function popularFiltroAnoDR(drList) {
  const selectFiltro = document.getElementById("filtro-ano-dr");
  if (!selectFiltro) return;

  const anos = [...new Set(drList.map((dr) => dr.exercicio_atual))].sort().reverse();

  selectFiltro.innerHTML = '<option value="">-- Selecione um ano --</option>';

  anos.forEach((ano) => {
    const option = document.createElement("option");
    option.value = ano;
    option.textContent = ano;
    selectFiltro.appendChild(option);
  });

  selectFiltro.dataset.drList = JSON.stringify(drList);

  const novoSelect = selectFiltro.cloneNode(true);
  selectFiltro.parentNode.replaceChild(novoSelect, selectFiltro);

  novoSelect.addEventListener("change", function () {
    const anoSelecionado = this.value;
    const todasDRs = JSON.parse(this.dataset.drList || "[]");

    if (anoSelecionado === "") {
      renderDRGrid([]);
    } else {
      const drsFiltradas = todasDRs.filter((dr) => dr.exercicio_atual === anoSelecionado);
      renderDRGrid(drsFiltradas);
    }
  });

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
    gridDR.updateGridOptions({ rowData: [] });
    return;
  }

  const allRows = [];

  drList.forEach((dr) => {
    const drRows = [
      {
        campo: "RENDIMENTOS E GASTOS",
        valor: null,
        isGroup: true,
        bgColor: "#d0ebff",
        indent: "8px",
      },
      { campo: "Vendas e serviços prestados", valor: dr.vendas_servicos_prestados_atual, indent: "24px" },
      { campo: "Subsídios à exploração", valor: dr.subsidios_exploracao_atual, indent: "24px" },
      { campo: "Outros rendimentos e ganhos", valor: dr.outros_rendimentos_atual, indent: "24px" },
      { campo: "Custo das mercadorias vendidas e das matérias consumidas", valor: dr.cmvmc_atual, indent: "24px" },
      { campo: "Fornecimentos e serviços externos", valor: dr.fornecimentos_servicos_externos_atual, indent: "24px" },
      { campo: "Gastos com o pessoal", valor: dr.gastos_com_pessoal_atual, indent: "24px" },
      { campo: "Outros gastos e perdas", valor: dr.outros_gastos_atual, indent: "24px" },
      {
        campo: "RESULTADO ANTES DE DEPRECIAÇÕES, GASTOS DE FINANCIAMENTO E IMPOSTOS",
        valor: null,
        isGroup: true,
        bgColor: "#d3f9d8",
        indent: "8px",
      },
      {
        campo: "Resultado antes de depreciações, gastos de financiamento e impostos",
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
      { campo: "Gastos/reversões de depreciação e de amortização", valor: dr.gastos_depreciacao_amortizacao_atual, indent: "24px" },
      {
        campo: "Imparidade de investimentos depreciáveis/amortizáveis (perdas/reversões)",
        valor: dr.imparidade_investimentos_depreciacao_atual,
        indent: "24px",
      },
      { campo: "Provisões (aumentos/reduções)", valor: dr.provisoes_imparidade_depreciacao_atual, indent: "24px" },
      { campo: "Aumentos/reduções de justo valor", valor: dr.aumentos_reducoes_justo_valor_atual, indent: "24px" },
      {
        campo: "RESULTADOS FINANCEIROS",
        valor: null,
        isGroup: true,
        bgColor: "#d0ebff",
        indent: "8px",
      },
      { campo: "Juros e rendimentos similares obtidos", valor: dr.juros_rendimentos_similares_atual, indent: "24px" },
      { campo: "Juros e gastos similares suportados", valor: dr.juros_gastos_similares_atual, indent: "24px" },
      {
        campo: "RESULTADO FINAL",
        valor: null,
        isGroup: true,
        bgColor: "#d0ebff",
        indent: "8px",
      },
      { campo: "Imposto sobre o rendimento do período", valor: dr.imposto_sobre_rendimento_atual, indent: "24px" },
      {
        campo: "Resultado líquido do período",
        valor: dr.resultado_liquido_periodo_atual,
        isTotal: true,
        bgColor: "#e7f5ff",
        indent: "24px",
      },
      { campo: "", valor: null, isSeparator: true },
    ];

    allRows.push(...drRows);
  });
  gridDR.updateGridOptions({ rowData: allRows });
}

function carregarAnosDR(anoParaSelecionar) {
  $.ajax({
    url: "/StartBoostV2/public/api/financeiro/?action=anos&tipo=dr",
    method: "GET",
    dataType: "json"
  }).done(function(data) {
    if (data.success) {
      const anos = data.data || [];
      const selectFiltro = document.getElementById("filtro-ano-dr");

      if (selectFiltro) {
        selectFiltro.innerHTML = '<option value="">-- Selecione um ano --</option>';

        anos.forEach((ano) => {
          const option = document.createElement("option");
          option.value = ano;
          option.textContent = ano;
          selectFiltro.appendChild(option);
        });

        // Selecionar o ano especificado ou o primeiro
        if (anoParaSelecionar && anos.includes(anoParaSelecionar)) {
          selectFiltro.value = anoParaSelecionar;
        } else if (anos.length > 0) {
          selectFiltro.value = anos[0];
        }

        // Disparar evento de mudança para carregar os dados
        selectFiltro.dispatchEvent(new Event('change'));
      }
    } else {
      showToast("Erro", data.message || "Não foi possível carregar os anos.", "error");
    }
  }).fail(function(xhr, status, error) {
    showToast("Erro", "Não foi possível carregar os anos.", "error");
  });
}

function filtrarDRPorAno() {
  const ano = document.getElementById("filtro-ano-dr").value;

  if (!ano) {
    loadDRData();
    return;
  }

  $.ajax({
    url: `/StartBoostV2/public/api/financeiro/?action=get&tipo=dr&ano=${ano}`,
    method: "GET",
    dataType: "json"
  }).done(function(data) {
    if (data.success) {
      if (gridDR) renderDRGrid(data.data);
    } else {
      showToast("Erro!", data.message, "error");
    }
  }).fail(function() {
    showToast("Erro!", "Não foi possível filtrar a DR.", "error");
  });
}

function eliminarDRAtual() {
  const ano = document.getElementById("filtro-ano-dr").value;

  if (!ano) {
    showToast("Atenção!", "Por favor, selecione um ano primeiro.", "warning");
    return;
  }

  showConfirm(
    "Tem a certeza?",
    `Todos os registos de DR do ano ${ano} serão eliminados permanentemente!`,
    () => {
      $.ajax({
        url: `/StartBoostV2/public/api/financeiro/?action=delete&tipo=dr&ano=${ano}`,
        method: "DELETE",
        dataType: "json",
        xhrFields: { withCredentials: true }
      }).done(function(data) {
        if (data.success) {
          showToast("Eliminado!", data.message, "success");
          document.getElementById("filtro-ano-dr").value = "";
          carregarAnosDR();
          loadDRData();
        } else {
          showToast("Erro!", data.message, "error");
        }
      }).fail(function() {
        showToast("Erro!", "Não foi possível eliminar a DR.", "error");
      });
    }
  );
}

function carregarPeriodosDR() {
  const select = document.getElementById("select-dr-periodo");
  if (!select) return;
  select.innerHTML = '<option value="">-- Selecione um período --</option>';

  $.ajax({
    url: "/StartBoostV2/public/api/financeiro/?action=anos&tipo=dr",
    method: "GET",
    dataType: "json"
  }).done(function(data) {
    if (data.success && data.data) {
      data.data.forEach((ano) => {
        const option = document.createElement("option");
        option.value = ano;
        option.textContent = ano;
        select.appendChild(option);
      });
    }
  }).fail(function(xhr, status, error) {
    showToast("Erro", "Não foi possível carregar os períodos.", "error");
  });
}

function carregarDRPorPeriodo() {
  const select = document.getElementById("select-dr-periodo");
  const exercicio = select.value;
  if (!exercicio) {
    const form = document.getElementById("form-editar-dr");
    if (form) {
      form.reset();
      const drIdInput = form.querySelector('[name="dr_id"]');
      if (drIdInput) drIdInput.remove();
    }
    return;
  }

  $.ajax({
    url: `/StartBoostV2/public/api/financeiro/?action=get&tipo=dr&ano=${exercicio}`,
    method: "GET",
    dataType: "json"
  }).done(function(data) {
    if (data.success && data.data && data.data.length > 0) {
      preencherFormularioDR(data.data[0]);
    } else {
      showToast("Erro", data.message || "Erro ao carregar DR.", "error");
    }
  }).fail(function(xhr, status, error) {
    showToast("Erro", "Erro ao carregar dados da DR.", "error");
  });
}

window.carregarDRPorPeriodo = carregarDRPorPeriodo;

function preencherFormularioDR(record) {
  const form = document.getElementById("form-editar-dr");
  if (!form) {
    return;
  }

  const setFieldValue = (name, value) => {
    const field = form.querySelector(`[name="${name}"]`);
    if (field) {
      field.value = value || "";
    } else {
    }
  };

  // Criar/atualizar dr_id
  let drIdInput = form.querySelector('[name="dr_id"]');
  if (!drIdInput) {
    drIdInput = document.createElement("input");
    drIdInput.type = "hidden";
    drIdInput.name = "dr_id";
    form.appendChild(drIdInput);
  }
  drIdInput.value = record.id;
  let empresaIdInput = form.querySelector('[name="empresa_id"]');
  if (!empresaIdInput) {
    empresaIdInput = document.createElement("input");
    empresaIdInput.type = "hidden";
    empresaIdInput.name = "empresa_id";
    form.appendChild(empresaIdInput);
  }
  empresaIdInput.value = record.empresa_id;
  let exercicioAtualInput = form.querySelector('[name="exercicio_atual"]');
  if (!exercicioAtualInput) {
    exercicioAtualInput = document.createElement("input");
    exercicioAtualInput.type = "hidden";
    exercicioAtualInput.name = "exercicio_atual";
    form.appendChild(exercicioAtualInput);
  }
  exercicioAtualInput.value = record.exercicio_atual;

  let exercicioAnteriorInput = form.querySelector('[name="exercicio_anterior"]');
  if (!exercicioAnteriorInput) {
    exercicioAnteriorInput = document.createElement("input");
    exercicioAnteriorInput.type = "hidden";
    exercicioAnteriorInput.name = "exercicio_anterior";
    form.appendChild(exercicioAnteriorInput);
  }
  exercicioAnteriorInput.value = record.exercicio_anterior || "";

  setFieldValue("vendas_atual", record.vendas_servicos_prestados_atual);
  setFieldValue("vendas_anterior", record.vendas_servicos_prestados_anterior);
  setFieldValue("subsidios_atual", record.subsidios_exploracao_atual);
  setFieldValue("subsidios_anterior", record.subsidios_exploracao_anterior);
  setFieldValue("outros_rendimentos_atual", record.outros_rendimentos_atual);
  setFieldValue("outros_rendimentos_anterior", record.outros_rendimentos_anterior);
  setFieldValue("cmvmc_atual", record.cmvmc_atual);
  setFieldValue("cmvmc_anterior", record.cmvmc_anterior);
  setFieldValue("fse_atual", record.fornecimentos_servicos_externos_atual);
  setFieldValue("fse_anterior", record.fornecimentos_servicos_externos_anterior);
  setFieldValue("gastos_pessoal_atual", record.gastos_com_pessoal_atual);
  setFieldValue("gastos_pessoal_anterior", record.gastos_com_pessoal_anterior);
  setFieldValue("outros_gastos_atual", record.outros_gastos_atual);
  setFieldValue("outros_gastos_anterior", record.outros_gastos_anterior);
  setFieldValue("ebitda_atual", record.ebitda_atual);
  setFieldValue("ebitda_anterior", record.ebitda_anterior);
  setFieldValue("depreciacao_atual", record.gastos_depreciacao_amortizacao_atual);
  setFieldValue("depreciacao_anterior", record.gastos_depreciacao_amortizacao_anterior);
  setFieldValue("imparidade_atual", record.imparidade_investimentos_depreciacao_atual);
  setFieldValue("imparidade_anterior", record.imparidade_investimentos_depreciacao_anterior);
  setFieldValue("provisoes_atual", record.provisoes_imparidade_depreciacao_atual);
  setFieldValue("provisoes_anterior", record.provisoes_imparidade_depreciacao_anterior);
  setFieldValue("justo_valor_atual", record.aumentos_reducoes_justo_valor_atual);
  setFieldValue("justo_valor_anterior", record.aumentos_reducoes_justo_valor_anterior);
  setFieldValue("juros_rendimentos_atual", record.juros_rendimentos_similares_atual);
  setFieldValue("juros_rendimentos_anterior", record.juros_rendimentos_similares_anterior);
  setFieldValue("juros_gastos_atual", record.juros_gastos_similares_atual);
  setFieldValue("juros_gastos_anterior", record.juros_gastos_similares_anterior);
  setFieldValue("imposto_atual", record.imposto_sobre_rendimento_atual);
  setFieldValue("imposto_anterior", record.imposto_sobre_rendimento_anterior);
  setFieldValue("resultado_liquido_atual", record.resultado_liquido_periodo_atual);
  setFieldValue("resultado_liquido_anterior", record.resultado_liquido_periodo_anterior);
}

function abrirModalEditarDR() {
  const modalElement = document.getElementById("modal-editar-dr");
  if (!modalElement) {
    alert("Erro: Modal não encontrado!");
    return;
  }

  carregarPeriodosDR();
  showModal("modal-editar-dr");
}

window.abrirModalEditarDR = abrirModalEditarDR;

function pesquisarDR(searchText) {
  if (gridDR) {
    gridDR.setGridOption("quickFilterText", searchText);
  }
}

document.addEventListener("DOMContentLoaded", function () {
  initDRGrid();
  loadDRData();
  carregarPeriodosDR();
});
