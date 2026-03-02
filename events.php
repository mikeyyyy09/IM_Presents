<?php
require_once 'config/database.php';
$pageTitle = 'Events';
include 'includes/header.php';

$db = new Database();
$message = '';
$messageType = '';

// Handle Create
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    $event_name = $db->escapeString($_POST['event_name']);
    $description = $db->escapeString($_POST['description']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $capacity = (int)$_POST['capacity'];
    $location = $db->escapeString($_POST['location']);
    
    $query = "INSERT INTO events (event_name, description, event_date, event_time, capacity, location) 
              VALUES ('$event_name', '$description', '$event_date', '$event_time', $capacity, '$location')";
    
    if ($db->query($query)) {
        $message = 'Event created successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error creating event: ' . $db->connection->error;
        $messageType = 'error';
    }
}

// Handle Update
if (isset($_POST['action']) && $_POST['action'] == 'update') {
    $event_id = (int)$_POST['event_id'];
    $event_name = $db->escapeString($_POST['event_name']);
    $description = $db->escapeString($_POST['description']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $capacity = (int)$_POST['capacity'];
    $location = $db->escapeString($_POST['location']);
    
    $query = "UPDATE events SET 
              event_name = '$event_name',
              description = '$description',
              event_date = '$event_date',
              event_time = '$event_time',
              capacity = $capacity,
              location = '$location'
              WHERE event_id = $event_id";
    
    if ($db->query($query)) {
        $message = 'Event updated successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error updating event: ' . $db->connection->error;
        $messageType = 'error';
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $event_id = (int)$_GET['delete'];
    
    // Check if there are registrations for this event
    $check = $db->query("SELECT COUNT(*) as count FROM registrations WHERE event_id = $event_id");
    $count = $check->fetch_assoc()['count'];
    
    if ($count > 0) {
        $message = 'Cannot delete event with existing registrations!';
        $messageType = 'error';
    } else {
        $query = "DELETE FROM events WHERE event_id = $event_id";
        if ($db->query($query)) {
            $message = 'Event deleted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Error deleting event: ' . $db->connection->error;
            $messageType = 'error';
        }
    }
}

// Get event data for editing
$edit_event = null;
if (isset($_GET['edit'])) {
    $event_id = (int)$_GET['edit'];
    $result = $db->query("SELECT * FROM events WHERE event_id = $event_id");
    if ($result->num_rows > 0) {
        $edit_event = $result->fetch_assoc();
    }
}
?>

<?php if ($message): ?>
    <div class="alert <?php echo $messageType; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <h3><?php echo $edit_event ? 'Edit Event' : 'Add New Event'; ?></h3>
    <form method="POST" action="events.php" class="crud-form">
        <input type="hidden" name="action" value="<?php echo $edit_event ? 'update' : 'create'; ?>">
        <?php if ($edit_event): ?>
            <input type="hidden" name="event_id" value="<?php echo $edit_event['event_id']; ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label for="event_name">Event Name:</label>
            <input type="text" id="event_name" name="event_name" required 
                   value="<?php echo $edit_event ? htmlspecialchars($edit_event['event_name']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="3"><?php echo $edit_event ? htmlspecialchars($edit_event['description']) : ''; ?></textarea>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="event_date">Event Date:</label>
                <input type="date" id="event_date" name="event_date" required 
                       value="<?php echo $edit_event ? $edit_event['event_date'] : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="event_time">Event Time:</label>
                <input type="time" id="event_time" name="event_time" required 
                       value="<?php echo $edit_event ? $edit_event['event_time'] : ''; ?>">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="capacity">Capacity:</label>
                <input type="number" id="capacity" name="capacity" required min="1" 
                       value="<?php echo $edit_event ? $edit_event['capacity'] : '100'; ?>">
            </div>
            
            <div class="form-group">
                <label for="location">Location:</label>
                <input type="text" id="location" name="location" required 
                       value="<?php echo $edit_event ? htmlspecialchars($edit_event['location']) : ''; ?>">
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary">
            <?php echo $edit_event ? 'Update Event' : 'Add Event'; ?>
        </button>
        <?php if ($edit_event): ?>
            <a href="events.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-container">
    <h3>Events List</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Event Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Location</th>
                <th>Capacity</th>
                <th>Registrations</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $db->query("SELECT e.*, 
                                 (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id AND r.status != 'cancelled') as registered_count 
                                 FROM events e 
                                 ORDER BY e.event_date DESC");
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $available = $row['capacity'] - $row['registered_count'];
                    $availabilityClass = $available > 0 ? 'status-badge confirmed' : 'status-badge cancelled';
                    $availabilityText = $available > 0 ? $row['registered_count'] . ' / ' . $row['capacity'] : 'FULL';
                    
                    echo "<tr>
                            <td>{$row['event_id']}</td>
                            <td>{$row['event_name']}</td>
                            <td>{$row['event_date']}</td>
                            <td>{$row['event_time']}</td>
                            <td>{$row['location']}</td>
                            <td>{$row['capacity']}</td>
                            <td><span class='{$availabilityClass}'>{$availabilityText}</span></td>
                            <td>{$row['created_at']}</td>
                            <td class='actions'>
                                <a href='events.php?edit={$row['event_id']}' class='btn-edit'>Edit</a>
                                <a href='events.php?delete={$row['event_id']}' 
                                   class='btn-delete' 
                                   onclick='return confirm(\"Are you sure you want to delete this event?\")'>Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='9' class='empty-state'>No events found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>