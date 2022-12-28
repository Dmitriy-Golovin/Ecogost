let burgerIcon = document.querySelector('.burger_icon'),
    burgerMenu = document.querySelector('.menu_burger_container > ul');


burgerIcon.addEventListener('click', () => {
    if (burgerMenu.classList.contains('not_active')) {
        burgerMenu.classList.remove('not_active');
        setTimeout(() => {
            burgerMenu.classList.remove('not_height');
        }, 50);
    } else {
        hideBurgerMenu();
    }
});

document.body.addEventListener('click', (e) => {
    if (e.target !== burgerIcon && !e.target.closest('.menu_burger_container > ul')) {
        hideBurgerMenu();
    }
});

function hideBurgerMenu() {
    burgerMenu.classList.add('not_height');
    burgerMenu.ontransitionend = () => {
        if (burgerMenu.classList.contains('not_height')) {
            burgerMenu.classList.add('not_active');
        }
    }
}