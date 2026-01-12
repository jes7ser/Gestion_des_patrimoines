<?php require_once '../app/Views/includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-box">
            <h3 class="mb-4">Enregistrer une Location</h3>
            <div class="alert alert-info">
                <strong>Bien concerné :</strong> <?php echo sanitize($p['nom']); ?> (<?php echo sanitize($p['code_patrimoine']); ?>)
            </div>
            
            <?php if ($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Client *</label>
                    <select class="form-select" name="client_id" required>
                        <option value="">Choisir...</option>
                        <?php foreach ($clients as $c): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo sanitize($c['nom'] . ' ' . $c['prenom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date Début *</label>
                        <input type="date" class="form-control" name="date_debut" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date Fin *</label>
                        <input type="date" class="form-control" name="date_fin" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Durée (Nombre) *</label>
                        <input type="number" class="form-control" name="duree" placeholder="Ex: 12" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Type Durée *</label>
                        <select class="form-select" name="type_duree" required>
                            <option value="MENSUELLE">Mensuelle</option>
                            <option value="TRIMESTRIELLE">Trimestrielle</option>
                            <option value="SEMESTRIELLE">Semestrielle</option>
                            <option value="ANNUELLE">Annuelle</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Coût Total (DT) *</label>
                        <input type="number" step="0.01" class="form-control" name="loyer_total" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="<?php echo BASE_URL; ?>index.php?page=patrimoines" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Valider la Location</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
