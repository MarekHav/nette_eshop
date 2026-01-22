(function () {
  const data = window.dashboardChartsData || {};
  const categories = Array.isArray(data.revenueByCategory) ? data.revenueByCategory : [];
  const productsByCategory = data.productsByCategory || {};

  const categoryCanvas = document.getElementById('salesByCategory');
  const productCanvas = document.getElementById('salesByProduct');
  const categoryButtons = document.querySelectorAll('[data-cat-button]');

  if (typeof Chart === 'undefined' || !categoryCanvas || categories.length === 0) {
    return;
  }

  const categoryLabels = categories.map((item) => item.category_name || 'Bez nazvu');
  const categoryValues = categories.map((item) => Number(item.revenue) || 0);

  new Chart(categoryCanvas.getContext('2d'), {
    type: 'bar',
    data: {
      labels: categoryLabels,
      datasets: [
        {
          label: 'Trzby podle kategorii',
          data: categoryValues,
          backgroundColor: '#4e79a7',
          borderWidth: 0
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: { beginAtZero: true }
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: (ctx) => `${ctx.parsed.y.toLocaleString('cs-CZ')} Kc`
          }
        }
      }
    }
  });

  if (!productCanvas) {
    return;
  }

  const productChart = new Chart(productCanvas.getContext('2d'), {
    type: 'bar',
    data: {
      labels: [],
      datasets: [
        {
          label: 'Trzby podle produktu',
          data: [],
          backgroundColor: '#f28e2b',
          borderWidth: 0
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: { beginAtZero: true }
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: (ctx) => `${ctx.parsed.y.toLocaleString('cs-CZ')} Kc`
          }
        }
      }
    }
  });

  const setActiveButton = (catId) => {
    categoryButtons.forEach((btn) => {
      if (btn.getAttribute('data-cat-id') === catId) {
        btn.classList.add('active');
      } else {
        btn.classList.remove('active');
      }
    });
  };

  const renderProducts = (catId) => {
    const rows = productsByCategory[catId] || [];
    productChart.data.labels = rows.map((item) => item.product_name || 'Bez nazvu');
    productChart.data.datasets[0].data = rows.map((item) => Number(item.revenue) || 0);
    productChart.update();
  };

  const defaultCatId = categories[0] && String(categories[0].category_id || '');
  if (defaultCatId) {
    setActiveButton(defaultCatId);
    renderProducts(defaultCatId);
  }

  categoryButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const catId = btn.getAttribute('data-cat-id');
      setActiveButton(catId);
      renderProducts(catId);
    });
  });
})();
