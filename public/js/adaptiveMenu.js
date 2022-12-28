function setAttr(itemList) {
    for (let i = 0; i < itemList.length; i++) {
        let itemRect = itemList[i].getBoundingClientRect();
        itemList[i].dataset.right_val = itemRect.right;
    }

    return itemList;
}

function adaptiveMenu(container, itemList, rightEl) {
    let rightElRect = rightEl.getBoundingClientRect(),
        verticalContainer = container.querySelector('.menu_burger_vertical'),
        burgerMenuItem = container.querySelector('.menu_main_burger'),
        burgerWidth = 57;

    for (let i = 0; i < itemList.length; i++) {
        if (Number(itemList[i].dataset.right_val) + burgerWidth > document.documentElement.clientWidth - rightElRect.width - 40) {
            verticalContainer.append(itemList[i]);
        } else {
            burgerMenuItem.before(itemList[i])
        }

        if (verticalContainer.children.length) {
            burgerMenuItem.classList.remove('not_active');
        } else {
            burgerMenuItem.classList.add('not_active');
        }
    }
}