<?php
require_once 'config.php';

$conn = getDBConnection();

// Check if recipes already exist
$result = $conn->query("SELECT COUNT(*) as count FROM recipes");
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    // Insert initial recipes
    $recipes = [
        [
            'title' => 'Chapati',
            'description' => 'Chapati is irresistibly warm and buttery, with a rich roasted wheat aroma. Each bite is soft, chewy, and lightly crisp, melting in your mouth.',
            'ingredients' => '2 cups all-purpose flour|1 cup warm water|2 tablespoons vegetable oil|1 teaspoon salt|Extra flour for dusting|Butter for brushing',
            'instructions' => '1. Mix flour and salt in a large bowl.|2. Add water gradually and knead into a soft dough.|3. Add oil and knead for 5-7 minutes until smooth.|4. Cover and let rest for 30 minutes.|5. Divide into equal balls.|6. Roll each ball into a thin circle.|7. Heat a pan on medium-high heat.|8. Cook each chapati for 1-2 minutes on each side until brown spots appear.|9. Brush with butter while hot.|10. Serve warm.',
            'image' => 'Chapatifam_.jpg',
            'prep_time' => 40,
            'cook_time' => 20,
            'servings' => 6,
            'category' => 'Bread'
        ],
        [
            'title' => 'Ugali Nyama',
            'description' => 'Ugali nyama is pure comfort, with soft, hearty ugali soaking up rich, savory meat flavors. The tender, well-spiced nyama bursts with warmth and aroma in every bite.',
            'ingredients' => 'For Ugali:|2 cups maize flour (cornmeal)|4 cups water|For Nyama:|500g beef, cubed|2 onions, chopped|3 tomatoes, chopped|2 cloves garlic, minced|1 tablespoon vegetable oil|Salt and pepper to taste|1 teaspoon curry powder|Fresh coriander',
            'instructions' => 'For Ugali:|1. Boil 4 cups of water in a pot.|2. Add maize flour gradually while stirring.|3. Stir continuously to avoid lumps.|4. Cook on low heat for 10-15 minutes.|5. Stir until thick and smooth.|For Nyama:|1. Heat oil in a pot.|2. Add onions and garlic, sauté until golden.|3. Add beef and brown on all sides.|4. Add tomatoes and spices.|5. Cover and simmer for 45 minutes until tender.|6. Garnish with coriander.|Serve ugali with nyama on the side.',
            'image' => 'nguna.jpg',
            'prep_time' => 20,
            'cook_time' => 60,
            'servings' => 4,
            'category' => 'Main Course'
        ],
        [
            'title' => 'Pilau Kuku',
            'description' => 'Pilau kuku is fragrant and irresistibly rich, filled with warm spices and aroma. The rice is fluffy and flavorful, perfectly infused with tender, juicy chicken.',
            'ingredients' => '2 cups basmati rice|500g chicken pieces|2 onions, sliced|3 tomatoes, chopped|4 cloves garlic, minced|1 inch ginger, grated|4 cups chicken stock|2 tablespoons pilau masala|1 cinnamon stick|4 cardamom pods|4 cloves|1 bay leaf|3 tablespoons vegetable oil|Salt to taste|Fresh coriander for garnish',
            'instructions' => '1. Heat oil in a large pot.|2. Add cinnamon, cardamom, cloves, and bay leaf.|3. Add onions and sauté until golden brown.|4. Add garlic and ginger, cook for 1 minute.|5. Add chicken and brown on all sides.|6. Add tomatoes and pilau masala, cook until soft.|7. Add rice and stir to coat with spices.|8. Add chicken stock and salt.|9. Bring to boil, then reduce heat to low.|10. Cover and simmer for 20-25 minutes until rice is cooked.|11. Fluff with a fork and garnish with coriander.|Serve hot.',
            'image' => 'pilau.jpg',
            'prep_time' => 25,
            'cook_time' => 45,
            'servings' => 6,
            'category' => 'Main Course'
        ]
    ];
    
    $stmt = $conn->prepare("INSERT INTO recipes (title, description, ingredients, instructions, image, prep_time, cook_time, servings, category) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($recipes as $recipe) {
        $stmt->bind_param(
            "sssssiiss",
            $recipe['title'],
            $recipe['description'],
            $recipe['ingredients'],
            $recipe['instructions'],
            $recipe['image'],
            $recipe['prep_time'],
            $recipe['cook_time'],
            $recipe['servings'],
            $recipe['category']
        );
        $stmt->execute();
    }
    
    echo "Initial recipes added successfully!";
} else {
    echo "Recipes already exist in database.";
}

$conn->close();
?>