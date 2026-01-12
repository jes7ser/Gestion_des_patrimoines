<?php require_once '../app/Views/includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card-box">
            <h3 class="mb-4"><?php echo isset($p) ? 'Modifier' : 'Ajouter'; ?> un Patrimoine</h3>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Code Patrimoine *</label>
                        <input type="text" class="form-control" name="code_patrimoine" value="<?php echo isset($p) ? sanitize($p['code_patrimoine']) : ''; ?>" <?php echo isset($p) ? 'readonly' : 'required'; ?>>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Nom du bien *</label>
                        <input type="text" class="form-control" name="nom" value="<?php echo isset($p) ? sanitize($p['nom']) : ''; ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Type *</label>
                        <select class="form-select" name="type" required>
                            <option value="">Choisir...</option>
                            <?php 
                            $types = ['Terrain', 'Immeuble', 'Appartement', 'Local Commercial', 'Équipement Public', 'Autre'];
                            foreach($types as $t) {
                                $selected = (isset($p) && $p['type'] == $t) ? 'selected' : '';
                                echo "<option value='$t' $selected>$t</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Surface (m²) *</label>
                        <input type="number" step="0.01" class="form-control" name="surface" value="<?php echo isset($p) ? $p['surface'] : ''; ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Prix de base (DT) *</label>
                        <input type="number" step="0.01" class="form-control" name="prix_base" value="<?php echo isset($p) ? $p['prix_base'] : ''; ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Adresse *</label>
                        <input type="text" class="form-control" name="adresse" value="<?php echo isset($p) ? sanitize($p['adresse']) : ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Quartier</label>
                        <input type="text" class="form-control" name="quartier" value="<?php echo isset($p) ? sanitize($p['quartier']) : ''; ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Date d'acquisition</label>
                        <input type="date" class="form-control" name="date_acquisition" value="<?php echo isset($p) ? $p['date_acquisition'] : ''; ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Valeur Estimée (DT)</label>
                        <input type="number" step="0.01" class="form-control" name="valeur_estimee" value="<?php echo isset($p) ? $p['valeur_estimee'] : ''; ?>">
                    </div>
                    <?php if (isset($p)): ?>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">État</label>
                        <select class="form-select" name="etat">
                            <?php 
                            $etats = ['DISPONIBLE', 'LOUE', 'VENDU', 'HORS_SERVICE'];
                            foreach($etats as $e) {
                                $selected = ($p['etat'] == $e) ? 'selected' : '';
                                echo "<option value='$e' $selected>$e</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3"><?php echo isset($p) ? sanitize($p['description']) : ''; ?></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="<?php echo BASE_URL; ?>index.php?page=patrimoines" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../app/Views/includes/footer.php'; ?>
