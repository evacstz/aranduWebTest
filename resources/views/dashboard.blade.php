<div class="flex justify-center items-center min-h-screen bg-gray-100">
    <div class="bg-white p-6 rounded-2xl shadow-lg w-full max-w-2xl">
        <h2 class="text-xl font-bold text-center mb-6 text-gray-700">
            Top 10 Bairros com Mais Denúncias
        </h2>

        <canvas id="bairrosChart" class="w-full h-64"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('bairrosChart').getContext('2d');

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Quantidade de Denúncias',
                data: @json($values),
                backgroundColor: '#db246aff',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
