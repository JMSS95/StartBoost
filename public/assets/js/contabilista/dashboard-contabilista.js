$(document).ready(function() {
    // Carregar dados iniciais
    loadDashboardData();

    // Configurar upload zone
    setupUploadZone();

    // Configurar AG Grid do histórico
    setupHistoricoGrid();
});

function loadDashboardData() {
    $.ajax({
        url: '/StartBoostV2/public/api/contabilista-dashboard.php?t=' + new Date().getTime(),
        method: 'GET',
        cache: false,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                updateKPIs(response.data.kpis);
                updateStatsPorArea(response.data.stats_por_area);
                renderChartEvolucao(response.data.evolucao_uploads);
                renderTopEmpresas(response.data.top_empresas_recentes);
                populateHistoricoGrid(response.data.historico);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Erro ao carregar dados',
                    text: response.message
                });
            }
        },
        error: function(xhr, status, error) {
            Swal.fire({
                icon: 'error',
                title: 'Erro ao carregar dados',
                text: 'Erro ao carregar dados do dashboard.'
            });
        }
    });
}

function updateKPIs(kpis) {
    $('#total-registos').text((kpis.total_registos || 0).toLocaleString('pt-PT'));

    if (kpis.ultima_atividade) {
        const data = new Date(kpis.ultima_atividade);
        const formatted = data.toLocaleString('pt-PT', {
            day: '2-digit',
            month: 'short',
            hour: '2-digit',
            minute: '2-digit'
        });
        $('#ultima-atividade-subtitle').text(formatted);
    } else {
        $('#ultima-atividade-subtitle').text('sem registos');
    }
}

function updateStatsPorArea(stats) {
    const totalRH = stats.rh || 0;
    $('#stat-rh').text(totalRH.toLocaleString('pt-PT'));

    const totalFin = stats.financeiro || 0;
    $('#stat-financeiro').text(totalFin.toLocaleString('pt-PT'));

    const totalCom = stats.comercial || 0;
    $('#stat-comercial').text(totalCom.toLocaleString('pt-PT'));
}

function renderChartEvolucao(data) {
    if (!data || !Array.isArray(data) || data.length === 0) {
        return;
    }

    const meses = data.map(item => {
        const [ano, mes] = item.mes.split('-');
        const nomeMes = new Date(ano, parseInt(mes) - 1).toLocaleDateString('pt-PT', { month: 'short', year: 'numeric' });
        return nomeMes;
    });
    const totais = data.map(item => item.total);

    const options = {
        series: [{
            name: 'Uploads',
            data: totais
        }],
        chart: {
            type: 'bar',
            height: 420,
            fontFamily: 'inherit',
            toolbar: {
                show: false
            },
            animations: {
                enabled: true
            }
        },
        plotOptions: {
            bar: {
                borderRadius: 4,
                columnWidth: '50%',
                dataLabels: {
                    position: 'top'
                }
            }
        },
        dataLabels: {
            enabled: true,
            offsetY: -20,
            style: {
                fontSize: '12px',
                colors: ['#304758']
            }
        },
        colors: ['#206bc4'],
        xaxis: {
            categories: meses,
            labels: {
                style: {
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            labels: {
                formatter: function(val) {
                    return Math.floor(val);
                }
            }
        },
        grid: {
            borderColor: '#e2e8f0',
            strokeDashArray: 4
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + ' uploads';
                }
            }
        }
    };

    const chartElement = document.querySelector("#chart-evolucao-uploads");

    if (!chartElement) {
        return;
    }

    chartElement.innerHTML = '';

    const chart = new ApexCharts(chartElement, options);

    chart.render();
}

function renderTopEmpresas(empresas) {

    const container = $('#empresas-atividade-list');
    container.empty();

    if (!empresas || empresas.length === 0) {
        container.html(`
            <div class="text-center text-muted py-5">
                <i class="ti ti-building-off" style="font-size: 2rem; opacity: 0.5;"></i>
                <p class="mt-2 small">Nenhuma atividade registada</p>
            </div>
        `);
        return;
    }

    empresas.forEach((empresa, index) => {
        const data = new Date(empresa.ultima_atividade);
        const formatted = data.toLocaleString('pt-PT', {
            day: '2-digit',
            month: 'short',
            hour: '2-digit',
            minute: '2-digit'
        });

        // Calcular tempo relativo
        const agora = new Date();
        const diff = agora - data;
        const minutos = Math.floor(diff / 60000);
        const horas = Math.floor(minutos / 60);
        const dias = Math.floor(horas / 24);

        let tempoRelativo;
        if (minutos < 60) {
            tempoRelativo = `há ${minutos}m`;
        } else if (horas < 24) {
            tempoRelativo = `há ${horas}h`;
        } else if (dias < 30) {
            tempoRelativo = `há ${dias}d`;
        } else {
            tempoRelativo = formatted;
        }

        // Cores alternadas para cada empresa
        const cores = [
            { avatar: 'bg-blue text-white', border: '#206bc4' },
            { avatar: 'bg-azure text-white', border: '#4299e1' },
            { avatar: 'bg-indigo text-white', border: '#4263eb' },
            { avatar: 'bg-purple text-white', border: '#ae3ec9' },
            { avatar: 'bg-pink text-white', border: '#d6336c' },
            { avatar: 'bg-red text-white', border: '#d63939' },
            { avatar: 'bg-orange text-white', border: '#f76707' },
            { avatar: 'bg-yellow text-white', border: '#f59f00' },
            { avatar: 'bg-lime text-white', border: '#74b816' },
            { avatar: 'bg-green text-white', border: '#2fb344' },
            { avatar: 'bg-teal text-white', border: '#0ca678' },
            { avatar: 'bg-cyan text-white', border: '#17a2b8' }
        ];

        const cor = cores[index % cores.length];

        const item = `
            <div class="list-group-item" style="border-left: 3px solid ${cor.border};">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="avatar ${cor.avatar}">
                            ${empresa.nome.substring(0, 2).toUpperCase()}
                        </span>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <strong class="text-truncate me-2">${empresa.nome}</strong>
                            <span class="badge bg-blue-lt">${empresa.total_atividades}</span>
                        </div>
                        <div class="text-secondary small">
                            <i class="ti ti-clock me-1"></i>
                            ${tempoRelativo}
                        </div>
                        <div class="mt-1">
                            <div class="progress progress-sm">
                                <div class="progress-bar"
                                     style="width: ${Math.min(100, (empresa.total_atividades / empresas[0].total_atividades) * 100)}%; background-color: ${cor.border};"
                                     role="progressbar">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.append(item);
    });
}

let uploadedFiles = [];

function setupUploadZone() {
    const uploadZoneElement = document.getElementById('upload-zone');
    const fileInputElement = document.getElementById('file-input');

    if (!uploadZoneElement || !fileInputElement) {
        return;
    }
    // Drag & drop events
    uploadZoneElement.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.classList.add('dragover');
    });

    uploadZoneElement.addEventListener('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.classList.remove('dragover');
    });

    uploadZoneElement.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.classList.remove('dragover');

        const files = Array.from(e.dataTransfer.files).filter(f => f.name.endsWith('.csv'));
        if (files.length > 0) {
            handleFiles(files);
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Ficheiros Inválidos',
                text: 'Apenas ficheiros CSV são permitidos!'
            });
        }
    });

    // File input change
    fileInputElement.addEventListener('change', function() {
        const files = Array.from(this.files).filter(f => f.name.endsWith('.csv'));
        if (files.length > 0) {
            handleFiles(files);
        }
        this.value = ''; // Limpar input
    });
}

// Adicionar ficheiros à lista
function handleFiles(files) {
    files.forEach(file => {
        const fileData = {
            id: Date.now() + Math.floor(Math.random() * 1000),
            file: file,
            name: file.name,
            size: file.size,
            area: null,
            tipo_detectado: null,
            status: 'pending',
            records: 0
        };

        uploadedFiles.push(fileData);
        readCSVPreview(file, fileData);
    });

    updateUI();
}

// Ler preview do CSV
function readCSVPreview(file, fileData) {
    const reader = new FileReader();

    reader.onload = function(e) {
        const text = e.target.result;
        const lines = text.split('\n').filter(line => line.trim());
        fileData.records = Math.max(0, lines.length - 1);
        fileData.content = text;
        updateUI();
    };

    reader.readAsText(file, 'UTF-8');
}

// Atualizar UI
function updateUI() {
    if (uploadedFiles.length > 0) {
        document.getElementById('files-section').style.display = 'block';
    }
    renderFilesList();
}

// Renderizar lista de ficheiros
function renderFilesList() {
    const filesList = document.getElementById('files-list');
    filesList.innerHTML = '';

    uploadedFiles.forEach(fileData => {
        const badgeContent = fileData.area
            ? `<i class="ti ti-${getAreaIcon(fileData.area)} me-1"></i>${getAreaShortName(fileData.area)}`
            : `<i class="ti ti-clock me-1"></i>Pendente`;

        const detailsText = fileData.tipo_detectado
            ? `${fileData.records} registos • ${formatBytes(fileData.size)} • ${fileData.tipo_detectado}`
            : `${fileData.records} registos • ${formatBytes(fileData.size)}`;

        const item = document.createElement('div');
        item.className = 'list-group-item';
        item.innerHTML = `
            <div class="row align-items-center py-2">
                <div class="col-auto">
                    <span class="badge ${fileData.area ? 'bg-primary' : 'bg-secondary'}" style="color: white !important;">
                        ${badgeContent}
                    </span>
                </div>
                <div class="col">
                    <div class="text-truncate">
                        <strong>${fileData.name}</strong>
                    </div>
                    <div class="text-muted small">
                        <i class="ti ti-file-analytics me-1"></i>${detailsText}
                    </div>
                </div>
                <div class="col-auto">
                    <button class="btn btn-sm btn-outline-primary btn-preview" data-file-id="${fileData.id}">
                        <i class="ti ti-eye me-1"></i>
                        Pré-visualizar
                    </button>
                    <button class="btn btn-sm btn-outline-danger ms-1 btn-remove" data-file-id="${fileData.id}">
                        <i class="ti ti-trash me-1"></i>
                        Remover
                    </button>
                </div>
            </div>
        `;

        // Adicionar event listeners
        const previewBtn = item.querySelector('.btn-preview');
        const removeBtn = item.querySelector('.btn-remove');

        previewBtn.addEventListener('click', function() {
            const fileId = this.getAttribute('data-file-id');
            previewFile(fileId);
        });

        removeBtn.addEventListener('click', function() {
            const fileId = this.getAttribute('data-file-id');
            removeFile(fileId);
        });

        filesList.appendChild(item);
    });
}

function getAreaIcon(area) {
    const icons = { RH: 'users', Comercial: 'currency-dollar', Financeiro: 'table' };
    return icons[area] || 'file';
}

function getAreaShortName(area) {
    const names = { RH: 'RH', Comercial: 'COM', Financeiro: 'FIN' };
    return names[area] || area.toUpperCase();
}

function formatBytes(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

// Preview ficheiro
function previewFile(fileId) {
    const fileData = uploadedFiles.find(f => f.id == fileId);

    if (!fileData) {
        Swal.fire({
            icon: 'error',
            title: 'Erro',
            text: 'Ficheiro não encontrado!'
        });
        return;
    }

    if (!fileData.content) {
        Swal.fire({
            icon: 'warning',
            title: 'Aguarde',
            text: 'O ficheiro ainda está a ser carregado. Tente novamente.'
        });
        return;
    }

    const lines = fileData.content.split('\n').filter(line => line.trim());
    const headers = lines[0].split(';');
    let rows = lines.slice(1);

    const isBalancete = headers[0] && headers[0].toLowerCase().includes('conta');
    if (isBalancete) {
        const totalRows = rows.length;
        rows = rows.filter(row => {
            const cells = row.split(';');
            const conta = cells[0] ? cells[0].trim() : '';
            // Apenas contas com exatamente 2 dígitos
            return /^\d{2}$/.test(conta);
        });
    }

    const previewRows = rows.slice(0, 20);

    const titleText = fileData.tipo_detectado
        ? `Pré-visualização: ${fileData.name} (${fileData.tipo_detectado})`
        : `Pré-visualização: ${fileData.name}`;

    document.getElementById('preview-title').textContent = titleText;

    const totalRecords = rows.length;
    const infoText = isBalancete
        ? `${totalRecords} contas principais (2 dígitos) • Mostrando primeiros 20`
        : `${totalRecords} registos • Mostrando primeiros 20`;

    document.getElementById('preview-info').textContent = infoText;

    const headersHtml = headers.map(h => `<th>${h.trim()}</th>`).join('');
    document.getElementById('preview-headers').innerHTML = `<tr>${headersHtml}</tr>`;

    const dataHtml = previewRows.map(row => {
        const cells = row.split(';');
        const cellsHtml = cells.map(c => `<td>${c.trim()}</td>`).join('');
        return `<tr>${cellsHtml}</tr>`;
    }).join('');
    document.getElementById('preview-data').innerHTML = dataHtml;

    const modalElement = document.getElementById('preview-modal');

    if (typeof bootstrap !== 'undefined') {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    } else {
        $('#preview-modal').modal('show');
    }
}

// Remover ficheiro
function removeFile(fileId) {
    uploadedFiles = uploadedFiles.filter(f => f.id != fileId);

    updateUI();

    if (uploadedFiles.length === 0) {
        document.getElementById('files-section').style.display = 'none';
    }
}

// Limpar todos os ficheiros
function clearAllFiles() {
    Swal.fire({
        icon: 'warning',
        title: 'Confirmar Remoção',
        text: 'Deseja remover todos os ficheiros carregados?',
        showCancelButton: true,
        confirmButtonText: 'Sim, remover',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#d63939',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            uploadedFiles = [];
            document.getElementById('files-section').style.display = 'none';
            updateUI();
        }
    });
}

// Processar todos os ficheiros
async function processAllFiles() {
    if (uploadedFiles.length === 0) return;

    const result = await Swal.fire({
        icon: 'question',
        title: 'Confirmar Processamento',
        text: `${uploadedFiles.length} ficheiro(s) serão processados. Deseja continuar?`,
        showCancelButton: true,
        confirmButtonText: 'Sim, processar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#206bc4',
        cancelButtonColor: '#6c757d'
    });

    if (!result.isConfirmed) {
        return;
    }

    await uploadFilesToServer();
}

async function uploadFilesToServer() {
    let processed = 0;
    let success = 0;
    let totalInserted = 0;
    let totalUpdated = 0;
    let errors = [];
    let uploadResults = [];
    let uploadedAreas = new Set();

    // Mostrar progress
    const progressHtml = `
        <div class="alert alert-info">
            <div class="d-flex align-items-center">
                <div class="spinner-border spinner-border-sm me-3" role="status"></div>
                <div>
                    <strong>A processar ficheiros...</strong>
                    <div class="progress mt-2" style="height: 20px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" id="upload-progress-bar" role="progressbar" style="width: 0%">0%</div>
                    </div>
                </div>
            </div>
        </div>
    `;

    const filesList = document.getElementById('files-list');
    const originalContent = filesList.innerHTML;
    filesList.innerHTML = progressHtml;

    for (const fileData of uploadedFiles) {
        try {
            const formData = new FormData();
            formData.append('file', fileData.file);

            const response = await fetch('/StartBoostV2/app/controllers/UploadController.php', {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                const errorText = await response.text();
                throw new Error(`Erro HTTP: ${response.status} - ${errorText.substring(0, 100)}`);
            }

            const result = await response.json();

            if (result.success) {
                success++;
                fileData.area = result.area || null;
                fileData.tipo_detectado = result.tipo_detectado || null;

                if (result.area) uploadedAreas.add(result.area);

                totalInserted += result.records_inserted || 0;
                totalUpdated += result.records_updated || 0;

                uploadResults.push({
                    filename: fileData.name,
                    success: true,
                    area: result.area,
                    tipo_detectado: result.tipo_detectado,
                    inserted: result.records_inserted || 0,
                    updated: result.records_updated || 0,
                    errors: result.errors || []
                });

                if (result.errors && result.errors.length > 0) {
                    result.errors.forEach(err => errors.push(`${fileData.name}: ${err}`));
                }
            } else {
                errors.push(`${fileData.name}: ${result.message || 'Erro desconhecido'}`);
                uploadResults.push({
                    filename: fileData.name,
                    success: false,
                    message: result.message,
                    errors: result.errors || []
                });
            }
        } catch (error) {
            errors.push(`${fileData.name}: ${error.message}`);
            uploadResults.push({
                filename: fileData.name,
                success: false,
                message: error.message
            });
        }

        processed++;
        const progress = Math.round((processed / uploadedFiles.length) * 100);
        const progressBar = document.getElementById('upload-progress-bar');
        if (progressBar) {
            progressBar.style.width = progress + '%';
            progressBar.textContent = progress + '%';
        }
    }

    filesList.innerHTML = originalContent;

    let htmlContent = '';

    if (success > 0) {
        htmlContent += `<div class="text-start mb-3">
            <div class="alert alert-success mb-2">
                <strong>${success} ficheiro(s) processado(s) com sucesso:</strong><br>
                ✓ ${totalInserted} registo(s) inserido(s)<br>`;

        if (totalUpdated > 0) {
            htmlContent += `✓ ${totalUpdated} registo(s) atualizado(s)<br>`;
        }
        htmlContent += `</div>`;

        const successfulUploads = uploadResults.filter(r => r.success);
        if (successfulUploads.length > 0) {
            htmlContent += `<div class="mt-2"><small><strong>Tipos detetados:</strong></small><br>`;
            successfulUploads.forEach(upload => {
                htmlContent += `<small class="text-muted">• ${upload.filename}: ${upload.tipo_detectado || 'N/A'} (${upload.area || 'N/A'})</small><br>`;
            });
            htmlContent += `</div>`;
        }
        htmlContent += `</div>`;
    }

    if (errors.length > 0) {
        htmlContent += `<div class="text-start">
            <div class="alert alert-warning mb-0">
                <strong>${errors.length} erro(s):</strong>
                <ul class="mb-0 mt-2" style="max-height: 200px; overflow-y: auto;">`;

        errors.slice(0, 20).forEach(err => {
            htmlContent += `<li style="font-size: 0.9em;">${err}</li>`;
        });

        if (errors.length > 20) {
            htmlContent += `<li><em>... mais ${errors.length - 20} erro(s)</em></li>`;
        }

        htmlContent += `</ul></div></div>`;
    }

    Swal.fire({
        icon: errors.length === 0 ? 'success' : 'warning',
        title: errors.length === 0 ? 'Upload Concluído!' : 'Upload Concluído com Erros',
        html: htmlContent,
        width: '600px',
        confirmButtonText: 'Fechar',
        customClass: {
            popup: 'text-start'
        }
    });

    uploadedFiles = [];
    document.getElementById('files-section').style.display = 'none';
    updateUI();
    loadDashboardData();
}

async function processAllFilesWrapper() {
    try {
        await processAllFiles();
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Erro no Processamento',
            text: `Ocorreu um erro inesperado: ${error.message}`
        });
    }
}

let historicoGridApi;

function setupHistoricoGrid() {
    const columnDefs = [
        {
            headerName: 'Data/Hora',
            field: 'data_hora',
            sortable: true,
            filter: 'agDateColumnFilter',
            width: 180,
            valueFormatter: function(params) {
                if (!params.value) return '';
                const date = new Date(params.value);
                return date.toLocaleString('pt-PT', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
        },
        {
            headerName: 'Empresa',
            field: 'empresa',
            sortable: true,
            filter: 'agTextColumnFilter',
            flex: 1,
            minWidth: 200
        },
        {
            headerName: 'Tipo',
            field: 'tipo_acao',
            sortable: true,
            filter: 'agSetColumnFilter',
            width: 180,
            cellRenderer: function(params) {
                const tipo = params.value;
                let badgeClass = 'bg-secondary text-white';

                if (tipo.includes('RH')) badgeClass = 'bg-primary text-white';
                else if (tipo.includes('Financeiro')) badgeClass = 'bg-success text-white';
                else if (tipo.includes('Comercial')) badgeClass = 'bg-warning text-white';
                else if (tipo === 'Edição') badgeClass = 'bg-info text-white';
                else if (tipo === 'Eliminação') badgeClass = 'bg-danger text-white';

                return `<span class="badge ${badgeClass}">${tipo}</span>`;
            }
        },
        {
            headerName: 'Tabela',
            field: 'tabela',
            sortable: true,
            filter: 'agSetColumnFilter',
            width: 200
        },
        {
            headerName: 'Nº Registos',
            field: 'num_registos',
            sortable: true,
            filter: 'agNumberColumnFilter',
            width: 130,
            type: 'numericColumn',
            cellStyle: { textAlign: 'center' }
        }
    ];

    const gridOptions = {
        columnDefs: columnDefs,
        defaultColDef: {
            resizable: true,
            sortable: true,
            filter: true
        },
        rowData: [],
        pagination: true,
        paginationPageSize: 20,
        paginationPageSizeSelector: [10, 20, 50, 100],
        domLayout: 'normal',
        animateRows: true,
        enableCellTextSelection: true,
        localeText: {
            page: 'Página',
            more: 'Mais',
            to: 'até',
            of: 'de',
            next: 'Próximo',
            last: 'Último',
            first: 'Primeiro',
            previous: 'Anterior',
            loadingOoo: 'A carregar...',
            noRowsToShow: 'Sem dados para mostrar',
            filterOoo: 'Filtrar...',
            searchOoo: 'Pesquisar...',
            selectAll: 'Selecionar Tudo',
            selectAllSearchResults: 'Selecionar Resultados da Pesquisa',
            contains: 'Contém',
            notContains: 'Não contém',
            equals: 'Igual a',
            notEqual: 'Diferente de',
            startsWith: 'Começa com',
            endsWith: 'Termina com'
        }
    };

    const gridDiv = document.querySelector('#grid-historico');
    historicoGridApi = agGrid.createGrid(gridDiv, gridOptions);

    // Pesquisa rápida
    $('#search-historico').on('keyup', function() {
        historicoGridApi.setGridOption('quickFilterText', this.value);
    });
}

function populateHistoricoGrid(data) {
    if (historicoGridApi) {
        if (data && data.length > 0) {
            historicoGridApi.setGridOption('rowData', data);
        } else {
            historicoGridApi.setGridOption('rowData', []);
        }
    }
}
