<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Add Recipe</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .admin-container h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }
        
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
        }
        
        .submit-btn:hover {
            background: #c0392b;
        }
        
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .helper-text {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #e74c3c;
            text-decoration: none;
        }
        
        .back-link:hover {
            text-decoration: underline;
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

    <div class="admin-container">
        <a href="index.php" class="back-link">← Back to Home</a>
        <h1>Add New Recipe</h1>
        
        <div id="message"></div>
        
        <form id="addRecipeForm">
            <div class="form-group">
                <label for="title">Recipe Title *</label>
                <input type="text" id="title" name="title" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" required></textarea>
                <p class="helper-text">A brief, enticing description of the dish</p>
            </div>
            
            <div class="form-group">
                <label for="ingredients">Ingredients *</label>
                <textarea id="ingredients" name="ingredients" required></textarea>
                <p class="helper-text">Enter each ingredient on a new line</p>
            </div>
            
            <div class="form-group">
                <label for="instructions">Instructions *</label>
                <textarea id="instructions" name="instructions" required></textarea>
                <p class="helper-text">Enter each step on a new line</p>
            </div>
            
            <div class="form-group">
                <label for="image">Image Filename</label>
                <input type="text" id="image" name="image" placeholder="e.g., recipe.jpg">
                <p class="helper-text">Image file should be in the same directory</p>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="prep_time">Prep Time (minutes) *</label>
                    <input type="number" id="prep_time" name="prep_time" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="cook_time">Cook Time (minutes) *</label>
                    <input type="number" id="cook_time" name="cook_time" min="0" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="servings">Servings *</label>
                    <input type="number" id="servings" name="servings" min="1" required>
                </div>
                
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        <option value="">Select a category</option>
                        <option value="Breakfast">Breakfast</option>
                        <option value="Lunch">Lunch</option>
                        <option value="Dinner">Dinner</option>
                        <option value="Appetizer">Appetizer</option>
                        <option value="Main Course">Main Course</option>
                        <option value="Side Dish">Side Dish</option>
                        <option value="Dessert">Dessert</option>
                        <option value="Bread">Bread</option>
                        <option value="Snack">Snack</option>
                        <option value="Beverage">Beverage</option>
                    </select>
                </div>
            </div>
            
            <button type="submit" class="submit-btn">Add Recipe</button>
        </form>
    </div>

    <footer>
        <div>
            <p>&copy; George Mbelwa</p>
        </div>
    </footer>

    <script>
        document.getElementById('addRecipeForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            
            // Convert ingredients and instructions to pipe-separated format
            const ingredients = formData.get('ingredients').split('\n').filter(i => i.trim()).join('|');
            const instructions = formData.get('instructions').split('\n').filter(i => i.trim()).join('|');
            
            const recipeData = {
                title: formData.get('title'),
                description: formData.get('description'),
                ingredients: ingredients,
                instructions: instructions,
                image: formData.get('image') || 'download__4_.jpg',
                prep_time: parseInt(formData.get('prep_time')),
                cook_time: parseInt(formData.get('cook_time')),
                servings: parseInt(formData.get('servings')),
                category: formData.get('category')
            };
            
            try {
                const response = await fetch('api.php?action=add_recipe', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(recipeData)
                });
                
                const result = await response.json();
                const messageDiv = document.getElementById('message');
                
                if (result.success) {
                    messageDiv.innerHTML = '<div class="message success">Recipe added successfully! <a href="recipe_detail.php?id=' + result.id + '">View Recipe</a></div>';
                    e.target.reset();
                    
                    // Scroll to top to see message
                    window.scrollTo(0, 0);
                } else {
                    messageDiv.innerHTML = '<div class="message error">Error: ' + result.error + '</div>';
                }
            } catch (error) {
                document.getElementById('message').innerHTML = '<div class="message error">Error adding recipe. Please try again.</div>';
            }
        });
    </script>
</body>
</html>