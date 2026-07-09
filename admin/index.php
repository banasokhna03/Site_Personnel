<?php
require_once '../config/database.php';

session_start();
if (!isset($_SESSION['user'])) {
    // Pour le développement, on crée une session automatique
    $_SESSION['user'] = 'admin';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Actualités</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="admin-container">
        <h1>📊 Administration des Actualités</h1>
        <div class="admin-actions">
            <a href="ajouter_article.php" class="btn-add">➕ Ajouter un article</a>
            <a href="../index.php" class="btn-add" style="background: #8b6b4f;">🏠 Voir le site</a>
        </div>
        
        <div class="admin-articles">
            <h2>Liste des articles</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("
                        SELECT a.*, c.libelle as categorie_libelle 
                        FROM Article a 
                        JOIN Categorie c ON a.categorie = c.id 
                        ORDER BY a.dateCreation DESC
                    ");
                    while($article = $stmt->fetch(PDO::FETCH_ASSOC)):
                    ?>
                    <tr>
                        <td><?php echo $article['id']; ?></td>
                        <td><?php echo htmlspecialchars($article['titre']); ?></td>
                        <td><?php echo htmlspecialchars($article['categorie_libelle']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($article['dateCreation'])); ?></td>
                        <td>
                            <a href="../article.php?id=<?php echo $article['id']; ?>" target="_blank">👁️ Voir</a>
                            <a href="modifier_article.php?id=<?php echo $article['id']; ?>">✏️ Modifier</a>
                            <a href="supprimer_article.php?id=<?php echo $article['id']; ?>" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
