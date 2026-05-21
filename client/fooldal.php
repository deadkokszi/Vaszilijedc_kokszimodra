<style>
.swiper-slide img {
  width: 100%;
  height: 600px;
  object-fit: cover;
}
body {
    background-image: url("photos/fooldal.jpg");
    background-size: cover;
    background-position: center;
}

.content-box {
    background-color: rgba(255,255,255,0.60);
    border-radius: 20px;
    padding: 30px;
    margin-top: 40px;
    width: 100%;
    margin-left: auto;
    margin-right: auto;
}
</style>


<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
</head>

<body>
<div class="content-box">
<div class="container-fluid px-lg-4 mt-4">

<div class="swiper swiper-container">
            <div class="swiper-wrapper">
            <div class="swiper-slide"><img loading="lazy" src="photos/boker.jpg" class="w-100 d-block"/><div class="swiper-lazy-preloader"></div></div>
            <div class="swiper-slide"><img loading="lazy" src="photos/tools.jpg" class="w-100 d-block" /><div class="swiper-lazy-preloader"></div></div>
            <div class="swiper-slide"><img loading="lazy" src="photos/mkk.jpg" class="w-100 d-block" /><div class="swiper-lazy-preloader"></div></div>
            <div class="swiper-slide"> <img loading="lazy" src="photos/leather.jpg" class="w-100 d-block" /><div class="swiper-lazy-preloader"></div></div>
            
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>


        <script>
                var swiper = new Swiper(".swiper-container", {
                spaceBetween: 30,
                centeredSlides: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                effect: 'fade',
                    fadeEffect: {
                        crossFade: true
                },
                });
        </script>


<div class="container mt-5">

    <!-- GYORS MENÜ -->
    <div class="row text-center mb-5">

        <div class="col-lg-4 mb-3">
            <div class="p-4 border rounded shadow-sm h-100">
                <i class="bi bi-image fs-1"></i>
                <h4 class="mt-2">Galéria</h4>
                <a href="index.php?prog=galeria.php" class="btn btn-outline-dark mt-2">Megnézem</a>
            </div>
        </div>

        <div class="col-lg-4 mb-3">
            <div class="p-4 border rounded shadow-sm h-100">
                <i class="bi bi-journal-text fs-1"></i>
                <h4 class="mt-2">Cikkek</h4>
                <a href="index.php?prog=cikkek.php" class="btn btn-outline-dark mt-2">Olvasom</a>
            </div>
        </div>

        <div class="col-lg-4 mb-3">
            <div class="p-4 border rounded shadow-sm h-100">
                <i class="bi bi-people fs-1"></i>
                <h4 class="mt-2">Rólunk</h4>
                <a href="index.php?prog=rolunk.php" class="btn btn-outline-dark mt-2">Megnézem</a>
            </div>
        </div>

    </div>

    <!-- LEGÚJABB CIKKEK -->
    <h3 class="mb-4">Legújabb cikk</h3>
    <div class="row">

        <?php
        require_once '../server/configDb.php';
        $sql = "SELECT * FROM cikkek ORDER BY created_at DESC LIMIT 1";
        $stmt = $db->query($sql);

        while($row = $stmt->fetch()){
        ?>

        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5><?php echo $row['cim']; ?></h5>
                    <p><?php echo substr($row['tartalom'], 0, 100); ?>...</p>
                </div>
            </div>
        </div>

        <?php } ?>

    </div>

    <!-- LEGÚJABB KÉPEK -->
    <h3 class="mt-5 mb-4">Legújabb kép</h3>
    <div class="row">

        <?php
        $sql = "SELECT * FROM kepek ORDER BY created_at DESC LIMIT 1";
        $stmt = $db->query($sql);

        while($row = $stmt->fetch()){
        ?>

        <div class="col-lg-4 mb-3">
            <img src="uploads/<?php echo $row['filename']; ?>" 
                 class="w-100 rounded shadow"
                 style="height:200px; object-fit:cover;">
        </div>

        <?php } ?>

    </div>

</div>   
</div>




</body>
</html>