<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel Booking - CONTACT</title>
  <?php require('inc/links.php'); ?>
</head>

<body class="bg-light">

  <?php require('inc/header.php'); ?>


  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">CONTACT US</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3">
      Great location, comfortable bed, excellent staff! Everything about this hotel was top-notch.
      Was very pleased with my stay and hope to return soon.
    </p>
  </div>

  <div class="container">
    <div class="row">
      <div class="col-lg-6 col-md-6 mb-5 px-4">
        <div class="bg-white rounded shadow p-4">
          <iframe class="w-100 rounded mb-4" height="320px" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d264022.004399147!2d81.45573797843375!3d25.411894644334687!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398534c9b20bd49f%3A0xa2237856ad4041a!2sPrayagraj%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1778359224141!5m2!1sen!2sin" loading="lazy"></iframe>
          <h5>Address </h5>
          <a href="https://maps.app.goo.gl/9rqw8CCecjcAEB8L6" target="_blank" class="d-inline-block text-decoration-none text-dark mb-2">
            <i class="bi bi-geo-alt"></i>XYZ, Prayagraj, Uttar Pradesh
          </a>
          <h5 class="mt-4">Call us</h5>
          <a href="tel: +917217723451" class="d-inline-block mb-2 text-decoration-none text-dark">
            <i class="bi bi-telephone-fill"></i>+917217723451
          </a>
          <br>
          <a href="tel: +917217723451" class="d-inline-block text-decoration-none text-dark">
            <i class="bi bi-telephone-fill"></i>+917217723451
          </a>
          <h5 class="mt-4">Email</h5>
          <a href="mailto: ask.hotelwebdev@gmail.com" class="d-inline-block text-decoration-none text-dark">
            <i class="bi bi-envelope-fill"></i> ask.hotelwebdev@gmail.com
          </a>
          <h5 class="mt-4">Follow us</h5>
          <a href="#" class="d-inline-block text-dark fs-5 me-2">
            <i class="bi bi-twitter-x me-1"></i>
          </a>
          <a href="#" class="d-inline-block text-dark fs-5 me-2">
            <i class="bi bi-facebook me-1"></i>
          </a>
          <a href="#" class="d-inline-block text-dark fs-5">
            <i class="bi bi-instagram me-1"></i>
          </a>
        </div>
      </div>
      <div class="col-lg-6 col-md-6 mb-5 px-4">
        <div class="bg-white rounded shadow p-4">
          <form>
            <h5>Send a message</h5>
            <div class="mt-3">
            <label class="form-label" style="font-weight: 500;">Name</label>
            <input type="text" class="form-control shadow-none">
          </div>
          <div class="mt-3">
            <label class="form-label" style="font-weight: 500;">Email</label>
            <input type="email" class="form-control shadow-none">
          </div>
          <div class="mt-3">
            <label class="form-label" style="font-weight: 500;">Subject</label>
            <input type="text" class="form-control shadow-none">
          </div>
          <div class="mt-3">
            <label class="form-label" style="font-weight: 500;">Message</label>
            <textarea class="form-control shadow-none" rows="5" style="resize: none;"></textarea>
          </div>
          <div class="text-end mt-3">
            <button type="submit" class="btn text-white custom-bg mt-3">Send</button>
          </div>
          </form>
        </div>
      </div>
    </div>
  </div>


  <?php require('inc/footer.php'); ?>


</body>

</html>