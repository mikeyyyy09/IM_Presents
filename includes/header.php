<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Event Registration System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">Event Registration System</h1>
            <ul class="nav-links">
                <li><a href="index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>Home</a></li>
                <li><a href="users.php" <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'class="active"' : ''; ?>>Users</a></li>
                <li><a href="events.php" <?php echo basename($_SERVER['PHP_SELF']) == 'events.php' ? 'class="active"' : ''; ?>>Events</a></li>
                <li><a href="categories.php" <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'class="active"' : ''; ?>>Categories</a></li>
                <li><a href="registrations.php" <?php echo basename($_SERVER['PHP_SELF']) == 'registrations.php' ? 'class="active"' : ''; ?>>Registrations</a></li>
                <li><a href="payments.php" <?php echo basename($_SERVER['PHP_SELF']) == 'payments.php' ? 'class="active"' : ''; ?>>Payments</a></li>
            </ul>
        </div>
    </nav>
    
    <main class="container">