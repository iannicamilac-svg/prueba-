<?php
session_start();
require_once __DIR__ . '/includes/auth.php';
require_login();
require 'conexion.php';

// 1. Obtener Categorías de la Base de Datos
$stmt_cat = $pdo->query("SELECT * FROM categorias");
$categorias = $stmt_cat->fetchAll();

// 2. Obtener Libros de la Base de Datos (Solo los últimos 10 para el carrusel)
$stmt_books = $pdo->query("SELECT * FROM libros ORDER BY id DESC LIMIT 10");
$libros = $stmt_books->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Túnel del Cómic</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" href="img/icon.png">
</head>
<body>

    <div class="app-container">
        
        <nav class="v-navbar">
            <div class="v-nav-profile">
                <img src="img/avatar.png" alt="Avatar"> 
            </div>
            
            <div class="v-nav-main-links">
                <div class="v-nav-item active"><i class="fa-solid fa-house"></i></div>
                <div class="v-nav-item"><i class="fa-solid fa-bookmark"></i></div>
                <div class="v-nav-item"><i class="fa-solid fa-heart"></i></div>
                
                <?php if(isset($_SESSION['rol_id']) && $_SESSION['rol_id'] == 1): ?>
                    <a href="admin.php" class="v-nav-item" title="Panel Admin">
                        <i class="fa-solid fa-cog"></i>
                    </a> 
                <?php endif; ?>

                <a href="logout.php" class="v-nav-item" title="Cerrar Sesión" style="margin-top: 20px; color: #D98383;">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>

            <div class="v-nav-bottom">
                <button class="subscribe-btn">
                    <i class="fa-solid fa-bell"></i>
                    <span>Subscribe</span>
                </button>
            </div>
        </nav>

        <main class="main-content">
            
            <header class="main-header">
                <div class="search-bar">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" placeholder="Search for books">
                </div>
                
                    <div style="margin: 0 15px; font-weight: 600; color: var(--text-color);">
                        Hola, <?= htmlspecialchars($_SESSION['nombre'] ?? 'Cliente') ?>
                    </div>

                <button class="search-btn">search</button>
                <div class="cart-icon">
                    <i class="fa-solid fa-shopping-cart"></i>
                </div>
            </header>

            <nav class="categories-nav">
                <?php if(count($categorias) > 0): ?>
                    <?php foreach($categorias as $cat): ?>
                        <a href="#" class="category-item">
                            <img src="<?= htmlspecialchars($cat['imagen']) ?>" alt="<?= htmlspecialchars($cat['nombre']) ?>">
                            <span><?= htmlspecialchars($cat['nombre']) ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <a href="#" class="category-item active">
                        <img src="img/categorias/all.png" alt="All">
                        <span>All</span>
                    </a>
                <?php endif; ?>
            </nav>

            <section class="popular-section">
                <div class="section-header">
                    <h2>Populares - Mangas & Merch</h2>
                    <div class="header-controls">
                        <a href="#">View All</a>
                        <button class="control-btn"><i class="fa-solid fa-chevron-left"></i></button>
                        <button class="control-btn"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                </div>
                
                <div class="book-carousel">
                    <?php if(count($libros) > 0): ?>
                        <?php foreach($libros as $libro): ?>
                            <div class="book-card">
                                <img src="<?= htmlspecialchars($libro['imagen']) ?>" alt="<?= htmlspecialchars($libro['titulo']) ?>">
                                <h3><?= htmlspecialchars($libro['titulo']) ?></h3>
                                <p><?= htmlspecialchars($libro['autor']) ?><?php if(!empty($libro['serie'])): ?> — Vol.<?= htmlspecialchars($libro['volumen'] ?? '') ?><?php endif; ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="padding: 20px; color: var(--text-light);">No hay libros cargados en el sistema aún.</p>
                    <?php endif; ?>
                </div>
            </section>

            <section class="bottom-content">
                
                <div class="bestseller-banner">
                    <div class="banner-img">
                        <img src="img/pilaLibros.png" alt="Pila de libros">
                    </div>
                    
                    <div class="banner-text">
                        <h2>2022 year 50 most popular Bestsellers</h2>
                        <p>List of the most interesting books of the year based on customers and critics reviews</p>
                        <button class="view-all-btn">view all</button>
                    </div>
                </div>
                
                <div class="top-lists">
                    <div class="list-item">
                        <img src="img/kids.png" alt="Top books for kids" class="list-item-img">
                        <div>
                            <h3>Top 50 books for kids</h3>
                            <p>Picture books, book series, and chapter books.</p>
                        </div>
                    </div>
                    <div class="list-item">
                        <img src="img/classic.png" alt="Top classic books" class="list-item-img">
                        <div>
                            <h3>Top 50 Classic books</h3>
                            <p>Discover the most influential books in classic literature.</p>
                        </div>
                    </div>
                    <div class="list-item">
                        <img src="img/science.png" alt="Top Sci-Fi books" class="list-item-img">
                        <div>
                            <h3>Top 50 Sci-Fi books</h3>
                            <p>Discover the best sci-fi books about time and space travel.</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <aside class="chat-sidebar">
            <div class="chat-header">
                <h3>Chat</h3>
                <i class="fa-solid fa-ellipsis"></i>
            </div>

            <div class="chat-support-link">
                <div>
                    <strong>Privacy and Support</strong>
                    <p>Get Immediate Support</p>
                </div>
                <i class="fa-solid fa-chevron-right"></i>
            </div>

            <div class="chat-window">
                <div class="chat-message user">
                    <p>Good Day! I'm looking for gift editions of the Harry Potter books. Do you have them?</p>
                </div>
                
                <div class="chat-message bot">
                    <img src="img/bot.png" alt="Bot" class="avatar">
                    <div class="message-content">
                        <p>Good Day! We have 3 popular gift editions of the Harry Potter books.</p>
                        <div class="book-options">
                            <img src="img/librosHP.png" alt="Harry Potter Books">
                        </div>
                    </div>
                </div>
            </div>

            <div class="chat-input">
                <i class="fa-solid fa-paperclip"></i>
                <input type="text" placeholder="Write a message...">
            </div>
        </aside>

    </div>
</body>
<h1>PRUEBA DE FUEGO 123</h1>
</html>