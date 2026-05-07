document.addEventListener('click', function(e) {
    const accordionBtn = e.target.closest('.accordion__button');
    if (!accordionBtn) return;

    const accordionHeading = accordionBtn.dataset.accordionHeading;

    gtag('event', 'accordion_click', {
        event_category: 'Accordion',
        event_label: accordionHeading,
    });
});