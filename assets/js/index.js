// Memastikan script jalan setelah halaman siap
document.addEventListener("DOMContentLoaded", function () {
    const swiper = new Swiper(".mySwiper", {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        breakpoints: {
            // Ketika layar Laptop (768px ke atas) munculkan 3 card
            768: {
                slidesPerView: 3,
            },
        },
    });
});



const openBtn = document.getElementById('openContact');
const popup = document.getElementById('contactPopup');
const closeBtn = document.querySelector('.close-btn');

// Buka Popup
openBtn.onclick = function() {
    popup.style.display = 'flex';
}

// Tutup Popup saat klik tanda (X)
closeBtn.onclick = function() {
    popup.style.display = 'none';
}

// Tutup Popup saat klik area di luar kotak
window.onclick = function(event) {
    if (event.target == popup) {
        popup.style.display = 'none';
    }
}