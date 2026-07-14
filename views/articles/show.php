<section class="article-full">
    <div class="article-header">
        <div class="article-category"><?php echo htmlspecialchars($article['categorie_libelle']); ?></div>
        <h2><?php echo htmlspecialchars($article['titre']); ?></h2>
        <div class="article-meta">
            <span class="date">📅 <?php echo date('d/m/Y H:i', strtotime($article['dateCreation'])); ?></span>
            <span class="modified">🔄 Modifié: <?php echo date('d/m/Y H:i', strtotime($article['dateModification'])); ?></span>
        </div>
    </div>
    
    <div class="article-content">
        <p><?php echo nl2br(htmlspecialchars($article['contenu'])); ?></p>
    </div>
    
    <div class="article-actions">
        <a href="index.php" class="back-button">← Retour aux actualités</a>
        <?php if (isset($_GET['categorie'])): ?>
            <a href="index.php?categorie=<?php echo $article['categorie']; ?>" class="category-link">Voir plus dans <?php echo htmlspecialchars($article['categorie_libelle']); ?></a>
        <?php endif; ?>
    </div>
</section>
