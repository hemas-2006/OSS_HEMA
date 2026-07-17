<?php
/* =========================================================
   users/delete.php  -> DELETE operation
   Deletes a user by ID. Because the recycling_records table
   has "ON DELETE CASCADE" on its user_id foreign key, deleting
   a user automatically deletes their recycling records too.
   ========================================================= */
require_once "../config.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: list.php?msg=Invalid user ID&type=error");
    exit;
}

$stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: list.php?msg=User deleted successfully");
} else {
    header("Location: list.php?msg=" . urlencode("Could not delete user: " . mysqli_error($conn)) . "&type=error");
}
exit;
