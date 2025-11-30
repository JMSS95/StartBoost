// calendario.js - Calendário Fiscal
let calendar;

function registarObrigacao() {
  let dados = new FormData();
  dados.append('titulo', $('#titulo').val());
  dados.append('descricao', $('#descricao').val());
  dados.append('tipoId', $('#tipoId').val());
  dados.append('dataVencimento', $('#dataVencimento').val());
  dados.append('horaVencimento', $('#horaVencimento').val());
  dados.append('periodicidade', $('#periodicidade').val());
  dados.append('observacoes', $('#observacoes').val());
  dados.append('op', 1);

  $.ajax({
    url: "src/model/modelCalendario.php",
    method: "POST",
    data: dados,
    contentType: false,
    processData: false,
    success: function (msg) {
      mostrarAlerta("success", msg);
      limparFormulario();
      listarObrigacoes();
      if (calendar) calendar.refetchEvents();
      atualizarEstatisticas();
    },
    error: function (jqXHR, textStatus) {
      mostrarAlerta("error", "Erro: " + textStatus);
    }
  });
}

function listarObrigacoes() {
  let dados = new FormData();
  dados.append('op', 2);

  $.ajax({
    url: "src/model/modelCalendario.php",
    method: "POST",
    data: dados,
    contentType: false,
    processData: false,
    success: function (msg) {
      $('#tabelaObrigacoes').html(msg);
    },
    error: function () {
      mostrarAlerta("error", "Erro ao carregar obrigações");
    }
  });
}

function removerObrigacao(id) {
  Swal.fire({
    title: 'Tem a certeza?',
    text: "Esta ação não pode ser revertida!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Sim, remover!',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      let dados = new FormData();
      dados.append('id', id);
      dados.append('op', 3);

      $.ajax({
        url: "src/model/modelCalendario.php",
        method: "POST",
        data: dados,
        contentType: false,
        processData: false,
        success: function (msg) {
          mostrarAlerta("success", msg);
          listarObrigacoes();
          if (calendar) calendar.refetchEvents();
          atualizarEstatisticas();
        }
      });
    }
  });
}

  function getDadosObrigacao(id) {
  let dados = new FormData();
  dados.append('id', id);
  dados.append('op', 4);

  $.ajax({
    url: "src/model/modelCalendario.php",
    method: "POST",
    data: dados,
    contentType: false,
    processData: false,
    dataType: 'json',
    success: function (obj) {
      $.ajax({
        url: "src/model/modelCalendario.php",
        method: "POST",
        data: { op: 6 }
      }).then(function(tiposOptions) {        // Build the edit form HTML
        const htmlContent = `
          <div class="mb-3">
            <label class="form-label">Título</label>
            <input id="swal-titulo-edit" class="form-control" value="${obj.titulo}">
          </div>
          <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea id="swal-descricao-edit" class="form-control">${obj.descricao || ''}</textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Tipo</label>
            <select class="form-select" id="swal-tipo-edit">${tiposOptions}</select>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Data Vencimento</label>
              <input type="date" class="form-control" id="swal-data-edit" value="${obj.data_vencimento}">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Hora</label>
              <input type="time" class="form-control" id="swal-hora-edit" value="${obj.hora_vencimento}">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" id="swal-estado-edit">
              <option value="pendente" ${obj.estado === 'pendente' ? 'selected' : ''}>Pendente</option>
              <option value="concluida" ${obj.estado === 'concluida' ? 'selected' : ''}>Concluída</option>
              <option value="em_atraso" ${obj.estado === 'em_atraso' ? 'selected' : ''}>Em Atraso</option>
            </select>
          </div>
        `;

        Swal.fire({
          title: 'Editar Obrigação',
          html: htmlContent,
            // Set selected options after the dialog is opened
          didOpen: () => {
            $('#swal-tipo-edit').val(obj.tipo_id);
          },
          showCancelButton: true,
          confirmButtonText: 'Guardar',
          cancelButtonText: 'Cancelar',
          preConfirm: () => {
            return {
              titulo: document.getElementById('swal-titulo-edit').value,
              descricao: document.getElementById('swal-descricao-edit').value,
              tipoId: document.getElementById('swal-tipo-edit').value,
              data: document.getElementById('swal-data-edit').value,
              hora: document.getElementById('swal-hora-edit').value,
              estado: document.getElementById('swal-estado-edit').value,
            }
          }
        }).then((result) => {
          if (result.isConfirmed) {
            guardarEdicao(id, result.value);
          }
        });
      });
    },
    error: function() {
      mostrarAlerta("error", "Erro ao carregar dados da obrigação.");
    }
  });
}

function guardarEdicao(id, dadosEditados) {
  let dados = new FormData();
  dados.append('id', id);
  dados.append('titulo', dadosEditados.titulo);
  dados.append('descricao', dadosEditados.descricao);
  dados.append('tipoId', dadosEditados.tipoId);
  dados.append('dataVencimento', dadosEditados.data);
  dados.append('horaVencimento', dadosEditados.hora);
  dados.append('estado', dadosEditados.estado);
  dados.append('op', 5);

  $.ajax({
    url: "src/model/modelCalendario.php",
    method: "POST",
    data: dados,
    contentType: false,
    processData: false,
    dataType: 'json',
    success: function (response) {
      if(response.success) {
        mostrarAlerta("success", response.message);
      } else {
        mostrarAlerta("error", response.message || "Erro ao guardar as alterações.");
      }
      if (calendar) calendar.refetchEvents();
      atualizarEstatisticas();
    },
    error: function () {
      mostrarAlerta("error", "Erro de comunicação ao guardar as alterações.");
    }
  });
}

function carregarTipos() {
  let dados = new FormData();
  dados.append('op', 6);

  $.ajax({
    url: "src/model/modelCalendario.php",
    method: "POST",
    data: dados,
    contentType: false,
    processData: false,
    success: function (msg) {
      $('#tipoId').html(msg);
      $('#tipoIdEdit').html(msg);
      $('#tipoFiltro').html('<option value="">Todos os tipos</option>' + msg);
    }
  });
}



function importarCSV() {
  let ficheiro = $('#ficheiroCSV')[0].files[0];
  if (!ficheiro) {
    mostrarAlerta("warning", "Selecione um ficheiro CSV primeiro.");
    return;
  }

  let dados = new FormData();
  dados.append('ficheiro', ficheiro);
  dados.append('op', 8);

  $.ajax({
    url: "src/model/modelCalendario.php",
    method: "POST",
    data: dados,
    contentType: false,
    processData: false,
    success: function (msg) {
      mostrarAlerta("success", msg);
      listarObrigacoes();
      if (calendar) calendar.refetchEvents();
      atualizarEstatisticas();
      $('#ficheiroCSV').val('');
    },
    error: function () {
      mostrarAlerta("error", "Erro ao importar ficheiro CSV");
    }
  });
}

function importarICS() {
  let ficheiro = $('#ficheiroICS')[0].files[0];
  if (!ficheiro) {
    mostrarAlerta("warning", "Selecione um ficheiro ICS primeiro.");
    return;
  }

  if (!ficheiro.name.toLowerCase().endsWith('.ics')) {
    mostrarAlerta("error", "Por favor, selecione um ficheiro .ics válido do calendário fiscal OCC.");
    return;
  }

  let dados = new FormData();
  dados.append('ficheiro', ficheiro);
  dados.append('op', 9);

  Swal.fire({
    title: 'Importando...',
    text: 'A processar ficheiro do calendário fiscal OCC',
    allowOutsideClick: false,
    showConfirmButton: false,
    didOpen: () => {
      Swal.showLoading();
    }
  });

  $.ajax({
    url: "src/model/modelCalendario.php",
    method: "POST",
    data: dados,
    contentType: false,
    processData: false,
    dataType: 'json',
    success: function (response) {
      Swal.close();
      if (response.success) {
        mostrarAlerta("success", response.message);
        if (calendar) {
          // Force refetch by removing and re-adding the event source
          calendar.getEventSources().forEach(source => source.remove());
          calendar.addEventSource({
            url: 'src/model/modelCalendario.php',
            method: 'POST',
            extraParams: function() {
              return {
                op: 11,
                empresa_id: $('#empresaFiltro').val(),
                tipo_id: $('#tipoFiltro').val()
              };
            },
            failure: function() {
              mostrarAlerta("error", "Erro ao recarregar eventos");
            }
          });
        }
        atualizarEstatisticas();
      } else {
        mostrarAlerta("error", response.message || "Ocorreu um erro na importação.");
      }
      $('#ficheiroICS').val('');
    },
    error: function (jqXHR, textStatus, errorThrown) {
      Swal.close();
      mostrarAlerta("error", "Erro ao importar ficheiro ICS: " + textStatus + " " + errorThrown);
    }
  });
}

function exportarCSV() {
  window.location.href = "src/model/modelCalendario.php?op=10";
}

function mostrarAlerta(tipo, mensagem) {
  let icon = tipo;
  if (tipo === 'warning') {
    icon = 'warning';
  }

  Swal.fire({
    icon: icon,
    title: mensagem,
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    toast: true,
    position: 'top-end'
  });
}

function limparFormulario() {
  $('#titulo').val('');
  $('#descricao').val('');
  $('#tipoId').val('');
  $('#dataVencimento').val('');
  $('#horaVencimento').val('23:59');
  $('#periodicidade').val('pontual');
  $('#observacoes').val('');
}

// === INTEGRAÇÍO COM FULLCALENDAR ===

function atualizarObrigacoesAtrasadas() {
    let dados = new FormData();
    dados.append('op', 15); // Novo operador para atualizar obrigações atrasadas

    $.ajax({
        url: "src/model/modelCalendario.php",
        method: "POST",
        data: dados,
        contentType: false,
        processData: false,
        success: function(response) {
            if(response.atualizadas > 0) {
                // Atualiza a interface se houve alterações
                listarObrigacoes();
                if (calendar) calendar.refetchEvents();
                atualizarEstatisticas();
            }
        }
    });
}

function inicializarCalendario() {
  const calendarEl = document.getElementById('calendario');
  if (!calendarEl) return;

  calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    locale: 'pt',
    firstDay: 1,
    height: 'auto',
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth'
    },
    buttonText: {
      today: 'Hoje',
      month: 'Mês',
      week: 'Semana',
      list: 'Lista'
    },
    editable: true,
    selectable: true,
    dayMaxEvents: 3,
    moreLinkClick: 'popover',
    events: function(fetchInfo, successCallback, failureCallback) {
      $.ajax({
        url: 'src/model/modelCalendario.php',
        method: 'POST',
        data: {
          op: 11,
          tipo_id: $('#tipoFiltro').val(),
          // Add a cache-busting parameter
          _: new Date().getTime()
        },
        dataType: 'json',
        success: function(data) {
          successCallback(data);
        },
        error: function() {
          failureCallback();
        }
      });
    },
    eventClick: function(info) {
      const event = info.event;
      const props = event.extendedProps;

      Swal.fire({
        title: event.title,
        html: `
          <div class="text-start">
            <p><strong>Data:</strong> ${event.start.toLocaleDateString('pt-PT')}</p>
            <p><strong>Tipo:</strong> ${props.tipo || 'N/A'}</p>
            <p><strong>Estado:</strong> ${props.estado || 'N/A'}</p>
            ${props.descricao ? `<p><strong>Descrição:</strong> ${props.descricao}</p>` : ''}
          </div>
        `,
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: 'Editar',
        denyButtonText: `Remover`,
        cancelButtonText: 'Fechar',
        confirmButtonColor: '#0054a6',
        denyButtonColor: '#d33',
      }).then((result) => {
        if (result.isConfirmed) {
          getDadosObrigacao(event.id);
        } else if (result.isDenied) {
          removerObrigacao(event.id);
        }
      });
    },
    select: function(info) {
      // Get the tipos options
      $.ajax({
        url: "src/model/modelCalendario.php",
        method: "POST",
        data: { op: 6 }
      }).then(function(tiposOptions) {

        Swal.fire({
          title: 'Criar Nova Obrigação',
          html: `
            <div class="text-start">
              <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" class="form-control" id="swal-titulo-create" placeholder="Título da obrigação">
              </div>
              <div class="mb-3">
                <label class="form-label">Descrição</label>
                <textarea class="form-control" id="swal-descricao-create" placeholder="Descrição da obrigação"></textarea>
              </div>
              <div class="row">
                <div class="col-12 mb-3">
                  <label class="form-label">Tipo</label>
                  <select class="form-select" id="swal-tipo-create">${tiposOptions}</select>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Data Vencimento</label>
                  <input type="date" class="form-control" id="swal-data-create" value="${info.startStr}">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Hora</label>
                  <input type="time" class="form-control" id="swal-hora-create" value="23:59">
                </div>
              </div>
              <div class="row">
                <div class="col-12 mb-3">
                  <label class="form-label">Estado</label>
                  <select class="form-select" id="swal-estado-create">
                    <option value="pendente" selected>Pendente</option>
                    <option value="concluida">Concluída</option>
                    <option value="em_atraso">Em Atraso</option>
                  </select>
                </div>
              </div>
            </div>
          `,
          showCancelButton: true,
          confirmButtonText: 'Criar',
          cancelButtonText: 'Cancelar',
          didOpen: () => {
            $('#swal-titulo-create').focus();
          },
          preConfirm: () => {
            const titulo = Swal.getPopup().querySelector('#swal-titulo-create').value;
            if (!titulo) {
              Swal.showValidationMessage(`O título é obrigatório`);
            }
            return {
              titulo: titulo,
              descricao: Swal.getPopup().querySelector('#swal-descricao-create').value,
              tipoId: Swal.getPopup().querySelector('#swal-tipo-create').value,
              data: Swal.getPopup().querySelector('#swal-data-create').value,
              hora: Swal.getPopup().querySelector('#swal-hora-create').value,
              estado: Swal.getPopup().querySelector('#swal-estado-create').value
            };
          }
        }).then((result) => {
          if (result.isConfirmed) {
            let dados = new FormData();
            dados.append('op', 1); // op 1 is for registarObrigacao
            dados.append('titulo', result.value.titulo);
            dados.append('descricao', result.value.descricao);
            dados.append('tipoId', result.value.tipoId);
            dados.append('dataVencimento', result.value.data);
            dados.append('horaVencimento', result.value.hora);
            dados.append('estado', result.value.estado);
            dados.append('periodicidade', 'pontual');
            dados.append('observacoes', '');

            $.ajax({
              url: "src/model/modelCalendario.php",
              method: "POST",
              data: dados,
              contentType: false,
              processData: false,
              dataType: 'json',
              success: function (response) {
                if(response.success) {
                  mostrarAlerta("success", response.message);
                } else {
                  mostrarAlerta("error", response.message || "Erro ao criar obrigação.");
                }
                if (calendar) {
                  calendar.refetchEvents();
                }
                atualizarEstatisticas();
              },
              error: function () {
                mostrarAlerta("error", "Erro de comunicação ao criar obrigação.");
              }
            });
          }
        });
      });
    }
  });

  calendar.render();
}

function filtrarCalendario() {
  if (calendar) {
    calendar.refetchEvents();
  }
}

function atualizarEstatisticas() {
  let dados = new FormData();
  dados.append('op', 13);

  $.ajax({
    url: "src/model/modelCalendario.php",
    method: "POST",
    data: dados,
    contentType: false,
    processData: false,
    dataType: 'json',
    success: function (response) {
      function updateStats(stats) {
        $('#totalObrigacoes').text(stats.total || 0);
        $('#obrigacoesPendentes').text(stats.pendente || 0);
        $('#obrigacoesConcluidas').text(stats.concluida || 0);
        $('#obrigacoesAtraso').text(stats.em_atraso || 0);
        $('#obrigacoesEsteMes').text(stats.este_mes || 0);
        $('#obrigacoesProximos7Dias').text(stats.proximos_7_dias || 0);
      }

      if (response.error) {
        mostrarAlerta('error', 'Erro ao carregar estatísticas: ' + response.message);
        updateStats({});
        return;
      }

      updateStats(response);
    },
    error: function(jqXHR, textStatus, errorThrown) {
      mostrarAlerta('error', 'Erro ao carregar estatísticas');
      updateStats({});
    }
  });
}

function descarregarCalendarioOCC() {
  Swal.fire({
    title: 'Descarregar Calendário Fiscal OCC',
    html: `
      <div class="alert alert-info">
        <div class="alert-title">Instruções:</div>
        <div class="alert-body">
          1. Visite <a href="https://antigo.occ.pt/pt/calendariofiscal/d/index.php" target="_blank">o site do OCC</a><br>
          2. Selecione o ano desejado<br>
          3. Descarregue o ficheiro .ics<br>
          4. Use o botão "Importar ICS" acima para carregar
        </div>
      </div>
    `,
    icon: 'info',
    confirmButtonText: 'Entendido',
    confirmButtonColor: '#0054a6'
  });
}

function carregarNotificacoes() {
    $.ajax({
        url: "src/model/modelCalendario.php",
        method: "POST",
        data: { op: 14 },
        dataType: 'json',
        success: function (notificacoes) {
            const listElement = $('#notificacoes-list');
            listElement.empty();

            if (notificacoes.length === 0) {
                listElement.html('<p class="text-muted">Nenhuma obrigação fiscal pendente para os próximos 15 dias.</p>');
                return;
            }

            const hoje = new Date();
            hoje.setHours(0, 0, 0, 0);

            let html = '<ul class="list-group list-group-flush">';
            notificacoes.forEach(function(item) {
                const dataVencimento = new Date(item.data_vencimento + 'T00:00:00');
                const diffTime = dataVencimento.getTime() - hoje.getTime();
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                let badgeClass = '';
                if (diffDays >= 0 && diffDays <= 5) {
                    badgeClass = 'bg-red-lt'; // Red for 0-5 days
                } else if (diffDays > 5 && diffDays <= 7) {
                    badgeClass = 'bg-orange-lt'; // Orange for 5-7 days
                } else {
                    badgeClass = 'bg-green-lt'; // Green for 7-15 days
                }

                const dataFormatada = dataVencimento.toLocaleDateString('pt-PT', { day: '2-digit', month: '2-digit', year: 'numeric' });
        html += `
          <li class="list-group-item d-flex justify-content-between align-items-center">
            ${item.titulo}
            <div class="d-flex align-items-center gap-2">
              <span class="badge ${badgeClass}">${dataFormatada}</span>
              <button class="btn btn-sm btn-outline-primary btn-validar-notificacao" data-id="${item.obrigacao_id}">Validar</button>
            </div>
          </li>
        `;
            });
            html += '</ul>';
            listElement.html(html);
        },
        error: function() {
            $('#notificacoes-list').html('<p class="text-danger">Erro ao carregar as notificações.</p>');
        }
    });
}

// Inicialização quando o documento estiver pronto
$(function () {
  // Initialize calendar and load initial data
  inicializarCalendario();
  atualizarEstatisticas();
  carregarNotificacoes();
  carregarTipos();

  // Check for overdue items every 5 minutes
  atualizarObrigacoesAtrasadas();
  setInterval(atualizarObrigacoesAtrasadas, 5 * 60 * 1000);

  // Event listeners para filtros
  $('#tipoFiltro').on('change', filtrarCalendario);

  $('#btnImportarICS').on('click', function() {
    $('#ficheiroICS').click();
  });

  $('#ficheiroICS').on('change', function() {
    importarICS();
  });

  // Handler for Validar buttons in notifications (delegated)
  $('#notificacoes-list').on('click', '.btn-validar-notificacao', function() {
    const id = $(this).data('id');
    if (!id) return;

    let dados = new FormData();
    dados.append('op', 16);
    dados.append('id', id);

    $.ajax({
      url: 'src/model/modelCalendario.php',
      method: 'POST',
      data: dados,
      contentType: false,
      processData: false,
      dataType: 'json',
      success: function(response) {
        if (response && response.success) {
          mostrarAlerta('success', 'Obrigação marcada como concluída');
          carregarNotificacoes();
          atualizarEstatisticas();
          if (calendar) calendar.refetchEvents();
        } else {
          mostrarAlerta('error', response.error || 'Erro ao marcar como concluída');
        }
      },
      error: function() {
        mostrarAlerta('error', 'Erro de comunicação ao marcar como concluída');
      }
    });
  });
});

// Validações e máscaras
$(document).ready(function() {
  // Validação de datas
  $('#dataVencimento, #dataVencimentoEdit').on('change', function() {
    const hoje = new Date();
    const dataSelect = new Date(this.value);

    if (dataSelect < hoje.setHours(0,0,0,0)) {
      mostrarAlerta('warning', 'A data de vencimento não pode ser anterior a hoje');
    }
  });
});
