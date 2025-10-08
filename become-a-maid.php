<?php include('includes/header.php'); ?>
<section class="form-section">
  <h2>Apply as a Maid</h2>
  <form action="submit/submit-maid-form.php" method="POST" class="form">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="tel" name="phone" placeholder="Phone Number" required>
    <select name="city" required>
      <option value="">Select City</option>
      <option value="Ahmedabad">Ahmedabad</option>
      <option value="Gandhinagar">Gandhinagar</option>
    </select>
    <input type="text" name="area" placeholder="Your Area" required>
    <input type="number" name="age" placeholder="Your Age" required>
    <select name="job_type" required>
      <option value="">Type of Work</option>
      <option value="Cleaning">Cleaning</option>
      <option value="Cooking">Cooking</option>
      <option value="Babysitting">Babysitting</option>
      <option value="Elderly Care">Elderly Care</option>
    </select>
    <input type="text" name="experience" placeholder="Experience (e.g. 2 years)" required>
    <textarea name="notes" placeholder="Additional Info"></textarea>
    <button type="submit" class="btn">Submit Application</button>
  </form>
</section>
<?php include('includes/footer.php'); ?>