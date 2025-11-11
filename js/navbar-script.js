// Script pour la navbar professionnelle
document.addEventListener('DOMContentLoaded', function() {
    
    // Gestion du menu actif
    function setActiveNavLink() {
        const currentPage = window.location.search;
        const navLinks = document.querySelectorAll('.nav-link');
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === currentPage) {
                link.classList.add('active');
            }
        });
    }
    
    // Initialisation
    setActiveNavLink();
    
    // Animation au scroll
    let lastScrollTop = 0;
    const navbar = document.querySelector('.navbar');
    
    window.addEventListener('scroll', function() {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > lastScrollTop && scrollTop > 100) {
            // Scroll vers le bas
            navbar.style.transform = 'translateY(-100%)';
        } else {
            // Scroll vers le haut
            navbar.style.transform = 'translateY(0)';
        }
        
        // Ajouter un shadow quand on scroll
        if (scrollTop > 50) {
            navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
        } else {
            navbar.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.1)';
        }
        
        lastScrollTop = scrollTop;
    });
    
    // Gestion des dropdowns avec animation
    const dropdowns = document.querySelectorAll('.dropdown');
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('show.bs.dropdown', function() {
            const menu = this.querySelector('.dropdown-menu');
            menu.style.opacity = '0';
            menu.style.transform = 'translateY(-10px)';
        });
        
        dropdown.addEventListener('shown.bs.dropdown', function() {
            const menu = this.querySelector('.dropdown-menu');
            menu.style.transition = 'all 0.3s ease';
            menu.style.opacity = '1';
            menu.style.transform = 'translateY(0)';
        });
        
        dropdown.addEventListener('hide.bs.dropdown', function() {
            const menu = this.querySelector('.dropdown-menu');
            menu.style.transition = 'all 0.2s ease';
            menu.style.opacity = '0';
            menu.style.transform = 'translateY(-10px)';
        });
    });
    
    // Effet de hover sur les cartes de navigation
    const navItems = document.querySelectorAll('.nav-item-custom');
    navItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px) scale(1.02)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Notification badge animation
    const notificationBadge = document.querySelector('.notification-badge .badge');
    if (notificationBadge) {
        setInterval(() => {
            notificationBadge.style.transform = 'scale(1.1)';
            setTimeout(() => {
                notificationBadge.style.transform = 'scale(1)';
            }, 300);
        }, 5000);
    }
    
    // Mobile menu improvements
    const navbarToggler = document.querySelector('.navbar-toggler');
    if (navbarToggler) {
        navbarToggler.addEventListener('click', function() {
            this.classList.toggle('active');
        });
    }
});

// Fonction pour mettre à jour les notifications
function updateNotificationCount(count) {
    const badge = document.querySelector('.notification-badge .badge');
    if (badge) {
        badge.textContent = count;
        if (count > 0) {
            badge.style.display = 'block';
        } else {
            badge.style.display = 'none';
        }
    }
}

// Exemple d'utilisation : updateNotificationCount(5);