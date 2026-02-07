// Load recipes from local database on page load
document.addEventListener('DOMContentLoaded', () => {
    loadRecipes();
});

// Function to load all recipes from database
async function loadRecipes() {
    try {
        const response = await fetch('api.php?action=get_recipes');
        if (!response.ok) {
            throw new Error('Failed to fetch recipes');
        }
        const data = await response.json();
        if (data.success) {
            displayRecipes(data.recipes);
        }
    } catch (error) {
        console.error('Error loading recipes:', error);
    }
}

// Function to search recipes based on query
async function searchRecipes(query) {
    try {
        const response = await fetch(`api.php?action=search_recipes&query=${encodeURIComponent(query)}`);
        if (!response.ok) {
            throw new Error('Failed to fetch search results');
        }
        const data = await response.json();
        if (data.success) {
            displayRecipes(data.recipes);
        }
    } catch (error) {
        console.error('Error searching recipes:', error);
    }
}

// Function to display recipes in the menu div
function displayRecipes(recipes) {
    const menu = document.querySelector('.menu');
    menu.innerHTML = ''; // Clear existing content

    if (recipes.length === 0) {
        menu.innerHTML = '<p style="text-align: center; grid-column: 1/-1;">No recipes found. Try a different search term.</p>';
        return;
    }

    recipes.forEach(recipe => {
        const card = document.createElement('div');
        card.classList.add('recipe_card');
        
        // Parse ingredients (stored as pipe-separated values)
        const ingredients = recipe.ingredients ? recipe.ingredients.split('|') : [];
        const ingredientsList = ingredients.slice(0, 3).join(', ') + (ingredients.length > 3 ? '...' : '');
        
        card.innerHTML = `
            <img src="${recipe.image}" alt="${recipe.title}" onerror="this.src='download__4_.jpg'">
            <h2>${recipe.title}</h2>
            <p>${recipe.description}</p>
            <div class="recipe-meta">
                <span>⏱️ ${recipe.prep_time + recipe.cook_time} min</span>
                <span>🍽️ ${recipe.servings} servings</span>
            </div>
            <a href="recipe_detail.php?id=${recipe.id}">View Recipe</a>
        `;
        menu.appendChild(card);
    });
}

// Handle search form submission
const searchForm = document.querySelector('.searchbox');
searchForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const query = searchForm.querySelector('input[type="text"]').value.trim();
    if (query) {
        searchRecipes(query);
    } else {
        loadRecipes(); // Load all recipes if search is empty
    }
});