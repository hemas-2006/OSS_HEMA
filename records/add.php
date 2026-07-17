<?php
/* =========================================================
   records/add.php -> CREATE operation
   The admin picks a user + waste category + quantity.
   Points are calculated automatically as:
        points = quantity_kg * points_per_kg (of that category)
   We recalculate this on the SERVER (not just trust JavaScript)
   so the value can never be faked by the user.
   ========================================================= */
require_once "../config.php";

$errors = [];
$user_id = $category_id = $quantity_kg = "";
$date_submitted = date("Y-m-d");

// ---- Load dropdown data ----
$users = mysqli_query($conn, "SELECT id, name FROM users ORDER BY name");
$categories = mysqli_query($conn, "SELECT id, category_name, points_per_kg FROM waste_categories ORDER BY category_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int) $_POST['user_id'];
    $category_id = (int) $_POST['category_id'];
    $quantity_kg = trim($_POST['quantity_kg']);
    $date_submitted = trim($_POST['date_submitted']);

    // ---- Validation ----
    if ($user_id <= 0) {
        $errors['user_id'] = "Please select a user.";
    }
    if ($category_id <= 0) {
        $errors['category_id'] = "Please select a waste category.";
    }
    if ($quantity_kg === "") {
        $errors['quantity_kg'] = "Quantity is required.";
    } elseif (!is_numeric($quantity_kg) || $quantity_kg <= 0) {
        $errors['quantity_kg'] = "Quantity must be a positive number.";
    }
    if (empty($date_submitted)) {
        $errors['date_submitted'] = "Date is required.";
    }

    if (empty($errors)) {
        // ---- Fetch the points_per_kg rate for the chosen category ----
        $rateStmt = mysqli_prepare($conn, "SELECT points_per_kg FROM waste_categories WHERE id = ?");
        mysqli_stmt_bind_param($rateStmt, "i", $category_id);
        mysqli_stmt_execute($rateStmt);
        $rateResult = mysqli_stmt_get_result($rateStmt);
        $rateRow = mysqli_fetch_assoc($rateResult);

        if (!$rateRow) {
            $errors['category_id'] = "Selected category no longer exists.";
        } else {
            $points_earned = round($quantity_kg * $rateRow['points_per_kg']);

            $stmt = mysqli_prepare($conn, "INSERT INTO recycling_records (user_id, category_id, quantity_kg, points_earned, date_submitted) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "iidis", $user_id, $category_id, $quantity_kg, $points_earned, $date_submitted);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: list.php?msg=" . urlencode("Record added successfully - $points_earned points awarded!"));
                exit;
            } else {
                $errors['general'] = "Database error: " . mysqli_error($conn);
            }
        }
    }
}

$base = "../";
require_once "../includes/header.php";
?>

<h1>Add Recycling Record</h1>

<div class="card">
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($errors['general']); ?></div>
    <?php endif; ?>

    <form method="POST" action="add.php" novalidate>
        <div class="form-group">
            <label>User</label>
            <select name="user_id">
                <option value="">-- Select User --</option>
                <?php
                mysqli_data_seek($users, 0);
                while ($u = mysqli_fetch_assoc($users)) {
                    $selected = ($u['id'] == $user_id) ? "selected" : "";
                    echo "<option value='{$u['id']}' $selected>" . htmlspecialchars($u['name']) . "</option>";
                }
                ?>
            </select>
            <?php if (!empty($errors['user_id'])): ?>
                <div class="error-text"><?php echo $errors['user_id']; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Waste Category</label>
            <select name="category_id" id="category_id">
                <option value="">-- Select Category --</option>
                <?php
                mysqli_data_seek($categories, 0);
                while ($c = mysqli_fetch_assoc($categories)) {
                    $selected = ($c['id'] == $category_id) ? "selected" : "";
                    echo "<option value='{$c['id']}' data-rate='{$c['points_per_kg']}' $selected>"
                        . htmlspecialchars($c['category_name']) . " ({$c['points_per_kg']} pts/kg)</option>";
                }
                ?>
            </select>
            <?php if (!empty($errors['category_id'])): ?>
                <div class="error-text"><?php echo $errors['category_id']; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Quantity (kg)</label>
            <input type="number" step="0.01" name="quantity_kg" id="quantity_kg" value="<?php echo htmlspecialchars($quantity_kg); ?>">
            <?php if (!empty($errors['quantity_kg'])): ?>
                <div class="error-text"><?php echo $errors['quantity_kg']; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Date Submitted</label>
            <input type="date" name="date_submitted" value="<?php echo htmlspecialchars($date_submitted); ?>">
            <?php if (!empty($errors['date_submitted'])): ?>
                <div class="error-text"><?php echo $errors['date_submitted']; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Estimated Points (auto-calculated, for preview only)</label>
            <input type="text" id="preview_points" value="0" disabled>
        </div>

        <button type="submit" class="btn">Save Record</button>
        <a class="btn" style="background:#777" href="list.php">Cancel</a>
    </form>
</div>

<script>
// Small JS helper just so the user can SEE the points before
// submitting. The real, trusted calculation happens in PHP above.
const categorySelect = document.getElementById('category_id');
const qtyInput = document.getElementById('quantity_kg');
const preview = document.getElementById('preview_points');

function updatePreview() {
    const selected = categorySelect.options[categorySelect.selectedIndex];
    const rate = selected ? parseFloat(selected.getAttribute('data-rate')) || 0 : 0;
    const qty = parseFloat(qtyInput.value) || 0;
    preview.value = Math.round(rate * qty);
}

categorySelect.addEventListener('change', updatePreview);
qtyInput.addEventListener('input', updatePreview);
updatePreview();
</script>

<?php require_once "../includes/footer.php"; ?>
