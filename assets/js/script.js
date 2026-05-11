/**
 * O'CÉANT - Jovi's Juice
 * Script principal + Slider témoignages + Compteur promo
 */

document.addEventListener('DOMContentLoaded', function() {
    
    /* ============================================
       MENU MOBILE TOGGLE
       ============================================ */
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            menuToggle.classList.toggle('active');
        });
        
        // Fermer le menu au clic sur un lien
        navMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                menuToggle.classList.remove('active');
            });
        });
    }
    
    /* ============================================
       ANIMATION AU SCROLL
       ============================================ */
    const animateElements = document.querySelectorAll('.feature-card, .product-card, .stat-item');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });
    
    animateElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
    
    /* ============================================
       SMOOTH SCROLL POUR LES ANCRES
       ============================================ */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    
    /* ============================================
       CONFIRMATION DE SUPPRESSION (ADMIN)
       ============================================ */
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.')) {
                e.preventDefault();
            }
        });
    });
    
    /* ============================================
       PRÉVISUALISATION D'IMAGE (ADMIN)
       ============================================ */
    const imageInput = document.querySelector('input[type="file"][name="image"]');
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    let preview = document.getElementById('imagePreview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.id = 'imagePreview';
                        preview.style.maxWidth = '200px';
                        preview.style.marginTop = '10px';
                        preview.style.borderRadius = '8px';
                        imageInput.parentNode.appendChild(preview);
                    }
                    preview.src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    /* ============================================
       SLIDER TÉMOIGNAGES
       ============================================ */
    initTemoignagesSlider();
    
    /* ============================================
       COMPTEUR PROMOTIONNEL
       ============================================ */
    startPromoCountdown();
    
});

/* ============================================
   FONCTIONS DU SLIDER TÉMOIGNAGES
   ============================================ */
let currentSlide = 0;

function moveSlide(direction) {
    const track = document.querySelector('.temoignages-track');
    const cards = document.querySelectorAll('.temoignage-card');
    const dots = document.querySelectorAll('.temoignages-dots .dot');
    
    if (!track || cards.length === 0) return;
    
    currentSlide += direction;
    
    if (currentSlide < 0) {
        currentSlide = cards.length - 1;
    } else if (currentSlide >= cards.length) {
        currentSlide = 0;
    }
    
    track.style.transform = `translateX(-${currentSlide * 100}%)`;
    
    // Mettre à jour les dots
    dots.forEach((dot, index) => {
        dot.classList.toggle('active', index === currentSlide);
    });
}

function initTemoignagesSlider() {
    const dots = document.querySelectorAll('.temoignages-dots .dot');
    
    // Clic sur les dots
    dots.forEach(dot => {
        dot.addEventListener('click', function() {
            const index = parseInt(this.getAttribute('data-index'));
            const track = document.querySelector('.temoignages-track');
            if (track) {
                currentSlide = index;
                track.style.transform = `translateX(-${index * 100}%)`;
                dots.forEach(d => d.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });
    
    // Auto-slide toutes les 5 secondes
    setInterval(() => moveSlide(1), 5000);
    
    // Swipe tactile pour mobile
    const slider = document.getElementById('temoignagesSlider');
    if (slider) {
        let touchStartX = 0;
        let touchEndX = 0;
        
        slider.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        });
        
        slider.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            const diff = touchStartX - touchEndX;
            
            if (Math.abs(diff) > 50) {
                if (diff > 0) {
                    moveSlide(1); // Swipe gauche
                } else {
                    moveSlide(-1); // Swipe droite
                }
            }
        });
    }
}

/* ============================================
   COMPTEUR PROMOTIONNEL
   ============================================ */
function startPromoCountdown() {
    const countdownEl = document.getElementById('promoCountdown');
    if (!countdownEl) return;
    
    // Calculer le temps restant jusqu'à minuit
    const now = new Date();
    const midnight = new Date(now);
    midnight.setHours(24, 0, 0, 0);
    
    let timeLeft = Math.floor((midnight - now) / 1000);
    
    function updateCountdown() {
        const hours = Math.floor(timeLeft / 3600);
        const minutes = Math.floor((timeLeft % 3600) / 60);
        const seconds = timeLeft % 60;
        
        countdownEl.innerHTML = `⏱️ Expire dans : ${hours}h ${minutes.toString().padStart(2, '0')}m ${seconds.toString().padStart(2, '0')}s`;
        
        if (timeLeft > 0) {
            timeLeft--;
        } else {
            countdownEl.innerHTML = '⏱️ Offre terminée';
            clearInterval(interval);
        }
    }
    
    updateCountdown();
    const interval = setInterval(updateCountdown, 1000);
}