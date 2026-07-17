<?php
/* =========================================================
   categories/delete.php -> DELETE operation
   ========================================================= */
require_once "../config.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: list.php?msg=Invalid category ID&type=error");
    exit;
}

$stmt = mysqli_prepare($conn, "DELETE FROM waste_categories WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: list.php?msg=Category deleted successfully");
} else {
    header("Location: list.php?msg=" . urlencode("Could not delete category: " . mysqli_error($conn)) . "&type=error");
}
exit;
