const API_BASE_URL = window.location.origin + "/StartBoostV2/app/controllers";

// Garantir que dropdowns funcionam e carregar dados
document.addEventListener('DOMContentLoaded', function() {

  // Inicializar todos os dropdowns manualmente
  const dropdownElementList = document.querySelectorAll('[data-bs-toggle="dropdown"]');
  const dropdownList = [...dropdownElementList].map(dropdownToggleEl => {
    if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
      return new bootstrap.Dropdown(dropdownToggleEl);
    }
  });

  // Carregar estatísticas
  carregarEstatisticas();
});


async function carregarEstatisticas() {
  try {
    const url = `${API_BASE_URL}/AdminDashboardController.php?action=estatisticas`;

    const response = await fetch(url, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    });

    if (!response.ok) {
      const errorText = await response.text();
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const result = await response.json();

    if (result.success && result.data) {
      const stats = result.data;

      // Atualizar cards com estatísticas
      document.getElementById('totalEmpresas').textContent = stats.empresas || 0;
      document.getElementById('totalContabilistas').textContent = stats.contabilistas || 0;
      document.getElementById('totalConsultores').textContent = stats.consultores || 0;
      document.getElementById('totalUtilizadores').textContent = stats.total || 0;
    }
  } catch (error) {
  }
}

function formatarNumero(numero) {
  return new Intl.NumberFormat('pt-PT').format(numero);
}
