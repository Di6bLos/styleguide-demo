const alertBar = document.querySelector('.alert-bar');
const closeAlertBar = alertBar.querySelector('.close-btn');

// Set the 'alertBar' cookie to 'closed' when the close button is clicked
closeAlertBar.addEventListener('click', () => {
    alertBar.classList.remove('active');

    setTimeout(() => {
        alertBar.classList.add('closed');
    }, 300);
    
	setCookie('alertBar', 'closed', 7); // Cookie expires in 7 days
});

// Check if the 'alertBar' cookie is not set to 'closed'
if (getCookie('alertBar') !== 'closed') {
	alertBar.classList.add('active');
    alertBar.classList.remove('closed');
};

// Function to set a cookie
function setCookie(name, value, daysToLive) {
	const date = new Date();
	date.setTime(date.getTime() + (daysToLive * 24 * 60 * 60 * 1000)); // Convert milliseconds to days
	let expires = 'expires=' + date.toUTCString();
	document.cookie = `${name}=${value}; ${expires}; path=/`;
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