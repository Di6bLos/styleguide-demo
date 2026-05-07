document.querySelectorAll('.swiper').forEach((slider) => {
	const wrapper = slider.querySelector('.swiper-wrapper');
	const inner = wrapper.querySelector('.acf-innerblocks-container');

	if (inner) {
		wrapper.replaceChildren(...inner.children);
	}

	new Swiper(slider, {
		// Optional parameters
		direction: 'horizontal',
		loop: true,

		// If we need pagination
		pagination: {
			el: slider.querySelector('.swiper-pagination'),
		},

		// Navigation arrows
		navigation: {
			nextEl: slider.querySelector('.swiper-button-next'),
			prevEl: slider.querySelector('.swiper-button-prev'),
		},

		// And if we need scrollbar
		scrollbar: {
			el: slider.querySelector('.swiper-scrollbar'),
		},
	});
});