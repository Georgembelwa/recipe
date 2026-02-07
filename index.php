<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kitchen secrets</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h2 class="logo">Food Recipes</h2>
            <nav>
             <div class="menu-icon">&#9776;</div>
                <ul class="nav-list">
                    <li><a href="#home">home</a></li>
                    <li><a href="#recipes">Recipes</a></li>
                    <li><a href="#Contacts">Contacts</a></li>
                    
                    
                </ul>
            </nav>

        </div>
        
    </header>

    <section class="table" id="home">
        <div class="table_sec">
            <h1>Discover mouth watering recipes with Nyandi kitchen</h1>
            <p>Your food, your medicine!</p>
            <form action="#" class="searchbox">
                <input type="text" placeholder="search recipe">
                <button id="btn" type="submit">search</button>
            </form>
        </div>
    </section>

    <section class="recipes" id="recipes">
        <h1>Featured recipes</h1>
        <div class="menu">
            <!-- Recipes will be loaded dynamically from database -->
        </div>
        
    </section>


    <footer id="Contacts">
        <div>
            <p>&copy; George Mbelwa</p>
        </div>
    </footer>
    <script src="script.js"></script> 
</body>
</html>