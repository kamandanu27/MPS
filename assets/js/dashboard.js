$(document).ready(function () {
  limit();

  const ctx = document.getElementById('myChart');

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: bulan,
      datasets: [{
        label: '# Omset',
        data: omset,
        backgroundColor: '#00a65a', // satu warna untuk semua bar
        borderColor: '#00a65a',
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
});

function limit(){
  $("#div_limit").load(base_url +"dashboard/load");
}
