<?php
/* =========================================================
   categories/add.php -> CREATE operation
   ========================================================= */
require_once "../config.php";

$errors = [];
$category_name = "";
$points_per_kg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name']);
    $points_per_kg = trim($_POST['points_per_kg']);

    if (empty($category_name)) {
        $errors['category_name'] = "Category name is required.";
    }

    if ($points_per_kg === "") {
        $errors['points_per_kg'] = "Points per kg is required.";
    } elseif (!is_numeric($points_per_kg) || $points_per_kg <= 0) {
        $errors['points_per_kg'] = "Points per kg must be a positive number.";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO waste_categories (category_name, points_per_kg) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "si", $category_name, $points_per_kg);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: list.php?msg=Category added successfully");
            exit;
        } else {
            if (mysqli_errno($conn) === 1062) {
                $errors['category_name'] = "This category already exists.";
            } else {
                $errors['general'] = "Database error: " . mysqli_error($conn);
            }
        }
    }
}

$base = "../";
require_once "../includes/header.php";
?>

<h1>Add Waste Category</h1>

<div class="card">
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($errors['general']); ?></div>
    <?php endif; ?>

    <form method="POST" action="add.php" novalidate>
        <div class="form-group">
            <label>Category Name (e.g. Plastic, Paper, Metal)</label>
            <input type="text" name="category_name" value="<?php echo htmlspecialchars($category_name); ?>">
            <?php if (!empty($errors['category_name'])): ?>
                <div class="error-text"><?php echo $errors['category_name']; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Points Awarded per Kg</label>
            <input type="number" name="points_per_kg" value="<?php echo htmlspecialchars($points_per_kg); ?>">
            <?php if (!empty($errors['points_per_kg'])): ?>
                <div class="error-text"><?php echo $errors['points_per_kg']; ?></div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn">Save Category</button>
        <a class="btn" style="background:#777" href="list.php">Cancel</a>
    </form>
</div>

<?php require_once "../includes/footer.php"; ?>
