<?php
require_once 'config/database.php';
$pageTitle = 'Payments';
include 'includes/header.php';

$db = new Database();
$message = '';
$messageType = '';

// Handle Create
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    $registration_id = (int)$_POST['registration_id'];
    $amount = (float)$_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_status = $_POST['payment_status'];
    $transaction_id = $db->escapeString($_POST['transaction_id']);
    $payment_date = !empty($_POST['payment_date']) ? "'" . $_POST['payment_date'] . "'" : "NULL";
    
    $query = "INSERT INTO payments (registration_id, amount, payment_method, payment_status, transaction_id, payment_date) 
              VALUES ($registration_id, $amount, '$payment_method', '$payment_status', '$transaction_id', $payment_date)";
    
    if ($db->query($query)) {
        $message = 'Payment recorded successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error recording payment: ' . $db->connection->error;
        $messageType = 'error';
    }
}

// Handle Update
if (isset($_POST['action']) && $_POST['action'] == 'update') {
    $payment_id = (int)$_POST['payment_id'];
    $amount = (float)$_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_status = $_POST['payment_status'];
    $transaction_id = $db->escapeString($_POST['transaction_id']);
    $payment_date = !empty($_POST['payment_date']) ? "'" . $_POST['payment_date'] . "'" : "NULL";
    
    $query = "UPDATE payments SET 
              amount = $amount,
              payment_method = '$payment_method',
              payment_status = '$payment_status',
              transaction_id = '$transaction_id',
              payment_date = $payment_date
              WHERE payment_id = $payment_id";
    
    if ($db->query($query)) {
        $message = 'Payment updated successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error updating payment: ' . $db->connection->error;
        $messageType = 'error';
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $payment_id = (int)$_GET['delete'];
    $query = "DELETE FROM payments WHERE payment_id = $payment_id";
    
    if ($db->query($query)) {
        $message = 'Payment deleted successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error deleting payment: ' . $db->connection->error;
        $messageType = 'error';
    }
}

// Get payment data for editing
$edit_payment = null;
if (isset($_GET['edit'])) {
    $payment_id = (int)$_GET['edit'];
    $result = $db->query("SELECT * FROM payments WHERE payment_id = $payment_id");
    if ($result->num_rows > 0) {
        $edit_payment = $result->fetch_assoc();
    }
}

// Get registration for filtering
$filter_registration_id = isset($_GET['registration_id']) ? (int)$_GET['registration_id'] : 0;

// Get dropdown data for registrations with user and event info
$registrations = $db->query("SELECT r.registration_id, u.full_name, e.event_name 
                            FROM registrations r 
                            JOIN users u ON r.user_id = u.user_id 
                            JOIN events e ON r.event_id = e.event_id 
                            ORDER BY r.created_at DESC");
?>

<?php if ($message): ?>
    <div class="alert <?php echo $messageType; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <h3><?php echo $edit_payment ? 'Edit Payment' : 'Record New Payment'; ?></h3>
    <form method="POST" action="payments.php" class="crud-form">
        <input type="hidden" name="action" value="<?php echo $edit_payment ? 'update' : 'create'; ?>">
        <?php if ($edit_payment): ?>
            <input type="hidden" name="payment_id" value="<?php echo $edit_payment['payment_id']; ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label for="registration_id">Registration:</label>
            <select id="registration_id" name="registration_id" required>
                <option value="">Select Registration</option>
                <?php 
                $registrations->data_seek(0);
                while ($reg = $registrations->fetch_assoc()) {
                    $selected = ($edit_payment && $edit_payment['registration_id'] == $reg['registration_id']) || 
                                ($filter_registration_id && $filter_registration_id == $reg['registration_id']) ? 'selected' : '';
                    echo "<option value='{$reg['registration_id']}' $selected>{$reg['full_name']} - {$reg['event_name']}</option>";
                }
                ?>
            </select>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="amount">Amount (₱):</label>
                <input type="number" id="amount" name="amount" required step="0.01" min="0" 
                       value="<?php echo $edit_payment ? $edit_payment['amount'] : ''; ?>"
                       placeholder="₱0.00">
            </div>
            
            <div class="form-group">
                <label for="payment_method">Payment Method:</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="cash" <?php echo ($edit_payment && $edit_payment['payment_method'] == 'cash') ? 'selected' : ''; ?>>Cash</option>
                    <option value="card" <?php echo ($edit_payment && $edit_payment['payment_method'] == 'card') ? 'selected' : ''; ?>>Card</option>
                    <option value="bank_transfer" <?php echo ($edit_payment && $edit_payment['payment_method'] == 'bank_transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                    <option value="online" <?php echo ($edit_payment && $edit_payment['payment_method'] == 'online') ? 'selected' : ''; ?>>Online</option>
                    <option value="gcash" <?php echo ($edit_payment && $edit_payment['payment_method'] == 'gcash') ? 'selected' : ''; ?>>GCash</option>
                    <option value="maya" <?php echo ($edit_payment && $edit_payment['payment_method'] == 'maya') ? 'selected' : ''; ?>>Maya</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="payment_status">Payment Status:</label>
                <select id="payment_status" name="payment_status" required>
                    <option value="pending" <?php echo ($edit_payment && $edit_payment['payment_status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="completed" <?php echo ($edit_payment && $edit_payment['payment_status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                    <option value="failed" <?php echo ($edit_payment && $edit_payment['payment_status'] == 'failed') ? 'selected' : ''; ?>>Failed</option>
                    <option value="refunded" <?php echo ($edit_payment && $edit_payment['payment_status'] == 'refunded') ? 'selected' : ''; ?>>Refunded</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="payment_date">Payment Date:</label>
                <input type="datetime-local" id="payment_date" name="payment_date" 
                       value="<?php echo $edit_payment && $edit_payment['payment_date'] ? date('Y-m-d\TH:i', strtotime($edit_payment['payment_date'])) : ''; ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="transaction_id">Transaction ID (Optional):</label>
            <input type="text" id="transaction_id" name="transaction_id" 
                   value="<?php echo $edit_payment ? htmlspecialchars($edit_payment['transaction_id']) : ''; ?>"
                   placeholder="e.g., GCash reference number">
        </div>
        
        <button type="submit" class="btn btn-primary">
            <?php echo $edit_payment ? 'Update Payment' : 'Record Payment'; ?>
        </button>
        <?php if ($edit_payment): ?>
            <a href="payments.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-container">
    <h3>Payments List</h3>
    <?php if ($filter_registration_id): ?>
        <p>Showing payments for registration ID: <?php echo $filter_registration_id; ?></p>
    <?php endif; ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Registration</th>
                <th>Amount (₱)</th>
                <th>Method</th>
                <th>Status</th>
                <th>Transaction ID</th>
                <th>Payment Date</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT p.*, u.full_name, e.event_name 
                      FROM payments p 
                      JOIN registrations r ON p.registration_id = r.registration_id 
                      JOIN users u ON r.user_id = u.user_id 
                      JOIN events e ON r.event_id = e.event_id";
            
            if ($filter_registration_id) {
                $query .= " WHERE p.registration_id = $filter_registration_id";
            }
            
            $query .= " ORDER BY p.created_at DESC";
            
            $result = $db->query($query);
            
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $statusClass = strtolower($row['payment_status']);
                    echo "<tr>
                            <td>{$row['payment_id']}</td>
                            <td>{$row['full_name']} - {$row['event_name']}</td>
                            <td>₱" . number_format($row['amount'], 2) . "</td>
                            <td>" . ucfirst(str_replace('_', ' ', $row['payment_method'])) . "</td>
                            <td><span class='status-badge {$statusClass}'>{$row['payment_status']}</span></td>
                            <td>{$row['transaction_id']}</td>
                            <td>{$row['payment_date']}</td>
                            <td>{$row['created_at']}</td>
                            <td class='actions'>
                                <a href='payments.php?edit={$row['payment_id']}' class='btn-edit'>Edit</a>
                                <a href='payments.php?delete={$row['payment_id']}' 
                                   class='btn-delete' 
                                   onclick='return confirm(\"Are you sure you want to delete this payment?\")'>Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='9' class='empty-state'>No payments found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>