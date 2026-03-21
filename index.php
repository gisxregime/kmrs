<?php
require('config.php');
require_login();

$displayName = (string) ($_SESSION['display_name'] ?? 'User');
$userId = (int) ($_SESSION['user_id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Tribal Tours | Dashboard</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body class="bg-light">
	<main class="container py-5">
		<div class="card p-4 shadow-sm">
			<h1 class="h3 mb-3">Welcome, <?php echo e($displayName); ?>!</h1>
			<p class="mb-1">You are signed in and your auth flow is now active.</p>
			<p class="text-muted mb-4">Session user id: <?php echo e((string) $userId); ?></p>
			<div>
				<a class="btn btn-primary me-2" href="login.php">Go to Login</a>
				<a class="btn btn-outline-danger" href="logout.php">Log Out</a>
			</div>
		</div>
	</main>
</body>
</html>
