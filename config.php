<?php
/* =========================================================
   config.php
   This is the ONE file that connects the whole project to
   the MySQL database. Every other page includes this file
   first so it can talk to the database.
   ========================================================= */

// Turn OFF mysqli's automatic "throw exception" behaviour so
// that we can catch and show our OWN friendly error messages
// (this is what fulfils the "error handling" requirement).
mysqli_report(MYSQLI_REPORT_OFF);

// ---- Database credentials ----
// Change these if your MySQL username/password is different.
$host     = "localhost";
$db_user  = "root";
$db_pass  = "newpassword";
$db_name  = "eco_points_db";

// ---- Attempt connection ----
$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

// ---- Error handling for connection failure ----
if (!$conn) {
    // die() stops the script and shows a clear message instead
    // of a confusing raw MySQL error to the user.
    die("
        <div style='font-family:sans-serif;background:#fdecea;color:#611a15;
                    padding:20px;margin:40px;border-radius:8px;border:1px solid #f5c2c0;'>
            <h2>Database Connection Failed</h2>
            <p>Please make sure MySQL is running and the database
               <b>eco_points_db</b> has been created using schema.sql.</p>
            <p><b>Technical details:</b> " . mysqli_connect_error() . "</p>
        </div>
    ");
}
?>
