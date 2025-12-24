<?php
// Proxy to Controller
$id = $_GET['id'] ?? null;
if ($id) {
    header("Location: ../../controllers/DossierMedicalController.php?action=delete&id=" . $id);
} else {
    header("Location: list.php");
}
exit;
?>