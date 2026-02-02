<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (isset($_GET['q'])) {
    $keyword = sanitize_input($_GET['q']);
    
    if (strlen($keyword) >= 2) {
        $stmt = $conn->prepare("SELECT id, name, price FROM menu_items 
                               WHERE (name LIKE ? OR description LIKE ?) AND available = 1 
                               LIMIT 10");
        $search_term = "%$keyword%";
        $stmt->execute([$search_term, $search_term]);
        $results = $stmt->fetchAll();
        
        $suggestions = [];
        foreach ($results as $result) {
            $suggestions[] = [
                'id' => $result['id'],
                'name' => $result['name'],
                'price' => number_format($result['price'], 2)
            ];
        }
        
        echo json_encode(['success' => true, 'suggestions' => $suggestions]);
    } else {
        echo json_encode(['success' => false, 'suggestions' => []]);
    }
} else {
    echo json_encode(['success' => false, 'suggestions' => []]);
}
?>