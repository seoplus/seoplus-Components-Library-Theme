$( document ).ready( () => {

	$('.js-tab-swiper').each(function () {
		var slidesNumberDesktop = $(this).data('desktop');
		var slidesNumberTablet = $(this).data('tablet');
		var slidesNumberMobile = $(this).data('mobile');
		var sliderCount = $(this).find('.swiper-slide').length;

		if (slidesNumberDesktop >= sliderCount) {
			slidesNumberDesktop = sliderCount;
		} else {
			slidesNumberDesktop += 0.5;
		}

		if (slidesNumberTablet >= sliderCount) {
			slidesNumberTablet = sliderCount;
		} else {
			slidesNumberTablet += 0.5;
		}

		if (slidesNumberMobile >= sliderCount) {
			slidesNumberMobile = sliderCount;
		} else {
			slidesNumberMobile += 0.3;
		}

		new Swiper(this, {
			allowSlideNext: true,
			autoHeight: true,
			slidesPerView: 3,
			slideToClickedSlide: true,
			breakpoints: {
				300: {
					slidesPerView: slidesNumberMobile,
				},
				767: {
					slidesPerView: slidesNumberTablet,
				},
				1199: {
					slidesPerView: slidesNumberDesktop,
				},
			},
		});
	});

	$( document ).on( 'shown.bs.tab', '.js-tab-swiper a.tab-navigation-link', function() {
		$( this ).parents( '.js-tab-swiper' ).find( '.tab-navigation-link' ).removeClass( 'active' );
		$( this ).addClass( 'active' );
	} );

	var initSwiper = _.debounce( () => {
		$('.js-tab-swiper-horizontal').each( function() {
			var slidesNumberDesktop = 0;
			var slidesNumberTablet = 0;
			var slidesNumberMobile = 0;
			var sliderCount = $( this ).find( '.swiper-slide' ).length;

			if ( sliderCount >= 4 ) {
				var slidesNumberDesktop = 4;
				var slidesNumberTablet = 3.5;
				var slidesNumberMobile = 1.5;
			} else if ( sliderCount == 3 ) {
				var slidesNumberDesktop = 3;
				var slidesNumberTablet = 2.5;
				var slidesNumberMobile = 1.5;
			} else if ( sliderCount == 2 ) {
				var slidesNumberDesktop = 2;
				var slidesNumberTablet = 2;
				var slidesNumberMobile = 1.5;
			}


			// Initialize Swiper only on mobile devices
			if ( $( window ).width() <= 1399 ) { // Mobile breakpoint (adjust as needed)
				
				if ( ! $( this ).hasClass( 'swiper-initialized' ) ) { // Check if already initialized
					new Swiper(this, {
						allowSlideNext: true,
						autoHeight:     true,
						slidesPerView:  3,
						slideToClickedSlide: true,
						breakpoints: {
							300: {
								slidesPerView: slidesNumberMobile,
							},
							767: {
								slidesPerView: slidesNumberTablet,
							},
							1399: {
								slidesPerView: slidesNumberDesktop,
							},
						},
					});
				}
			} else {
				// If already initialized and not on mobile, destroy the Swiper instance
				if ( $( this ).hasClass( 'swiper-initialized' ) ) {
					this.swiper.destroy( true, true );
				}
			}
		});
	}, 500);

	// Initialize on document ready
	initSwiper();

	// Re-initialize on window resize
	$(window).resize(function () {
		initSwiper();
	});

	$( document ).on( 'shown.bs.tab', '.js-tab-swiper-horizontal a.tab-navigation-link', function() {
		$( this ).parents( '.js-tab-swiper-horizontal' ).find( '.tab-navigation-link' ).removeClass( 'active' );
		$( this ).addClass( 'active' );
	} );
} );
