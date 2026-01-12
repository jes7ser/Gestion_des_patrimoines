<?php require_once '../app/Views/includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-box">
            <h3 class="mb-4">Enregistrer la Vente</h3>
            <div class="alert alert-info">
                <strong>Bien concerné :</strong> <?php echo sanitize($p['nom']); ?> (<?php echo sanitize($p['code_patrimoine']); ?>)<br>
                <strong>Prix de base :</strong> <?php echo number_format($p['prix_base'], 2); ?> DT
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Client *</label>
                    <select class="form-select" name="client_id" required>
                        <option value="">Sélectionner un client...</option>
                        <?php foreach ($clients as $c): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo sanitize($c['nom'] . ' ' . $c['prenom'] . ' (' . $c['cin'] . ')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prix de Vente (DT) *</label>
                        <input type="number" step="0.01" class="form-control" name="prix_vente" value="<?php echo $p['prix_base']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mode de Paiement</label>
                        <select class="form-select" name="mode_paiement">
                            <option value="Chèque">Chèque</option>
                            <option value="Virement">Virement</option>
                            <option value="Espèces">Espèces</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Remarques</label>
                    <textarea class="form-control" name="remarques" rows="3"></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="<?php echo BASE_URL; ?>index.php?page=patrimoines" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-success">Valider la Vente</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
