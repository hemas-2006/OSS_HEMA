<?php
/* =========================================================
   index.php - Dashboard
   Shows quick summary stats + a leaderboard of top recyclers.
   This page only READS data (no forms), so it demonstrates
   simple SELECT / JOIN / GROUP BY queries.
   ========================================================= */
require_once "config.php";
$base = ""; // we are in the root folder
require_once "includes/header.php";

// ---- Stat 1: total number of registered users ----
$totalUsers = 0;
$res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
if ($res) {
    $totalUsers = mysqli_fetch_assoc($res)['total'];
}

// ---- Stat 2: total recycling records submitted ----
$totalRecords = 0;
$res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM recycling_records");
if ($res) {
    $totalRecords = mysqli_fetch_assoc($res)['total'];
}

// ---- Stat 3: total eco points awarded across the system ----
$totalPoints = 0;
$res = mysqli_query($conn, "SELECT SUM(points_earned) AS total FROM recycling_records");
if ($res) {
    $row = mysqli_fetch_assoc($res);
    $totalPoints = $row['total'] ? $row['total'] : 0;
}

// ---- Leaderboard: top 5 users by total points ----
// Notice we do NOT store "total_points" in the users table.
// Instead we calculate it live using SUM() + GROUP BY.
// This avoids the data becoming out of sync (a good DB design practice).
$leaderboardSql = "
    SELECT u.name, SUM(r.points_earned) AS total_points, COUNT(r.id) AS submissions
    FROM users u
    JOIN recycling_records r ON u.id = r.user_id
    GROUP BY u.id, u.name
    ORDER BY total_points DESC
    LIMIT 5
";
$leaderboardRes = mysqli_query($conn, $leaderboardSql);
?>

<h1>Dashboard</h1>
<p>Welcome to the Eco Points Smart Recycling Reward System.</p>

<div class="stats">
    <div class="stat-box">
        <div class="number"><?php echo $totalUsers; ?></div>
        <div class="label">Registered Users</div>
    </div>
    <div class="stat-box">
        <div class="number"><?php echo $totalRecords; ?></div>
        <div class="label">Recycling Records</div>
    </div>
    <div class="stat-box">
        <div class="number"><?php echo $totalPoints; ?></div>
        <div class="label">Total Eco Points Awarded</div>
    </div>
</div>

<div class="card">
    <h2>&#127942; Leaderboard - Top Recyclers</h2>
    <table>
        <tr>
            <th>Rank</th>
            <th>Name</th>
            <th>Submissions</th>
            <th>Total Points</th>
        </tr>
        <?php
        if ($leaderboardRes && mysqli_num_rows($leaderboardRes) > 0) {
            $rank = 1;
            while ($row = mysqli_fetch_assoc($leaderboardRes)) {
                echo "<tr>
                        <td>#" . $rank++ . "</td>
                        <td>" . htmlspecialchars($row['name']) . "</td>
                        <td>" . $row['submissions'] . "</td>
                        <td><span class='badge'>" . $row['total_points'] . " pts</span></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No recycling records yet.</td></tr>";
        }
        ?>
    </table>
</div>

<div class="card">
    <h2>Quick Links</h2>
    <a class="btn" href="records/add.php">+ Add Recycling Record</a>
    <a class="btn" href="users/add.php">+ Add User</a>
    <a class="btn" href="categories/add.php">+ Add Waste Category</a>
</div>

<?php require_once "includes/footer.php"; ?>
