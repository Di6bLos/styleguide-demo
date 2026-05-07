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
	const menuItemsWithChildren = document.querySelectorAll('.menu-item-has-children');

	menuItemsWithChildren.forEach(parentItem => {
		const subMenu = parentItem.querySelector('.sub-menu');
		
		parentItem.addEventListener('click', (e) => {
			e.stopPropagation();
			
			// Check if we're clicking a link inside the dropdown toggle
			const isLinkClick = e.target.closest('a') && e.target.closest('a') !== parentItem;
			
			// Close all other submenus first
			menuItemsWithChildren.forEach(otherParentItem => {
				if (otherParentItem !== parentItem // Check if it's not the same parent item
					&& !otherParentItem.contains(parentItem) // Check if it's not a child of the current parent item
				) {
					const otherSubMenu = otherParentItem.querySelector('.sub-menu');

					// If other submenu is open, close it
					if (otherSubMenu) {
						otherSubMenu.classList.remove('toggled');
						otherParentItem.classList.remove('toggled');
					}
				}
			});
			
			// Toggle this submenu only if not clicking a link
			if (subMenu && !isLinkClick) {
				subMenu.classList.toggle('toggled');
				parentItem.classList.toggle('toggled');
			}
		});

		// Add event listener for 'Enter' key to toggle dropdown
		parentItem.addEventListener('keydown', (e) => {
			if (e.key === 'Enter') {
				// Close all other submenus first
				menuItemsWithChildren.forEach(otherParentItem => {
					if (otherParentItem !== parentItem) {
						const otherSubMenu = otherParentItem.querySelector('.sub-menu');

						if (otherSubMenu) {
							otherSubMenu.classList.remove('toggled');
							otherParentItem.classList.remove('toggled');
						}
					}
				});
				
				// Toggle this submenu
				if (subMenu) {
					subMenu.classList.toggle('toggled');
					parentItem.classList.toggle('toggled');
				}
			}

			// Close the submenu if 'Escape' is pressed
			if (e.key === 'Escape') {
				if (subMenu) {
					subMenu.classList.remove('toggled');
					parentItem.classList.remove('toggled');
				}
			}
		});
	});

	// Close dropdowns menu
	function closedropdowns(event) {
		menuItemsWithChildren.forEach(dropdown => {
			const subMenu = dropdown.querySelector('.sub-menu');

			if (subMenu && !dropdown.contains(event.target)) {
				subMenu.classList.remove('toggled');
				dropdown.classList.remove('toggled');
			}
		});
	}
	
	// Close dropdowns when clicking outside or pressing Escape
	document.addEventListener('click', closedropdowns);
	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			closedropdowns(event);
		}
	});

	// Add 'current-menu-item' class to parent menu items
	const currentItems = document.querySelectorAll('.current-menu-item');
	
	currentItems.forEach(item => {
		let parent = item.closest('.menu-item-has-children');
		
		if (parent) {
			parent.classList.add('current-menu-item');			
		}
	});

	/**
	 * Observer to add sticky class to nav bar when top header is out of view
	 */
	setTimeout(() => {
		const navBar = document.querySelector(".main-navigation");
		const topHeader = document.querySelector(".site-header");
		const alertBar = document.querySelector('.alert-bar');
		const closeAlertBar = alertBar ? alertBar.querySelector('.close-btn') : null;
		let alertBarHeight = alertBar ? alertBar.offsetHeight : 0;
		const options = {
			root: null,
			rootMargin: `-${alertBarHeight}px 0px 0px 0px`, // Adjust for alert bar height
			threshold: 0
		};

		const navObserver = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					if (alertBar) {
						navBar.style.top = `${alertBarHeight}px`;
					}
					navBar.classList.remove('stuck');
				} else {
					navBar.classList.add('stuck');
				}
			});
		}, options);

		navObserver.observe(topHeader);

		if (alertBar) {
			closeAlertBar.addEventListener('click', () => {
				navBar.style.top = '0px';
				alertBarHeight = 0; // Reset alert bar height
			});
		}
	}, 500);
}() 
);
