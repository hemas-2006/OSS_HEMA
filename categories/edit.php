<?php
/* =========================================================
   categories/edit.php -> UPDATE operation
   ========================================================= */
require_once "../config.php";

$errors = [];
$id = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['id']) ? (int) $_POST['id'] : 0);

if ($id <= 0) {
    header("Location: list.php?msg=Invalid category ID&type=error");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM waste_categories WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$category = mysqli_fetch_assoc($result);

if (!$category) {
    header("Location: list.php?msg=Category not found&type=error");
    exit;
}

$category_name = $category['category_name'];
$points_per_kg = $category['points_per_kg'];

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
        $updateStmt = mysqli_prepare($conn, "UPDATE waste_categories SET category_name = ?, points_per_kg = ? WHERE id = ?");
        mysqli_stmt_bind_param($updateStmt, "sii", $category_name, $points_per_kg, $id);

        if (mysqli_stmt_execute($updateStmt)) {
            header("Location: list.php?msg=Category updated successfully");
            exit;
        } else {
            if (mysqli_errno($conn) === 1062) {
                $errors['category_name'] = "This category name already exists.";
            } else {
                $errors['general'] = "Database error: " . mysqli_error($conn);
            }
        }
    }
}

$base = "../";
require_once "../includes/header.php";
?>

<h1>Edit Waste Category</h1>

<div class="card">
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($errors['general']); ?></div>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?php echo $id; ?>" novalidate>
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div class="form-group">
            <label>Category Name</label>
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

        <button type="submit" class="btn">Update Category</button>
        <a class="btn" style="background:#777" href="list.php">Cancel</a>
    </form>
</div>

<?php require_once "../includes/footer.php"; ?>
