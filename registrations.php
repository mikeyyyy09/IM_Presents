<?php
require_once 'config/database.php';
$pageTitle = 'Registrations';
include 'includes/header.php';

$db = new Database();
$message = '';
$messageType = '';

// Handle Create
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    $user_id = (int)$_POST['user_id'];
    $event_id = (int)$_POST['event_id'];
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : 'NULL';
    $registration_date = $_POST['registration_date'];
    $status = $_POST['status'];
    $notes = $db->escapeString($_POST['notes']);
    
    // Check if event has available slots
    $check = $db->query("SELECT capacity, 
                         (SELECT COUNT(*) FROM registrations WHERE event_id = $event_id AND status != 'cancelled') as registered 
                         FROM events WHERE event_id = $event_id");
    $event = $check->fetch_assoc();
    
    if ($event['registered'] < $event['capacity']) {
        $query = "INSERT INTO registrations (user_id, event_id, category_id, registration_date, status, notes) 
                  VALUES ($user_id, $event_id, $category_id, '$registration_date', '$status', '$notes')";
        
        if ($db->query($query)) {
            $message = 'Registration created successfully!';
            $messageType = 'success';
        } else {
            $message = 'Error creating registration: ' . $db->connection->error;
            $messageType = 'error';
        }
    } else {
        $message = 'Event is fully booked!';
        $messageType = 'error';
    }
}

// Handle Update
if (isset($_POST['action']) && $_POST['action'] == 'update') {
    $registration_id = (int)$_POST['registration_id'];
    $user_id = (int)$_POST['user_id'];
    $event_id = (int)$_POST['event_id'];
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : 'NULL';
    $registration_date = $_POST['registration_date'];
    $status = $_POST['status'];
    $notes = $db->escapeString($_POST['notes']);
    
    $query = "UPDATE registrations SET 
              user_id = $user_id,
              event_id = $event_id,
              category_id = $category_id,
              registration_date = '$registration_date',
              status = '$status',
              notes = '$notes'
              WHERE registration_id = $registration_id";
    
    if ($db->query($query)) {
        $message = 'Registration updated successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error updating registration: ' . $db->connection->error;
        $messageType = 'error';
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $registration_id = (int)$_GET['delete'];
    
    // First delete related payments (foreign key constraint)
    $db->query("DELETE FROM payments WHERE registration_id = $registration_id");
    
    $query = "DELETE FROM registrations WHERE registration_id = $registration_id";
    if ($db->query($query)) {
        $message = 'Registration deleted successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error deleting registration: ' . $db->connection->error;
        $messageType = 'error';
    }
}

// Get registration data for editing
$edit_registration = null;
if (isset($_GET['edit'])) {
    $registration_id = (int)$_GET['edit'];
    $result = $db->query("SELECT * FROM registrations WHERE registration_id = $registration_id");
    if ($result->num_rows > 0) {
        $edit_registration = $result->fetch_assoc();
    }
}

// Get dropdown data
$users = $db->query("SELECT user_id, full_name FROM users ORDER BY full_name");
$events = $db->query("SELECT e.event_id, e.event_name, e.capacity, 
                     (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id AND r.status != 'cancelled') as registered 
                     FROM events e ORDER BY e.event_date");
$categories = $db->query("SELECT category_id, category_name FROM categories WHERE is_active = 1 ORDER BY display_order");
?>

<?php if ($message): ?>
    <div class="alert <?php echo $messageType; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <h3><?php echo $edit_registration ? 'Edit Registration' : 'New Registration'; ?></h3>
    <form method="POST" action="registrations.php" class="crud-form">
        <input type="hidden" name="action" value="<?php echo $edit_registration ? 'update' : 'create'; ?>">
        <?php if ($edit_registration): ?>
            <input type="hidden" name="registration_id" value="<?php echo $edit_registration['registration_id']; ?>">
        <?php endif; ?>
        
        <div class="form-row">
            <div class="form-group">
                <label for="user_id">User:</label>
                <select id="user_id" name="user_id" required>
                    <option value="">Select User</option>
                    <?php 
                    while ($user = $users->fetch_assoc()) {
                        $selected = ($edit_registration && $edit_registration['user_id'] == $user['user_id']) ? 'selected' : '';
                        echo "<option value='{$user['user_id']}' $selected>{$user['full_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="event_id">Event:</label>
                <select id="event_id" name="event_id" required>
                    <option value="">Select Event</option>
                    <?php 
                    $events->data_seek(0);
                    while ($event = $events->fetch_assoc()) {
                        $selected = ($edit_registration && $edit_registration['event_id'] == $event['event_id']) ? 'selected' : '';
                        $available = $event['capacity'] - $event['registered'];
                        $availability = $available > 0 ? " ($available spots left)" : " (FULL)";
                        $disabled = $available <= 0 && !$selected ? 'disabled' : '';
                        echo "<option value='{$event['event_id']}' $selected $disabled>{$event['event_name']}{$availability}</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="category_id">Category:</label>
                <select id="category_id" name="category_id">
                    <option value="">Select Category (Optional)</option>
                    <?php 
                    $categories->data_seek(0);
                    while ($category = $categories->fetch_assoc()) {
                        $selected = ($edit_registration && $edit_registration['category_id'] == $category['category_id']) ? 'selected' : '';
                        echo "<option value='{$category['category_id']}' $selected>{$category['category_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="registration_date">Registration Date:</label>
                <input type="date" id="registration_date" name="registration_date" required 
                       value="<?php echo $edit_registration ? $edit_registration['registration_date'] : date('Y-m-d'); ?>">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="pending" <?php echo ($edit_registration && $edit_registration['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="confirmed" <?php echo ($edit_registration && $edit_registration['status'] == 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="cancelled" <?php echo ($edit_registration && $edit_registration['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label for="notes">Notes:</label>
            <textarea id="notes" name="notes" rows="2"><?php echo $edit_registration ? htmlspecialchars($edit_registration['notes']) : ''; ?></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">
            <?php echo $edit_registration ? 'Update Registration' : 'Create Registration'; ?>
        </button>
        <?php if ($edit_registration): ?>
            <a href="registrations.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-container">
    <h3>Registrations List</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Event</th>
                <th>Category</th>
                <th>Reg. Date</th>
                <th>Status</th>
                <th>Notes</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT r.*, u.full_name, e.event_name, c.category_name 
                      FROM registrations r 
                      JOIN users u ON r.user_id = u.user_id 
                      JOIN events e ON r.event_id = e.event_id 
                      LEFT JOIN categories c ON r.category_id = c.category_id 
                      ORDER BY r.created_at DESC";
            $result = $db->query($query);
            
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $statusClass = strtolower($row['status']);
                    echo "<tr>
                            <td>{$row['registration_id']}</td>
                            <td>{$row['full_name']}</td>
                            <td>{$row['event_name']}</td>
                            <td>{$row['category_name']}</td>
                            <td>{$row['registration_date']}</td>
                            <td><span class='status-badge {$statusClass}'>{$row['status']}</span></td>
                            <td>{$row['notes']}</td>
                            <td>{$row['created_at']}</td>
                            <td class='actions'>
                                <a href='registrations.php?edit={$row['registration_id']}' class='btn-edit'>Edit</a>
                                <a href='payments.php?registration_id={$row['registration_id']}' class='btn-view'>Payments</a>
                                <a href='registrations.php?delete={$row['registration_id']}' 
                                   class='btn-delete' 
                                   onclick='return confirm(\"Are you sure you want to delete this registration? All related payments will also be deleted.\")'>Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='9' class='empty-state'>No registrations found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>