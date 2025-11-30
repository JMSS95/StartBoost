// Variáveis globais para grids
let gridBalancete, gridBalanco, gridDR;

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

  // Remover todos os backdrops
  const backdrops = document.querySelectorAll('.modal-backdrop');
  backdrops.forEach(backdrop => backdrop.remove());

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

// Inicialização de event listeners para modais e tabs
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

  // Configurar handlers dos formulários
  setupFormHandlers();
  // Inicializar Balancete (tab ativo por padrão)
  if (typeof initBalanceteGrid === 'function') {
    initBalanceteGrid();
  }

  // Listeners para tabs - inicializar grids quando tabs são mostradas
  const balancoTab = document.querySelector('a[href="#balanco-tab"]');
  const drTab = document.querySelector('a[href="#dr-tab"]');
  if (balancoTab) {
    // Múltiplos eventos para garantir que funciona
    ['shown.bs.tab', 'click', 'show.bs.tab'].forEach(eventType => {
      balancoTab.addEventListener(eventType, function(e) {
        setTimeout(() => {
          if (!gridBalanco && typeof initBalancoGrid === 'function') {
            initBalancoGrid();
          } else if (gridBalanco) {
          }
        }, 100);
      });
    });
  }

  if (drTab) {
    ['shown.bs.tab', 'click', 'show.bs.tab'].forEach(eventType => {
      drTab.addEventListener(eventType, function(e) {
        setTimeout(() => {
          if (!gridDR && typeof initDRGrid === 'function') {
            initDRGrid();
          }
        }, 100);
      });
    });
  }
});
