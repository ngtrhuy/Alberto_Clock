<?php
require_once './utils.php';
require_once './config.php';
require_once './connect.php';
require_once './layout/header.php';
if (isset($_POST['send-feedback'])) {
  $fullname = sanitize($_POST['fullname']);
  $email = sanitize($_POST['email']);
  $message = $_POST['message'];
  $fullname = $conn->real_escape_string($fullname);
  $email = $conn->real_escape_string($email);
  if (strlen($fullname) < 5 || strlen($fullname) > 60) {
    $error = 'Fullname must be greater than 5 characters and less than 60 characters';
  } elseif (!(preg_match('/[a-z0-9]+@[a-z]+\.[a-z]{2,3}/', $email) === 1)) {
    $error = 'Email invalidate';
  }
  if (!isset($error)) {
    try {
      $sql = 'INSERT INTO feedback (fullname, email, message) VALUE (?, ?, ?)';
      $stmt = $conn->prepare($sql);
      $stmt->bind_param('sss', $fullname, $email, $message);
      $res = $stmt->execute();
      if ($res) {
        $successfully = 'Your feedback has been sent';
      } else {
        $error = 'Failed to send your feedback';
      }
    } catch (\Exception $e) {
      die($e->getMessage());
    }
  }
}
?>
<style>
  .container h2 {
    text-align: center;
  }

  .container a i {
    color: black;
  }

  .section {
    margin-top: 20px;
    margin-bottom: 20px;
    transition: transform 0.3s, box-shadow 0.3s, background-color 0.3s;
    position: relative;
    overflow: hidden;
    padding: 20px;

  }

  .section:hover {
    transform: scale(1.05);
    box-shadow: 0px 0px 15px rgb(15, 0, 0);
    background-color: white;
  }

  .section:hover h2,
  .section:hover p {
    color: rgb(15, 2, 2);
  }

  .centered-text {
    text-align: center;
    margin-top: 130px;
  }

  button[type="submit"] {
    background-color: #050b11;
    color: white;
    border: none;
  }
</style>

<body>
  <div class="centered-text">
    <h1>ABOUT US</h1>
  </div>
  <div class="container section">
    <div class="row">
      <div class="col-md-4">
        <img src="./assets/img/about-us/about1.jpg" alt="About Us" class="img-fluid">
      </div>
      <div class="col-md-8">
        <h2>Discover Us</h2>
        <p>Welcome to [Website Name] - a place to enjoy the beauty and sophistication of the watch world. We are proud
          to offer you an exciting time to discover, better understand and share our passion for the art behind each
          watch model.</p>
      </div>
    </div>
  </div>
  <div class="container section">
    <div class="row">
      <div class="col-md-8">
        <h2>Mission and Vision</h2>
        <p>Our mission is to create an online space where watch lovers can learn, share and connect with each other. We
          believe that each watch has a unique story to tell, and we want to spread that magic to everyone.</p>
      </div>
      <div class="col-md-4">
        <img src="./assets/img/about-us/about2.jpg" alt="About Us" class="img-fluid">
      </div>
    </div>
  </div>
  <div class="container section">
    <div class="row">
      <div class="col-md-4">
        <img src="./assets/img/about-us/about3.webp" alt="About Us" class="img-fluid">
      </div>
      <div class="col-md-8">
        <h2>Group</h2>
        <p>We are a group of watch enthusiasts with a diversity of experience and knowledge. From collectors to experts
          in watch design and technology, we share the same passion and desire to share our watch knowledge with you.
        </p>
      </div>
    </div>
  </div>
  <div class="container section">
    <div class="row">
      <div class="col-md-8">
        <h2>Why Create a Website</h2>
        <p>Our website was born out of a desire to share and create a community of watch lovers. We believe that quality
          information and understanding of watches can make watch wearing more enjoyable than ever.
        </p>
      </div>
      <div class="col-md-4">
        <img src="./assets/img/about-us/about4.jpg" alt="About Us" class="img-fluid">
      </div>
    </div>
  </div>
  <div class="container section">
    <div class="row">
      <div class="col-md-4">
        <img src="./assets/img/about-us/about5.jpg" alt="About Us" class="img-fluid">
      </div>
      <div class="col-md-8">
        <h2>Influence and Contribution</h2>
        <p>We hope this website can contribute to fueling the passion for watches and bring real value to the watch
          community. By providing knowledge, keeping up with the latest news and creating a positive exchange
          environment, we aim to promote the growth and sublimation of the watch community.</p>
      </div>
    </div>
  </div>
  <div class="container ">
    <div class="row">
      <div class="col-md-6">
        <div class="container section">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3871.9872775190624!2d105.81642014885615!3d21.0356672127963!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ab145bf89bd7%3A0xd94a869b494c04b6!2zMjg1IFAuIMSQ4buZaSBD4bqlbiwgTGnhu4V1IEdpYWksIEJhIMSQw6xuaCwgSMOgIE7hu5lpIDEwMDAwMCwgVmnhu4d0IE5hbQ!5e0!3m2!1svi!2s!4v1691734890768!5m2!1svi!2s"
            width="600" height="600" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
      <div class="col-md-6" id="about-us-wrap">
        <div class="container section">
          <h2>Contact us</h2>
          <?php
          if (isset($error)):
            ?>
            <script>
              alert('Failed to send your feedback');
            </script>
            <?php
          endif;

          if (isset($successfully)):
            ?>
            <script>
              alert('Successfully sent your feedback');
            </script>
            <?php
          endif;
          ?>
          <form method="post" id="contact-form" action="<?= $_SERVER['PHP_SELF'] . '#about-us-wrap' ?>">
            <div class="mb-3">
              <input type="text" name="fullname" placeholder="Fullname" minlength="5" maxlength="60" required
                class="form-control">
            </div>
            <div class="mb-3">
              <input type="email" name="email" placeholder="Email" minlength="5" maxlength="500" required
                class="form-control">
            </div>
            <div class="mb-3">
              <textarea name="message"></textarea>
            </div>
            <button type="submit" name="send-feedback" class="btn btn-primary">Submit</button>
          </form><br>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
  <?php
  require_once './layout/footer.php';
  ?>
</body>