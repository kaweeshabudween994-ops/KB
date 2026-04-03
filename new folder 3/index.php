<?php
$name="Kaweesha Budween";
$name1="Kaweesha";
$name2="Budween";
$title = "Web Designer";
$phone = "076-7706646";
$email = "kaweeshabudween10@gmail.com";

$educations = [
    ["title" => "Bachelor of Health Science Honours", "year" => "2025 – Present"],
    ["title" => "Bachelor of Information Technology", "year" => "2025 – Present"],
    ["title" => "Diploma in English", "year" => "2024 – 2025"]
];

$skills = ["HTML", "CSS", "PHP"];

// FORM HANDLING 
$message_sent = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_name = $_POST['name'];
    $user_email = $_POST['email'];
    $subject = $_POST['Subject'];
    $message = $_POST['Massage'];

    $message_sent = "Thank you, $user_name! Your message has been received.";}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
         <title> <?= $name ?> My portfolio</title>
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
      
       <link rel="stylesheet" href="assets/img/style.css">
    </head>
    <body>
        <header class="main-header">
        <nav class="navbar header-nav navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a href="#" class="navbar-brand">
                    <h4 class="mb-0"> <?= $name1 ?><span class="text-primary"> <?= $name2 ?></span> </h4>
                </a>
                <div class="collapse navbar-collapse justify-content-end" id="navbar-collapse-toggle">
                    <ul class="navbar-nav mx-auto">
                        <li>
                            <a href="#home" class="nav-link">home</a>
                        </li>
                          <li>
                            <a href="#about" class="nav-link">About me</a>
                        </li>
                          <li>
                            <a href="#skills" class="nav-link">Skills</a>
                        </li>
                          <li>
                            <a href="#service" class="nav-link">Service</a>
                        </li>

                    </ul>
                </div>
                <div class="ms-auto d-none d-lg-block">
                    <a class="colored-btn" href="#contact" class="btn btn-primary">Contact Now</a>
                </div>
              <button class="navbar-toggler" type="button"
                 data-bs-toggle="collapse"
                 data-bs-target="#navbar-collapse-toggle">
<span class="navbar-toggler-icon"></span>
<span></span>
<span></span>
</button>

            </div>

         </nav>   

        </header>
      <main>


<section id="home" class="home-section bg-gray py-5 mt-5">

<div class="container">

<div class="row align-items-center gy-5">

<div class="col-lg-6">
<div class="home-intro text-center text-lg-start">

<h6>Hi, My name is</h6>

<h2 class="fw-bold">
  <?= $name ?>
</h2>

<h4 class="text-muted">
  I am a 
  <span class="animated-text">
    <span>W</span><span>e</span><span>b</span> 
    <span>D</span><span>e</span><span>s</span><span>i</span><span>g</span><span>n</span><span>e</span><span>r</span>
  </span>
</h4>


<a href="#about" class="colored-btn mt-3">About me</a>

</div>
</div>

<div class="col-lg-6 pt-4 pt-lg-0">

<div class="home-image text-center">
<img src="assets/img/me.jpg" alt="Profile Image">
</div>

</div>

</div>

</div>

</section>
<section id="skill" class="section bg-gray skill-section">

<div class="container">
<div class="section-heading text-center mb-5">

<h3>My Educational Qualifications</h3>
</div>
<div class="row">
  <?php foreach($educations as $edu): ?>
  <div class="col-md-4 d-flex">
    <div class="card flex-fill">
      <div class="card-body">
        <h5 class="card-title"><?= $edu['title'] ?></h5>
        <p><?= $edu['year'] ?></p>
      </div>
    </div>
  </div>
  <?php endforeach; ?>

</div>

</section>

<section id="qualifications" class="section bg-gray qualification-section">

<div class="container">
<div class="section-heading text-center mb-5">

<h3>My Skills</h3>
</div>
<div class="row">
  <?php foreach($skills as $skill): ?>
  <div class="col-md-4 d-flex">
    <div class="card flex-fill">
      <div class="card-body">
        <h5 class="card-title text-center"><?= $skill ?></h5>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>

</section>

<section id="Contact" class="section bg-dark">
<div class="container">
  <div class="row gy-5">
    <div class="col-lg-6">
      <div class="contact-form">
        <h2 class="text-dark">Get in touch</h2>
        


<?php if($message_sent): ?>
<div class="alert alert-success"><?= $message_sent ?></div>
<?php endif; ?>

<form method="POST">
  <label for="fname">Fullname</label>
<input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required><br>
<label for="email">Email</label>
<input type="email" name="email" class="form-control mb-3" placeholder="Your Email" required><br>
<label for="sub">Subject</label>
<input type="text" name="Subject" class="form-control mb-3" placeholder="Subject"><br>
<textarea name="Massage" class="form-control mb-3" placeholder="Message"></textarea>
<button class="btn btn-primary">Send Message</button>
</form>

</div>
<br><br>
<div class="col-lg-5 ms-auto">
<h5>Phone</h5>
<p><?= $phone ?></p>

<h5>Email</h5>
<p><?= $email ?></p>
</div>

</div>
<div class="col-lg-6">
  <div class="contact-img">
    <img src="assets/img/contact.avif" width="100%">
  </div>
</div>
</div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-light text-center py-3">
<p>© 2026 <?= $name ?> | Built with Bootstrap</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
      