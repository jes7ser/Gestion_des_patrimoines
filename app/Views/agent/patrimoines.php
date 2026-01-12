<?php require_once '../app/Views/includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestion du Patrimoine Communal</h2>
    <a href="<?php echo BASE_URL; ?>index.php?page=patrimoines&action=add" class="btn btn-primary"><i class="fas fa-plus"></i> Nouveau Patrimoine</a>
</div>

<div class="card-box">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Adresse</th>
                    <th>Prix Base</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($patrimoines as $p): ?>
                <tr>
                    <td><strong><?php echo sanitize($p['code_patrimoine']); ?></strong></td>
                    <td><?php echo sanitize($p['nom']); ?></td>
                    <td><?php echo sanitize($p['type']); ?></td>
                    <td><?php echo sanitize($p['adresse']); ?></td>
                    <td><?php echo number_format($p['prix_base'], 2); ?> DT</td>
                    <td>
                        <span class="status-<?php echo strtolower($p['etat']); ?>">
                            <?php echo $p['etat']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>index.php?page=patrimoines&action=view&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-info text-white" title="Voir"><i class="fas fa-eye"></i></a>
                        <a href="<?php echo BASE_URL; ?>index.php?page=patrimoines&action=edit&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-warning" title="Modifier"><i class="fas fa-edit"></i></a>
                        
                        <?php if ($p['etat'] == 'DISPONIBLE'): ?>
                            <a href="<?php echo BASE_URL; ?>index.php?page=ventes&action=add&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-success" title="Vendre"><i class="fas fa-shopping-cart"></i></a>
                            <a href="<?php echo BASE_URL; ?>index.php?page=locations&action=add&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary" title="Louer"><i class="fas fa-key"></i></a>
                        <?php endif; ?>

                        <a href="<?php echo BASE_URL; ?>index.php?page=patrimoines&action=delete&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer suppression ?');" title="Supprimer"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
