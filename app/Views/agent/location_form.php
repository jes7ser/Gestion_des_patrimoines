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
                        <input type="date" class="form-control" name="date_debut" id="date_debut" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date Fin *</label>
                        <input type="date" class="form-control" name="date_fin" id="date_fin" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Type Durée *</label>
                        <select class="form-select" name="type_duree" id="type_duree" required>
                            <option value="MENSUELLE">Mensuelle</option>
                            <option value="TRIMESTRIELLE">Trimestrielle</option>
                            <option value="SEMESTRIELLE">Semestrielle</option>
                            <option value="ANNUELLE">Annuelle</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Durée (Nombre) *</label>
                        <input type="number" class="form-control" name="duree" id="duree" placeholder="Saisir la durée..." required>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateDebut = document.getElementById('date_debut');
    const dateFin = document.getElementById('date_fin');
    const typeDuree = document.getElementById('type_duree');
    const dureeInput = document.getElementById('duree');

    function calculateDuration() {
        const start = new Date(dateDebut.value);
        const end = new Date(dateFin.value);
        const type = typeDuree.value;

        if (start && end && start < end) {
            let months = (end.getFullYear() - start.getFullYear()) * 12;
            months -= start.getMonth();
            months += end.getMonth();
            
            // Adjust for days (if end day is before start day, subtract a month ?)
            // Simple approximation for now, or accurate logic:
            // Let's use exact difference logic if possible, but standard renting usually aligns on months.
            // We'll stick to month diff. 
            if (end.getDate() < start.getDate()) {
                months--;
            }
            
            // Allow partial months? Usually duration is an integer?
            // User requested "Nombre".
            // Let's ensure non-negative.
            if (months < 0) months = 0;

            let result = 0;
            switch(type) {
                case 'MENSUELLE':
                    result = months;
                    break;
                case 'TRIMESTRIELLE':
                    result = (months / 3).toFixed(1);
                    break;
                case 'SEMESTRIELLE':
                    result = (months / 6).toFixed(1);
                    break;
                case 'ANNUELLE':
                    result = (months / 12).toFixed(1);
                    break;
            }
            
            // If result is effectively an integer, parse it
            if (result % 1 === 0) result = parseInt(result);
            
            dureeInput.value = result > 0 ? result : '';
        }
    }

    dateDebut.addEventListener('change', calculateDuration);
    dateFin.addEventListener('change', calculateDuration);
    typeDuree.addEventListener('change', calculateDuration);
});
</script>

<?php require_once '../app/Views/includes/footer.php'; ?>
