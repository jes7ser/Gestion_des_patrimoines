<?php require_once '../app/Views/includes/header.php'; ?>

<div class="row">
    <div class="col-12 mb-4">
        <h2>Tableau de bord Agent</h2>
        <p class="text-muted">Bonjour, <?php echo isset($_SESSION['prenom']) ? $_SESSION['prenom'] : 'Agent'; ?></p>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Total Patrimoines</h6>
                        <h2 class="my-2"><?php echo $stats['total']; ?></h2>
                    </div>
                    <i class="fas fa-city fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Disponibles</h6>
                        <h2 class="my-2"><?php echo $stats['disponible']; ?></h2>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Loués</h6>
                        <h2 class="my-2"><?php echo $stats['loue']; ?></h2>
                    </div>
                    <i class="fas fa-key fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Vendus</h6>
                        <h2 class="my-2"><?php echo $stats['vendu']; ?></h2>
                    </div>
                    <i class="fas fa-file-contract fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Évolution des Activités (6 derniers mois)</h6>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pie Chart for Status Distribution -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Répartition du Patrimoine</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="statusChart"></canvas>
                </div>
                <div class="mt-4 text-center small">
                    <span class="mr-2"><i class="fas fa-circle text-success"></i> Disponible</span>
                    <span class="mr-2"><i class="fas fa-circle text-warning"></i> Loué</span>
                    <span class="mr-2"><i class="fas fa-circle text-danger"></i> Vendu</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Prepare Data from PHP
<?php
    // Process Activity Data
    $months = [];
    $ventes = [];
    $locations = [];
    
    // Group by month to ensure alignment
    $dataMap = [];
    foreach ($activity as $row) {
        $dataMap[$row['mois']][$row['action']] = $row['count'];
        if (!in_array($row['mois'], $months)) $months[] = $row['mois'];
    }
    sort($months);
    
    foreach ($months as $m) {
        $ventes[] = isset($dataMap[$m]['VENTE']) ? $dataMap[$m]['VENTE'] : 0;
        $locations[] = isset($dataMap[$m]['LOCATION']) ? $dataMap[$m]['LOCATION'] : 0;
    }
?>

// Activity Chart
const ctx = document.getElementById('activityChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($months); ?>,
        datasets: [{
            label: 'Ventes',
            data: <?php echo json_encode($ventes); ?>,
            borderColor: '#e74a3b',
            backgroundColor: 'rgba(231, 74, 59, 0.05)',
            tension: 0.3,
            fill: true
        }, {
            label: 'Locations',
            data: <?php echo json_encode($locations); ?>,
            borderColor: '#f6c23e',
            backgroundColor: 'rgba(246, 194, 62, 0.05)',
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' }
        },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});

// Status Pie Chart
const ctxPie = document.getElementById('statusChart').getContext('2d');
new Chart(ctxPie, {
    type: 'doughnut',
    data: {
        labels: ['Disponible', 'Loué', 'Vendu'],
        datasets: [{
            data: [<?php echo $stats['disponible']; ?>, <?php echo $stats['loue']; ?>, <?php echo $stats['vendu']; ?>],
            backgroundColor: ['#1cc88a', '#f6c23e', '#e74a3b'],
            hoverBackgroundColor: ['#17a673', '#dda20a', '#be2617'],
            hoverBorderColor: "rgba(234, 236, 244, 1)",
        }],
    },
    options: {
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        cutout: '70%',
    },
});
</script>
<div class="row">
    <div class="col-md-6">
        <div class="card-box">
            <h4>Actions Rapides</h4>
            <div class="d-grid gap-2">
                <a href="<?php echo BASE_URL; ?>index.php?page=patrimoines&action=add" class="btn btn-success"><i class="fas fa-plus-circle me-2"></i> Ajouter un patrimoine</a>
                <a href="<?php echo BASE_URL; ?>index.php?page=clients" class="btn btn-info text-white"><i class="fas fa-user-plus me-2"></i> Gérer les clients</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
