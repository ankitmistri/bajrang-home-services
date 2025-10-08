<?php include('includes/header.php'); ?>
<section class="form-section">
  <h2>Contact Us</h2>
  <form action="#" method="POST" class="form">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <textarea name="message" placeholder="Your Message" required></textarea>
    <button type="submit" class="btn">Send Message</button>
  </form>
  <h3>Our Location</h3>
  <div style="width:100%;height:400px;margin-top:20px;">
    <iframe
      width="100%"
      height="100%"
      style="border:0"
      loading="lazy"
      allowfullscreen
      referrerpolicy="no-referrer-when-downgrade"
      src="https://www.google.com/maps/embed/v1/place?key=YOUR_GOOGLE_MAPS_API_KEY&q=Ahmedabad,Gujarat">
    </iframe>
  </div>
</section>
<?php include('includes/footer.php'); ?>