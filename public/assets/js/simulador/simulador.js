// Função principal de cálculo
function calcularSimulacao() {
    let dados = {
        op: 1,
        conta_7: parseFloat($('#conta7').val()) || 0,
        conta_79: parseFloat($('#conta79').val()) || 0,
        conta_61: parseFloat($('#conta61').val()) || 0,
        conta_62: parseFloat($('#conta62').val()) || 0,
        conta_63: parseFloat($('#conta63').val()) || 0,
        conta_69: parseFloat($('#conta69').val()) || 0,
        valor_vendas_base: parseFloat($('#valorVendasBase').val()) || 0,
        valor_compras_base: parseFloat($('#valorComprasBase').val()) || 0,
        taxa_iva: parseFloat($('#taxaIva').val()) || 0,
        artigo_41b: $('#artigo41b').is(':checked') ? 1 : 0
    };

    if (!dados.conta_7 || !dados.conta_61 || !dados.conta_62 || !dados.conta_63 ||
        !dados.valor_vendas_base || !dados.valor_compras_base || !dados.taxa_iva) {
        alerta('error', 'Preencha todos os campos obrigatórios.');
        return;
    }

    $.ajax({
        url: "/StartBoostV2/app/controllers/SimuladorController.php",
        method: "POST",
        data: dados,
        dataType: 'json'
    })
    .done(function(response) {
        if (response.erro || response.success === false) {
            alerta('error', response.erro || response.message || 'Erro ao processar simulação');
            return;
        }
        if (response.sucesso) {
            alerta('success', 'Simulação calculada com sucesso!');
        }
        mostrarResultados(response);
        setTimeout(listarSimulacoes, 500);
    })
    .fail(function(error) {
        alerta('error', 'Erro ao processar a simulação');
    });
}

// Função para mostrar os resultados
function mostrarResultados(resultado) {

    if (!resultado || (!resultado.sucesso && !resultado.total_rendimentos)) {
        alerta('error', 'Não foi possível calcular os resultados');
        return;
    }

    let beneficioTexto = resultado.artigo_41b == 1 ? 'Com Artigo 41º-B' : 'Taxa Normal (21%)';
    let poupancaRow = resultado.artigo_41b == 1 ? `
        <tr>
            <td>Poupança Fiscal</td>
            <td class="text-end text-success">€ ${resultado.poupanca_fiscal}</td>
        </tr>
    ` : '';

    let ivaStatus = parseFloat(resultado.iva_entregar_recuperar.replace(',', '.')) >= 0 ? 'a Entregar' : 'a Recuperar';
    let ivaColor = parseFloat(resultado.iva_entregar_recuperar.replace(',', '.')) >= 0 ? 'text-red' : 'text-green';

    $('#resultados').html(`
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Resultados da Simulação</h3>
            </div>
            <div class="card-body">
                <!-- Resultados aqui -->
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="mb-3">RAI e IRC</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <td>Total Rendimentos</td>
                                    <td class="text-end text-green">€ ${resultado.total_rendimentos}</td>
                                </tr>
                                <tr>
                                    <td>Total Gastos</td>
                                    <td class="text-end text-red">€ ${resultado.total_gastos}</td>
                                </tr>
                                <tr>
                                    <td>RAI</td>
                                    <td class="text-end">€ ${resultado.rai}</td>
                                </tr>
                                <tr>
                                    <td>IRC (${beneficioTexto})</td>
                                    <td class="text-end">€ ${resultado.irc}</td>
                                </tr>
                                <tr>
                                    <td>Taxa Efetiva</td>
                                    <td class="text-end">${resultado.taxa_efetiva}%</td>
                                </tr>
                                ${poupancaRow}
                            </table>
                        </div>

                        <h5 class="mb-3 mt-4">IVA</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <td>IVA Liquidado</td>
                                    <td class="text-end">€ ${resultado.iva_liquidado}</td>
                                </tr>
                                <tr>
                                    <td>IVA Dedutível</td>
                                    <td class="text-end">€ ${resultado.iva_dedutivel}</td>
                                </tr>
                                <tr>
                                    <td>IVA ${ivaStatus}</td>
                                    <td class="text-end ${ivaColor}">€ ${resultado.iva_entregar_recuperar}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="button" class="btn btn-success" onclick="exportarCSV(${resultado.simulacao_id})">
                    Exportar CSV
                </button>
            </div>
        </div>
    `);
}

// Função para exportar CSV
function exportarCSV(simulacao_id) {
    if (!simulacao_id) {
        alerta('error', 'ID da simulação não encontrado.');
        return;
    }

    window.location.href = "/StartBoostV2/app/controllers/SimuladorController.php?op=3&simulacao_id=" + simulacao_id;
    alerta('success', 'Ficheiro CSV exportado com sucesso!');
}

// Função para configurar o Select2 de IVA
function configurarSelectIva() {
    $('#taxaIva').select2({
        placeholder: 'Selecione a taxa de IVA',
        allowClear: true,
        language: {
            noResults: function() {
                return "Nenhum resultado encontrado";
            },
            searching: function() {
                return "Procurando...";
            }
        }
    });
}

// Função para listar simulações anteriores
function listarSimulacoes() {
    $.ajax({
        url: "/StartBoostV2/app/controllers/SimuladorController.php",
        method: "POST",
        data: { op: 2 },
        dataType: 'json'
    })
    .done(function(response) {

        // Verificar se há erro
        if (response.erro || response.success === false) {
            $('#simulacoesAnteriores').html('<p class="text-danger">Erro ao carregar simulações: ' + (response.erro || response.message) + '</p>');
            return;
        }

        let simulacoes = response.dados || [];

        // Verificar se simulacoes é array
        if (!Array.isArray(simulacoes)) {
            $('#simulacoesAnteriores').html('<p class="text-warning">Formato de dados inválido</p>');
            return;
        }

        if (simulacoes.length === 0) {
            $('#simulacoesAnteriores').html('<p>Nenhuma simulação encontrada</p>');
            return;
        }

        let html = `
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">Simulações Anteriores</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="tabelaSimulacoes">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>RAI</th>
                                    <th>IRC</th>
                                    <th>IVA</th>
                                    <th>Artigo 41º-B</th>
                                </tr>
                            </thead>
                            <tbody>
        `;

        simulacoes.forEach(function(sim) {
            html += `
                <tr>
                    <td>${sim.created_at || sim.data_simulacao}</td>
                    <td>€ ${sim.rai}</td>
                    <td>€ ${sim.irc}</td>
                    <td>€ ${sim.iva_entregar_recuperar}</td>
                    <td>${parseInt(sim.artigo_41b) === 1 ? 'Sim' : 'Não'}</td>
                </tr>
            `;
        });

        html += `
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;

        $('#simulacoesAnteriores').html(html);
    })
    .fail(function(error) {
        $('#simulacoesAnteriores').html('<p>Erro ao carregar simulações</p>');
    });
}

// Função para mostrar alertas
function alerta(icon, msg) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: icon,
            text: msg,
            toast: false,
            position: 'center',
            showConfirmButton: true,
            timer: icon === 'success' ? 3000 : undefined,
            timerProgressBar: true
        });
    } else {
        // Fallback para alert nativo se SweetAlert não estiver carregado
        alert(msg);
    }
}

// Inicialização
$(function() {
    $('#btnCalcular').on('click', calcularSimulacao);
    configurarSelectIva();
    listarSimulacoes();
});
