<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../../Model/executive/db.php";

// Check login (matches loginController.php)
if (
    !isset($_SESSION["loged_in"]) ||
    $_SESSION["loged_in"] !== true ||
    !isset($_SESSION["executive_id"])
) {
    header("Location: login.php");
    exit();
}

$db = new Database();

// Live account status check
if (!$db->isExecutiveActive((int) $_SESSION["executive_id"])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$ExecutiveName = $_SESSION["executive_name"] ?? "Executive";
$ClubName = $_SESSION["club_name"] ?? "";
?>
<!doctype html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>ClubKit - Executive Dashboard</title>
		<link rel="stylesheet" href="../../Design/executive/dashboard.css" />
	</head>
	<body>
		<div class="navbar">
			<div class="nav-brand">
				<span class="logo">ClubKit</span>
				<span class="badge">Executive Portal</span>
			</div>
			<div class="nav-links">
				<a href="dashboard.php" class="nav-item active">Dashboard</a>
			</div>
			<div class="nav-user">
				<span class="welcome-text">
					Welcome, <strong><?= htmlspecialchars($ExecutiveName) ?></strong>
				</span>
				<a href="../../../Controller/executive/logoutController.php" class="nav-logout">Sign Out</a>
			</div>
		</div>

		<div class="dashboard-container">
			<div class="box">
				<div class="dashboard-header">
					<h1>Executive Workspace</h1>
					<p>
						<?= $ClubName !== "" ? htmlspecialchars($ClubName) . " — " : "" ?>Select a module to manage club operations
					</p>
				</div>

				<div class="menu-grid">
					<a href="members.php" class="menu-card">
						<div class="card-icon">👥</div>
						<h2>Member Management</h2>
						<p>
							Approve new executives, search active members, and
							update committee roles.
						</p>
						<span class="card-link">Open Members &rarr;</span>
					</a>

					<a href="budget_request.php" class="menu-card">
						<div class="card-icon">💰</div>
						<h2>Budget Request</h2>
						<p>
							Submit general club budget requests to the Treasurer
							and track approval status.
						</p>
						<span class="card-link">Open Budget Request &rarr;</span>
					</a>

					<a href="announcements.php" class="menu-card">
						<div class="card-icon">📢</div>
						<h2>Announcements</h2>
						<p>
							Send targeted notices to all members, volunteers, or
							senior executives.
						</p>
						<span class="card-link">Open Announcements &rarr;</span>
					</a>
				</div>
			</div>
		</div>
	</body>
</html>