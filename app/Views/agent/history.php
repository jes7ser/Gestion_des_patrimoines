<?php require_once '../app/Views/includes/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2>Historique Global des Opérations</h2>
    </div>
</div>

<div class="card-box">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>Date</th>
                <th>Agent</th>
                <th>Action</th>
                <th>Patrimoine</th>
                <th>Détails</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
            <tr>
                <td><?php echo $log['date_action']; ?></td>
                <td><?php echo sanitize($log['a_prenom'] . ' ' . $log['a_nom']); ?></td>
                <td>
                    <span class="badge bg-secondary"><?php echo $log['action']; ?></span>
                </td>
                <td>
                    <?php if ($log['p_nom']): ?>
                        <a href="<?php echo BASE_URL; ?>index.php?page=patrimoines&action=view&id=<?php echo $log['patrimoine_id']; ?>">
                            <?php echo sanitize($log['p_nom']); ?> (<?php echo sanitize($log['code_patrimoine']); ?>)
                        </a>
                    <?php else: ?>
                        <em>Supprimé</em>
                    <?php endif; ?>
                </td>
                <td><?php echo sanitize($log['commentaire']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
