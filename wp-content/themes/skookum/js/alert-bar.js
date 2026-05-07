const alertBar = document.querySelector('.alert-bar');

if (alertBar) {
	const closeAlertBar = alertBar.querySelector('.close-btn');

    deleteCookie('alertBar');

	closeAlertBar.addEventListener('click', () => {
		alertBar.classList.remove('active');

		setTimeout(() => {
			alertBar.classList.add('closed');
		}, 300);
	});

	// Check if the 'alertBar' cookie is not set to 'closed'
	if (getCookie('alertBar') !== 'closed') {
		alertBar.classList.add('active');
		alertBar.classList.remove('closed');
	}
}

// Function to delete a cookie by setting its expiration date to the past
function deleteCookie(name) {
	document.cookie = `${name}=; expires=Thu, 04 Apr 1989 00:00:00 UTC; path=/;`;
};

// Function to get a cookie value by name
function getCookie(name) {
    const cookieName = name + "=";
    const decodedCookie = decodeURIComponent(document.cookie);
    const cookieArray = decodedCookie.split(';');

    // Iterate through the cookie array
    for(let i = 0; i < cookieArray.length; i++) {
        let cookieValue = cookieArray[i];
		
        // Remove leading spaces from the cookie string
        while (cookieValue.charAt(0) == ' ') {
            cookieValue = cookieValue.substring(1);
        }

        // Check if the current cookie starts with the desired name
        if (cookieValue.indexOf(cookieName) == 0) {
            // Return the value of the cookie
            return cookieValue.substring(cookieName.length, cookieValue.length);
        }
    }

    // Return an empty string if the cookie is not found
    return "";
};