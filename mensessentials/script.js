// script.js

// 1. Add to Cart Functionality (Example)
document.addEventListener('DOMContentLoaded', function() {
    const addToCartButtons = document.querySelectorAll('.add-to-cart');

    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            const productId = this.dataset.id;
            const productName = this.dataset.name;
            const productPrice = this.dataset.price;

            // You'll need to send this data to your PHP script (e.g., add_to_cart.php)
            // using AJAX to update the cart session.

            // For now, let's just display a message:
            alert(Added ${productName} (ID: ${productId}) to cart!);

            // Update cart count (you'll need to fetch the actual count from the server)
            updateCartCount();
        });
    });

    function updateCartCount() {
        // This is a placeholder - you'll need to use AJAX to get the real cart count
        // from your server (e.g., by calling a PHP script that returns the count).

        // For now, let's just increment it:
        let currentCount = parseInt(document.getElementById('cart-count').innerText.replace('(', '').replace(')', '')) || 0;
        document.getElementById('cart-count').innerText = (${currentCount + 1});
    }
});


// 2. Basic Image Slider (Example - needs more HTML)
document.addEventListener('DOMContentLoaded', function() {
    const slider = document.querySelector('.slider');
    const slides = document.querySelectorAll('.slide');
    const prevButton = document.querySelector('.prev');
    const nextButton = document.querySelector('.next');
    let currentSlide = 0;

    if (slider && slides && prevButton && nextButton) { // Only run if these elements exist
        function showSlide(n) {
            slides.forEach(slide => slide.style.display = 'none');
            slides[n].style.display = 'block';
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        }

        // Initial display
        showSlide(currentSlide);

        // Button event listeners
        nextButton.addEventListener('click', nextSlide);
        prevButton.addEventListener('click', prevSlide);
    }
});