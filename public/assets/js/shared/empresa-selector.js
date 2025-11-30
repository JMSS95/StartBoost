// Seletor de empresa - permite contabilista alternar entre empresas
document.addEventListener("DOMContentLoaded", function () {
  const empresaOptions = document.querySelectorAll(".empresa-option");

  if (empresaOptions.length === 0) {
    return;
  }

  empresaOptions.forEach((option, index) => {
    option.addEventListener("click", function (e) {
      e.preventDefault();

      const empresaId = this.dataset.empresaId;
      const empresaNome = this.dataset.empresaNome;

      Swal.fire({
        title: "Alternar Empresa?",
        html: `Deseja alternar para <strong>${empresaNome}</strong>?<br><small class="text-muted">Os dados apresentados serão desta empresa.</small>`,
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Sim, alternar",
        cancelButtonText: "Cancelar",
        confirmButtonColor: "#206bc4",
        cancelButtonColor: "#6c757d",
      }).then((result) => {
        if (result.isConfirmed) {
          alternarEmpresa(empresaId, empresaNome);
        }
      });
    });
  });
});

async function alternarEmpresa(empresaId, empresaNome) {
  // Mostrar loading com SweetAlert2
  Swal.fire({
    title: "A alternar empresa...",
    html: "Por favor, aguarde.",
    allowOutsideClick: false,
    allowEscapeKey: false,
    didOpen: () => {
      Swal.showLoading();
    },
  });

  try {
    const formData = new FormData();
    formData.append("op", "alternarEmpresa");
    formData.append("empresa_id", empresaId);

    const response = await fetch(
      "/StartBoostV2/public/api/empresa.php",
      {
        method: "POST",
        body: formData,
      }
    );

    if (!response.ok) {
      throw new Error(`HTTP ${response.status}: ${response.statusText}`);
    }

    const data = await response.json();

    if (data.success) {

      Swal.fire({
        title: "Empresa Alterada!",
        html: `Agora está a gerir <strong>${empresaNome}</strong>`,
        icon: "success",
        timer: 1500,
        showConfirmButton: false,
      }).then(() => {
        location.reload();
      });
    } else {
      Swal.fire({
        title: "Erro",
        text: data.message,
        icon: "error",
        confirmButtonColor: "#206bc4",
      });
    }
  } catch (error) {
    Swal.fire({
      title: "Erro de Conexão",
      text: "Não foi possível alternar a empresa",
      icon: "error",
      confirmButtonColor: "#206bc4",
    });
  }
}

async function carregarUltimaAtividade() {
  const subtitleElement = document.getElementById('ultima-atividade-subtitle');

  if (!subtitleElement) {
    return;
  }

  try {
    const response = await fetch('/StartBoostV2/public/api/contabilista-dashboard.php?action=getAllData');

    if (!response.ok) {
      throw new Error('Erro ao carregar dados');
    }

    const data = await response.json();

    if (data.success && data.data.kpis && data.data.kpis.ultima_atividade) {
      const dataAtividade = new Date(data.data.kpis.ultima_atividade);
      const formatted = dataAtividade.toLocaleString('pt-PT', {
        day: '2-digit',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit'
      });
      subtitleElement.textContent = formatted;
    } else {
      subtitleElement.textContent = 'sem registos';
    }
  } catch (error) {
    subtitleElement.textContent = 'erro ao carregar';
  }
}

document.addEventListener('DOMContentLoaded', carregarUltimaAtividade);
