<?php require_once '../app/Views/includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-box mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0 d-inline-block">Contrat de Location</h4>
                <span class="float-end">Réf: <?php echo $l['reference_bon']; ?></span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-6">
                        <h5>Bailleur (Commune)</h5>
                        <p>Direction du Patrimoine</p>
                    </div>
                    <div class="col-6 text-end">
                        <h5>Locataire</h5>
                        <p>
                            <strong><?php echo sanitize($l['c_nom'] . ' ' . $l['c_prenom']); ?></strong><br>
                            CIN: <?php echo sanitize($l['c_cin']); ?><br>
                            <?php echo sanitize($l['c_adresse']); ?>
                        </p>
                    </div>
                </div>

                <table class="table table-bordered mb-4">
                    <thead class="table-light">
                        <tr><th colspan="2">Objet de la location</th></tr>
                    </thead>
                    <tr><th>Bien</th><td><?php echo sanitize($l['p_nom']); ?></td></tr>
                    <tr><th>Adresse</th><td><?php echo sanitize($l['p_adresse']); ?></td></tr>
                </table>

                <table class="table table-bordered mb-4">
                    <thead class="table-light">
                        <tr><th colspan="4">Conditions de location</th></tr>
                    </thead>
                    <tr>
                        <th>Date Début</th><td><?php echo $l['date_debut']; ?></td>
                        <th>Date Fin</th><td><?php echo $l['date_fin']; ?></td>
                    </tr>
                    <tr>
                        <th>Durée</th><td><?php echo $l['duree'] . ' (' . $l['type_duree'] . ')'; ?></td>
                        <th>Loyer Total</th><td><strong><?php echo number_format($l['loyer_total'], 2); ?> DT</strong></td>
                    </tr>
                </table>

                <h5>Échéancier de Paiement</h5>
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th>Période</th>
                            <th>Date Échéance</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($paiements as $p): ?>
                        <tr>
                            <td><?php echo $p['periode']; ?></td>
                            <td><?php echo $p['date_echeance']; ?></td>
                            <td><?php echo number_format($p['montant'], 2); ?> DT</td>
                            <td><?php echo $p['statut']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="row mt-5 pt-5">
                    <div class="col-6 text-center">
                        <p>Signature (La Commune)</p>
                    </div>
                    <div class="col-6 text-center">
                        <p>Signature (Le Locataire)</p>
                    </div>
                </div>
            </div>
            
            <div class="card-footer text-center d-print-none">
                <button onclick="window.print()" class="btn btn-outline-primary"><i class="fas fa-print"></i> Imprimer</button>
                <a href="<?php echo BASE_URL; ?>index.php?page=locations" class="btn btn-secondary">Retour</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
