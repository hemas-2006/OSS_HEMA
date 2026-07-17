<?php
/* =========================================================
   users/edit.php  -> UPDATE operation
   Loads an existing user by ID, lets the admin change the
   details, validates, then updates the row.
   ========================================================= */
require_once "../config.php";

$errors = [];

// ---- Step 1: get the ID from the URL and validate it ----
$id = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['id']) ? (int) $_POST['id'] : 0);

if ($id <= 0) {
    header("Location: list.php?msg=Invalid user ID&type=error");
    exit;
}

// ---- Step 2: fetch the current user data using a prepared statement ----
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: list.php?msg=User not found&type=error");
    exit;
}

$name  = $user['name'];
$email = $user['email'];
$phone = $user['phone'];

// ---- Step 3: handle the form submission ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }
    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address.";
    }
    if (empty($phone)) {
        $errors['phone'] = "Phone number is required.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors['phone'] = "Phone number must be exactly 10 digits.";
    }

    if (empty($errors)) {
        $updateStmt = mysqli_prepare($conn, "UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
        mysqli_stmt_bind_param($updateStmt, "sssi", $name, $email, $phone, $id);

        if (mysqli_stmt_execute($updateStmt)) {
            header("Location: list.php?msg=User updated successfully");
            exit;
        } else {
            if (mysqli_errno($conn) === 1062) {
                $errors['email'] = "This email is already used by another user.";
            } else {
                $errors['general'] = "Database error: " . mysqli_error($conn);
            }
        }
    }
}

$base = "../";
require_once "../includes/header.php";
?>

<h1>Edit User</h1>

<div class="card">
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($errors['general']); ?></div>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?php echo $id; ?>" novalidate>
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
            <?php if (!empty($errors['name'])): ?>
                <div class="error-text"><?php echo $errors['name']; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <?php if (!empty($errors['email'])): ?>
                <div class="error-text"><?php echo $errors['email']; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Phone (10 digits)</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
            <?php if (!empty($errors['phone'])): ?>
                <div class="error-text"><?php echo $errors['phone']; ?></div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn">Update User</button>
        <a class="btn" style="background:#777" href="list.php">Cancel</a>
    </form>
</div>

<?php require_once "../includes/footer.php"; ?>
