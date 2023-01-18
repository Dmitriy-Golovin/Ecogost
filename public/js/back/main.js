let header = document.querySelector('header'),
    menuContainer = document.querySelector('.menu_main'),
    itemList = Array.from(menuContainer.querySelectorAll('li:not(.menu_main_burger, .active_burger_submenu)'))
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
    if (e.target !== burgerIcon && !e.target.closest('.menu_burger_vertical')
        && !e.target.classList.contains('menu_item_exist_submenu')) {
        hideBurgerMenu();
    }

    if (e.target.classList.contains('menu_item_exist_submenu')) {
		let menuUserItemSubmenuContainer = e.target.querySelector('.menu_item_submenu_container');

		if (e.target.dataset.active_submenu == 0) {
			hideBurgerSubMenu();
			e.target.dataset.active_submenu = 1
			menuUserItemSubmenuContainer.classList.add('menu_box_active');
			menuUserItemSubmenuContainer.classList.add('opacity_active');
		} else if (e.target.dataset.active_submenu == 1) {
			e.target.dataset.active_submenu = 0;
			menuUserItemSubmenuContainer.classList.remove('menu_box_active');
			menuUserItemSubmenuContainer.classList.remove('opacity_active');
		}
	}

	if (!e.target.classList.contains('menu_item_exist_submenu')) {
		hideBurgerMenu();
		hideBurgerSubMenu();
	}
});

burgerIcon.addEventListener('click', (e) => {
    if (burgerMenu.classList.contains('not_active')) {
        burgerMenu.classList.remove('not_active');
        setTimeout(() => {
            burgerMenu.classList.remove('not_opacity');
        }, 50);
    } else if (!e.target.classList.contains('menu_item_exist_submenu')) {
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

function hideBurgerSubMenu() {
	let activeSubmenuList = document.getElementsByClassName('menu_item_submenu_container menu_box_active');
	if (activeSubmenuList.length > 0) {
		activeSubmenuList[0].parentElement.dataset.active_submenu = 0;
		activeSubmenuList[0].classList.remove('opacity_active');
		activeSubmenuList[0].classList.remove('menu_box_active');
	}
	
}