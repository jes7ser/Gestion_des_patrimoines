<?php require_once '../app/Views/includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestion des Clients</h2>
    <a href="<?php echo BASE_URL; ?>index.php?page=clients&action=add" class="btn btn-primary"><i class="fas fa-plus"></i> Nouveau Client</a>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <form action="" method="GET" class="d-flex">
            <input type="hidden" name="page" value="clients">
            <input type="text" name="search" id="searchInput" class="form-control me-2" placeholder="Rechercher nom/CIN" value="<?php echo sanitize($search); ?>">
            <button type="submit" class="btn btn-outline-primary">Rechercher</button>
        </form>
    </div>
</div>

<div class="card-box">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>CIN</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="clientsTableBody">
            <?php foreach ($clients as $c): ?>
            <tr>
                <td><?php echo sanitize($c['nom']); ?></td>
                <td><?php echo sanitize($c['prenom']); ?></td>
                <td><?php echo sanitize($c['cin']); ?></td>
                <td><?php echo sanitize($c['telephone']); ?></td>
                <td><?php echo sanitize($c['email']); ?></td>
                <td>
                    <a href="<?php echo BASE_URL; ?>index.php?page=clients&action=edit&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                    <a href="<?php echo BASE_URL; ?>index.php?page=clients&action=delete&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer l\'archivage ?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let query = this.value;
    fetch('<?php echo BASE_URL; ?>index.php?page=clients&ajax=1&search=' + encodeURIComponent(query))
    .then(response => response.text())
    .then(html => {
        document.getElementById('clientsTableBody').innerHTML = html;
    });
});
</script>

<?php require_once '../app/Views/includes/footer.php'; ?>
