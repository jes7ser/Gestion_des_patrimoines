<?php require_once '../app/Views/includes/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2>Historique Global des Opérations</h2>
    </div>
</div>

<div class="card-box">
    <div class="mb-3">
        <input type="text" id="searchHistory" class="form-control" placeholder="Rechercher par Action, Agent, Patrimoine...">
    </div>

    <div style="max-height: 600px; overflow-y: auto; border: 1px solid #dee2e6;">
        <table class="table table-striped table-sm mb-0" id="historyTable">
            <thead style="position: sticky; top: 0; background: white; z-index: 10;">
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
</div>

<script>
document.getElementById('searchHistory').addEventListener('keyup', function() {
    var value = this.value.toLowerCase();
    var rows = document.querySelectorAll('#historyTable tbody tr');
    
    rows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.indexOf(value) > -1 ? '' : 'none';
    });
});
</script>

<?php require_once '../app/Views/includes/footer.php'; ?>
