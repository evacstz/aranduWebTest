<div class="container">

    <h2 class="mb-4">Percentual de Denúncias</h2>

    <div style="width: 400px; margin: auto;">
        <canvas id="graficoDenuncias"></canvas>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const dados = @json($dados);

    const labels = dados.map(item => item.tipo_nome);
    const totais = dados.map(item => item.total);

    const cores = [
        'rgba(87, 0, 19, 0.7)',   
        'rgba(235, 54, 54, 0.7)'  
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
                            const index = context.dataIndex;
                            return `${labels[index]}: ${dados[index].percentual}% (${context.raw})`;
                        }
                    }
                }
            }
        }
    });
</script>

