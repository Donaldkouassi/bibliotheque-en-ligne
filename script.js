/**
 * script.js - Interactivité du projet Bibliothèque D-CLIC
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // 1. ANIMATION DES CARTES DE LIVRES (Effet d'apparition au scroll)
    const bookCards = document.querySelectorAll('.book-card');
    
    const observerOptions = {
        threshold: 0.1, // Déclenche quand 10% du livre est visible
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    bookCards.forEach(card => {
        // Préparation de l'animation
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
        observer.observe(card);
    });

    // 2. SÉCURITÉ CRUD : Confirmation de suppression
    // S'applique aux boutons de suppression dans admin.php et wishlist.php
    const deleteButtons = document.querySelectorAll('.btn-delete, .btn-danger');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const confirmed = confirm("⚠️ Attention : Êtes-vous sûr de vouloir supprimer cet élément ?");
            if (!confirmed) {
                e.preventDefault(); // Annule l'action si l'utilisateur clique sur "Annuler"
            }
        });
    });

    // 3. AUTO-DISMISS DES MESSAGES (Alertes)
    // Fait disparaître les messages de succès/erreur après 4 secondes
    const alerts = document.querySelectorAll('.alert, .message');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => alert.remove(), 800);
        }, 4000);
    });

    // 4. DYNAMISME DE LA BARRE DE RECHERCHE
    const searchInput = document.querySelector('.search-group input');
    if (searchInput) {
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.style.transform = 'scale(1.02)';
            searchInput.parentElement.style.borderColor = '#3498db';
        });
        
        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.style.transform = 'scale(1)';
            searchInput.parentElement.style.borderColor = 'transparent';
        });
    }

    // 5. APERÇU DE L'IMAGE DANS LE FORMULAIRE ADMIN
    const imageInput = document.querySelector('input[type="file"]');
    if (imageInput) {
        imageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                console.log("Image sélectionnée : " + this.files[0].name);
                // On pourrait ajouter ici un aperçu en direct de l'image choisie
            }
        });
    }
});