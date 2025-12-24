<?php
// Proxy to Controller
$id = $_GET['id'] ?? null;
if ($id) {
    header("Location: ../../controllers/RendezVousController.php?action=delete&id=" . $id);
} else {
    header("Location: list.php");
}
exit;
?>