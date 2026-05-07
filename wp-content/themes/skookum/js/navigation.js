/**
 * File navigation.js.
 *
 * Handles toggling the navigation menu for small screens and enables TAB key
 * navigation support for dropdown menus.
 */
( function() {
	const siteNavigation = document.getElementById( 'site-navigation' );

	// Return early if the navigation doesn't exist.
	if ( ! siteNavigation ) {
		return;
	}

	const button = siteNavigation.getElementsByTagName( 'button' )[ 0 ];

	// Return early if the button doesn't exist.
	if ( 'undefined' === typeof button ) {
		return;
	}

	const menu = siteNavigation.getElementsByTagName( 'ul' )[ 0 ];

	// Hide menu toggle button if menu is empty and return early.
	if ( 'undefined' === typeof menu ) {
		button.style.display = 'none';
		return;
	}

	if ( ! menu.classList.contains( 'nav-menu' ) ) {
		menu.classList.add( 'nav-menu' );
	}

	// Toggle the .toggled class and the aria-expanded value each time the button is clicked.
	button.addEventListener( 'click', function() {
		siteNavigation.classList.toggle( 'toggled' );

		if ( button.getAttribute( 'aria-expanded' ) === 'true' ) {
			button.setAttribute( 'aria-expanded', 'false' );
		} else {
			button.setAttribute( 'aria-expanded', 'true' );
		}
	} );

	// Remove the .toggled class and set aria-expanded to false when the user clicks outside the navigation.
	document.addEventListener( 'click', function( event ) {
		const isClickInside = siteNavigation.contains( event.target );

		if ( ! isClickInside ) {
			siteNavigation.classList.remove( 'toggled' );
			button.setAttribute( 'aria-expanded', 'false' );
		}
	} );

	/**
	 * Add sub-menu toggles for primary navigation.
	 */
	const dropdownToggle = document.querySelectorAll('.menu-item-has-children');

	dropdownToggle.forEach(btn => {
		btn.addEventListener('click', () => {
			
			// Close all other submenus
			dropdownToggle.forEach(closeBtn => {
				if (closeBtn !== btn) {
					const otherSubMenu = closeBtn.querySelector('.sub-menu');
					
					if (otherSubMenu) {
						otherSubMenu.classList.remove('toggled');
						closeBtn.classList.remove('toggled');
					}
				}
			});
			
			// Toggle the clicked submenu
			const subMenu = btn.querySelector('.sub-menu');
			
			if (subMenu && subMenu.classList.contains('sub-menu')) {
				subMenu.classList.toggle('toggled');
				btn.classList.toggle('toggled');
			}
		});
	});

	/**
	 * Observer to add sticky class to nav bar when top header is out of view
	 */
	const navBar = document.querySelector(".main-navigation");
	const topHeader = document.querySelector(".site-header");

	const navObserver = new IntersectionObserver((entries) => {
		entries.forEach( entry => {
			if (entry.isIntersecting) {
				navBar.classList.remove('stuck');
			} else {
				navBar.classList.add('stuck');
			}
		});
	}, { threshold: 0 });

	navObserver.observe(topHeader);
}() 
);
