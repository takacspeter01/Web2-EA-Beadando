<x-mainpage>

    <h1>Adatbázis diagramok</h1>
    <p><a href="{{ route('crud.admin') }}">Vissza a kezelőfelülethez</a></p>

    <style>
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
            margin-top: 20px;
        }
        .chart-card {
            background-color: #ffffff;
            color: #111111;
            padding: 18px;
            border-radius: 6px;
        }
        .chart-card h2 {
            color: #111111;
            margin-top: 0;
            font-size: 1.15rem;
        }
    </style>

    <div class="chart-grid">
        <div class="chart-card">
            <h2>Készlet gyártónként (db)</h2>
            <canvas id="gyartoChart"></canvas>
        </div>

        <div class="chart-card">
            <h2>Operációs rendszerek megoszlása (db)</h2>
            <canvas id="oprendszerChart"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const gyartoCtx = document.getElementById('gyartoChart').getContext('2d');
        new Chart(gyartoCtx, {
            type: 'bar',
            data: {
                labels: @json($gyartoNevek),
                datasets: [{
                    label: 'Készlet (db)',
                    data: @json($gyartoKeszlDb),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        const opCtx = document.getElementById('oprendszerChart').getContext('2d');
        new Chart(opCtx, {
            type: 'doughnut',
            data: {
                labels: @json($opNevek),
                datasets: [{
                    label: 'Gépek száma',
                    data: @json($opDb),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>

</x-mainpage>