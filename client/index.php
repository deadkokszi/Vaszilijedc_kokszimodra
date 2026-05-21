<?php
session_start();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

    <script src="utils.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <title>Vaszilijedc</title>

    <style>
    .navbar .dropdown:hover .dropdown-menu {
      display: block;
      margin-top: 0;
    }

    .dropdown-menu {
      opacity: 0;
      visibility: hidden;
      transform: translateY(10px);
      transition: all 0.3s ease;
    }

    .navbar .dropdown:hover .dropdown-menu {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }
    html, body {
      height: 100%;
    }

    body {
      display: flex;
      flex-direction: column;
    }

    .main-content {
      flex: 1;
      padding-bottom: 140px;
    }

    .footer-fixed {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
    }
    </style>
</head>

<body class="bg-light">
<!--Felső gombok-->  
<nav class="navbar navbar-expand-lg navbar-light bg-white px-lg-3 py-lg-2 shadow-sm sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Vaszilijedc</a>
    <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" 
      data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active me-2" href="index.php">Home</a>
        </li>
        <li class="nav-item dropdown me-2">
          <a class="nav-link dropdown-toggle" href="#">
            Tárgyak
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="index.php?prog=kesek.php">Kések</a></li>
            <li><a class="dropdown-item" href="index.php?prog=tools.php">Multitools</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown me-2">
          <a class="nav-link dropdown-toggle" href="#">
            Közösség
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="index.php?prog=galeria.php">Galéria</a></li>
            <li><a class="dropdown-item" href="index.php?prog=cikkek.php">Cikkek/Kommentek</a></li>
          </ul>
        </li>
        <li>
          <a class="nav-link" href="index.php?prog=weboldalak.php">Más hasznos oldalak</a>
        </li>


<!--Feltöltési dolgok-->  
        <li class="nav-item dropdown me-2">
          <?php if(isset($_SESSION['uid'])){ ?>          
            <a class="nav-link dropdown-toggle" href="#">
              Feltöltés
            </a>
            <ul class="dropdown-menu">
              <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#uploadModal">
                  Galéria
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#cikkModal">
                  Cikk
                </a>
              </li>
            </ul>
          <?php } else { ?>
    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
      Feltöltés
    </a>
  <?php } ?>
</li>
        <li class="nav-item me-2">
          <a class="nav-link" href="index.php?prog=rolunk.php">Rólunk</a>
        </li>
      </ul>

<!--Bejelenetkezés+kijelentkezés-->      
      <?php if(isset($_SESSION['uid'])){ ?>
        <div class="d-flex">
          <a class="btn btn-outline-dark shadow-none me-lg-3 me-2" href="index.php?prog=userfelulet.php">
            <?php echo $_SESSION['username']; ?>
          </a>
        </div>
        <div class="d-flex">
          <a class="btn btn-outline-dark shadow-none" href="index.php?prog=logout.php">Logout</a>
        </div>
      <?php } else { ?>
        <div class="d-flex">
          <button type="button" class="btn btn-outline-dark shadow-none me-lg-3 me-2" data-bs-toggle="modal" data-bs-target="#loginModal">
            Bejelentkezés
          </button>
        </div>
        <div class="d-flex">
          <button type="button" class="btn btn-outline-dark shadow-none" data-bs-toggle="modal" data-bs-target="#registerModal">
            Regisztráció
          </button>
        </div>
      <?php } ?>

    </div>
  </div>
</nav>

<!-- Kép feltöltéséért felelős ablak -->
<div class="modal fade" id="uploadModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="uploadForm" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Feltöltés</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
<!-- Fájl választó -->
        <div class="modal-body">
          <input type="file" name="kep" class="form-control mb-3" required>
          <div id="uploadMsg" class="text-center"></div>
        </div>
<!--Feltőltő-->
        <div class="modal-footer">
          <button type="button" onclick="uploadKep()" class="btn btn-dark">Feltöltés</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!--Szöveg feltöltése-->  
<div class="modal fade" id="cikkModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form id="cikkForm">

        <div class="modal-header">
          <h5 class="modal-title">Új cikk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
<!--Szöveg kitöltés-->  
        <div class="modal-body">
          <!--cim-->  
          <input type="text" name="cim" class="form-control mb-2" placeholder="Cím" required>
          <!--szöveg-->  
          <textarea name="tartalom" class="form-control" rows="5" placeholder="Írd ide a cikket..." required></textarea>
          <div id="cikkMsg" class="text-center mt-2"></div>
        </div>

        <div class="modal-footer">
          <button type="button" onclick="ujCikk()" class="btn btn-dark">Mentés</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<div class="main-content">

    <div class="container bg-content">
    <?php
    extract($_GET);
    if(isset($prog))
        include $prog;
    else
        include 'fooldal.php';
    ?>
    </div>

</div>

<!-- Nem engedi hogy át ugorjon másik ablakba, vagyis ne nyisson meg mást kép-->
<script>
function uploadKep(){
  const form = document.getElementById('uploadForm');
  const data = new FormData(form);

  fetch('../server/upload.php', {
    method: 'POST',
    body: data
  })
  .then(res => res.text())
  .then(msg => {
    document.getElementById('uploadMsg').innerHTML = msg;
/* gomb megnyomása után bezárja */
    setTimeout(() => {
        window.location.href = 'index.php?prog=galeria.php';
    }, 1500);
  });
}
</script>

<!-- Nem engedi hogy át ugorjon másik ablakba, vagyis ne nyisson meg mást cikk-->
<script>
function ujCikk(){
  const form = document.getElementById('cikkForm');
  const data = new FormData(form);

  fetch('../server/cikk_insert.php', {
    method: 'POST',
    body: data
  })
  .then(res => res.text())
  .then(msg => {
    document.getElementById('cikkMsg').innerHTML = msg;
/* gomb megnyomása után bezárja */
    setTimeout(() => {
        window.location.href = 'index.php?prog=cikkek.php';
    }, 1500);
  });
}
</script>

<?php require('login.php'); ?>
<?php require('register.php'); ?>
</body>
</html>

<?php require('labjegyzet.php'); ?>