<div class="container">

    <h2 class="mb-4">Percentual de Denúncias</h2>

    <div style="width: 400px; margin: auto;">
        <canvas id="graficoDenuncias"></canvas>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Dados vindos do controller
    const dados = @json($dados);

    // Extrai nomes, totais e percentuais
    const labels = dados.map(item => item.tipo === 'queimada' ? 'Queimada' : 'Foco de Lixo');
    const totais = dados.map(item => item.total);

    // Cores (opcional, se não colocar o Chart.js escolhe)
    const cores = [
        'rgba(255, 99, 132, 0.7)',   // vermelho
        'rgba(54, 162, 235, 0.7)'    // azul
    ];

    const ctx = document.getElementById('graficoDenuncias').getContext('2d');

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                label: '% de Denúncias',
                data: totais,
                backgroundColor: cores,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            // Cálculo do percentual no tooltip
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percent = ((context.raw / total) * 100).toFixed(1);

                            return `${context.label}: ${percent}% (${context.raw})`;
                        }
                    }
                }
            }
        }
    });
</script>

