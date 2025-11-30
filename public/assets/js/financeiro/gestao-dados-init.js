
document.addEventListener("DOMContentLoaded", function () {

  initBalanceteGrid();

  // Carregar dados em paralelo
  Promise.all([
    loadBalanceteData(),
    carregarAnosBalancete()
  ]);

  const balancoTab = document.querySelector('a[href="#balanco-tab"]');
  const drTab = document.querySelector('a[href="#dr-tab"]');

  if (balancoTab) {
    balancoTab.addEventListener('shown.bs.tab', async function() {
      if (!gridBalanco && !balancoInitializing) {
        balancoInitializing = true;

        try {

          initBalancoGrid();

          await new Promise(resolve => setTimeout(resolve, 50));

          await Promise.all([
            loadBalancoData(),
            carregarAnosBalanco()
          ]);
        } finally {
          balancoInitializing = false;
        }
      }
    });
  }

  if (drTab) {
    drTab.addEventListener('shown.bs.tab', async function() {
      if (!gridDR && !drInitializing) {
        drInitializing = true;

        try {

          initDRGrid();

          await new Promise(resolve => setTimeout(resolve, 50));

          await Promise.all([
            loadDRData(),
            carregarAnosDR()
          ]);
        } finally {
          drInitializing = false;
        }
      }
    });
  }
});
