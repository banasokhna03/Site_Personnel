<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un article</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="admin-container">
        <h1>📝 Ajouter un nouvel article</h1>
        <?php echo $message; ?>
        <form method="POST" class="admin-form">
            <div class="form-group">
                <label for="titre">📌 Titre</label>
                <input type="text" id="titre" name="titre" placeholder="Entrez le titre de l'article" required>
            </div>
            
            <div class="form-group">
                <label for="categorie">📂 Catégorie</label>
                <select id="categorie" name="categorie" required>
                    <option value="">Sélectionner une catégorie</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['libelle']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="contenu">📄 Contenu</label>
                <textarea id="contenu" name="contenu" rows="10" placeholder="Rédigez le contenu de l'article..." required></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-submit">📤 Publier l'article</button>
                <a href="index.php" class="btn-cancel">❌ Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
