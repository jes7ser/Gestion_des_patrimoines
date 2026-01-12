<?php require_once '../app/Views/includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card card-box mb-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0 d-inline-block">Bon de Vente</h4>
                <span class="float-end">Réf: <?php echo $v['reference_bon']; ?></span>
            </div>
            <div class="card-body" id="printArea">
                <div class="row mb-4">
                    <div class="col-6">
                        <h5>Vendeur (Commune)</h5>
                        <p><strong>Agent :</strong> <?php echo sanitize($v['a_prenom'] . ' ' . $v['a_nom']); ?></p>
                    </div>
                    <div class="col-6 text-end">
                        <h5>Acheteur</h5>
                        <p>
                            <strong><?php echo sanitize($v['c_nom'] . ' ' . $v['c_prenom']); ?></strong><br>
                            CIN: <?php echo sanitize($v['c_cin']); ?><br>
                            <?php echo sanitize($v['c_adresse']); ?>
                        </p>
                    </div>
                </div>

                <hr>

                <h5 class="my-4">Détails du Bien</h5>
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Code Patrimoine</th>
                        <td><?php echo sanitize($v['code_patrimoine']); ?></td>
                    </tr>
                    <tr>
                        <th>Désignation</th>
                        <td><?php echo sanitize($v['p_nom']); ?> (<?php echo sanitize($v['p_type']); ?>)</td>
                    </tr>
                    <tr>
                        <th>Adresse</th>
                        <td><?php echo sanitize($v['p_adresse']); ?></td>
                    </tr>
                </table>

                <h5 class="my-4">Transaction</h5>
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Prix de Vente</th>
                        <td class="fs-5"><strong><?php echo number_format($v['prix_vente'], 2); ?> DT</strong></td>
                    </tr>
                    <tr>
                        <th>Mode de Paiement</th>
                        <td><?php echo sanitize($v['mode_paiement']); ?></td>
                    </tr>
                    <tr>
                        <th>Date de la vente</th>
                        <td><?php echo $v['date_vente']; ?></td>
                    </tr>
                </table>

                <?php if ($v['remarques']): ?>
                <div class="mt-4">
                    <p><strong>Remarques:</strong> <?php echo sanitize($v['remarques']); ?></p>
                </div>
                <?php endif; ?>

                <div class="row mt-5 pt-5">
                    <div class="col-6 text-center">
                        <p>Signature de l'Agent</p>
                    </div>
                    <div class="col-6 text-center">
                        <p>Signature de l'Acheteur</p>
                    </div>
                </div>
            </div>
            
            <div class="card-footer text-center d-print-none">
                <button onclick="window.print()" class="btn btn-outline-primary"><i class="fas fa-print"></i> Imprimer</button>
                <a href="<?php echo BASE_URL; ?>index.php?page=ventes" class="btn btn-secondary">Retour</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
