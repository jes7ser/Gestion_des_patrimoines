<?php require_once '../app/Views/includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Suivi des Paiements</h2>
    <div class="btn-group">
        <a href="<?php echo BASE_URL; ?>index.php?page=paiements&filter=NON_PAYE" class="btn btn-outline-danger <?php echo $filter == 'NON_PAYE' ? 'active' : ''; ?>">Non Payés</a>
        <a href="<?php echo BASE_URL; ?>index.php?page=paiements&filter=PAYE" class="btn btn-outline-success <?php echo $filter == 'PAYE' ? 'active' : ''; ?>">Payés</a>
        <a href="<?php echo BASE_URL; ?>index.php?page=paiements&filter=ALL" class="btn btn-outline-secondary <?php echo $filter == 'ALL' ? 'active' : ''; ?>">Tout</a>
    </div>
</div>

<div class="card-box">
    <div class="mb-3">
        <input type="text" id="searchPayment" class="form-control" placeholder="Rechercher par Référence, Client, Période...">
    </div>

    <div style="max-height: 600px; overflow-y: auto; border: 1px solid #dee2e6;">
        <table class="table table-hover mb-0" id="paymentTable">
            <thead style="position: sticky; top: 0; background: white; z-index: 10;">
                <tr>
                    <th>Réf Location</th>
                    <th>Client</th>
                    <th>Période</th>
                    <th>Échéance</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($paiements as $p): ?>
                <tr>
                    <td><?php echo sanitize($p['reference_bon']); ?></td>
                    <td><?php echo sanitize($p['nom'] . ' ' . $p['prenom']); ?></td>
                    <td><?php echo $p['periode']; ?></td>
                    <td>
                        <?php 
                            $d = new DateTime($p['date_echeance']);
                            echo $d->format('d/m/Y');
                            if ($p['statut'] == 'NON_PAYE' && $d < new DateTime()) {
                                echo ' <span class="badge bg-danger">Retard</span>';
                            }
                        ?>
                    </td>
                    <td><?php echo number_format($p['montant'], 2); ?> DT</td>
                    <td>
                        <?php if ($p['statut'] == 'PAYE'): ?>
                            <span class="badge bg-success">Payé</span><br>
                            <small><?php echo $p['date_paiement']; ?></small>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Non Payé</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($p['statut'] == 'NON_PAYE'): ?>
                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#payModal<?php echo $p['id']; ?>">
                            <i class="fas fa-check"></i> Payer
                        </button>


                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php foreach ($paiements as $p): ?>
    <?php if ($p['statut'] == 'NON_PAYE'): ?>
    <!-- Modal for Payment <?php echo $p['id']; ?> -->
    <div class="modal fade" id="payModal<?php echo $p['id']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="<?php echo BASE_URL; ?>index.php?page=paiements&action=pay">
                    <div class="modal-header">
                        <h5 class="modal-title">Enregistrer Paiement</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Confirmer le paiement de <strong><?php echo number_format($p['montant'], 2); ?> DT</strong> ?</p>
                        <input type="hidden" name="pay_id" value="<?php echo $p['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Mode de Paiement</label>
                            <select class="form-select" name="mode_paiement">
                                <option value="Espèces">Espèces</option>
                                <option value="Chèque">Chèque</option>
                                <option value="Virement">Virement</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">Valider</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
<?php endforeach; ?>

<script>
document.getElementById('searchPayment').addEventListener('keyup', function() {
    var value = this.value.toLowerCase();
    var rows = document.querySelectorAll('#paymentTable tbody tr');
    
    rows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.indexOf(value) > -1 ? '' : 'none';
    });
});
</script>

<?php require_once '../app/Views/includes/footer.php'; ?>
