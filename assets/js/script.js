let currentSlide = 0;
const slides = document.querySelectorAll('.carousel-img');

setInterval(() => {
  slides[currentSlide].classList.remove('active');
  currentSlide = (currentSlide + 1) % slides.length;
  slides[currentSlide].classList.add('active');
}, 4000); // Change every 4 seconds
