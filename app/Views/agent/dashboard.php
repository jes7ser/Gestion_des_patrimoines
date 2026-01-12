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
