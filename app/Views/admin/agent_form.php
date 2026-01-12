<?php require_once '../app/Views/includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-box">
            <h3 class="mb-4"><?php echo isset($agent) ? 'Modifier' : 'Ajouter'; ?> un Agent</h3>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nom" class="form-label">Nom *</label>
                        <input type="text" class="form-control" name="nom" value="<?php echo isset($agent) ? sanitize($agent['nom']) : ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="prenom" class="form-label">Prénom *</label>
                        <input type="text" class="form-control" name="prenom" value="<?php echo isset($agent) ? sanitize($agent['prenom']) : ''; ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" class="form-control" name="email" value="<?php echo isset($agent) ? sanitize($agent['email']) : ''; ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Mot de passe <?php echo isset($agent) ? '(Vide = inchangé)' : '*'; ?></label>
                        <input type="password" class="form-control" name="password" <?php echo isset($agent) ? '' : 'required'; ?>>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="telephone" class="form-label">Téléphone</label>
                        <input type="text" class="form-control" name="telephone" value="<?php echo isset($agent) ? sanitize($agent['telephone']) : ''; ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Rôle</label>
                    <select class="form-select" name="role">
                        <option value="AGENT" <?php if(isset($agent) && $agent['role'] == 'AGENT') echo 'selected'; ?>>Agent</option>
                        <option value="ADMIN" <?php if(isset($agent) && $agent['role'] == 'ADMIN') echo 'selected'; ?>>Administrateur</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="<?php echo BASE_URL; ?>index.php?page=admin&action=agents" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
