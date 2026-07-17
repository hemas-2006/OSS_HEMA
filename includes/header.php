<?php
/* =========================================================
   header.php
   Shared navigation bar included at the top of every page.
   The variable $base tells this file how far "up" it needs
   to go to reach the project root:
     - pages inside root      -> $base = ""
     - pages inside a subfolder (users/, categories/, records/) -> $base = "../"
   ========================================================= */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Eco Points - Smart Recycling Reward System</title>
    <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
</head>
<body>

<nav>
    <a class="brand" href="<?php echo $base; ?>index.php">&#9850; Eco Points</a>
    <div class="links">
        <a href="<?php echo $base; ?>index.php">Dashboard</a>
        <a href="<?php echo $base; ?>users/list.php">Users</a>
        <a href="<?php echo $base; ?>categories/list.php">Waste Categories</a>
        <a href="<?php echo $base; ?>records/list.php">Recycling Records</a>
    </div>
</nav>

<div class="container">
