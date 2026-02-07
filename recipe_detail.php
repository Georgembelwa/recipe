<?php 
require_once 'config.php';

$recipe_id = $_GET['id'] ?? 0;
$conn = getDBConnection();

$stmt = $conn->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$result = $stmt->get_result();
$recipe = $result->fetch_assoc();

if (!$recipe) {
    header('Location: index.php');
    exit;
}

$ingredients = explode('|', $recipe['ingredients']);
$instructions = explode('|', $recipe['instructions']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($recipe['title']); ?> - Kitchen Secrets</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .recipe-detail {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .recipe-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .recipe-header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .recipe-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .recipe-info {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .info-item {
            text-align: center;
            padding: 15px 25px;
            background: #f0f0f0;
            border-radius: 8px;
        }
        
        .info-item strong {
            display: block;
            font-size: 24px;
            color: #e74c3c;
            margin-bottom: 5px;
        }
        
        .recipe-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 40px;
            margin-top: 30px;
        }
        
        .ingredients-section, .instructions-section {
            background: #f9f9f9;
            padding: 25px;
            border-radius: 10px;
        }
        
        .ingredients-section h2, .instructions-section h2 {
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #e74c3c;
            padding-bottom: 10px;
        }
        
        .ingredients-section ul {
            list-style: none;
            padding: 0;
        }
        
        .ingredients-section li {
            padding: 10px;
            margin-bottom: 8px;
            background: white;
            border-left: 3px solid #e74c3c;
            padding-left: 15px;
        }
        
        .instructions-section ol {
            padding-left: 20px;
        }
        
        .instructions-section li {
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        .back-button {
            display: inline-block;
            padding: 12px 30px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .back-button:hover {
            background: #555;
        }
        
        @media only screen and (max-width: 768px) {
            .recipe-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h2 class="logo">Food Recipes</h2>
            <nav>
                <div class="menu-icon">&#9776;</div>
                <ul class="nav-list">
                    <li><a href="index.php" style="color: rgb(62, 190, 202); text-decoration: none;">Home</a></li>
                    <li>About</li>
                    <li>Recipes</li>
                    <li>Contacts</li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="recipe-detail">
        <a href="index.php" class="back-button">← Back to Recipes</a>
        
        <div class="recipe-header">
            <h1><?php echo htmlspecialchars($recipe['title']); ?></h1>
            <p><?php echo htmlspecialchars($recipe['description']); ?></p>
        </div>
        
        <img src="<?php echo htmlspecialchars($recipe['image']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>" class="recipe-image" onerror="this.src='download__4_.jpg'">
        
        <div class="recipe-info">
            <div class="info-item">
                <strong><?php echo $recipe['prep_time']; ?> min</strong>
                <span>Prep Time</span>
            </div>
            <div class="info-item">
                <strong><?php echo $recipe['cook_time']; ?> min</strong>
                <span>Cook Time</span>
            </div>
            <div class="info-item">
                <strong><?php echo $recipe['prep_time'] + $recipe['cook_time']; ?> min</strong>
                <span>Total Time</span>
            </div>
            <div class="info-item">
                <strong><?php echo $recipe['servings']; ?></strong>
                <span>Servings</span>
            </div>
        </div>
        
        <div class="recipe-content">
            <div class="ingredients-section">
                <h2>Ingredients</h2>
                <ul>
                    <?php foreach ($ingredients as $ingredient): ?>
                        <li><?php echo htmlspecialchars(trim($ingredient)); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="instructions-section">
                <h2>Instructions</h2>
                <ol>
                    <?php foreach ($instructions as $instruction): ?>
                        <li><?php echo htmlspecialchars(trim($instruction)); ?></li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </div>

    <footer>
        <div>
            <p>&copy; George Mbelwa</p>
        </div>
    </footer>
</body>
</html>