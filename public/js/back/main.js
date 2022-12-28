let header = document.querySelector('header'),
    menuContainer = document.querySelector('.menu_main'),
    itemList = Array.from(menuContainer.querySelectorAll('li:not(.menu_main_burger)'))
    userInfo = document.querySelector('.user_info'),
    burgerIcon = document.querySelector('.menu_main_burger'),
    burgerMenu = document.querySelector('.menu_burger_vertical');

window.onload = () => {
    itemList = setAttr(itemList);
    adaptiveMenu(menuContainer, itemList, userInfo);
}

window.onresize = () => {
    adaptiveMenu(menuContainer, itemList, userInfo);
    hideBurgerMenu();
}

document.body.addEventListener('click', (e) => {
    if (e.target !== burgerIcon && !e.target.closest('.menu_burger_vertical')) {
        hideBurgerMenu();
    }
});

burgerIcon.addEventListener('click', () => {
    if (burgerMenu.classList.contains('not_active')) {
        burgerMenu.classList.remove('not_active');
        setTimeout(() => {
            burgerMenu.classList.remove('not_opacity');
        }, 50);
    } else {
        hideBurgerMenu();
    }
});

function hideBurgerMenu() {
    burgerMenu.classList.add('not_opacity');
    burgerMenu.ontransitionend = () => {
        if (burgerMenu.classList.contains('not_opacity')) {
            burgerMenu.classList.add('not_active');
        }
    }
}