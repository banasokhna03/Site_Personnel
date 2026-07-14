<section class="hero">
    <div class="hero-content">
        <h2>Bienvenue sur le portail d'actualités</h2>
        <p>Restez informé des dernières nouvelles du Sénégal</p>
    </div>
</section>

<section class="articles-section">
    <div class="section-header">
        <h2><?php echo htmlspecialchars($categorie_nom); ?></h2>
        <span class="article-count"><?php echo count($articles); ?> article(s)</span>
    </div>
    
    <div class="articles-grid">
        <?php if (count($articles) > 0): ?>
            <?php foreach($articles as $article): ?>
                <article class="article-card">
                    <div class="article-category"><?php echo htmlspecialchars($article['categorie_libelle']); ?></div>
                    <h3><?php echo htmlspecialchars($article['titre']); ?></h3>
                    <div class="article-meta">
                        <span class="date">📅 <?php echo date('d/m/Y H:i', strtotime($article['dateCreation'])); ?></span>
                    </div>
                    <p class="article-excerpt">
                        <?php 
                        $contenu = strip_tags($article['contenu']);
                        echo mb_substr($contenu, 0, 200) . '...'; 
                        ?>
                    </p>
                    <a href="article.php?id=<?php echo $article['id']; ?>" class="read-more">Lire la suite →</a>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-articles">
                <p>Aucun article disponible dans cette catégorie.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
