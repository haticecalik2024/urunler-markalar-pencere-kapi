// Toggle hamburger menu
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('navMenu');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
});

// Close menu when a link is clicked
const navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach(link => {
    link.addEventListener('click', (e) => {
        // Don't close menu for dropdown toggles on mobile
        if (link.classList.contains('dropdown-toggle')) {
            const isMobile = window.innerWidth <= 768;
            if (isMobile) {
                e.preventDefault();
                const parentDropdown = link.closest('.nav-item.dropdown');
                parentDropdown.classList.toggle('active');
                // Prevent closing the menu
                return;
            }
        }
        // Close hamburger menu on non-dropdown links
        if (!link.classList.contains('dropdown-toggle')) {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
        }
    });
});

// Handle submenu toggle on mobile
function handleSubmenuToggle(e) {
    const isMobile = window.innerWidth <= 768;
    if (isMobile) {
        e.preventDefault();
        
        // Check if this is a submenu link with nested content
        const link = e.currentTarget;
        const parentSubmenu = link.closest('.dropdown-submenu');
        
        if (parentSubmenu && parentSubmenu.querySelector('.submenu')) {
            parentSubmenu.classList.toggle('active');
        }
    }
}

// Attach submenu toggle to all submenu links (including nested ones)
function attachSubmenuHandlers() {
    const submenuToggles = document.querySelectorAll('.dropdown-submenu > a');
    submenuToggles.forEach(toggle => {
        // Remove existing listeners by cloning (to avoid duplicates)
        const newToggle = toggle.cloneNode(true);
        toggle.parentNode.replaceChild(newToggle, toggle);
        
        // Check if this submenu has children
        if (newToggle.closest('.dropdown-submenu').querySelector('.submenu')) {
            newToggle.addEventListener('click', handleSubmenuToggle);
        } else {
            // This is a final link, close the menu
            newToggle.addEventListener('click', (e) => {
                const isMobile = window.innerWidth <= 768;
                if (isMobile && !e.defaultPrevented) {
                    // Close all active dropdowns
                    closeAllMenus();
                }
            });
        }
    });
}

// Add arrows to all items with submenus
function addArrowsToSubitems() {
    const submenuItems = document.querySelectorAll('.dropdown-submenu > a');
    submenuItems.forEach(item => {
        // Check if this submenu has child submenu
        const parentSubmenu = item.closest('.dropdown-submenu');
        if (parentSubmenu && parentSubmenu.querySelector('.submenu')) {
            if (!item.querySelector('.arrow')) {
                const arrow = document.createElement('span');
                arrow.className = 'arrow';
                arrow.textContent = '▼';
                item.appendChild(arrow);
            }
        }
    });
    
    // Attach handlers after adding arrows
    attachSubmenuHandlers();
}

// Close all menus
function closeAllMenus() {
    hamburger.classList.remove('active');
    navMenu.classList.remove('active');
    document.querySelectorAll('.nav-item.dropdown.active').forEach(item => {
        item.classList.remove('active');
    });
    document.querySelectorAll('.dropdown-submenu.active').forEach(item => {
        item.classList.remove('active');
    });
}

// Call on page load
document.addEventListener('DOMContentLoaded', () => {
    addArrowsToSubitems();
});

// Close dropdown when clicking outside
document.addEventListener('click', (e) => {
    const isClickInsideNav = e.target.closest('.navbar');
    if (!isClickInsideNav) {
        closeAllMenus();
    }
});

// Handle window resize
window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
        closeAllMenus();
    }
});