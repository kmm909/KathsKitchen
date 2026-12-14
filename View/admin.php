
<?php
// Panel de administración - Kath's Kitchen
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administración | Kath's Kitchen</title>

    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            margin: 0;
            background: #fff8f3;
            font-family: Arial, sans-serif;
            color: #292929;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #1b1b1b;
            color: white;
            padding: 30px 20px;
            position: fixed;
            top: 0;
            left: 0;
        }

        .sidebar h3 {
            color: #ef3f2f;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #ddd;
            text-decoration: none;
            padding: 13px 10px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #ef3f2f;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
        }

        .page-title {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
        }

        .summary-card,
        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        }

        .summary-card {
            margin-bottom: 25px;
        }

        .summary-card h6 {
            color: #777;
            margin-bottom: 12px;
        }

        .summary-card h2 {
            color: #ef3f2f;
            font-weight: bold;
        }

        .chart-container {
            position: relative;
            height: 380px;
        }

        #mensaje {
            margin-top: 15px;
            color: #777;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- Menú lateral -->
    <aside class="sidebar">

        <h3>
            <i class="fas fa-utensils"></i>
            Kath's Kitchen
        </h3>

        <a href="admin.php" class="active">
            <i class="fas fa-chart-line"></i>
            Panel principal
        </a>

        <a href="../index.php">
            <i class="fas fa-home"></i>
            Sitio web
        </a>

    </aside>

    <!-- Contenido principal -->
    <main class="main-content">

        <h1 class="page-title">Panel de administración</h1>

        <p class="subtitle">
            Resumen de ingresos mensuales del restaurante.
        </p>

        <!-- Tarjeta de ingresos -->
        <div class="row">

            <div class="col-md-6 col-lg-4">

                <div class="summary-card">

                    <h6>
                        <i class="fas fa-money-bill-wave"></i>
                        Ingresos registrados
                    </h6>

                    <h2 id="totalIngresos">Cargando...</h2>

                    <p class="text-muted mb-0">
                        Reservas confirmadas
                    </p>

                </div>

            </div>

        </div>

        <!-- Gráfico -->
        <div class="chart-card">

            <h4 class="mb-2">
                Ingresos mensuales
            </h4>

            <p class="text-muted">
                Ingresos calculados a partir de las reservas confirmadas.
            </p>

            <div class="chart-container">

                <canvas id="graficoIngresos"></canvas>

            </div>

            <p id="mensaje"></p>

        </div>

    </main>

    <script>

        const urlIngresos = '../config/ingresos_mensuales.php';

        const formatoColones = new Intl.NumberFormat('es-CR', {
            style: 'currency',
            currency: 'CRC',
            maximumFractionDigits: 0
        });

        async function cargarIngresos() {

            const mensaje = document.getElementById('mensaje');

            try {

                const respuesta = await fetch(urlIngresos);

                if (!respuesta.ok) {
                    throw new Error('No se pudieron consultar los ingresos.');
                }

                const datos = await respuesta.json();

                if (!Array.isArray(datos)) {
                    throw new Error(datos.error || 'Respuesta inválida del servidor.');
                }

                // Calcular el total de ingresos
                const total = datos.reduce(function(suma, registro) {
                    return suma + Number(registro.total_ingresos || 0);
                }, 0);

                document.getElementById('totalIngresos').textContent =
                    formatoColones.format(total);

                const etiquetas = datos.map(function(registro) {
                    return registro.mes + ' ' + registro.anio;
                });

                const ingresos = datos.map(function(registro) {
                    return Number(registro.total_ingresos);
                });

                // Crear gráfico
                const contexto = document
                    .getElementById('graficoIngresos')
                    .getContext('2d');

                new Chart(contexto, {

                    type: 'bar',

                    data: {
                        labels: etiquetas,

                        datasets: [{
                            label: 'Ingresos mensuales',
                            data: ingresos,
                            backgroundColor: '#ef3f2f',
                            borderRadius: 8,
                            maxBarThickness: 75
                        }]
                    },

                    options: {

                        responsive: true,
                        maintainAspectRatio: false,

                        plugins: {
                            legend: {
                                display: true
                            },

                            tooltip: {
                                callbacks: {
                                    label: function(contexto) {
                                        return formatoColones.format(
                                            contexto.raw
                                        );
                                    }
                                }
                            }
                        },

                        scales: {

                            y: {
                                beginAtZero: true,

                                ticks: {
                                    callback: function(valor) {
                                        return formatoColones.format(valor);
                                    }
                                }
                            }

                        }

                    }

                });

                if (datos.length === 0) {
                    mensaje.textContent =
                        'Todavía no existen ingresos de reservas confirmadas.';
                } else {
                    mensaje.textContent =
                        'Información obtenida directamente de la base de datos.';
                }

            } catch (error) {

                console.error(error);

                document.getElementById('totalIngresos').textContent = 'No disponible';

                mensaje.textContent =
                    'Error al cargar los ingresos. Verifica la conexión con el servidor.';

            }

        }

        cargarIngresos();

    </script>

</body>
</html>
