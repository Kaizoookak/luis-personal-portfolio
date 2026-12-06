
/**
 * Portfolio Navigation
 */

document.addEventListener('DOMContentLoaded', () => {

    const menuToggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.primary-navigation');

    if (!menuToggle || !navigation) return;

    menuToggle.addEventListener('click', () => {

        const isOpen = navigation.classList.toggle('active');

        menuToggle.setAttribute('aria-expanded', String(isOpen));

    });

    navigation.querySelectorAll('a').forEach(link => {

        link.addEventListener('click', () => {

            navigation.classList.remove('active');
            menuToggle.setAttribute('aria-expanded', 'false');

        });

    });

});
