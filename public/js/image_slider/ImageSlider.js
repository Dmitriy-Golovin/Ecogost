class ImageSlider {

    sliderContainer;
    currentPosition;

    constructor(data) {
        this.sliderContainer = data.sliderContainer;
        this.currentElImage = data.sliderContainer.firstElementChild;
    }

    init() {
        this.setCurrent();
    }

    setCurrent() {
        this.sliderContainer.onanimationiteration = () => {
            let clone = this.currentElImage.cloneNode(true);
            this.currentElImage.nextElementSibling.classList.add('position_fixed');

            this.currentElImage.remove();
            this.sliderContainer.append(clone);

            this.currentElImage = this.sliderContainer.firstElementChild;
            this.currentElImage.classList.remove('position_fixed');
            
            this.sliderContainer.onanimationend = null;
        };
    }
}