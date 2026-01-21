<?php
session_start();

// Check if it's an AJAX request
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

// ==== Handle clear all request ====
if (isset($_POST['clear_all']) && $_POST['clear_all'] == 'true') {
    $_SESSION['lista_spesa'] = array();
    
    $response = [
        'success' => true,
        'message' => 'Entire list cleared successfully!'
    ];
    
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }
    
    header("Location: View.php");
    exit();
}

// ==== Handle single item removal ====
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get item name
    $item = isset($_POST['item']) ? trim($_POST['item']) : '';
    
    $response = ['success' => false, 'message' => ''];
    
    if (!empty($item)) {
        if (isset($_SESSION['lista_spesa']) && array_key_exists($item, $_SESSION['lista_spesa'])) {
            unset($_SESSION['lista_spesa'][$item]);
            $response['success'] = true;
            $response['message'] = "Item '$item' removed successfully!";
        } else {
            $response['message'] = "Item '$item' not found in the list.";
        }
    } else {
        $response['message'] = "Please enter an item name.";
    }
    
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit();
    }
    
    header("Location: View.php");
    exit();
}

// Handle GET request for single item
if (isset($_GET['item'])) {
    $item = trim($_GET['item']);
    if (isset($_SESSION['lista_spesa']) && array_key_exists($item, $_SESSION['lista_spesa'])) {
        unset($_SESSION['lista_spesa'][$item]);
    }
    
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => "Item '$item' removed"]);
        exit();
    }
    
    header("Location: View.php");
    exit();
}

// Default redirect
header("Location: View.php");
exit();
?>