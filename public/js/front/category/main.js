let modalImageFull = document.querySelector('.product_image_full'),
    modalBoxImageFull = modalImageFull.querySelector('.modal_box');

document.body.addEventListener('click', (e) => {
    if (e.target.tagName = 'IMG' && e.target.closest('.product_img_container')) {
        let imgElement = modalImageFull.querySelector('.image_full');

        imgElement.src = e.target.src;
        modalImageFull.classList.add('modal_active');
        modalBoxImageFull.classList.add('modal_box_active');
    }

    if (e.target.classList.contains('modal_image_close')
        || e.target.closest('.modal_image_close')) {
        
        let imgElement = modalImageFull.querySelector('.image_full');
        modalBoxImageFull.classList.remove('modal_box_active');

        setTimeout(() => {
            imgElement.src = '';
            modalImageFull.classList.remove('modal_active');
        }, 300);
    }

    if (e.target.classList.contains('buy_but')) {
        closeAllMessengerContainerBuy();

        let messengerContainer = e.target.closest('.item_preview_but_container').querySelector('.buy_messenger_container');
        messengerContainer.classList.remove('not_active');

        setTimeout(() => {
            messengerContainer.classList.add('opacity_active');
        }, 10);
    }

    if (!e.target.classList.contains('buy_but')) {
        closeAllMessengerContainerBuy();
    }
});

function closeAllMessengerContainerBuy() {
    let elList = document.querySelectorAll('.buy_messenger_container');

    for (let i = 0; i < elList.length; i++) {
        if (elList[i].classList.contains('opacity_active') && !elList[i].classList.contains('not_active')) {
            elList[i].classList.remove('opacity_active');

            setTimeout(() => {
                elList[i].classList.add('not_active');
            }, 300);
        }
    }
}