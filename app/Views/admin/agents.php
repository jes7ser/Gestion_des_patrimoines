<?php require_once '../app/Views/includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestion des Agents</h2>
    <a href="<?php echo BASE_URL; ?>index.php?page=admin&action=add_agent" class="btn btn-primary"><i class="fas fa-plus"></i> Nouvel Agent</a>
</div>

<div class="card-box">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Date de création</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($agents as $agent): ?>
            <tr>
                <td><?php echo sanitize($agent['nom']); ?></td>
                <td><?php echo sanitize($agent['prenom']); ?></td>
                <td><?php echo sanitize($agent['email']); ?></td>
                <td>
                    <span class="badge bg-<?php echo $agent['role'] === 'ADMIN' ? 'danger' : 'info'; ?>">
                        <?php echo $agent['role']; ?>
                    </span>
                </td>
                <td><?php echo $agent['date_creation']; ?></td>
                <td>
                    <a href="<?php echo BASE_URL; ?>index.php?page=admin&action=edit_agent&id=<?php echo $agent['id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                    <?php if ($agent['id'] != $_SESSION['user_id']): ?>
                        <a href="<?php echo BASE_URL; ?>index.php?page=admin&action=delete_agent&id=<?php echo $agent['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer la suppression ?');"><i class="fas fa-trash"></i></a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
