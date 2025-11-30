function carregarAnosBalanco(anoParaSelecionar) {
  $.ajax({
    url: "/StartBoostV2/public/api/financeiro/?action=anos&tipo=balanco",
    method: "GET",
    dataType: "json"
  }).done(function(data) {
    if (data.success && data.data && data.data.length > 0) {
      const select = document.getElementById("filtro-ano-balanco");
      if (select) {
        select.innerHTML = '<option value="" disabled>Selecionar ano...</option>';

        data.data.forEach((ano) => {
          const option = document.createElement("option");
          option.value = ano;
          option.textContent = ano;
          select.appendChild(option);
        });

        // Selecionar o ano especificado ou o primeiro
        const anoASelecionar = anoParaSelecionar || data.data[0];
        select.value = anoASelecionar;
        filtrarBalancoPorAno();
      }
    }
  }).fail(function() {});
}

function filtrarBalancoPorAno() {
  const anoSelecionado = document.getElementById("filtro-ano-balanco").value;

  let url = "/StartBoostV2/public/api/financeiro/?action=get&tipo=balanco";
  if (anoSelecionado) {
    url += `&ano=${anoSelecionado}`;
  }

  $.ajax({
    url: url,
    method: "GET",
    dataType: "json"
  }).done(function(data) {
    if (data.success) {
      const linhas = transformarBalancosEmLinhas(data.data);
      gridBalanco.updateGridOptions({ rowData: linhas });
    } else {
      showToast("Erro ao filtrar dados", data.message || "Erro desconhecido", "error");
    }
  }).fail(function() {
    showToast("Erro de conexão", "Não foi possível filtrar os dados.", "error");
  });
}

function eliminarBalancoAtual() {
  const anoSelecionado = document.getElementById("filtro-ano-balanco").value;

  if (!anoSelecionado) {
    showToast("Selecione um ano", "Por favor, selecione um ano no filtro para eliminar o balanço correspondente.", "warning");
    return;
  }

  showConfirm(
    "Tem certeza?",
    `Vai eliminar TODOS os registos do balanço do ano ${anoSelecionado}. Esta ação não pode ser revertida!`,
    () => {
      $.ajax({
        url: `/StartBoostV2/public/api/financeiro/?action=delete&tipo=balanco&ano=${anoSelecionado}`,
        method: "DELETE",
        dataType: "json",
        xhrFields: { withCredentials: true }
      }).done(function(data) {
        if (data.success) {
          showToast("Eliminado!", `O balanço do ano ${anoSelecionado} foi eliminado com sucesso.`, "success");

          // Recarregar anos primeiro, depois limpar o select e recarregar dados
          carregarAnosBalanco();
          document.getElementById("filtro-ano-balanco").value = "";

          // Limpar a grid
          if (gridBalanco) {
            const api = gridBalanco.api || gridBalanco;
            api.setGridOption('rowData', []);
          }
        } else {
          showToast("Erro!", data.message, "error");
        }
      }).fail(function(xhr, status, error) {
        showToast("Erro!", error || "Não foi possível eliminar o balanço.", "error");
      });
    }
  );
}

function initBalancoGrid() {
  const gridDiv = document.querySelector("#grid-balanco");
  if (!gridDiv) {
    return;
  }
  // Garantir altura mínima
  if (!gridDiv.style.height) {
    gridDiv.style.height = '600px';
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
    onGridReady: () => {
      loadBalancoData();
      carregarAnosBalanco();
    },
  };

  gridBalanco = agGrid.createGrid(gridDiv, gridOptions);
}

function loadBalancoData() {
  const loader = document.getElementById('loading-balanco');
  const grid = document.getElementById('grid-balanco');

  if (loader) loader.style.display = 'block';
  if (grid) grid.style.display = 'none';

  $.ajax({
    url: "/StartBoostV2/public/api/financeiro/?action=get&tipo=balanco",
    method: "GET",
    dataType: "json"
  }).done(function(data) {
      if (loader) loader.style.display = 'none';
      if (grid) grid.style.display = 'block';

      if (data.success && gridBalanco) {
        const linhas = transformarBalancosEmLinhas(data.data);
        // Workaround AG Grid v34 - limpar e recarregar
        const api = gridBalanco.api || gridBalanco;
        api.setGridOption('rowData', []);

        setTimeout(() => {
          api.setGridOption('rowData', linhas);
        }, 50);
      } else {
        showToast("Erro ao carregar dados", data.message || "Erro desconhecido", "error");
      }
  }).fail(function(xhr, status, error) {
      if (loader) loader.style.display = 'none';
      if (grid) grid.style.display = 'block';
      showToast("Erro de conexão", "Não foi possível carregar os dados do balanço.", "error");
  });
}

function transformarBalancosEmLinhas(balancos) {
  const linhas = [];

  balancos.forEach((balanco) => {
    const exercicio = balanco.exercicio_atual;

    linhas.push(
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Não Corrente",
        descricao: "Ativos Fixos Tangíveis",
        valor_atual: parseFloat(balanco.ativo_nao_corrente_aft_atual || 0),
        valor_anterior: parseFloat(balanco.ativo_nao_corrente_aft_anterior || 0),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Não Corrente",
        descricao: "Ativos Intangíveis",
        valor_atual: parseFloat(balanco.ativo_nao_corrente_ai_atual || 0),
        valor_anterior: parseFloat(balanco.ativo_nao_corrente_ai_anterior || 0),
      }
    );

    linhas.push(
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Corrente",
        descricao: "Clientes",
        valor_atual: parseFloat(balanco.ativo_corrente_clientes_atual || 0),
        valor_anterior: parseFloat(balanco.ativo_corrente_clientes_anterior || 0),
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
        descricao: "Diferimentos",
        valor_atual: parseFloat(balanco.ativo_corrente_diferimentos_atual || 0),
        valor_anterior: parseFloat(balanco.ativo_corrente_diferimentos_anterior || 0),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Ativo",
        subtipo: "Corrente",
        descricao: "Caixa e Depósitos Bancários",
        valor_atual: parseFloat(balanco.ativo_corrente_caixa_depositos_atual || 0),
        valor_anterior: parseFloat(balanco.ativo_corrente_caixa_depositos_anterior || 0),
      }
    );

    linhas.push(
      {
        exercicio_atual: exercicio,
        tipo: "Capital Próprio",
        subtipo: "Capital",
        descricao: "Capital Realizado",
        valor_atual: parseFloat(balanco.capital_proprio_capital_realizado_atual || 0),
        valor_anterior: parseFloat(balanco.capital_proprio_capital_realizado_anterior || 0),
      },
      {
        exercicio_atual: exercicio,
        tipo: "Capital Próprio",
        subtipo: "Resultados",
        descricao: "Resultado Líquido do Período",
        valor_atual: parseFloat(balanco.capital_proprio_resultado_liquido_periodo_atual || 0),
        valor_anterior: parseFloat(balanco.capital_proprio_resultado_liquido_periodo_anterior || 0),
      }
    );

    linhas.push({
      exercicio_atual: exercicio,
      tipo: "Passivo",
      subtipo: "Não Corrente",
      descricao: "Financiamentos Obtidos",
      valor_atual: parseFloat(balanco.passivo_nao_corrente_financiamentos_obtidos_atual || 0),
      valor_anterior: parseFloat(balanco.passivo_nao_corrente_financiamentos_obtidos_anterior || 0),
    });

    linhas.push({
      exercicio_atual: exercicio,
      tipo: "Passivo",
      subtipo: "Corrente",
      descricao: "Fornecedores",
      valor_atual: parseFloat(balanco.passivo_corrente_fornecedores_atual || 0),
      valor_anterior: parseFloat(balanco.passivo_corrente_fornecedores_anterior || 0),
    });
  });

  return linhas;
}

function resetarModalBalanco() {
  const selector = document.getElementById("balanco-periodo-selector");
  if (selector) selector.style.display = "none";

  const modalTitle = document.querySelector("#modal-balanco .modal-title");
  if (modalTitle) modalTitle.textContent = "Adicionar Balanço";

  const form = document.getElementById("form-balanco");
  if (form) {
    form.reset();
    const balancoIdInput = form.querySelector('[name="balanco_id"]');
    if (balancoIdInput) balancoIdInput.remove();
  }
}

window.resetarModalBalanco = resetarModalBalanco;

function carregarPeriodosBalanco() {
  $.ajax({
    url: "/StartBoostV2/public/api/financeiro/?action=anos&tipo=balanco",
    method: "GET",
    dataType: "json"
  }).done(function(data) {
      if (data.success && data.data) {
        const select = document.getElementById("select-periodo-balanco-editar");
        if (!select) return;

        select.innerHTML = '<option value="">Selecione um período...</option>';
        data.data.forEach((item) => {
          const option = document.createElement("option");
          option.value = item;
          option.textContent = item;
          select.appendChild(option);
        });
      }
  }).fail(function() {});
}

function carregarBalancoPorPeriodo() {
  const select = document.getElementById("select-periodo-balanco-editar");
  const exercicio = select.value;

  if (!exercicio) {
    const form = document.getElementById("form-editar-balanco");
    if (form) {
      form.reset();
      const balancoIdInput = form.querySelector('[name="id"]');
      if (balancoIdInput) balancoIdInput.remove();
    }
    return;
  }

  $.ajax({
    url: `/StartBoostV2/public/api/financeiro/?action=get&tipo=balanco&ano=${exercicio}`,
    method: "GET",
    dataType: "json"
  }).done(function(data) {
      if (data.success && data.data && data.data.length > 0) {
        preencherFormularioBalanco(data.data[0]);
      } else {
        showToast("Erro", data.message || "Erro ao carregar balanço.", "error");
      }
  }).fail(function() {
      showToast("Erro", "Erro ao carregar dados do balanço.", "error");
  });
}

function preencherFormularioBalanco(record) {
  const form = document.getElementById("form-editar-balanco");
  if (!form) return;

  const setFieldValue = (name, value) => {
    const field = form.querySelector(`[name="${name}"]`);
    if (field) field.value = value || "";
  };

  let balancoIdInput = form.querySelector('[name="id"]');
  if (!balancoIdInput) {
    balancoIdInput = document.createElement("input");
    balancoIdInput.type = "hidden";
    balancoIdInput.name = "id";
    form.appendChild(balancoIdInput);
  }
  balancoIdInput.value = record.id;

  // Preencher exercícios
  setFieldValue("exercicio_atual", record.exercicio_atual);
  setFieldValue("exercicio_anterior", record.exercicio_anterior);

  setFieldValue("ativo_nao_corrente_aft_atual", record.ativo_nao_corrente_aft_atual);
  setFieldValue("ativo_nao_corrente_aft_anterior", record.ativo_nao_corrente_aft_anterior);
  setFieldValue("ativo_nao_corrente_ai_atual", record.ativo_nao_corrente_ai_atual);
  setFieldValue("ativo_nao_corrente_ai_anterior", record.ativo_nao_corrente_ai_anterior);
  setFieldValue("ativo_corrente_clientes_atual", record.ativo_corrente_clientes_atual);
  setFieldValue("ativo_corrente_clientes_anterior", record.ativo_corrente_clientes_anterior);
  setFieldValue("ativo_corrente_estado_atual", record.ativo_corrente_estado_atual);
  setFieldValue("ativo_corrente_estado_anterior", record.ativo_corrente_estado_anterior);
  setFieldValue("ativo_corrente_diferimentos_atual", record.ativo_corrente_diferimentos_atual);
  setFieldValue("ativo_corrente_diferimentos_anterior", record.ativo_corrente_diferimentos_anterior);
  setFieldValue("ativo_corrente_caixa_depositos_atual", record.ativo_corrente_caixa_depositos_atual);
  setFieldValue("ativo_corrente_caixa_depositos_anterior", record.ativo_corrente_caixa_depositos_anterior);
  setFieldValue("capital_proprio_capital_realizado_atual", record.capital_proprio_capital_realizado_atual);
  setFieldValue("capital_proprio_capital_realizado_anterior", record.capital_proprio_capital_realizado_anterior);
  setFieldValue("capital_proprio_resultado_liquido_periodo_atual", record.capital_proprio_resultado_liquido_periodo_atual);
  setFieldValue("capital_proprio_resultado_liquido_periodo_anterior", record.capital_proprio_resultado_liquido_periodo_anterior);
  setFieldValue("passivo_nao_corrente_financiamentos_obtidos_atual", record.passivo_nao_corrente_financiamentos_obtidos_atual);
  setFieldValue("passivo_nao_corrente_financiamentos_obtidos_anterior", record.passivo_nao_corrente_financiamentos_obtidos_anterior);
  setFieldValue("passivo_corrente_fornecedores_atual", record.passivo_corrente_fornecedores_atual);
  setFieldValue("passivo_corrente_fornecedores_anterior", record.passivo_corrente_fornecedores_anterior);
}

function abrirModalEditarBalanco() {
  carregarPeriodosBalanco();
  showModal("modal-editar-balanco");
}

window.abrirModalEditarBalanco = abrirModalEditarBalanco;

function pesquisarBalanco(searchText) {
  if (gridBalanco) {
    gridBalanco.setGridOption("quickFilterText", searchText);
  }
}
