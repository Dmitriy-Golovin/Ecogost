class ImageSlider {

    sliderContainer;
    currentPosition;
    currentElImage;

    constructor(data) {
        this.sliderContainer = data.sliderContainer;
        this.currentElImage = data.sliderContainer.firstElementChild;
        this.currentPosition = 0;
    }

    getCurrentPosition() {
        let imageElList = this.sliderContainer.children;

        for (let i = 0; i < imageElList.length; i++) {
            if (Number(imageElList[i].dataset.status_image) === 1) {
                this.currentElImage = imageElList[i];
                this.currentPosition = i * 100;
                return;
            }
        }
    }

    init() {
        setInterval(function() {
            this.currentPosition = Number(this.currentPosition) + 100;
            this.sliderContainer.style.setProperty('--slider-transform-translate', -(this.currentPosition) + '%');
            this.setCurrent();
        }.bind(this), 5000);
    }

    setCurrent() {
        this.sliderContainer.ontransitionend = () => {
            let clone = this.currentElImage.cloneNode(true);

            this.sliderContainer.classList.add('no_transition');
            this.currentElImage.dataset.status_image = 0;
            this.currentElImage.nextElementSibling.dataset.status_image = 1;
            this.currentElImage.nextElementSibling.classList.add('position_fixed');

            this.currentElImage.remove();
            this.sliderContainer.append(clone);

            this.currentElImage = this.sliderContainer.firstElementChild;
            this.currentPosition = 0;

            this.sliderContainer.style.setProperty('--slider-transform-translate', -(this.currentPosition) + '%');
            this.currentElImage.classList.remove('position_fixed');
            
            setTimeout(() => {
                this.sliderContainer.classList.remove('no_transition');
            }, 10)

            this.sliderContainer.ontransitionend = null;
        };
    }
}