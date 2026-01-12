<?php
// public/reset_password.php
require_once '../app/Config/config.php';
require_once '../app/Core/Connexion.php';

try {
    $c = new Connexion();
    $pdo = $c->getConnexion();

    $email = 'admin@commune.com';
    $new_password = 'admin123';
    $hash = password_hash($new_password, PASSWORD_DEFAULT);

    // Check if admin exists
    $stmt = $pdo->prepare("SELECT * FROM agents WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Update password
        $update = $pdo->prepare("UPDATE agents SET password = ? WHERE id = ?");
        $update->execute([$hash, $user['id']]);
        echo "<h3 style='color: green;'>Mot de passe mis à jour !</h3>";
        echo "<p>Admin: <strong>$email</strong></p>";
        echo "<p>Nouveau mot de passe: <strong>$new_password</strong></p>";
    } else {
        // Create admin if not exists
        $insert = $pdo->prepare("INSERT INTO agents (nom, prenom, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $insert->execute(['Admin', 'System', $email, $hash, 'ADMIN']);
        echo "<h3 style='color: green;'>Compte Admin créé !</h3>";
        echo "<p>Admin: <strong>$email</strong></p>";
        echo "<p>Mot de passe: <strong>$new_password</strong></p>";
    }
    echo "<br><a href='index.php'>Retour à la connexion</a>";

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
