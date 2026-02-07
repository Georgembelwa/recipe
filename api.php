<?php
header('Content-Type: application/json');
require_once 'config.php';

$conn = getDBConnection();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_recipes':
        getRecipes($conn);
        break;
    case 'search_recipes':
        searchRecipes($conn);
        break;
    case 'get_recipe':
        getRecipeById($conn);
        break;
    case 'add_recipe':
        addRecipe($conn);
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
}

function getRecipes($conn) {
    $sql = "SELECT * FROM recipes ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $recipes = [];
    while ($row = $result->fetch_assoc()) {
        $recipes[] = $row;
    }
    
    echo json_encode(['success' => true, 'recipes' => $recipes]);
}

function searchRecipes($conn) {
    $query = $_GET['query'] ?? '';
    
    if (empty($query)) {
        getRecipes($conn);
        return;
    }
    
    $searchTerm = "%$query%";
    $stmt = $conn->prepare("SELECT * FROM recipes WHERE title LIKE ? OR description LIKE ? OR category LIKE ? ORDER BY created_at DESC");
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $recipes = [];
    while ($row = $result->fetch_assoc()) {
        $recipes[] = $row;
    }
    
    echo json_encode(['success' => true, 'recipes' => $recipes]);
}

function getRecipeById($conn) {
    $id = $_GET['id'] ?? 0;
    
    $stmt = $conn->prepare("SELECT * FROM recipes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo json_encode(['success' => true, 'recipe' => $row]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Recipe not found']);
    }
}

function addRecipe($conn) {
    // This would typically require authentication
    $data = json_decode(file_get_contents('php://input'), true);
    
    $stmt = $conn->prepare("INSERT INTO recipes (title, description, ingredients, instructions, image, prep_time, cook_time, servings, category) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param(
        "sssssiiss",
        $data['title'],
        $data['description'],
        $data['ingredients'],
        $data['instructions'],
        $data['image'],
        $data['prep_time'],
        $data['cook_time'],
        $data['servings'],
        $data['category']
    );
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Recipe added successfully', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to add recipe']);
    }
}

$conn->close();
?>