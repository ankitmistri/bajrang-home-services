<?php include('includes/header.php'); ?>
<section class="form-section">
  <h2>Hire a Maid</h2>
  <form action="submit/submit-client-form.php" method="POST" class="form">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="tel" name="phone" placeholder="Phone Number" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <select name="city" required>
      <option value="">Select City</option>
      <option value="Ahmedabad">Ahmedabad</option>
      <option value="Gandhinagar">Gandhinagar</option>
    </select>
    <input type="text" name="area" placeholder="Your Area / Location" required>
    <select name="maid_type" required>
      <option value="">Type of Maid</option>
      <option value="Full-Time">Full-Time</option>
      <option value="Part-Time">Part-Time</option>
      <option value="Cook">Cook</option>
      <option value="Babysitter">Babysitter</option>
      <option value="Elderly Care">Elderly Care</option>
    </select>
    <textarea name="instructions" placeholder="Additional Instructions"></textarea>
    <button type="submit" class="btn">Submit Request</button>
  </form>
</section>
<?php include('includes/footer.php'); ?>