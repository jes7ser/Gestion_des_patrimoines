<?php
require_once 'app/Config/config.php';
require_once 'app/Core/Connexion.php';

$db = (new Connexion())->getConnexion();
$stmt = $db->query("SELECT id, code_patrimoine, nom, etat FROM patrimoines");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Found " . count($rows) . " patrimoines:\n";
foreach ($rows as $r) {
    echo "ID: {$r['id']} | Code: {$r['code_patrimoine']} | Nom: {$r['nom']} | Etat: {$r['etat']}\n";
}
?>
