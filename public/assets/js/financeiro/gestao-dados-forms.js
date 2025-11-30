
function setupFormHandlers() {
  const formBalanco = document.getElementById("form-balanco");
  if (formBalanco) {
    formBalanco.addEventListener("submit", function (e) {
      e.preventDefault();

      const formData = new FormData(this);
      const balancoId = formData.get("balanco_id");

      // Converter FormData para JSON sempre
      const jsonData = {};
      for (let [key, value] of formData.entries()) {
        // Ignorar ficheiro PDF por enquanto (não suportado via JSON)
        if (key !== 'ficheiro_pdf') {
          jsonData[key] = value;
        }
      }

      if (balancoId) {
        jsonData.id = balancoId;
      }

      const action = balancoId ? "update" : "create";
      const url = `/StartBoostV2/public/api/financeiro/?action=${action}&tipo=balanco`;

      $.ajax({
        url: url,
        method: "POST",
        dataType: "json",
        contentType: "application/json",
        data: JSON.stringify(jsonData)
      }).done(function(result) {
        if (result.success) {
          hideModal("modal-balanco");
          showToast(
            balancoId ? "Balanço atualizado!" : "Balanço adicionado!",
            "Os dados foram guardados com sucesso.",
            "success"
          );

          // Capturar o ano do balanço criado/editado
          const anoBalanco = jsonData.exercicio_atual;

          formBalanco.reset();
          const balancoIdInput = document.querySelector('[name="balanco_id"]');
          if (balancoIdInput) balancoIdInput.remove();

          document.querySelector("#modal-balanco .modal-title").textContent = "Adicionar Balanço";

          // Recarregar anos e selecionar o ano do balanço criado/editado
          if (typeof carregarAnosBalanco === 'function') carregarAnosBalanco(anoBalanco);
          if (gridBalanco) loadBalancoData();
        } else {
          showToast("Erro", result.message || "Erro ao guardar balanço.", "error");
        }
      }).fail(function(xhr, status, error) {
        showToast("Erro de conexão", "Não foi possível comunicar com o servidor: " + error, "error");
      });
    });
  }

  const formEditarBalanco = document.getElementById("form-editar-balanco");
  if (formEditarBalanco) {
    formEditarBalanco.addEventListener("submit", function (e) {
      e.preventDefault();

      const formData = new FormData(this);
      const id = formData.get("id");

      const jsonData = {};
      for (let [key, value] of formData.entries()) {
        jsonData[key] = value;
      }

      $.ajax({
        url: `/StartBoostV2/public/api/financeiro/?action=update&tipo=balanco`,
        method: "POST",
        dataType: "json",
        contentType: "application/json",
        data: JSON.stringify(jsonData)
      }).done(function(result) {
        if (result.success) {
          hideModal("modal-editar-balanco");
          showToast("Balanço atualizado!", "Os dados foram guardados com sucesso.", "success");

          // Capturar o ano do balanço editado
          const anoBalanco = jsonData.exercicio_atual;

          formEditarBalanco.reset();

          // Recarregar anos e selecionar o ano do balanço editado
          if (typeof carregarAnosBalanco === 'function') carregarAnosBalanco(anoBalanco);
          if (gridBalanco) loadBalancoData();
        } else {
          showToast("Erro", result.message || "Erro ao atualizar balanço.", "error");
        }
      }).fail(function(xhr, status, error) {
        showToast("Erro de conexão", "Não foi possível comunicar com o servidor.", "error");
      });
    });
  }

  const formDR = document.getElementById("form-dr");
  if (formDR) {
    formDR.addEventListener("submit", function (e) {
      e.preventDefault();

      const formData = new FormData(this);
      const jsonData = {};
      formData.forEach((value, key) => {
        jsonData[key] = value;
      });
      // Mapear nomes abreviados do HTML para nomes completos do PHP
      const mappedData = {
        empresa_id: jsonData.empresa_id,
        exercicio_atual: jsonData.exercicio_atual,
        exercicio_anterior: jsonData.exercicio_anterior,
        nif: jsonData.nif || "",

        // Rendimentos e Gastos
        vendas_servicos_prestados_atual: jsonData.vendas_atual || 0,
        vendas_servicos_prestados_anterior: jsonData.vendas_anterior || 0,
        subsidios_exploracao_atual: jsonData.subsidios_atual || 0,
        subsidios_exploracao_anterior: jsonData.subsidios_anterior || 0,
        outros_rendimentos_atual: jsonData.outros_rendimentos_atual || 0,
        outros_rendimentos_anterior: jsonData.outros_rendimentos_anterior || 0,
        cmvmc_atual: jsonData.cmvmc_atual || 0,
        cmvmc_anterior: jsonData.cmvmc_anterior || 0,
        fornecimentos_servicos_externos_atual: jsonData.fse_atual || 0,
        fornecimentos_servicos_externos_anterior: jsonData.fse_anterior || 0,
        gastos_com_pessoal_atual: jsonData.gastos_pessoal_atual || 0,
        gastos_com_pessoal_anterior: jsonData.gastos_pessoal_anterior || 0,
        outros_gastos_atual: jsonData.outros_gastos_atual || 0,
        outros_gastos_anterior: jsonData.outros_gastos_anterior || 0,

        // Depreciações e amortizações
        gastos_depreciacao_amortizacao_atual: jsonData.depreciacao_atual || 0,
        gastos_depreciacao_amortizacao_anterior: jsonData.depreciacao_anterior || 0,
        imparidade_investimentos_depreciacao_atual: jsonData.imparidade_atual || 0,
        imparidade_investimentos_depreciacao_anterior: jsonData.imparidade_anterior || 0,
        provisoes_imparidade_depreciacao_atual: jsonData.provisoes_atual || 0,
        provisoes_imparidade_depreciacao_anterior: jsonData.provisoes_anterior || 0,
        aumentos_reducoes_justo_valor_atual: jsonData.justo_valor_atual || 0,
        aumentos_reducoes_justo_valor_anterior: jsonData.justo_valor_anterior || 0,

        // EBITDA
        ebitda_atual: jsonData.ebitda_atual || 0,
        ebitda_anterior: jsonData.ebitda_anterior || 0,

        // Juros
        juros_rendimentos_similares_atual: jsonData.juros_rendimentos_atual || 0,
        juros_rendimentos_similares_anterior: jsonData.juros_rendimentos_anterior || 0,
        juros_gastos_similares_atual: jsonData.juros_gastos_atual || 0,
        juros_gastos_similares_anterior: jsonData.juros_gastos_anterior || 0,

        // Imposto e Resultado
        imposto_sobre_rendimento_atual: jsonData.imposto_atual || 0,
        imposto_sobre_rendimento_anterior: jsonData.imposto_anterior || 0,
        resultado_liquido_periodo_atual: jsonData.resultado_liquido_atual || 0,
        resultado_liquido_periodo_anterior: jsonData.resultado_liquido_anterior || 0
      };
      $.ajax({
        url: "/StartBoostV2/public/api/financeiro/?action=create&tipo=dr",
        method: "POST",
        dataType: "json",
        contentType: "application/json",
        data: JSON.stringify(mappedData)
      }).done(function(result) {
        if (result.success) {
          hideModal("modal-dr");
          showToast("DR adicionada!", "Os dados foram guardados com sucesso.", "success");

          // Capturar o ano da DR criada
          const anoDR = jsonData.exercicio_atual;

          formDR.reset();

          // Recarregar anos e selecionar o ano da DR criada
          if (typeof carregarAnosDR === 'function') carregarAnosDR(anoDR);
          if (gridDR) loadDRData();
        } else {
          showToast("Erro", result.message || "Erro ao guardar DR.", "error");
        }
      }).fail(function(xhr, status, error) {
        showToast("Erro de conexão", "Não foi possível comunicar com o servidor: " + error, "error");
      });
    });
  }

  const formEditarDR = document.getElementById("form-editar-dr");
  if (formEditarDR) {
    formEditarDR.addEventListener("submit", function (e) {
      e.preventDefault();

      const formData = new FormData(this);
      const drId = formData.get("dr_id");

      if (!drId) {
        showToast("Erro", "ID da DR não encontrado.", "error");
        return;
      }

      const jsonData = {};
      for (let [key, value] of formData.entries()) {
        jsonData[key] = value;
      }
      // Mapear nomes abreviados do HTML para nomes completos do PHP
      const mappedData = {
        dr_id: drId,
        empresa_id: jsonData.empresa_id,
        exercicio_atual: jsonData.exercicio_atual,
        exercicio_anterior: jsonData.exercicio_anterior,
        nif: jsonData.nif || "",

        // Rendimentos e Gastos
        vendas_servicos_prestados_atual: jsonData.vendas_atual || 0,
        vendas_servicos_prestados_anterior: jsonData.vendas_anterior || 0,
        subsidios_exploracao_atual: jsonData.subsidios_atual || 0,
        subsidios_exploracao_anterior: jsonData.subsidios_anterior || 0,
        outros_rendimentos_atual: jsonData.outros_rendimentos_atual || 0,
        outros_rendimentos_anterior: jsonData.outros_rendimentos_anterior || 0,
        cmvmc_atual: jsonData.cmvmc_atual || 0,
        cmvmc_anterior: jsonData.cmvmc_anterior || 0,
        fornecimentos_servicos_externos_atual: jsonData.fse_atual || 0,
        fornecimentos_servicos_externos_anterior: jsonData.fse_anterior || 0,
        gastos_com_pessoal_atual: jsonData.gastos_pessoal_atual || 0,
        gastos_com_pessoal_anterior: jsonData.gastos_pessoal_anterior || 0,
        outros_gastos_atual: jsonData.outros_gastos_atual || 0,
        outros_gastos_anterior: jsonData.outros_gastos_anterior || 0,

        // Depreciações e amortizações
        gastos_depreciacao_amortizacao_atual: jsonData.depreciacao_atual || 0,
        gastos_depreciacao_amortizacao_anterior: jsonData.depreciacao_anterior || 0,
        imparidade_investimentos_depreciacao_atual: jsonData.imparidade_atual || 0,
        imparidade_investimentos_depreciacao_anterior: jsonData.imparidade_anterior || 0,
        provisoes_imparidade_depreciacao_atual: jsonData.provisoes_atual || 0,
        provisoes_imparidade_depreciacao_anterior: jsonData.provisoes_anterior || 0,
        aumentos_reducoes_justo_valor_atual: jsonData.justo_valor_atual || 0,
        aumentos_reducoes_justo_valor_anterior: jsonData.justo_valor_anterior || 0,

        ebitda_atual: jsonData.ebitda_atual || 0,
        ebitda_anterior: jsonData.ebitda_anterior || 0,

        // Juros
        juros_rendimentos_similares_atual: jsonData.juros_rendimentos_atual || 0,
        juros_rendimentos_similares_anterior: jsonData.juros_rendimentos_anterior || 0,
        juros_gastos_similares_atual: jsonData.juros_gastos_atual || 0,
        juros_gastos_similares_anterior: jsonData.juros_gastos_anterior || 0,

        // Imposto e Resultado
        imposto_sobre_rendimento_atual: jsonData.imposto_atual || 0,
        imposto_sobre_rendimento_anterior: jsonData.imposto_anterior || 0,
        resultado_liquido_periodo_atual: jsonData.resultado_liquido_atual || 0,
        resultado_liquido_periodo_anterior: jsonData.resultado_liquido_anterior || 0
      };
      $.ajax({
        url: "/StartBoostV2/public/api/financeiro/?action=update&tipo=dr",
        method: "POST",
        dataType: "json",
        contentType: "application/json",
        data: JSON.stringify(mappedData)
      }).done(function(result) {
        if (result.success) {
          hideModal("modal-editar-dr");
          showToast("DR atualizada!", "Os dados foram guardados com sucesso.", "success");

          // Capturar o ano da DR editada
          const anoDR = jsonData.exercicio_atual;

          formEditarDR.reset();
          const drIdInput = formEditarDR.querySelector('[name="dr_id"]');
          if (drIdInput) drIdInput.remove();

          // Recarregar anos e selecionar o ano da DR editada
          if (typeof carregarAnosDR === 'function') carregarAnosDR(anoDR);
          if (gridDR) loadDRData();
        } else {
          showToast("Erro", result.message || "Erro ao atualizar DR.", "error");
        }
      }).fail(function(xhr, status, error) {
        showToast("Erro de conexão", "Não foi possível comunicar com o servidor: " + error, "error");
      });
    });
  }
}

function deleteBalanco(id) {
  showConfirm(
    "Tem certeza?",
    "Esta ação não pode ser revertida!",
    () => {
      $.ajax({
        url: `/StartBoostV2/public/api/financeiro/?action=delete&tipo=balanco&id=${id}`,
        method: "DELETE",
        dataType: "json"
      }).done(function(data) {
          if (data.success) {
            showToast("Eliminado!", "O registo foi eliminado.", "success");
            loadBalancoData();
          } else {
            showToast("Erro!", data.message, "error");
          }
      }).fail(function() {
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
      $.ajax({
        url: `/StartBoostV2/public/api/financeiro/?action=delete&tipo=dr&id=${id}`,
        method: "DELETE",
        dataType: "json"
      }).done(function(data) {
          if (data.success) {
            showToast("Eliminado!", "O registo foi eliminado.", "success");
            loadDRData();
          } else {
            showToast("Erro!", data.message, "error");
          }
      }).fail(function() {
          showToast("Erro!", "Não foi possível eliminar o registo.", "error");
      });
    }
  );
}
