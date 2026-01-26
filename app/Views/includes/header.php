<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo defined('APP_NAME') ? APP_NAME : 'Gestion Patrimoine'; ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>

<?php if (isLoggedIn()): ?>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Gestion Patrimoine</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link text-white">Bonjour, <?php echo (isset($_SESSION['prenom']) ? $_SESSION['prenom'] : 'Utilisateur') . ' ' . (isset($_SESSION['nom']) ? $_SESSION['nom'] : ''); ?> (<?php echo isset($_SESSION['role']) ? $_SESSION['role'] : ''; ?>)</span>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-danger btn-sm text-white px-3 ms-2" href="<?php echo BASE_URL; ?>index.php?page=logout">Déconnexion</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>

<div class="app-container">
    <?php if (isLoggedIn()): ?>
        <!-- Sidebar -->
        <div class="sidebar d-none d-md-block">
            <?php if (isAdmin()): ?>
                <a href="<?php echo BASE_URL; ?>index.php?page=admin" class="<?php echo (!isset($_GET['action'])) ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt me-2"></i> Tableau de bord</a>
                <a href="<?php echo BASE_URL; ?>index.php?page=admin&action=agents" class="<?php echo (isset($_GET['action']) && $_GET['action'] == 'agents') ? 'active' : ''; ?>"><i class="fas fa-users me-2"></i> Agents</a>
                <a href="<?php echo BASE_URL; ?>index.php?page=historique" class="<?php echo ($_GET['page'] == 'historique') ? 'active' : ''; ?>"><i class="fas fa-history me-2"></i> Historique</a>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>index.php?page=agent" class="<?php echo (!isset($_GET['page']) || $_GET['page'] == 'agent') ? 'active' : ''; ?>"><i class="fas fa-home me-2"></i> Accueil</a>
                <a href="<?php echo BASE_URL; ?>index.php?page=patrimoines" class="<?php echo ($_GET['page'] == 'patrimoines') ? 'active' : ''; ?>"><i class="fas fa-building me-2"></i> Patrimoines</a>
                <a href="<?php echo BASE_URL; ?>index.php?page=clients" class="<?php echo ($_GET['page'] == 'clients') ? 'active' : ''; ?>"><i class="fas fa-user-friends me-2"></i> Clients</a>
                <a href="<?php echo BASE_URL; ?>index.php?page=paiements" class="<?php echo ($_GET['page'] == 'paiements') ? 'active' : ''; ?>"><i class="fas fa-money-bill-wave me-2"></i> Paiements</a>
            <?php endif; ?>
        </div>
        <div class="main-content">
    <?php else: ?>
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 col-lg-4">
    <?php endif; ?>

        <!-- Flash Messages -->
        <?php if (isset($_SESSION['flash'])): ?>
            <?php foreach ($_SESSION['flash'] as $type => $message): ?>
                <div class="alert alert-<?php echo $type == 'error' ? 'danger' : $type; ?> alert-dismissible fade show mt-3" role="alert">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endforeach; unset($_SESSION['flash']); ?>
        <?php endif; ?>
