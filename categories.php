<?php
require_once 'config/database.php';
$pageTitle = 'Categories';
include 'includes/header.php';

$db = new Database();
$message = '';
$messageType = '';

// Handle Create
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    $category_name = $db->escapeString($_POST['category_name']);
    $description = $db->escapeString($_POST['description']);
    $color_code = $_POST['color_code'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $display_order = (int)$_POST['display_order'];
    
    $query = "INSERT INTO categories (category_name, description, color_code, is_active, display_order) 
              VALUES ('$category_name', '$description', '$color_code', $is_active, $display_order)";
    
    if ($db->query($query)) {
        $message = 'Category created successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error creating category: ' . $db->connection->error;
        $messageType = 'error';
    }
}

// Handle Update
if (isset($_POST['action']) && $_POST['action'] == 'update') {
    $category_id = (int)$_POST['category_id'];
    $category_name = $db->escapeString($_POST['category_name']);
    $description = $db->escapeString($_POST['description']);
    $color_code = $_POST['color_code'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $display_order = (int)$_POST['display_order'];
    
    $query = "UPDATE categories SET 
              category_name = '$category_name',
              description = '$description',
              color_code = '$color_code',
              is_active = $is_active,
              display_order = $display_order
              WHERE category_id = $category_id";
    
    if ($db->query($query)) {
        $message = 'Category updated successfully!';
        $messageType = 'success';
    } else {
        $message = 'Error updating category: ' . $db->connection->error;
        $messageType = 'error';
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $category_id = (int)$_GET['delete'];
    
    // Check if category is used in registrations
    $check = $db->query("SELECT COUNT(*) as count FROM registrations WHERE category_id = $category_id");
    $count = $check->fetch_assoc()['count'];
    
    if ($count > 0) {
        $message = 'Cannot delete category that is being used in registrations!';
        $messageType = 'error';
    } else {
        $query = "DELETE FROM categories WHERE category_id = $category_id";
        if ($db->query($query)) {
            $message = 'Category deleted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Error deleting category: ' . $db->connection->error;
            $messageType = 'error';
        }
    }
}

// Get category data for editing
$edit_category = null;
if (isset($_GET['edit'])) {
    $category_id = (int)$_GET['edit'];
    $result = $db->query("SELECT * FROM categories WHERE category_id = $category_id");
    if ($result->num_rows > 0) {
        $edit_category = $result->fetch_assoc();
    }
}
?>

<?php if ($message): ?>
    <div class="alert <?php echo $messageType; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <h3><?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?></h3>
    <form method="POST" action="categories.php" class="crud-form">
        <input type="hidden" name="action" value="<?php echo $edit_category ? 'update' : 'create'; ?>">
        <?php if ($edit_category): ?>
            <input type="hidden" name="category_id" value="<?php echo $edit_category['category_id']; ?>">
        <?php endif; ?>
        
        <div class="form-group">
            <label for="category_name">Category Name:</label>
            <input type="text" id="category_name" name="category_name" required 
                   value="<?php echo $edit_category ? htmlspecialchars($edit_category['category_name']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="3"><?php echo $edit_category ? htmlspecialchars($edit_category['description']) : ''; ?></textarea>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="color_code">Color:</label>
                <input type="color" id="color_code" name="color_code" 
                       value="<?php echo $edit_category ? $edit_category['color_code'] : '#3498db'; ?>">
            </div>
            
            <div class="form-group">
                <label for="display_order">Display Order:</label>
                <input type="number" id="display_order" name="display_order" 
                       value="<?php echo $edit_category ? $edit_category['display_order'] : '0'; ?>">
            </div>
        </div>
        
        <div class="form-group checkbox-group">
            <label>
                <input type="checkbox" name="is_active" value="1" 
                       <?php echo ($edit_category && $edit_category['is_active']) ? 'checked' : ''; ?>>
                Active
            </label>
        </div>
        
        <button type="submit" class="btn btn-primary">
            <?php echo $edit_category ? 'Update Category' : 'Add Category'; ?>
        </button>
        <?php if ($edit_category): ?>
            <a href="categories.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-container">
    <h3>Categories List</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Description</th>
                <th>Color</th>
                <th>Status</th>
                <th>Display Order</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $db->query("SELECT * FROM categories ORDER BY display_order, category_name");
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $activeBadge = $row['is_active'] ? 
                        '<span class="status-badge confirmed">Active</span>' : 
                        '<span class="status-badge cancelled">Inactive</span>';
                    
                    echo "<tr>
                            <td>{$row['category_id']}</td>
                            <td>
                                <span style='display:inline-block; width:20px; height:20px; background:{$row['color_code']}; border-radius:4px; margin-right:8px;'></span>
                                {$row['category_name']}
                            </td>
                            <td>{$row['description']}</td>
                            <td>{$row['color_code']}</td>
                            <td>{$activeBadge}</td>
                            <td>{$row['display_order']}</td>
                            <td>{$row['created_at']}</td>
                            <td class='actions'>
                                <a href='categories.php?edit={$row['category_id']}' class='btn-edit'>Edit</a>
                                <a href='categories.php?delete={$row['category_id']}' 
                                   class='btn-delete' 
                                   onclick='return confirm(\"Are you sure you want to delete this category?\")'>Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='8' class='empty-state'>No categories found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>