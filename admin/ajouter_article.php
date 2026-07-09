<?php
require_once '../config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'] ?? '';
    $contenu = $_POST['contenu'] ?? '';
    $categorie = $_POST['categorie'] ?? '';
    
    if ($titre && $contenu && $categorie) {
        try {
            $stmt = $pdo->prepare("INSERT INTO Article (titre, contenu, categorie) VALUES (?, ?, ?)");
            $stmt->execute([$titre, $contenu, $categorie]);
            $message = '<div class="success-message">✅ Article ajouté avec succès !</div>';
        } catch (PDOException $e) {
            $message = '<div class="error-message">❌ Erreur lors de l\'ajout : ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="error-message">❌ Tous les champs sont obligatoires.</div>';
    }
}
?>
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
                    <?php
                    $stmt = $pdo->query("SELECT id, libelle FROM Categorie");
                    while($cat = $stmt->fetch(PDO::FETCH_ASSOC)):
                    ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['libelle']); ?></option>
                    <?php endwhile; ?>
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
