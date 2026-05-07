document.addEventListener("DOMContentLoaded", function() {
    
    // Get the zoomOverlay and necessary elements
let zoomOverlay = document.querySelector(".zoom-overlay");
let body = document.querySelector("body");
let zoomImage = zoomOverlay.querySelector(".zoom-image");
let captionText = zoomOverlay.querySelector(".caption");
let closeBtn = zoomOverlay.querySelector(".close-btn");
let zoomInBtn = zoomOverlay.querySelector(".zoom-in");
let zoomOutBtn = zoomOverlay.querySelector(".zoom-out");
let imgScaleFactor = 1;
let isDragging = false;
let startX, startY;
let initialX = 0, initialY = 0;

// Cycle through all images with the class "zoom-trigger"
// and dynamically populate the zoomOverlay with the image and caption
document.querySelectorAll(".zoom-trigger").forEach(img => {
    img.addEventListener("click", function() {
        const figure = img.closest('figure');
        const caption = figure.querySelector('.caption-text').textContent;            

        zoomOverlay.classList.add("open");
        zoomImage.src = this.src;
        captionText.textContent = caption;
        body.classList.add("no-scroll");
        resetZoomAndPosition();
    });
});

zoomInBtn.addEventListener("click", zoomIn);
zoomOutBtn.addEventListener("click", zoomOut);

closeBtn.addEventListener("click", function() {
	zoomOverlay.classList.remove("open");
	resetZoomAndPosition();
	body.classList.remove("no-scroll");
});

function resetZoomAndPosition() {
    imgScaleFactor = 1;
    initialX = 0;
    initialY = 0;
    applyZoom();
}

function zoomIn() {
    imgScaleFactor *= 1.2; // Increase the scale factor by 20%
    applyZoom();
}

function zoomOut() {
    imgScaleFactor /= 1.2; // Decrease the scale factor by 20%
    applyZoom();
}

function applyZoom() {
    zoomImage.style.transform = `scale(${imgScaleFactor}) translate(${initialX}px, ${initialY}px)`;
}

// Dragging the image around
zoomImage.addEventListener("mousedown", function(e) {
    e.preventDefault();
    isDragging = true;
    startX = e.clientX;
    startY = e.clientY;
    zoomImage.style.cursor = "grabbing";
});

zoomOverlay.addEventListener("mousemove", function(e) {
    if (isDragging) {
        let dx = e.clientX - startX;
        let dy = e.clientY - startY;
        initialX += dx / imgScaleFactor;
        initialY += dy / imgScaleFactor;
        startX = e.clientX;
        startY = e.clientY;
        applyZoom();
    }
});

zoomOverlay.addEventListener("mouseup", function() {
    isDragging = false;
    zoomImage.style.cursor = "grab";
});

zoomOverlay.addEventListener("mouseleave", function() {
    isDragging = false;
    zoomImage.style.cursor = "grab";
});
});