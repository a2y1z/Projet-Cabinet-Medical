<?php
// Proxy to Controller
$id = $_GET['id'] ?? null;
if ($id) {
    header("Location: ../../controllers/ConsultationController.php?action=delete&id=" . $id);
} else {
    header("Location: list.php");
}
exit;
?>