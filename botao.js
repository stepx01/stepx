document.addEventListener('DOMContentLoaded', function () {
    var carousel = new bootstrap.Carousel(document.querySelector('#carouselProdutos'));

    document.getElementById('btnPrev')?.addEventListener('click', function () {
        carousel.prev();
    });

    document.getElementById('btnNext')?.addEventListener('click', function () {
        carousel.next();
    });
});