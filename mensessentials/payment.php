<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment - Your Store</title>
  <link rel="stylesheet" href="styles.css"> <!-- Keep your existing CSS -->
  
  <!-- Payment Method Styles (add to styles.css OR keep here) -->
  <style>
    /* Centered Payment Method Container */
    .payment-methods {
      max-width: 600px;
      margin: 2rem auto; /* Center horizontally */
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    /* Payment Option Card */
    .payment-option {
      display: flex;
      align-items: center;
      gap: 1rem;
      padding: 1.2rem;
      border: 2px solid #e5e7eb;
      border-radius: 12px;
      background: white;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    /* Selected State */
    .payment-option.selected {
      border-color: #2563eb; /* Your primary blue */
      background-color: rgba(37, 99, 235, 0.05); /* Light blue highlight */
    }

    /* Hover Effect */
    .payment-option:hover {
      border-color: #93c5fd; /* Lighter blue */
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    /* Hidden Radio Button (we use the card for selection) */
    .payment-option input[type="radio"] {
      display: none;
    }

    /* Payment Icon */
    .payment-icon {
      font-size: 1.8rem;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
      color: white;
    }

    /* Brand-Specific Icons/Colors */
    .gcash-icon { background-color: #00b42a; } /* GCash green */
    .paypal-icon { background-color: #0070ba; } /* PayPal blue */
    .cod-icon { background-color: #f97316; } /* COD orange (your secondary color) */

    /* Success Message (keep if not in styles.css) */
    .success-message {
      display: none;
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: #10b981;
      color: white;
      padding: 2rem 3rem;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      text-align: center;
      z-index: 9999;
      max-width: 90%;
    }
    .success-message .checkmark {
      font-size: 3rem;
      margin-bottom: 1rem;
      animation: bounce 0.5s ease;
    }
    @keyframes bounce { 0% { transform: scale(0); } 70% { transform: scale(1.2); } 100% { transform: scale(1); } }
  </style>
</head>
<body>
  <!-- Navigation (keep your existing nav) -->
  <nav>
    <div class="logo">Men's Essentials</div>
    <div class="nav-links">
      
      <a href="checkout.php">BACK TO SHIPPING</a>
     
    </div>
  </nav>

  <!-- Payment Section -->
  <section class="payment-container">
    <h2 style="text-align: center;">Select Payment Method</h2> <!-- Center title -->
    
    <form id="paymentForm" method="POST">
      <!-- Payment Methods (Centered) -->
      <div class="payment-methods">
        <!-- GCash Option -->
        <label class="payment-option">
          <input type="radio" name="payment_method" value="gcash" required>
          <div class="payment-icon gcash-icon">G</div> <!-- Simple GCash icon -->
          <div>
            <h4>GCash</h4>
            <p>Pay via GCash app (scan QR or enter number)</p>
          </div>
        </label>

        <!-- PayPal Option -->
        <label class="payment-option">
          <input type="radio" name="payment_method" value="paypal" required>
          <div class="payment-icon paypal-icon">P</div> <!-- Simple PayPal icon -->
          <div>
            <h4>PayPal</h4>
            <p>Pay securely with your PayPal account</p>
          </div>
        </label>

        <!-- Cash on Delivery Option -->
        <label class="payment-option">
          <input type="radio" name="payment_method" value="cod" required>
          <div class="payment-icon cod-icon">COD</div> <!-- COD icon -->
          <div>
            <h4>Cash on Delivery</h4>
            <p>Pay with cash upon delivery</p>
          </div>
        </label>
      </div>

      <!-- Submit Button (Centered) -->
      <div style="text-align: center; margin-top: 2rem;">
        <button class="btn btn-primary" type="submit">Complete Order</button>
      </div>
    </form>
  </section>

  <!-- Success Message -->
  <div id="successMessage" class="success-message">
    <div class="checkmark">✓</div>
    <h3>Order Successful!</h3>
    <p>Thank you for your purchase. We’ll process your order shortly.</p>
  </div>

  <!-- Footer (keep your existing footer) -->
  <footer>
    <br><br><br><p>&copy; 2025 Men's Essentials. All rights reserved.</p>
  </footer>

  <!-- JavaScript (Handles Selection & Submission) -->
  <script>
    const paymentForm = document.getElementById('paymentForm');
    const successMessage = document.getElementById('successMessage');
    const submitBtn = paymentForm.querySelector('.btn-primary');
    const paymentOptions = document.querySelectorAll('.payment-option');

    // Add "selected" class when clicking a payment option
    paymentOptions.forEach(option => {
      option.addEventListener('click', () => {
        // Remove selected state from all options
        paymentOptions.forEach(opt => opt.classList.remove('selected'));
        // Add selected state to clicked option
        option.classList.add('selected');
        // Check the hidden radio button
        option.querySelector('input[type="radio"]').checked = true;
      });
    });

    // Handle form submission
    paymentForm.addEventListener('submit', function(e) {
      e.preventDefault();

      // Get selected payment method
      const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
      
      // Basic validation (though HTML5 "required" should handle this)
      if (!selectedMethod) {
        alert('Please select a payment method!');
        return;
      }

      // Show loading state
      submitBtn.disabled = true;
      submitBtn.textContent = 'Processing...';

      // Simulate payment processing (replace with real logic later)
      setTimeout(() => {
        successMessage.style.display = 'block';

        // Optional: Redirect to confirmation page
        setTimeout(() => {
          window.location.href = 'order-confirmation.php';
        }, 3000);
      }, 1500);
    });
  </script>
</body>
</html>