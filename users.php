<?php
require_once 'config/database.php';
$pageTitle = 'Users';
include 'includes/header.php';

$db = new Database();
$message = '';
$messageType = '';

// Handle Create
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    $username = $db->escapeString($_POST['username']);
    $email = $db->escapeString($_POST['email']);
    $full_name = $db->escapeString($_POST['full_name']);
    $phone = $db->escapeString($_POST['phone']);
    
    $query = "INSERT INTO users (username, email, full_name, phone) 
              VALUES ('$username', '$email', '$full_name', '$phone')";
    
    if ($db->query($query)) {
        $message = 'User created successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error creating user: ' . $db->connection->error;
        $messageType = 'error';
    }
}

// Handle Update
if (isset($_POST['action']) && $_POST['action'] == 'update') {
    $user_id = (int)$_POST['user_id'];
    $username = $db->escapeString($_POST['username']);
    $email = $db->escapeString($_POST['email']);
    $full_name = $db->escapeString($_POST['full_name']);
    $phone = $db->escapeString($_POST['phone']);
    
    $query = "UPDATE users SET 
              username = '$username',
              email = '$email',
              full_name = '$full_name',
              phone = '$phone'
              WHERE user_id = $user_id";
    
    if ($db->query($query)) {
        $message = 'User updated successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error updating user: ' . $db->connection->error;
        $messageType = 'error';
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];
    
    // Check if user has registrations
    $check = $db->query("SELECT COUNT(*) as count FROM registrations WHERE user_id = $user_id");
    $count = $check->fetch_assoc()['count'];
    
    if ($count > 0) {
        $message = 'Cannot delete user with existing registrations!';
        $messageType = 'error';
    } else {
        $query = "DELETE FROM users WHERE user_id = $user_id";
        if ($db->query($query)) {
            $message = 'User deleted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Error deleting user: ' . $db->connection->error;
            $messageType = 'error';
        }
    }
}

// Get user data for editing
$edit_user = null;
if (isset($_GET['edit'])) {
    $user_id = (int)$_GET['edit'];
    $result = $db->query("SELECT * FROM users WHERE user_id = $user_id");
    if ($result->num_rows > 0) {
        $edit_user = $result->fetch_assoc();
    }
}
?>

<?php if ($message): ?>
    <div class="alert <?php echo $messageType; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <h3><?php echo $edit_user ? 'Edit User' : 'Add New User'; ?></h3>
    <form method="POST" action="users.php" class="crud-form">
        <input type="hidden" name="action" value="<?php echo $edit_user ? 'update' : 'create'; ?>">
        <?php if ($edit_user): ?>
            <input type="hidden" name="user_id" value="<?php echo $edit_user['user_id']; ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required 
                   value="<?php echo $edit_user ? htmlspecialchars($edit_user['username']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required 
                   value="<?php echo $edit_user ? htmlspecialchars($edit_user['email']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" required 
                   value="<?php echo $edit_user ? htmlspecialchars($edit_user['full_name']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" 
                   value="<?php echo $edit_user ? htmlspecialchars($edit_user['phone']) : ''; ?>">
        </div>
        
        <button type="submit" class="btn btn-primary">
            <?php echo $edit_user ? 'Update User' : 'Add User'; ?>
        </button>
        <?php if ($edit_user): ?>
            <a href="users.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-container">
    <h3>Users List</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Full Name</th>
                <th>Phone</th>
                <th>Created At</th>
                <th>Updated At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $db->query("SELECT * FROM users ORDER BY created_at DESC");
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['user_id']}</td>
                            <td>{$row['username']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['full_name']}</td>
                            <td>{$row['phone']}</td>
                            <td>{$row['created_at']}</td>
                            <td>{$row['updated_at']}</td>
                            <td class='actions'>
                                <a href='users.php?edit={$row['user_id']}' class='btn-edit'>Edit</a>
                                <a href='users.php?delete={$row['user_id']}' 
                                   class='btn-delete' 
                                   onclick='return confirm(\"Are you sure you want to delete this user?\")'>Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='8' class='empty-state'>No users found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>