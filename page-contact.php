<?php get_header(); ?>

<div class="content">

<main class="page page-contact">
  <section class="page-header">
    <h1>Contact</h1>
    <p>Ready to discuss a project or need help with an existing site? Get in touch using the details below.</p>
  </section>

  <section class="page-section">
    <h2>Contact Details</h2>
    <p><strong>Email:</strong> info@example.com</p>
    <p><strong>Phone:</strong> 01234 567 890</p>
    <p><strong>Hours:</strong> Monday–Friday, 9am–5pm (UK time)</p>
  </section>

  <section class="page-section">
  <h2>Send a Message</h2>

  <form action="" method="post">
    <p><label for="name">Name:</label><br>
    <input type="text" id="name" name="name" required></p>

    <p><label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required></p>

    <p><label for="message">Message:</label><br>
    <textarea id="message" name="message" rows="5" required></textarea></p>

    <p><input type="submit" value="Send"></p>
  </form>
  
  </section>
</main>

</div>

<?php get_footer(); ?>