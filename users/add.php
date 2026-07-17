<?php
/* =========================================================
   users/add.php  -> CREATE operation
   Shows a form, validates it, then inserts a new row into
   the users table using a PREPARED STATEMENT (prevents SQL
   injection - explain this in your viva!).
   ========================================================= */
require_once "../config.php";

$errors = [];
$name = $email = $phone = "";

// This block only runs when the form is submitted (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ---- Get and clean form input ----
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    // ---- Validation ----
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

    // ---- If no validation errors, insert into database ----
    if (empty($errors)) {
        $sql = "INSERT INTO users (name, email, phone) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sss", $name, $email, $phone);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: list.php?msg=User added successfully");
                exit;
            } else {
                // Handles duplicate email (UNIQUE constraint) or other DB errors
                if (mysqli_errno($conn) === 1062) {
                    $errors['email'] = "This email is already registered.";
                } else {
                    $errors['general'] = "Database error: " . mysqli_error($conn);
                }
            }
            mysqli_stmt_close($stmt);
        } else {
            $errors['general'] = "Query preparation failed: " . mysqli_error($conn);
        }
    }
}

$base = "../";
require_once "../includes/header.php";
?>

<h1>Add User</h1>

<div class="card">
    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($errors['general']); ?></div>
    <?php endif; ?>

    <form method="POST" action="add.php" novalidate>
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

        <button type="submit" class="btn">Save User</button>
        <a class="btn" style="background:#777" href="list.php">Cancel</a>
    </form>
</div>

<?php require_once "../includes/footer.php"; ?>
