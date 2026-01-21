<?php
session_start();

// Check if it's an AJAX request
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $item = isset($_POST['item']) ? trim($_POST['item']) : '';
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
    $category = isset($_POST['category']) ? $_POST['category'] : 'general';
    
    $response = ['success' => false, 'message' => ''];
    
    if (!empty($item) && $quantity > 0) {
        if (!isset($_SESSION['lista_spesa'])) {
            $_SESSION['lista_spesa'] = array();
        }
        
        // Store in new format (array with quantity and category)
        $_SESSION['lista_spesa'][$item] = [
            'quantity' => $quantity,
            'category' => $category
        ];
        
        $response['success'] = true;
        $response['message'] = "Item '$item' added successfully!";
    } else {
        $response['message'] = "Please enter both item name and quantity.";
    }
    
    // If AJAX request, return JSON
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }
    
    // For regular form submission
    header("Location: View.php");
    exit();
}

// If no action, redirect
header("Location: index.html");
exit();
?>