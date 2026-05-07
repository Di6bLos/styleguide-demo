document.addEventListener('click', function(e) {
    const swiperBtn = e.target.closest('[data-analytics-type="swiper"]');
    if (!swiperBtn) return;

    const eventName = swiperBtn.dataset.analytics;

    gtag('event', eventName, {
        event_category: 'Slider',
        swiper_button: eventName,
    });
});