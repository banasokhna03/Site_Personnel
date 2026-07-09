document.addEventListener('DOMContentLoaded', function() {
    const articleCards = document.querySelectorAll('.article-card');
    
    articleCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100 * index);
    });
    
    articleCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.querySelector('.article-category').style.transform = 'scale(1.05)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.querySelector('.article-category').style.transform = 'scale(1)';
        });
    });
});

let lastScrollTop = 0;
const header = document.querySelector('header');

window.addEventListener('scroll', function() {
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    
    if (scrollTop > lastScrollTop && scrollTop > 100) {
        header.style.transform = 'translateY(-100%)';
        header.style.transition = 'transform 0.3s ease';
    } else {
        header.style.transform = 'translateY(0)';
    }
    
    lastScrollTop = scrollTop;
});

document.addEventListener('DOMContentLoaded', function() {
    const articleContent = document.querySelector('.article-content p');
    if (articleContent) {
        const text = articleContent.textContent;
        const wordCount = text.split(/\s+/).length;
        const readTime = Math.ceil(wordCount / 200);
        
        const readTimeElement = document.createElement('div');
        readTimeElement.className = 'read-time';
        readTimeElement.style.cssText = `
            color: #8b6b4f;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            padding: 0.5rem 1rem;
            background: #f5efe8;
            border-radius: 20px;
            display: inline-block;
        `;
        readTimeElement.textContent = `⏱️ ${readTime} min de lecture`;
        
        const metaContainer = document.querySelector('.article-meta');
        if (metaContainer) {
            metaContainer.appendChild(readTimeElement);
        }
    }
});
