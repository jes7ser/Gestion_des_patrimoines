<?php require_once '../app/Views/includes/header.php'; ?>

<div class="row">
    <div class="col-12 mb-4">
        <h2>Tableau de bord Administrateur</h2>
        <p class="text-muted">Bienvenue, <?php echo isset($_SESSION['prenom']) ? $_SESSION['prenom'] : 'Admin'; ?></p>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Agents</h6>
                        <h2 class="my-2"><?php echo $stats['agents']; ?></h2>
                    </div>
                    <i class="fas fa-users fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Patrimoines</h6>
                        <h2 class="my-2"><?php echo $stats['patrimoines']; ?></h2>
                    </div>
                    <i class="fas fa-building fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Ventes</h6>
                        <h2 class="my-2"><?php echo $stats['ventes']; ?></h2>
                    </div>
                    <i class="fas fa-hand-holding-usd fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Locations actives</h6>
                        <h2 class="my-2"><?php echo $stats['locations']; ?></h2>
                    </div>
                    <i class="fas fa-key fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
