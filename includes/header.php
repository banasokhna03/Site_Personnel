<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualités Polytechnichiennes</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <h1>📰 ACTUALITÉS POLYTECHNICIENNES</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <?php
                    require_once 'config/database.php';
                    $stmt = $pdo->query("SELECT * FROM Categorie ORDER BY libelle");
                    while($cat = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo '<li><a href="index.php?categorie=' . $cat['id'] . '">' . htmlspecialchars($cat['libelle']) . '</a></li>';
                    }
                    ?>
                </ul>
            </nav>
        </div>
    </header>
    <main>
