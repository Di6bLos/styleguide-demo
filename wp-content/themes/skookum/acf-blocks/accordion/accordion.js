
document.addEventListener('DOMContentLoaded', function () {
    const accordion = document.getElementsByClassName('accordion__container');

    for (i=0; i<accordion.length; i++) {
        accordion[i].addEventListener('click', function () {
            this.classList.toggle('active');
        })
    }
});