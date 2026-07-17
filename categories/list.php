<?php
/* =========================================================
   categories/list.php -> READ operation
   Lists all waste categories and their point rates.
   ========================================================= */
require_once "../config.php";
$base = "../";
require_once "../includes/header.php";
?>

<div class="top-actions">
    <h1>Waste Categories</h1>
    <a class="btn" href="add.php">+ Add Category</a>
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
            <th>Category</th>
            <th>Points per Kg</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "SELECT * FROM waste_categories ORDER BY id";
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            echo "<tr><td colspan='4'>Error loading categories: " . mysqli_error($conn) . "</td></tr>";
        } elseif (mysqli_num_rows($result) === 0) {
            echo "<tr><td colspan='4'>No categories found.</td></tr>";
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td>" . htmlspecialchars($row['category_name']) . "</td>
                        <td>" . $row['points_per_kg'] . " pts/kg</td>
                        <td>
                            <a class='btn btn-small btn-edit' href='edit.php?id=" . $row['id'] . "'>Edit</a>
                            <a class='btn btn-small btn-delete' href='delete.php?id=" . $row['id'] . "'
                               onclick=\"return confirm('Delete this category?');\">Delete</a>
                        </td>
                      </tr>";
            }
        }
        ?>
    </table>
</div>

<?php require_once "../includes/footer.php"; ?>
