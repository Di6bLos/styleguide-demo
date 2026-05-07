
const tooltipList = document.querySelectorAll(".tooltip");

tooltipList.forEach(tooltip => {
    tooltip.addEventListener('click', ()=> {
        tooltip.classList.toggle('active');
    });
});