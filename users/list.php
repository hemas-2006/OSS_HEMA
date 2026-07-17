<?php
/* =========================================================
   users/list.php  -> READ operation
   Shows every registered user in a table.
   ========================================================= */
require_once "../config.php";
$base = "../";
require_once "../includes/header.php";
?>

<div class="top-actions">
    <h1>Users</h1>
    <a class="btn" href="add.php">+ Add User</a>
</div>

<?php
// Show a success/error message passed in the URL (?msg=...)
if (isset($_GET['msg'])) {
    $type = isset($_GET['type']) && $_GET['type'] === 'error' ? 'alert-error' : 'alert-success';
    echo "<div class='alert $type'>" . htmlspecialchars($_GET['msg']) . "</div>";
}
?>

<div class="card">
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Joined On</th>
            <th>Actions</th>
        </tr>
        <?php
        // Simple SELECT query - no user input involved here, so no
        // injection risk, a plain query is fine for a full listing.
        $sql = "SELECT * FROM users ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            echo "<tr><td colspan='6'>Error loading users: " . mysqli_error($conn) . "</td></tr>";
        } elseif (mysqli_num_rows($result) === 0) {
            echo "<tr><td colspan='6'>No users found. Click 'Add User' to create one.</td></tr>";
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td>" . htmlspecialchars($row['name']) . "</td>
                        <td>" . htmlspecialchars($row['email']) . "</td>
                        <td>" . htmlspecialchars($row['phone']) . "</td>
                        <td>" . $row['join_date'] . "</td>
                        <td>
                            <a class='btn btn-small btn-edit' href='edit.php?id=" . $row['id'] . "'>Edit</a>
                            <a class='btn btn-small btn-delete' href='delete.php?id=" . $row['id'] . "'
                               onclick=\"return confirm('Delete this user? Their recycling records will also be removed.');\">Delete</a>
                        </td>
                      </tr>";
            }
        }
        ?>
    </table>
</div>

<?php require_once "../includes/footer.php"; ?>
