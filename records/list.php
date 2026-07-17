<?php
/* =========================================================
   records/list.php -> READ operation
   This is the MAIN table of the project. We JOIN it with
   users and waste_categories so the table shows readable
   names instead of just id numbers.
   ========================================================= */
require_once "../config.php";
$base = "../";
require_once "../includes/header.php";
?>

<div class="top-actions">
    <h1>Recycling Records</h1>
    <a class="btn" href="add.php">+ Add Record</a>
</div>

<?php
if (isset($_GET['msg'])) {
    $type = isset($_GET['type']) && $_GET['type'] === 'error' ? 'alert-error' : 'alert-success';
    echo "<div class='alert $type'>" . htmlspecialchars($_GET['msg']) . "</div>";
}
?>

<div class="card">
    <table>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Waste Type</th>
            <th>Quantity (kg)</th>
            <th>Points Earned</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "
            SELECT r.id, r.quantity_kg, r.points_earned, r.date_submitted,
                   u.name AS user_name,
                   c.category_name
            FROM recycling_records r
            JOIN users u ON r.user_id = u.id
            JOIN waste_categories c ON r.category_id = c.id
            ORDER BY r.id DESC
        ";
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            echo "<tr><td colspan='7'>Error loading records: " . mysqli_error($conn) . "</td></tr>";
        } elseif (mysqli_num_rows($result) === 0) {
            echo "<tr><td colspan='7'>No recycling records found.</td></tr>";
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td>" . htmlspecialchars($row['user_name']) . "</td>
                        <td>" . htmlspecialchars($row['category_name']) . "</td>
                        <td>" . $row['quantity_kg'] . "</td>
                        <td><span class='badge'>" . $row['points_earned'] . " pts</span></td>
                        <td>" . $row['date_submitted'] . "</td>
                        <td>
                            <a class='btn btn-small btn-edit' href='edit.php?id=" . $row['id'] . "'>Edit</a>
                            <a class='btn btn-small btn-delete' href='delete.php?id=" . $row['id'] . "'
                               onclick=\"return confirm('Delete this record?');\">Delete</a>
                        </td>
                      </tr>";
            }
        }
        ?>
    </table>
</div>

<?php require_once "../includes/footer.php"; ?>
