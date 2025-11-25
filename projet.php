<?php
include("./config.php");
include("auth.php"); // Protection automatique


// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    // Vérifie si un cookie remember_token existe
    if (isset($_COOKIE['remember_token'])) {
        $token = $_COOKIE['remember_token'];

        // Recherche un utilisateur avec ce token
        $stmt = $pdo->prepare("SELECT * FROM users WHERE remember_token = :token");
        $stmt->execute(['token' => $token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Authentifie automatiquement l'utilisateur
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['username'];
        } else {
            // Token invalide, redirection vers login
            header("Location: login.php");
            exit();
        }
    } else {
        // Pas de session et pas de cookie, redirection
        header("Location: login.php");
        exit();
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $email    = $_POST['email'] ?? '';
    $message  = $_POST['message'] ?? '';

    $sql = "INSERT INTO formulaire (fullname, phone, mail, message) VALUES (:fullname, :phone, :email, :message)";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':fullname' => $fullname,
        ':phone'    => $phone,
        ':email'    => $email,
        ':message'  => $message
    ]);

    $successMessage = " Message envoyé avec succès.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
 <meta charset="UTF-8">
 <title>PAGERLAND</title>
 <meta name="viewport" content="width=device-width, initial-scale=1">

 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <link href="style.css" rel="stylesheet">

</head>
<body>
<div class="hero">
<nav class="navbar navbar-expand-lg navbar-dark fixed-top initial-nav-transparent">
  <div class="container d-flex align-items-center justify-content-between">   
    <a class="navbar-brand d-flex align-items-center fw-bold me-4" href="#">
      <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#ffc107" viewBox="0 0 16 16" class="me-2">
        <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0Zm1 13H7v-2h2v2Zm0-4H7V3h2v6Z"/>
      </svg>
      <span style="font-size: 22px;">PAGERLAND</span>
    </a>
    <div class="collapse navbar-collapse justify-content-end flex-grow-1" id="navbarNav">
      <ul class="navbar-nav ms-auto me-3 align-items-center gap-2">
        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Exterior</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Interior</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Surroundings</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
      </ul>
    </div>
    <div class="d-none d-lg-block">
<button type="submit" class="btn btn-submit"><strong>Buy theme</strong></button>
    </div>
    <button class="navbar-toggler ms-2" type="button" onclick="openMenu()">
      <span class="navbar-toggler-icon navbar-toggler-icon-custom"></span>
    </button>
  </div>
</nav>


<div class="fullscreen-menu" id="mobileMenu">
 <button class="btn-close" onclick="closeMenu()">
 <i class="bi bi-x-lg"></i>
  </button>

 <a class="nav-link" href="#home" onclick="closeMenu()">Home</a>
<a class="nav-link" href="#about" onclick="closeMenu()">About</a>
<a class="nav-link" href="#Exterior" onclick="closeMenu()">Exterior</a>
<a class="nav-link" href="#Interior" onclick="closeMenu()">Interior</a>
<a class="nav-link" href="#Surroundings" onclick="closeMenu()">Surroundings</a>
<a class="nav-link" href="#Gallery" onclick="closeMenu()">Gallery</a>
<a class="nav-link" href="#Contact" onclick="closeMenu()">Contact</a>

<button type="submit" class="btn btn-submit"><strong>Buy theme</strong></button>

</div>
<section id="home">
<div class="main-content" >
 <div class="hero-section">
   <div class="container">
     <div class="hero-content">
       <h1>Beautiful modern villa in sunny California</h1>
       <h1 class="price">$2,400,000</h1>

       <div class="row property-details text-start mb-4">
         <div class="col-6 col-md-3">
           <div class="icon-text">
             <i class="bi bi-rulers"></i>
             <span>5 800 sq. ft.</span>
           </div>
         </div>
         <div class="col-6 col-md-3">
           <div class="icon-text">
             <i class="bi bi-door-open"></i>
             <span>7 bedrooms</span>
           </div>
         </div>
         <hr>
         <div class="col-6 col-md-3">
           <div class="icon-text">
             <svg xmlns="http://www.w3.org/2000/svg" data-name="Layer 1" viewBox="0 0 24 24">
               <path d="M22,12H5V6.41016A1.97474,1.97474,0,0,1,6.04,4.65137a1.99474,1.99474,0,0,1,1.14764-.2312,3.49114,3.49114,0,0,0,.83771,3.55444L9.08594,9.03516a.99965.99965,0,0,0,1.41406,0L14.03516,5.5a.99964.99964,0,0,0,0-1.41406L12.97461,3.02539a3.494,3.494,0,0,0-4.52972-.34253A3.99247,3.99247,0,0,0,3,6.41016V12H2a1,1,0,0,0,0,2H3v3a2.995,2.995,0,0,0,2,2.81567V21a1,1,0,0,0,2,0V20H17v1a1,1,0,0,0,2,0V19.81573A2.99507,2.99507,0,0,0,21,17V14h1a1,1,0,0,0,0-2ZM9.43945,4.43945a1.50184,1.50184,0,0,1,2.1211,0l.35351.35352L9.793,6.91406l-.35352-.35351A1.50123,1.50123,0,0,1,9.43945,4.43945ZM19,17a1.00067,1.00067,0,0,1-1,1H6a1.00067,1.00067,0,0,1-1-1V14H19Z"></path>
             </svg>
             <span>4 bathrooms</span>
           </div>
         </div>
         <div class="col-6 col-md-3">
           <div class="icon-text">
             <i class="bi bi-car-front"></i>
             <span>2 cars garage</span>
           </div>
         </div>
       </div>

       <a href="#" class="btn btn-learn-more">Learn more</a>
     </div>
   </div>
 </div>
</div>
</div>
</section >
<section id="about"> 
    <div class="section-piazzo">
    <div class="container-piazzo">
      <div class="content-piazzo">
        <h2 class="highlighted-title" style="">
          We introduce you a beautiful and bright and sunny house designed by Leonardo Piazzo
        </h2>
        <p class="description">
          Integer vulputate turpis nisl, non auctor sapien accumsan semper.<br>
          Praesent in pulvinar nisl. Nullam turpis sem, commodo vel congue <br>
          accumsan, finibus ut nulla.Nunc a efficitur massa. Nulla viverra <br>
          tincidunt felis, vel sodales metus maximus et. Suspendisse potenti.<br>
          Donec tincidunt leo nisi, vitae rhoncus neque accumsan vitae.
        </p>
        <div class="gallery-piazzo">
          <img src="https://pager.land/next/_next/static/images/about-1-58f95d0d58eb9a9d00ed25f3af16acd0.jpg" alt="image 1" class="img-lightbox" data-bs-toggle="modal" data-bs-target="#lightboxModal" onclick="setModalImage(this.src)">
          <img src="https://pager.land/next/_next/static/images/about-2-4650cf1e83cea5227f6dd481fd7ee4be.jpg" alt="image 2" class="img-lightbox" data-bs-toggle="modal" data-bs-target="#lightboxModal" onclick="setModalImage(this.src)">
          <img src="https://pager.land/next/_next/static/images/about-3-9d2aeea9fd3714825cd50ecaad36a741.jpg" alt="image 3" class="img-lightbox" data-bs-toggle="modal" data-bs-target="#lightboxModal" onclick="setModalImage(this.src)">
        </div>
      </div>
    </div>
    
    </div>
  <div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
      <div class="modal-content bg-black position-relative text-white">
        
        <button class="btn btn-light position-absolute top-0 end-0 mt-3 me-5 z-3" id="fullscreenToggle">
          <i class="bi bi-arrows-fullscreen fs-4"></i>
        </button>

        <button type="button" class="btn btn-light position-absolute top-0 end-0 mt-3 me-3 z-3" data-bs-dismiss="modal" aria-label="Close">
          <i class="bi bi-x-lg fs-4"></i>
        </button>

        <button class="btn btn-light position-absolute top-50 start-0 translate-middle-y ms-3 z-3" id="prevBtn">
          <i class="bi bi-chevron-left fs-2"></i>
        </button>

        <button class="btn btn-light position-absolute top-50 end-0 translate-middle-y me-3 z-3" id="nextBtn">
          <i class="bi bi-chevron-right fs-2"></i>
        </button>

        <div class="modal-body d-flex justify-content-center align-items-center">
          <img id="modalImage" src="" class="img-fluid rounded" style="max-height: 85vh; object-fit: contain;">
        </div>

        <div class="position-absolute bottom-0 end-0 text-white p-3 fs-6" id="imageCounter">1 of 3</div>
      </div>
    </div>
  </div>
</section >
 <section id="Exterior">
  <div class="section-piazzo">
    <div class="container-piazzo">
      <div class="content-piazzo">
        <h2 class="highlighted-title" >Incredible location.<br>So close to all ammenities.      </h2>
        <p class="description">
          Integer vulputate turpis nisl, non auctor sapien accumsan semper. <br>
          Praesent in pulvinar nisl. Nullam turpis sem, commodo vel congue <br>
          accumsan, finibus ut nulla.Nunc a efficitur massa. Nulla viverra <br>
          tincidunt felis, vel sodales metus maximus et. Suspendisse potenti.<br>
          Donec tincidunt leo nisi, vitae rhoncus neque accumsan vitae.
        </p>
      </div>
    </div>
    
    </div>


  <section class="bg-dark text-white py-5 long-footer">
    <div class="container">
      <div class="row text-center justify-content-center g-4">

        <div class="col-6 col-md-3 icon-item">
          <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M44 10.1599C44.0017 8.94035 43.6413 7.74774 42.9646 6.73317C42.2878 5.71861 41.3251 4.92777 40.1985 4.46083C39.0718 3.9939 37.832 3.8719 36.6359 4.11028C35.4399 4.34867 34.3415 4.93671 33.48 5.79991L27.86 11.4199L14.88 7.09991C14.5344 6.99129 14.1658 6.97857 13.8136 7.06311C13.4613 7.14765 13.1386 7.32628 12.88 7.57991L8.12 12.2999C7.89446 12.5281 7.72711 12.8071 7.63209 13.1136C7.53706 13.42 7.51715 13.7448 7.57402 14.0605C7.63089 14.3762 7.76288 14.6736 7.95885 14.9277C8.15482 15.1817 8.40902 15.3848 8.7 15.5199L19.06 20.2199L13.86 25.4199L10.44 23.6999C10.0707 23.5001 9.64796 23.4215 9.23156 23.4753C8.81516 23.5292 8.42627 23.7127 8.12 23.9999L4.58 27.6199C4.2075 27.9946 3.99841 28.5015 3.99841 29.0299C3.99841 29.5583 4.2075 30.0652 4.58 30.4399L17.56 43.4199C17.9347 43.7924 18.4416 44.0015 18.97 44.0015C19.4984 44.0015 20.0053 43.7924 20.38 43.4199L24 39.8799C24.3002 39.5828 24.4986 39.1984 24.5669 38.7816C24.6351 38.3649 24.5697 37.9372 24.38 37.5599L22.66 34.1399L27.86 28.9399L32.56 39.2999C32.6951 39.5909 32.8982 39.8451 33.1523 40.0411C33.4063 40.237 33.7037 40.369 34.0194 40.4259C34.3352 40.4828 34.6599 40.4628 34.9664 40.3678C35.2728 40.2728 35.5518 40.1054 35.78 39.8799L40.5 35.1599C40.7536 34.9013 40.9323 34.5786 41.0168 34.2263C41.1013 33.8741 41.0886 33.5055 40.98 33.1599L36.66 20.1799L42.2 14.5199C42.7744 13.949 43.2294 13.2695 43.5385 12.5209C43.8475 11.7724 44.0044 10.9698 44 10.1599V10.1599ZM39.36 11.6999L32.88 18.1799C32.6264 18.4386 32.4477 18.7612 32.3632 19.1135C32.2787 19.4657 32.2914 19.8343 32.4 20.1799L36.72 33.1399L34.92 34.9399L30.22 24.5999C30.0866 24.3062 29.8842 24.0492 29.6299 23.8507C29.3757 23.6522 29.0772 23.5181 28.76 23.4599C28.4401 23.4015 28.1109 23.422 27.8007 23.5196C27.4905 23.6172 27.2088 23.7889 26.98 24.0199L18.74 32.3399C18.4442 32.6354 18.2484 33.0163 18.1802 33.4288C18.1121 33.8414 18.175 34.2649 18.36 34.6399L20 37.9999L18.88 39.1199L8.82 29.0399L10 27.9999L13.42 29.7199C13.795 29.905 14.2185 29.9678 14.6311 29.8997C15.0436 29.8315 15.4245 29.6357 15.72 29.3399L24 21.0199C24.2298 20.7919 24.4008 20.5115 24.4984 20.2028C24.5959 19.8942 24.6171 19.5664 24.56 19.2477C24.503 18.9291 24.3695 18.629 24.1709 18.3734C23.9723 18.1177 23.7146 17.914 23.42 17.7799L13 13.0799L14.8 11.2799L27.76 15.5999C28.1056 15.7085 28.4742 15.7212 28.8264 15.6367C29.1787 15.5522 29.5014 15.3735 29.76 15.1199L36.24 8.63991C36.4393 8.43612 36.6773 8.27419 36.94 8.16364C37.2028 8.05309 37.485 7.99614 37.77 7.99614C38.055 7.99614 38.3372 8.05309 38.6 8.16364C38.8627 8.27419 39.1007 8.43612 39.3 8.63991C39.5086 8.8332 39.6736 9.06876 39.784 9.33087C39.8943 9.59298 39.9475 9.87561 39.94 10.1599C39.9508 10.4423 39.9051 10.724 39.8055 10.9885C39.7059 11.253 39.5544 11.4948 39.36 11.6999V11.6999Z"></path>
          </svg>
          <div class="text-content">
            <h3><span class="counter" data-target="67">0</span>km</h3>
            <p>Airport</p>
          </div>
        </div>

        <div class="col-6 col-md-3 icon-item">
          <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M24 6C12.972 6 4 14.972 4 26V42H8V26C8 17.178 15.178 10 24 10C32.822 10 40 17.178 40 26V42H44V26C44 14.972 35.028 6 24 6Z"></path>
            <path d="M26 28L27.334 32H20.666L22 28H18L12 46H16L16.666 44H31.334L32 46H36L30 28H26ZM18 40L19.334 36H28.666L30 40H18Z"></path>
          </svg>
          <div class="text-content">
            <h3><span>2</span>km</h3>
            <p>Train station</p>
          </div>
        </div>

        <div class="col-6 col-md-3 icon-item">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M19,7H16V6A4,4,0,0,0,8,6V7H5A1,1,0,0,0,4,8V19a3,3,0,0,0,3,3H17a3,3,0,0,0,3-3V8A1,1,0,0,0,19,7Zm1,13a1,1,0,0,1-1,1H7a1,1,0,0,1-1-1V9H8v1a1,1,0,0,0,2,0V9h4v1a1,1,0,0,0,2,0V9h2Z"></path>
          </svg>
          <div class="text-content">
            <h3><span>12</span>km</h3>
            <p>Shopping Centre</p>
          </div>
        </div>

        <div class="col-6 col-md-3 icon-item">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M8.5,17a1,1,0,0,0,1-1,1.36,1.36,0,0,0,0-.2.64.64,0,0,0-.06-.18.76.76,0,0,0-.09-.18l-.12-.15a1,1,0,0,0-.33-.21A1,1,0,0,0,8.3,15l-.18.06-.18.09a1.58,1.58,0,0,0-.15.12l-.12.15a.76.76,0,0,0-.09.18.64.64,0,0,0-.06.18,1.36,1.36,0,0,0,0,.2,1,1,0,0,0,1,1Zm8,0a1,1,0,0,0,1-1,1.36,1.36,0,0,0,0-.2.64.64,0,0,0-.06-.18.76.76,0,0,0-.09-.18l-.12-.15a1.15,1.15,0,0,0-.33-.21,1,1,0,0,0-.76,0,1.15,1.15,0,0,0-.33.21l-.12.15a.76.76,0,0,0-.09.18.64.64,0,0,0-.06.18,1.36,1.36,0,0,0,0,.2,1,1,0,0,0,.29.7A1,1,0,0,0,16.5,17Zm-3-12h-2a1,1,0,0,0,0,2h2a1,1,0,0,0,0-2Zm5-3H6.5a3,3,0,0,0-3,3V17a3,3,0,0,0,2,2.82V21a1,1,0,0,0,2,0V20h10v1a1,1,0,0,0,2,0V19.82a3,3,0,0,0,2-2.82V5A3,3,0,0,0,18.5,2Zm1,15a1,1,0,0,1-1,1H6.5a1,1,0,0,1-1-1V14h14Zm0-5H5.5V5a1,1,0,0,1,1-1h12a1,1,0,0,1,1,1Z"></path>
          </svg>
          <div class="text-content">
            <h3><span>2</span>km</h3>
            <p>Bus Stop</p>
          </div>
        </div>

        <div class="col-6 col-md-3 icon-item">
          <svg xmlns="http://www.w3.org/2000/svg" data-name="Layer 1" viewBox="0 0 24 24">
            <path d="M8.71,14.29a1.00157,1.00157,0,0,0-1.08984-.21.90087.90087,0,0,0-.54.54,1.00008,1.00008,0,1,0,1.83984,0A1.14718,1.14718,0,0,0,8.71,14.29Zm8,0a1.04669,1.04669,0,0,0-1.41992,0,1.14718,1.14718,0,0,0-.21.33008A.98919.98919,0,0,0,15.29,15.71a1.14718,1.14718,0,0,0,.33008.21.94107.94107,0,0,0,.75976,0,1.16044,1.16044,0,0,0,.33008-.21.98919.98919,0,0,0,.21-1.08984A1.14718,1.14718,0,0,0,16.71,14.29Zm2.59943,4.60528a4.97014,4.97014,0,0,0,1.78436-4.8172l-1.5-8A5.00038,5.00038,0,0,0,14.68066,2H9.31934A5.00038,5.00038,0,0,0,4.40625,6.07812l-1.5,8a4.97014,4.97014,0,0,0,1.78436,4.8172L3.293,20.293A.99989.99989,0,1,0,4.707,21.707l1.86914-1.86914A5.00576,5.00576,0,0,0,7.81934,20h8.36132a5.00576,5.00576,0,0,0,1.24317-.16211L19.293,21.707A.99989.99989,0,0,0,20.707,20.293ZM6.37109,6.44727A3.0021,3.0021,0,0,1,9.31934,4h5.36132a3.0021,3.0021,0,0,1,2.94825,2.44727l.34668,1.84893a7.95514,7.95514,0,0,1-11.95118,0ZM18.48828,16.916A2.9899,2.9899,0,0,1,16.18066,18H7.81934a3.00057,3.00057,0,0,1-2.94825-3.55273l.71106-3.79236a9.95447,9.95447,0,0,0,12.8357,0l.71106,3.79236A2.99028,2.99028,0,0,1,18.48828,16.916Z"></path>
          </svg>
          <div class="text-content">
            <h3><span>18</span>km</h3>
            <p>Subway</p>
          </div>
        </div>

        <div class="col-6 col-md-3 icon-item">
          <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M43.9999 36C38.5839 36 33.8859 36.478 29.8459 37.198L26.9979 27.972C28.4139 25.832 30.4759 24.232 32.9439 23.484C35.6553 22.6689 38.5759 22.923 41.1059 24.194C41.7879 24.534 42.6059 24.462 43.2119 23.998C44.2239 23.228 44.0759 22.308 43.7619 21.244C40.8359 11.608 31.2239 5.40397 20.7719 7.47197L20.1479 5.41997C20.0716 5.16862 19.9466 4.93476 19.7799 4.73174C19.6132 4.52872 19.4082 4.36052 19.1765 4.23674C18.9448 4.11296 18.691 4.03602 18.4296 4.01033C18.1682 3.98463 17.9043 4.01067 17.6529 4.08697C17.1453 4.24106 16.7197 4.5905 16.4697 5.0584C16.3459 5.29008 16.269 5.54387 16.2433 5.80529C16.2176 6.0667 16.2436 6.33062 16.3199 6.58197L16.9299 8.59197C6.30391 13.008 2.32591 25.25 5.73791 33.606C5.88009 33.9528 6.11687 34.2527 6.42125 34.4714C6.72563 34.6902 7.08536 34.819 7.45941 34.8432C7.83347 34.8674 8.20679 34.786 8.53681 34.6082C8.86683 34.4305 9.14026 34.1636 9.32591 33.838C10.7186 31.3713 13.0076 29.5356 15.7179 28.712C18.1739 27.966 20.8199 28.16 23.1739 29.152L25.9139 38.024C14.1259 40.87 10.2779 44.818 6.29791 48H45.9999V36H43.9999ZM14.5559 24.882C12.3567 25.5464 10.3404 26.7092 8.66391 28.28C8.09991 20.964 12.6679 13.958 19.9739 11.742C27.3439 9.50397 34.9419 12.868 38.5479 19.208C36.2874 18.8357 33.9716 18.989 31.7799 19.656C28.6726 20.5966 25.9553 22.5221 24.0379 25.142C20.9879 24.0355 17.662 23.9443 14.5559 24.882ZM41.9999 44H20.1719C24.9059 42.162 32.1239 40.252 41.9999 40.022V44Z"></path>
          </svg>
          <div class="text-content">
            <h3><span class="counter" data-target="800">0</span>m</h3>
            <p>Beach</p>
          </div>
        </div>

        <div class="col-6 col-md-3 icon-item">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M16.5,5A4.86,4.86,0,0,0,14,5.69,6,6,0,0,0,2.5,8v4a6,6,0,0,0,5,5.91V21a1,1,0,0,0,2,0V17.91a6.08,6.08,0,0,0,2.78-1.26A5,5,0,0,0,15.5,18.9V21a1,1,0,0,0,2,0V18.9a5,5,0,0,0,4-4.9V10A5,5,0,0,0,16.5,5Zm-5,5v4a5.23,5.23,0,0,0,.06.57,4,4,0,0,1-2.06,1.3V13a1,1,0,0,0-2,0v2.86A4,4,0,0,1,4.5,12V8a4,4,0,0,1,6.83-2.84,3.94,3.94,0,0,1,1.06,2A5,5,0,0,0,11.5,10Zm8,4a3,3,0,0,1-2,2.82V13a1,1,0,0,0-2,0v3.82a3,3,0,0,1-2-2.82V10a3,3,0,0,1,6,0Z"></path>
          </svg>
          <div class="text-content">
            <h3><span>1</span>km</h3>
            <p>Park</p>
          </div>
        </div>

        <div class="col-6 col-md-3 icon-item">
          <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6 4.00195H10V44.002H6V4.00195Z" fill="currentColor"></path>
            <path d="M14 28.002C13.4701 28.0004 12.9623 27.7891 12.5875 27.4144C12.2128 27.0397 12.0016 26.5319 12 26.002V6.00195C12.0005 5.67734 12.0798 5.35771 12.2313 5.07061C12.3828 4.78351 12.6018 4.53754 12.8695 4.35391C13.1371 4.17027 13.4454 4.05448 13.7678 4.01651C14.0902 3.97854 14.417 4.01953 14.72 4.13595L40.72 14.136C41.0974 14.2812 41.422 14.5374 41.6508 14.8708C41.8797 15.2043 42.0021 15.5992 42.0018 16.0036C42.0016 16.4081 41.8788 16.8029 41.6496 17.1361C41.4204 17.4693 41.0956 17.7251 40.718 17.87L14.718 27.87C14.4886 27.9569 14.2453 28.0016 14 28.002ZM16 8.91595V23.092L34.43 16.004L16 8.91595Z"></path>
          </svg>
          <div class="text-content">
            <h3><span>3</span>km</h3>
            <p>Golf course</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <div class="container-fluid dark-section">
    <div class="row g-0 flex-lg-row flex-column-reverse">
      <div class="col-lg-6 d-flex align-items-center order-md-last-mobile">
        <div class="section-content">
          <h2 class="fw-bold mb-4">Modern and minimalistic exterior design</h2>
          <p>Vestibulum sit amet consequat lacus. Nulla dapibus dignissim massa, quis mattis ante tempor in.
          Morbi mollis nibh dictum, eleifend tellus quis, lobortis ex. Donec tempor, massa in consequat
          pellentesque, nunc arcu tempus ex, nec accumsan sem augue eget urna.</p>
        </div>
      </div>
      <div class="col-lg-6 order-md-first-mobile">
        <img src="https://pager.land/next/_next/static/images/exterior-1-bbe51482bf59c2dda30b8ee1784fbdae.jpg" alt="Maison" class="section-img half-height">
      </div>
    </div>
  </div>
</section>

<section id="Interior">

  <div class="container-fluid dark-section">
    <div class="row g-0 flex-lg-row-reverse flex-column-reverse">
      <div class="col-lg-6 d-flex align-items-center order-md-last-mobile">
        <div class="section-content">
          <h2 class="fw-bold mb-4">Pure harmony between space and function</h2>
          <p>Curabitur porttitor ligula ut aliquam egestas. Fusce orci ipsum, gravida vel dapibus nec, interdum nec dui.
          Vestibulum sed porttitor est. Nullam sollicitudin, odio vel mattis bibendum, ligula nisl faucibus libero,
          vitae tempus dui orci in purus. In consectetur velit est.</p>
        </div>
      </div>
      <div class="col-lg-6 order-md-first-mobile">
        <img src="https://pager.land/next/_next/static/images/exterior-2-6a73d781c5a0c731c9eeb04379903a5b.jpg" alt="Piscine" class="section-img half-height">
      </div>
    </div>
  </div>


  <div class="container py-5">
    <div class="row align-items-center mb-5">
      <div class="col-lg-6 order-lg-1 order-1">
        <div class="section-text mx-auto text-start text-lg-start mt-4 mt-lg-0">
          <h5 class="fw-bold">Amazing living and dining room</h5>
          <p class="text-muted">
            Vestibulum sed elit id mauris tempus feugiat vel vitae neque. Integer eleifend est orci,
            quis convallis sem malesuada id. Phasellus fringilla urna vitae lobortis auctor.
            Vivamus sed nisi non nulla tincidunt ultricies a non ex.
            Praesent commodo dui enim, at volutpat lectus aliquet ut.
          </p>
        </div>
      </div>
      <div class="col-lg-6 order-lg-2 order-2">
        <div id="carousel1" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="https://pager.land/next/_next/static/images/interior-2-1fc6f11d97b66fbe35ed198a9d549ec7.jpg" class="d-block w-100" alt="Living Room">
            </div>
            <!-- Répéter la même image 4 fois -->
            <div class="carousel-item">
              <img src="https://pager.land/next/_next/static/images/interior-2-1fc6f11d97b66fbe35ed198a9d549ec7.jpg" class="d-block w-100" alt="Living Room">
            </div>
            <div class="carousel-item">
              <img src="https://pager.land/next/_next/static/images/interior-2-1fc6f11d97b66fbe35ed198a9d549ec7.jpg" class="d-block w-100" alt="Living Room">
            </div>
            <div class="carousel-item">
              <img src="https://pager.land/next/_next/static/images/interior-2-1fc6f11d97b66fbe35ed198a9d549ec7.jpg" class="d-block w-100" alt="Living Room">
            </div>
            <div class="carousel-item">
              <img src="https://pager.land/next/_next/static/images/interior-2-1fc6f11d97b66fbe35ed198a9d549ec7.jpg" class="d-block w-100" alt="Living Room">
            </div>
          </div>
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#carousel1" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carousel1" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carousel1" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#carousel1" data-bs-slide-to="3"></button>
            <button type="button" data-bs-target="#carousel1" data-bs-slide-to="4"></button>
          </div>
        </div>
      </div>
    </div>

    <div class="row align-items-center">
      <div class="col-lg-6 order-2 order-lg-1">
        <div id="carousel2" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="https://pager.land/next/_next/static/images/interior-1-d02f3edb2f764d819b2c29ff87a369a7.jpg" class="d-block w-100" alt="Bedroom">
            </div>
            <div class="carousel-item">
              <img src="https://pager.land/next/_next/static/images/interior-1-d02f3edb2f764d819b2c29ff87a369a7.jpg" class="d-block w-100" alt="Bedroom">
            </div>
            <div class="carousel-item">
              <img src="https://pager.land/next/_next/static/images/interior-1-d02f3edb2f764d819b2c29ff87a369a7.jpg" class="d-block w-100" alt="Bedroom">
            </div>
            <div class="carousel-item">
              <img src="https://pager.land/next/_next/static/images/interior-1-d02f3edb2f764d819b2c29ff87a369a7.jpg" class="d-block w-100" alt="Bedroom">
            </div>
            <div class="carousel-item">
              <img src="https://pager.land/next/_next/static/images/interior-1-d02f3edb2f764d819b2c29ff87a369a7.jpg" class="d-block w-100" alt="Bedroom">
            </div>
          </div>
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#carousel2" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carousel2" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carousel2" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#carousel2" data-bs-slide-to="3"></button>
            <button type="button" data-bs-target="#carousel2" data-bs-slide-to="4"></button>
          </div>
        </div>
      </div>
      <div class="col-lg-6 order-1 order-lg-2">
        <div class="section-text mx-auto text-start text-lg-start mt-4 mt-lg-0">
          <h5 class="fw-bold">Beautiful bedrooms</h5>
          <p class="text-muted">
            Vestibulum sed elit id mauris tempus feugiat vel vitae neque. Integer eleifend est orci,
            quis convallis sem malesuada id. Phasellus fringilla urna vitae lobortis auctor.
            Vivamus sed nisi non nulla tincidunt ultricies a non ex.
            Praesent commodo dui enim, at volutpat lectus aliquet ut.
          </p>
        </div>
      </div>
    </div>
  </div>

</section>

<section id="Surroundings">
  <div class="container-fluid px-0">
      <div class="row g-0 tall-block">
          <div class="col-md-4 col-sm-6 col-xs-6 px-0 tall-block">
            <img src="https://pager.land/next/_next/static/images/surroundings-1-0d5f6e7cd915e46fa63d8da38943b9a2.jpg" class="img-fluid w-100 h-100 object-fit-cover" alt="Shopping Mall">
          </div>
          <div class="col-md-4 col-sm-6 col-xs-6 bg-dark text-white d-flex flex-column justify-content-center align-items-start p-5 tall-block ">
            <h3>One of the best primary school and high school in the city</h3>
            <p>Curabitur porttitor ligula id aliquet egestas. Fusce orci ipsum, gravida vel dapibus nec, interdum nec dui. Vestibulum sed porttitor est. Nullam sollicitudin, odio vel mattis bibendum, ligula nisl faucibus libero, vitae tempus dui orci in purus.</p>
            <a href="https://themeforest.net/item/pagerland-react-and-gatsby-landing-page-templates/26548567" class="text-warning text-decoration-none fw-bold">Learn more <i class="bi bi-arrow-right"></i></a>
          </div>
          <div class="col-md-4 col-sm-6 col-xs-6 px-0 tall-block">
                <img src="https://pager.land/next/_next/static/images/surroundings-3-9b8fca7f363406c69fe08213c0317f5c.jpg" class="img-fluid w-100 h-100 object-fit-cover" alt="Tree-lined Path">
          </div>
          <div class="col-md-4 col-sm-6 col-xs-6 bg-dark text-white d-flex flex-column justify-content-center align-items-start p-5 tall-block">
            <h3>Only few minutes driving to a shopping mall</h3>
            <p>Curabitur porttitor ligula id aliquet egestas. Fusce orci ipsum, gravida vel dapibus nec, interdum nec dui. Vestibulum sed porttitor est. Nullam sollicitudin, odio vel mattis bibendum, ligula nisl faucibus libero, vitae tempus dui orci in purus.</p>
            <a href="https://themeforest.net/item/pagerland-react-and-gatsby-landing-page-templates/26548567" class="text-warning text-decoration-none fw-bold">Learn more <i class="bi bi-arrow-right"></i></a>
          </div>
          <div class="col-md-4 col-sm-6 col-xs-6 px-0 tall-block">
                  <img src="https://pager.land/next/_next/static/images/surroundings-2-b973c63d39f4a55e6a1f8e223ba21bd9.jpg" class="img-fluid w-100 h-100 object-fit-cover" alt="School Building">
          </div>
          <div class="col-md-4 col-sm-6 col-xs-6 bg-dark text-white d-flex flex-column justify-content-center p-5 tall-block ">
            <h3>Walking distance to the park with sport and recreation areas</h3>
            <p>Curabitur porttitor ligula id aliquet egestas. Fusce orci ipsum, gravida vel dapibus nec, interdum nec dui. Vestibulum sed porttitor est. Nullam sollicitudin, odio vel mattis bibendum, ligula nisl faucibus libero, vitae tempus dui orci in purus.</p>
            <a href="https://themeforest.net/item/pagerland-react-and-gatsby-landing-page-templates/26548567" class="text-warning text-decoration-none fw-bold">Learn more <i class="bi bi-arrow-right"></i></a>
          </div>
      </div>
  </div>
</section>

<section id="Gallery">
  <div class="container-fluid px-0">
    <div class="row g-0">
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-1-c61790963dcc08e5975a61b58e4dca12.jpg" alt="Image 1" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-2-d465f40d957241527450dad5521d5cdd.jpg" alt="Image 2" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-3-eb0d59d04bb9107e3307b595599baf07.jpg" alt="Image 3" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-4-8cc8408bf58add4793d5a90d566a278d.jpg" alt="Image 4" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-5-c409e430a280f28b865c3d9d085e57bf.jpg" alt="Image 5" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-6-88f3b10f1032d421b513b27d64cc970f.jpg" alt="Image 6" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-7-a16b94059142d72ed6061ef1736b9808.jpg" alt="Image 7" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-8-366fc9c711721d89d921b5f94c2783e1.jpg" alt="Image 8" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-9-206c8bafb000ae28e11990203afab6bf.jpg" alt="Image 9" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-10-abe2903476a4150ccc8116ef93d7e990.jpg" alt="Image 10" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-11-41f264c349ecbeec23bf78157408e2b1.jpg" alt="Image 11" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-12-15fd4bb648401b999feaf266bacca793.jpg" alt="Image 12" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-13-87956b2772dd8eb756624148ec5bd95f.jpg" alt="Image 13" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-14-3fd830b29f0c1659a56483a68a8c93fd.jpg" alt="Image 14" class="image-cliquable">
      </div>
      <div class="col-4 col-lg-2-4 bloc-galerie">
        <img src="https://pager.land/next/_next/static/images/gallery-15-8261e9396f2c4145293426259093e881.jpg" alt="Image 15" class="image-cliquable">
      </div>
    </div>
  </div>


  <div class="modal fade" id="fenetreGalerie" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
      <div class="modal-content">
        <div class="modal-body position-relative">
          <button id="btnPrecedent" class="bouton-controle">&#10094;</button>
          <img id="imageAffichee" src="" alt="Zoom">
          <button id="btnSuivant" class="bouton-controle">&#10095;</button>
          <div id="compteurImages"></div>
          <button id="pleinEcran" title="Plein écran">&#x26F6;</button>
          <button id="fermerModal" data-bs-dismiss="modal" aria-label="Fermer">&times;</button>
        </div>
      </div>
    </div>
  </div>
</section>
<section id="Contact">
  <div class="container py-5 px-5">
      <h2 class="mb-5">Contact</h2>
      <div class="row align-items-start">
        
        <div class="col-md-4 p-lg-5">
          <div class="photo-frame">
            <img src="https://pager.land/next/_next/static/images/contact-beb6c04ef5fd2ce24ff510ad42bd3965.jpg" alt="Andrea Colman" class="img-fluid">
          </div>
        </div>
        <div class="col-md-3 mb-4 ">
          <h4 class="mb-4"><strong>Contact Andrea Colman to organise a viewing</strong></h4>
          <p  class="mt-5">Andrea Colman is one of our top agents. She has 10 years of experience in California real estate market and sold estates of total value of $32,000,000.</p>
          <br>
          <br>
          <h5><i class="bi bi-person"></i> Andrea Colman</h5>
          <br>
          <h5><i class="bi bi-building"></i> California Real Estates</h5>
          <br>
          <h5><i class="bi bi-geo-alt"></i> 693 Woodland St.<br>San Francisco, CA 94110</h5>
          <br>
          <h5><i class="bi bi-telephone"></i> +1 234 567 890</h5>
          <br>
          <h5><i class="bi bi-envelope"></i>andrea@californiarealestates.com</h5>
          


          <div class="d-flex mt-3">
            <div class="social-icon" ><i href class="bi bi-facebook"></i></div>
            <div class="social-icon"><i class="bi bi-twitter"></i></div>
            <div class="social-icon"><i class="bi bi-instagram"></i></div>
            <div class="social-icon"><i class="bi bi-linkedin"></i></div>
          </div>
        </div>

  <div class="col-md-4 ms-0">
    <h4 class="mb-4"><strong>Send me a message and I will call you back</strong></h4>
    
    
    <form class="mt-3" action="projet.php" method="POST">
      <div class="mb-3">
        <label for="firstName" class="form-label">First name</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" class="form-control" id="firstName" name="fullname" placeholder="ie. John Doe" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label">Phone</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-telephone"></i></span>
          <input type="tel" class="form-control" id="phone" name="phone" placeholder="ie. 555-678-123" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" class="form-control" id="email" name="email" placeholder="ie. john.doe@gmail.com" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="message" class="form-label">Message</label>
          <textarea class="form-control" id="message" rows="9" name="message" placeholder="Start typing here..." required></textarea>
      </div>

      <button type="submit" class="btn btn-submit"><strong>Send</strong></button>
    </form>
  </div>
      </div>
  </div>
</section>
<div class="container py-5 p-3 " style="max-width: 1300px;">
  <h1 class="mb-4 font-weight-bold">Similar properties</h1>
  <br>
  <div class="row g-4">

    <div class="col-md-4">
      <div class="card property-card  mx-3 bg-light">
        <div class="position-relative">
          <img src="https://pager.land/next/_next/static/images/property-1-6f1226183e474eef6a970947bcc0432b.jpg" class="card-img-top property-image" alt="Property 1">
          <div class="price-tag">$3,450,000</div>
        </div>
        <div class="card-body  mx-4 ">
          <h5 class="card-title lh-base">Villa with two terraces, swimming pool and beautiful garden</h5>
          <div class="d-flex flex-wrap text-muted mt-3">
            <div class="property-feature"><i class="fas fa-ruler-combined"></i> 3 400 sq. ft.</div>
            <div class="property-feature"><i class="fas fa-bed"></i> 5 bedrooms</div>
            <br>
            <div class="property-feature"><i class="fas fa-bath"></i> 3 bathrooms</div>
            <div class="property-feature"><i class="fas fa-car"></i> 2 cars garage</div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card property-card mx-3 bg-light">
        <div class="position-relative">
          <img src="https://pager.land/next/_next/static/images/property-2-0a75b78d88840cc87054f78f244f03b5.jpg" class="card-img-top property-image" alt="Property 2">
          <div class="price-tag">$2,780,000</div>
        </div>
        <div class="card-body mx-4">
          <h5 class="card-title lh-base">Classic spanish style house with amazing mountains view</h5>
          <div class="d-flex flex-wrap text-muted mt-3">
            <div class="property-feature"><i class="fas fa-ruler-combined"></i> 4 200 sq. ft.</div>
            <div class="property-feature"><i class="fas fa-bed"></i> 6 bedrooms</div>
            <br>
            <div class="property-feature"><i class="fas fa-bath"></i> 4 bathrooms</div>
            <div class="property-feature"><i class="fas fa-car"></i> 2 cars garage</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Property 3 -->
    <div class="col-md-4">
      <div class="card property-card mx-3 bg-light">
        <div class="position-relative">
          <img src="https://pager.land/next/_next/static/images/property-3-e0e1903d9dc4f2a2fba7adbb9625d07e.jpg" class="card-img-top property-image" alt="Property 3">
          <div class="price-tag">$1,950,000</div>
        </div>
        <div class="card-body mx-4">
          <h5 class="card-title lh-base">Completely renovated ground floor villa with swimming pool</h5>
          <div class="d-flex flex-wrap text-muted mt-3">
            <div class="property-feature"><i class="fas fa-ruler-combined"></i> 2 800 sq. ft.</div>
            <div class="property-feature"><i class="fas fa-bed"></i> 4 bedrooms</div>
            <div class="property-feature"><i class="fas fa-bath"></i> 3 bathrooms</div>
            <div class="property-feature"><i class="fas fa-car"></i> 2 cars garage</div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>


<div class="bg-dark text-white">
<section class="py-5 mt-5">
  <div class="container py-5">
    <h1 class="fw-bold mb-5 mt-5">About California Real Estates</h1>
    <div class="row">
      <div class="col-lg-4 mb-4">
        <p class="text-secondary fs-5 mb-4">
          Cras sollicitudin erat sit amet egestas consequat. Quisque in purus sem. Integer condimentum nulla vel velit pretium, eget fringilla enim sodales. Nullam sit amet leo vitae mi laoreet varius eu vel est.
        </p>
        <p class="text-secondary fs-5 mb-4">
          Maecenas non lectus tincidunt, sodales leo pulvinar, condimentum urna. Fusce sed dui nec tortor tincidunt ultricies. Proin at convallis felis, sit amet varius velit.
        </p>
        <a href="https://themeforest.net/item/pagerland-react-and-gatsby-landing-page-templates/26548567" class="text-warning text-decoration-none fw-bold">Learn more <i class="fas fa-arrow-right ms-1"></i></a>
        <hr>
        <a href="logout.php" class="text-warning text-decoration-none fw-bold">logout <i class="fas fa-arrow-right ms-1"></i></a>

      </div>

      <div class="col-lg-8">
        <div class="row">
          <div class="col-md-6 mb-4">
            <div class="d-flex align-items-start">
              <i class="fas fa-tag text-warning fs-2 me-3"></i>
              <div>
                <h5 class="fw-bold mb-1">Best price on the market</h5>
                <p class="text-secondary fs-6 mb-0">Proin at convallis felis, sit amet varius velit. Aenean placerat turpis a libero feugiat, at iaculis elit faucibus.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 mb-4">
            <div class="d-flex align-items-start">
              <i class="fas fa-thumbs-up text-warning fs-2 me-3"></i>
              <div>
                <h5 class="fw-bold mb-1">Satisfaction guarantee</h5>
                <p class="text-secondary fs-6 mb-0">Proin at convallis felis, sit amet varius velit. Aenean placerat turpis a libero feugiat, at iaculis elit faucibus.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 mb-4">
            <div class="d-flex align-items-start">
              <i class="fas fa-shield-alt text-warning fs-2 me-3"></i>
              <div>
                <h5 class="fw-bold mb-1">Safety policy</h5>
                <p class="text-secondary fs-6 mb-0">Proin at convallis felis, sit amet varius velit. Aenean placerat turpis a libero feugiat, at iaculis elit faucibus.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 mb-4">
            <div class="d-flex align-items-start">
              <i class="fas fa-award text-warning fs-2 me-3"></i>
              <div>
                <h5 class="fw-bold mb-1">Award winning company</h5>
                <p class="text-secondary fs-6 mb-0">Proin at convallis felis, sit amet varius velit. Aenean placerat turpis a libero feugiat, at iaculis elit faucibus.</p>
              </div>
            </div>
          </div>
        </div>
      </div> 
    </div>

    <hr class="border-secondary mt-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap pt-3">
      <p class="text-secondary mb-0">© 2020 Coffeecream Themes</p>
      <div>
        <a href="https://rankyourai.com/" class="text-warning me-3"><i class="fab fa-facebook-f"></i></a>
        <a href="https://rankyourai.com/" class="text-warning me-3"><i class="fab fa-twitter"></i></a>
        <a href="https://rankyourai.com/" class="text-warning me-3"><i class="fab fa-instagram"></i></a>
        <a href="https://rankyourai.com/" class="text-warning me-3"><i class="fab fa-youtube"></i></a>
        <a href="https://rankyourai.com/" class="text-warning"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>
  </div>
</section>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const images = document.querySelectorAll('.img-lightbox');
  let currentIndex = 0;


  function setModalImage(src) {
    currentIndex = [...images].findIndex(img => img.src === src);
    updateModalImage();
  }

  function updateModalImage() {
    const modalImage = document.getElementById('modalImage');
    modalImage.src = images[currentIndex].src;
  }

  document.getElementById('prevBtn').addEventListener('click', () => {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    updateModalImage();
  });

  document.getElementById('nextBtn').addEventListener('click', () => {
    currentIndex = (currentIndex + 1) % images.length;
    updateModalImage();
  });

  document.getElementById('fullscreenToggle').addEventListener('click', () => {
    const modalImage = document.getElementById('modalImage');
    if (!document.fullscreenElement) {
      modalImage.requestFullscreen().catch(err => {
        alert("Erreur de plein écran : " + err.message);
      });
    } else {
      document.exitFullscreen();
    }
  });
  function openMenu() {
    document.getElementById("mobileMenu").classList.add("active");
  }

  function closeMenu() {
    document.getElementById("mobileMenu").classList.remove("active");
  }
  function setModalImage(src) {
    document.getElementById('modalImage').src = src;
  }

function closeMenu() {
    document.getElementById("mobileMenu").style.display = "none";
}

// Optionnel : ouvrir le menu
function openMenu() {
    document.getElementById("mobileMenu").style.display = "block";
}

//15images 
  const listeImages = document.querySelectorAll('.image-cliquable');
  const fenetreZoom = new bootstrap.Modal(document.getElementById('fenetreGalerie'));
  const imageAffichee = document.getElementById('imageAffichee');
  const compteurImages = document.getElementById('compteurImages');
  let indexActuel = 0;

  listeImages.forEach((img, i) => {
    img.addEventListener('click', () => {
      indexActuel = i;
      mettreAJourImage();
      fenetreZoom.show();
    });
  });

  function mettreAJourImage() {
    imageAffichee.src = listeImages[indexActuel].src;
    compteurImages.textContent = `${indexActuel + 1} / ${listeImages.length}`;
  }

  document.getElementById('btnPrecedent').addEventListener('click', () => {
    indexActuel = (indexActuel - 1 + listeImages.length) % listeImages.length;
    mettreAJourImage();
  });

  document.getElementById('btnSuivant').addEventListener('click', () => {
    indexActuel = (indexActuel + 1) % listeImages.length;
    mettreAJourImage();
  });

  document.getElementById('pleinEcran').addEventListener('click', () => {
    if (!document.fullscreenElement) {
      imageAffichee.requestFullscreen().catch(e => {
        alert("Erreur de plein écran : " + e.message);
      });
    } else {
      document.exitFullscreen();
    }
  });
  // Navbar scroll effect
  window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) { // Adjust this value as needed
      navbar.classList.add('scrolled-nav');
    } else {
      navbar.classList.remove('scrolled-nav');
    }
  });
  function animateCounter(element, target) {
    let count = 0;
    const speed = 20; // plus petit = plus rapide
    const increment = Math.ceil(target / 100);

    const update = () => {
      count += increment;
      if (count >= target) {
        element.textContent = target;
        clearInterval(interval);
      } else {
        element.textContent = count;
      }
    };

    const interval = setInterval(update, speed);
  }

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const counter = entry.target;
        const target = parseInt(counter.getAttribute('data-target'));
        animateCounter(counter, target);
        observer.unobserve(counter); // pour que ça ne se relance pas
      }
    });
  }, { threshold: 1 });

  document.querySelectorAll('.counter').forEach(counter => {
    observer.observe(counter);
  });

  
</script>


</body>
</html>