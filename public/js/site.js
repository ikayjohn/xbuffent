const menuButton = document.querySelector('.menu-toggle');
const mobileNavigation = document.querySelector('#mobile-navigation');

if (menuButton && mobileNavigation) {
    menuButton.addEventListener('click', () => {
        const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', String(!isOpen));
        menuButton.setAttribute('aria-label', isOpen ? 'Open navigation' : 'Close navigation');
        mobileNavigation.hidden = isOpen;
    });
}
