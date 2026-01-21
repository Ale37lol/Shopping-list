<?php
session_start();

// Check if it's an AJAX request
$isAjax = isset($_GET['ajax']) && $_GET['ajax'] == 'true';

// Debug: Check what's in session
// echo "<!-- Session data: " . print_r($_SESSION, true) . " -->";

if (!$isAjax) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Shopping List</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <div class="container">
        <h1>Shopping List</h1>
<?php } ?>

<?php
if (isset($_SESSION['lista_spesa']) && !empty($_SESSION['lista_spesa'])) {
    $totalItems = count($_SESSION['lista_spesa']);
    echo '<div id="listContainer">';
    echo '<table id="list">';
    echo '<tr><th>Item</th><th>Quantity</th><th>Category</th><th>Actions</th></tr>';
    
    foreach ($_SESSION['lista_spesa'] as $item => $details) {
        $safe_item = htmlspecialchars($item);
        
        // Handle both formats
        if (is_array($details)) {
            // New format: array with quantity and category
            $quantity = $details['quantity'] ?? 1;
            $category = $details['category'] ?? 'general';
        } else {
            // Old format: just quantity
            $quantity = $details;
            $category = 'general';
        }
        
        $safe_quantity = htmlspecialchars($quantity);
        $safe_category = htmlspecialchars($category);
        
        // Map category to CSS class
        $category_class = strtolower(str_replace(' ', '-', $safe_category));
        
        echo "<tr id='item-row-$safe_item'>";
        echo "<td><strong>$safe_item</strong></td>";
        echo "<td>$safe_quantity</td>";
        echo "<td><span class='category-badge category-$category_class'>$safe_category</span></td>";
        echo "<td>";
        echo "<button onclick=\"deleteItem('$safe_item')\" style=\"background: #e74c3c; padding: 5px 10px;\">Delete</button>";
        echo "</td>";
        echo "</tr>";
    }
    
    echo '</table>';
    echo '<div style="padding: 15px; background: #f8f9fa; border-top: 1px solid #e0e0e0;">';
    echo '<strong>Total Items:</strong> ' . $totalItems;
    echo '</div>';
    echo '</div>';
} else {
    echo '<div class="empty-state">';
    echo '<h3>📝 No Items Yet</h3>';
    echo '<p>Your shopping list is empty. Add some items to get started!</p>';
    echo '</div>';
}

if (!$isAjax) {
?>
        <div style="margin-top: 30px; text-align: center;">
            <button onclick="window.location.href='index.html'">← Back to Main</button>
            <button onclick="window.print()">🖨️ Print List</button>
        </div>
    </div>
    
    <script>
    function deleteItem(item) {
        if (confirm('Are you sure you want to remove "' + item + '" from the list?')) {
            fetch('Delete.php?item=' + encodeURIComponent(item))
                .then(response => {
                    // Handle both JSON and text responses
                    const contentType = response.headers.get("content-type");
                    if (contentType && contentType.includes("application/json")) {
                        return response.json();
                    } else {
                        return response.text().then(text => ({success: true, message: text}));
                    }
                })
                .then(data => {
                    if (data.success) {
                        // Remove the row
                        const row = document.getElementById('item-row-' + item);
                        if (row) row.remove();
                        
                        // Refresh if no items left
                        const rows = document.querySelectorAll('#list tr');
                        if (rows.length <= 1) { // Only header row left
                            document.getElementById('listContainer').innerHTML = 
                                '<div class="empty-state">' +
                                '<h3>📝 No Items Yet</h3>' +
                                '<p>Your shopping list is empty. Add some items to get started!</p>' +
                                '</div>';
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Fallback: reload the page
                    window.location.reload();
                });
        }
    }
    </script>
</body>
</html>
<?php } ?>