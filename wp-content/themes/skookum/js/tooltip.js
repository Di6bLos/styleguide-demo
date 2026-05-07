function toggleTooltip(element) {
    const tooltip = element.querySelector('.custom-tooltip dialog');
    if (tooltip) {
        tooltip.style.display = tooltip.style.display === 'block' ? 'none' : 'block';
    }
}
