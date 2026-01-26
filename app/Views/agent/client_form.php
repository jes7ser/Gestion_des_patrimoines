<?php require_once '../app/Views/includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-box">
            <h3 class="mb-4"><?php echo isset($client) ? 'Modifier' : 'Ajouter'; ?> un Client</h3>
            <?php if ($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>

            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nom *</label>
                        <input type="text" class="form-control" name="nom" value="<?php echo isset($client) ? sanitize($client['nom']) : ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prénom *</label>
                        <input type="text" class="form-control" name="prenom" value="<?php echo isset($client) ? sanitize($client['prenom']) : ''; ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">CIN *</label>
                        <input type="text" class="form-control" name="cin" value="<?php echo isset($client) ? sanitize($client['cin']) : ''; ?>" required pattern="\d{8}" maxlength="8" minlength="8" title="Le CIN doit contenir 8 chiffres">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="text" class="form-control" name="telephone" value="<?php echo isset($client) ? sanitize($client['telephone']) : ''; ?>" pattern="\d{8}" maxlength="8" title="Le téléphone doit contenir 8 chiffres">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="<?php echo isset($client) ? sanitize($client['email']) : ''; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Adresse</label>
                    <textarea class="form-control" name="adresse" rows="2"><?php echo isset($client) ? sanitize($client['adresse']) : ''; ?></textarea>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="<?php echo BASE_URL; ?>index.php?page=clients" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
