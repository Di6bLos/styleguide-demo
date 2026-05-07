// Image Comparison Slider
const imageComparisonSliders = document.querySelectorAll('[data-component="image-comparison-slider"]');

function setSliderstate(e, element) {
    const sliderRange = element.querySelector('[data-image-comparison-range]');

    if (e.type === 'input') {
        sliderRange.classList.add('image-comparison__range--active');
        return;
    }

    sliderRange.classList.remove('image-comparison__range--active');
    element.removeEventListener('mousemove', moveSliderThumb);
}

function moveSliderThumb(e) {
    const sliderRange = this.querySelector('[data-image-comparison-range]');
    const thumb = this.querySelector('[data-image-comparison-thumb]');
    let position = e.layerY - 20;

    if (e.layerY <= sliderRange.offsetTop) {
        position = -20;
    }

    if (e.layerY >= sliderRange.offsetHeight) {
        position = sliderRange.offsetHeight - 20;
    }

    thumb.style.top = `${position}px`;
}

function moveSliderRange(e, element) {
    const value = e.target.value;
    const slider = element.querySelector('[data-image-comparison-slider]');
    const imageWrapperOverlay = element.querySelector('[data-image-comparison-overlay]');

    slider.style.left = `${value}%`;
    imageWrapperOverlay.style.width = `${value}%`;

    element.addEventListener('mousemove', moveSliderThumb);
    setSliderstate(e, element);
}

function init(element) {
    const sliderRange = element.querySelector('[data-image-comparison-range]');

    if ('ontouchstart' in window === false) {
        sliderRange.addEventListener('mouseup', e => setSliderstate(e, element));
        sliderRange.addEventListener('mousedown', moveSliderThumb.bind(element)); // Binding the context
    }

    sliderRange.addEventListener('input', e => moveSliderRange(e, element));
    sliderRange.addEventListener('change', e => moveSliderRange(e, element));
}

imageComparisonSliders.forEach(init);
