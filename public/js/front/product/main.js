let modalImageFull = document.querySelector('.product_image_full'),
    modalBoxImageFull = modalImageFull.querySelector('.modal_box'),
    swipeContainer = document.querySelector('.image_swiper'),
    swipeTouchStartX = 0;

document.body.addEventListener('click', (e) => {
    if (e.target.tagName = 'IMG' && e.target.closest('.product_image_preview')) {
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
});

document.querySelectorAll('.image_swiper > img').forEach((img) => {
    img.onclick = () => {
        document.querySelector('.product_image_preview > img').src = img.src;
    }
});

swipeContainer.addEventListener('touchstart', (e) => {
    if (swipeContainer.offsetWidth <= swipeContainer.parentElement.offsetWidth) {
        return;
    }

    swipeTouchStartX = e.changedTouches[0].screenX;
});

swipeContainer.addEventListener('touchmove', (e) => {
    if (swipeContainer.offsetWidth <= swipeContainer.parentElement.offsetWidth) {
        return;
    }

    let leftValue = parseInt(getComputedStyle(swipeContainer, null).getPropertyValue('left')),
        offsetLeft = swipeContainer.offsetLeft - swipeContainer.parentElement.offsetLeft;

    if (swipeTouchStartX < e.changedTouches[0].screenX && offsetLeft < 0) {
        leftValue += 3;

        if (leftValue > 0) {
            leftValue = 0;
        }
    }

    if (swipeTouchStartX > e.changedTouches[0].screenX &&  offsetLeft > (swipeContainer.offsetWidth - swipeContainer.parentElement.offsetWidth) * (-1)) {
        leftValue -= 3;

        if (leftValue < (swipeContainer.offsetWidth - swipeContainer.parentElement.offsetWidth) * (-1)) {
            leftValue = (swipeContainer.offsetWidth - swipeContainer.parentElement.offsetWidth) * (-1);
        }
    }

    swipeContainer.style.left = leftValue + 'px';
});