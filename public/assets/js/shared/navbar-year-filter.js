(function() {
  const currentYear = new Date().getFullYear();

  const getSelectedYear = () => {
    const stored = localStorage.getItem('dashboard_selected_year');
    return stored ? parseInt(stored) : currentYear;
  };

  const setSelectedYear = (year) => {
    localStorage.setItem('dashboard_selected_year', year);
    const display = document.getElementById('current-year-display');
    if (display) {
      display.textContent = year;
    }
    document.querySelectorAll('.year-filter-option').forEach(item => {
      item.classList.remove('active');
      if (parseInt(item.dataset.year) === year) {
        item.classList.add('active');
      }
    });
    window.dispatchEvent(new CustomEvent('yearChanged', { detail: { year: year } }));
  };

  const loadAvailableYears = () => {
    $.ajax({
      url: '/StartBoostV2/public/api/dashboard/available-years.php',
      method: 'GET',
      dataType: 'json',
      success: function(data) {
        if (data.success && data.data && data.data.length > 0) {
          const dropdown = document.getElementById('year-filter-dropdown');
          const loading = document.getElementById('year-loading');

          if (loading) loading.remove();

          const selectedYear = getSelectedYear();

          data.data.forEach(year => {
            const isActive = (year === selectedYear) ? 'active' : '';

            const li = document.createElement('li');
            const a = document.createElement('a');
            a.className = `dropdown-item year-filter-option ${isActive}`;
            a.href = '#';
            a.dataset.year = year;
            a.innerHTML = `<i class="ti ti-calendar-event me-2"></i>${year}`;

            a.addEventListener('click', function(e) {
              e.preventDefault();
              const newYear = parseInt(this.dataset.year);
              setSelectedYear(newYear);
            });

            li.appendChild(a);
            dropdown.appendChild(li);
          });

          setSelectedYear(selectedYear);
        } else {
          const dropdown = document.getElementById('year-filter-dropdown');
          const loading = document.getElementById('year-loading');

          if (loading) {
            loading.innerHTML = '<i class="ti ti-alert-circle me-2"></i>Sem dados disponíveis';
          }

          setSelectedYear(currentYear);
        }
      },
      error: function(xhr, status, error) {
        const loading = document.getElementById('year-loading');
        if (loading) {
          loading.innerHTML = '<i class="ti ti-alert-circle me-2"></i>Erro ao carregar anos';
        }
        setSelectedYear(currentYear);
      }
    });
  };

  // Initialize when DOM is ready
  $(document).ready(function() {
    loadAvailableYears();
  });

  // Expose public API
  window.DashboardYearFilter = {
    getYear: getSelectedYear,
    setYear: setSelectedYear,
    reload: loadAvailableYears
  };
})();
