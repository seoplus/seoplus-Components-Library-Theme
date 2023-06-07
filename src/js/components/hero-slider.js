$( document ).ready( () => {
	console.log( 'Test' );

	const heroSlider = new Swiper( '.js-hero-slider', {
		speed:        400,
		spaceBetween: 100,
		pagination:   {
			el:   '.swiper-pagination',
			type: 'bullets',
		},
		navigation: {
			nextEl: '.swiper-button-next',
			prevEl: '.swiper-button-prev',
		},
		breakpoints: {
			991: {
				navigation: false,
			},
		},
	} );
} );
