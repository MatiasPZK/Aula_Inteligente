<!-- resources/views/aulas/index.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Listado de Aulas</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">


</head>
<body>
    <h1>Grafico</h1>

    @foreach ($aulas as $aula)
        <p>{{ $aula->id }} - {{ $aula->nombre }}</p>
    @endforeach

<canvas id="graficoVistas" width="400" height="200"></canvas>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

<script>
  const ctx = document.getElementById('graficoVistas').getContext('2d');

  const miGrafico = new Chart(ctx, {
    type: 'bar', // tipo de gráfico
    data: {
      labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo'],
      datasets: [{
        label: 'Vistas',
        data: [12, 19, 3, 5, 2],
        backgroundColor: 'rgba(54, 235, 145, 0.5)', 
        borderColor: 'rgba(236, 114, 0, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>

<button type="button" class="btn">Base class</button>

</body>
</html>
