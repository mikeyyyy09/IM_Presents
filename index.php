<?php
require_once 'config/database.php';
$pageTitle = 'Home';
include 'includes/header.php';

$db = new Database();
?>

<section class="hero">
    <h2>Welcome to Event Registration System</h2>
    <p>Manage your events, users, and registrations efficiently</p>
</section>

<section class="stats-grid">
    <?php
    $tables = ['users', 'events', 'categories', 'registrations', 'payments'];
    $icons = [
        'users' => '👥',
        'events' => '📅',
        'categories' => '🏷️',
        'registrations' => '📝',
        'payments' => '💰'
    ];
    
    $titles = [
        'users' => 'Total Users',
        'events' => 'Total Events',
        'categories' => 'Categories',
        'registrations' => 'Registrations',
        'payments' => 'Payments'
    ];
    
    foreach ($tables as $table) {
        $result = $db->query("SELECT COUNT(*) as count FROM $table");
        $row = $result->fetch_assoc();
        $count = $row['count'];
        
        echo "
        <div class='stat-card'>
            <div class='stat-icon'>{$icons[$table]}</div>
            <div class='stat-content'>
                <h3>{$titles[$table]}</h3>
                <p class='stat-number'>{$count}</p>
            </div>
        </div>";
    }
    ?>
</section>

<section class="recent-activity">
    <h2>Recent Registrations</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Event</th>
                <th>Registration Date</th>
                <th>Status</th>
                <th>Registered On</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT r.*, u.full_name, e.event_name 
                      FROM registrations r 
                      JOIN users u ON r.user_id = u.user_id 
                      JOIN events e ON r.event_id = e.event_id 
                      ORDER BY r.created_at DESC LIMIT 5";
            $result = $db->query($query);
            
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $statusClass = strtolower($row['status']);
                    echo "<tr>
                            <td>{$row['full_name']}</td>
                            <td>{$row['event_name']}</td>
                            <td>{$row['registration_date']}</td>
                            <td><span class='status-badge {$statusClass}'>{$row['status']}</span></td>
                            <td>{$row['created_at']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='empty-state'>No recent registrations</td></tr>";
            }
            ?>
        </tbody>
    </table>
</section>

<section class="quick-actions">
    <h2>Quick Actions</h2>
    <div class="action-buttons">
        <a href="users.php" class="action-btn">👥 Manage Users</a>
        <a href="events.php" class="action-btn">📅 Manage Events</a>
        <a href="registrations.php" class="action-btn">📝 New Registration</a>
        <a href="payments.php" class="action-btn">💰 Record Payment</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>