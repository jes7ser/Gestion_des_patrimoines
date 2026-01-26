<?php
require_once 'app/Config/config.php';
require_once 'app/Core/Connexion.php';

$db = (new Connexion())->getConnexion();

// Find IDs to delete
$sql = "SELECT id, code_patrimoine FROM patrimoines WHERE code_patrimoine LIKE 'TEST%' OR nom LIKE '%Test%'";
$toDelete = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

if (count($toDelete) > 0) {
    echo "Deleting " . count($toDelete) . " test assets...\n";
    foreach ($toDelete as $item) {
        echo "Deleting ID: {$item['id']} (Code: {$item['code_patrimoine']})\n";
        // Delete locations first (foreign key constraint might be ON DELETE RESTRICT, though schema says ON DELETE CASCADE for history, but locations?)
        // Schema: FOREIGN KEY (`patrimoine_id`) REFERENCES `patrimoines` (`id`) -> No ON DELETE specified, so defaults to RESTRICT usually.
        // I need to delete locations manually just in case.
        $db->query("DELETE FROM locations WHERE patrimoine_id = {$item['id']}");
        $db->query("DELETE FROM ventes WHERE patrimoine_id = {$item['id']}");
        $db->query("DELETE FROM historique_patrimoine WHERE patrimoine_id = {$item['id']}");
        
        // Finally delete the asset
        $db->query("DELETE FROM patrimoines WHERE id = {$item['id']}");
    }
    echo "Done.\n";
} else {
    echo "No test assets found matching pattern 'TEST%' or '%Test%'.\n";
}
?>
