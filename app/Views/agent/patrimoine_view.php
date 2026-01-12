<?php require_once '../app/Views/includes/header.php'; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card-box">
            <h4 class="mb-3">Détails du Patrimoine</h4>
            <table class="table table-borderless">
                <tr><th>Code</th><td><?php echo sanitize($p['code_patrimoine']); ?></td></tr>
                <tr><th>Nom</th><td><?php echo sanitize($p['nom']); ?></td></tr>
                <tr><th>Type</th><td><?php echo sanitize($p['type']); ?></td></tr>
                <tr><th>Adresse</th><td><?php echo sanitize($p['adresse']); ?></td></tr>
                <tr><th>Quartier</th><td><?php echo sanitize($p['quartier']); ?></td></tr>
                <tr><th>Surface</th><td><?php echo $p['surface']; ?> m²</td></tr>
                <tr><th>Prix Base</th><td><?php echo number_format($p['prix_base'], 2); ?> DT</td></tr>
                <tr><th>État</th><td><span class="status-<?php echo strtolower($p['etat']); ?>"><?php echo $p['etat']; ?></span></td></tr>
                <tr><th>Acquisition</th><td><?php echo $p['date_acquisition']; ?></td></tr>
                <tr><th>Resp.</th><td><?php echo sanitize($p['agent_prenom'] . ' ' . $p['agent_nom']); ?></td></tr>
            </table>
            <hr>
            <h6>Description</h6>
            <p><?php echo nl2br(sanitize($p['description'])); ?></p>
            
            <div class="d-grid gap-2 mt-4">
                <?php if (isset($transaction) && $p['etat'] === 'VENDU'): ?>
                    <a href="<?php echo BASE_URL; ?>index.php?page=ventes&action=bon&id=<?php echo $transaction['id']; ?>" class="btn btn-info text-white" target="_blank"><i class="fas fa-print"></i> Voir Bon de Vente</a>
                <?php elseif (isset($transaction) && $p['etat'] === 'LOUE'): ?>
                    <a href="<?php echo BASE_URL; ?>index.php?page=locations&action=bon&id=<?php echo $transaction['id']; ?>" class="btn btn-info text-white" target="_blank"><i class="fas fa-file-contract"></i> Voir Contrat Location</a>
                <?php endif; ?>
                
                <a href="<?php echo BASE_URL; ?>index.php?page=patrimoines&action=edit&id=<?php echo $p['id']; ?>" class="btn btn-warning">Modifier</a>
                <a href="<?php echo BASE_URL; ?>index.php?page=patrimoines" class="btn btn-secondary">Retour</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card-box">
            <h4>Historique des Actions</h4>
            <table class="table table-sm text-center">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Action</th>
                        <th>Agent</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($history)): ?>
                        <tr><td colspan="4">Aucun historique.</td></tr>
                    <?php else: ?>
                        <?php foreach ($history as $h): ?>
                        <tr>
                            <td><?php echo $h['date_action']; ?></td>
                            <td><?php echo $h['action']; ?></td>
                            <td><?php echo sanitize($h['agent_prenom'] . ' ' . $h['agent_nom']); ?></td>
                            <td><?php echo sanitize($h['commentaire']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
