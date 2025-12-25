document.querySelector("#hamburger").addEventListener('click', function() {
    document.querySelector('#mobile-menu').classList.toggle('hidden');
    document.querySelector('#hamburger').classList.toggle('open');
});