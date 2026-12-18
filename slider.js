document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll(".slide");
    console.log("Slides found:", slides);
    const prevButton = document.querySelector(".prev");
    const nextButton = document.querySelector(".next");
    let currentIndex = 0;
    let autoSlideInterval; // To hold the auto-loop interval

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle("active", i === index);
            slide.style.display = i === index ? "block" : "none"; // Show only the active slide
        });
    }

    function goToPrevSlide() {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        showSlide(currentIndex);
    }

    function goToNextSlide() {
        currentIndex = (currentIndex + 1) % slides.length;
        showSlide(currentIndex);
    }

    prevButton.addEventListener("click", () => {
        clearInterval(autoSlideInterval); // Stop auto-loop when manually navigating
        goToPrevSlide();
        startAutoSlide(); // Restart auto-loop
    });

    nextButton.addEventListener("click", () => {
        clearInterval(autoSlideInterval); // Stop auto-loop when manually navigating
        goToNextSlide();
        startAutoSlide(); // Restart auto-loop
    });

    // Start the auto-looping
    function startAutoSlide() {
        autoSlideInterval = setInterval(goToNextSlide, 3000); // Change slide every 3 seconds
    }

    // Stop the auto-looping
    function stopAutoSlide() {
        clearInterval(autoSlideInterval);
    }

    // Initialize the slider
    showSlide(currentIndex); // Show the first slide
    startAutoSlide(); // Start auto-looping
});
