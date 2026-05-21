<div class="modal fade" id="registerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <form>
        <div class="modal-header">
          <h5 class="modal-title d-flex align-items-center">
            <i class="bi bi-person-lines-fill fs-3 me-2"></i>Regisztráció
          </h5>
          <button type="reset" id="register-close" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body" id="register-modal-body">

          <span class="badge bg-light text-dark mb-3 text-wrap lh-base">
            Töltse ki a megadott űrlapot és regisztráljon!
          </span>

          <div class="container-fluid">
            <div class="row">

              <div class="col-md-4 ps-0 mb-3">
                <label class="form-label">Felhasználónév</label>
                <input id="username" name="username" onblur="vrfUsername(this)" type="text" class="form-control shadow-none">
              </div>

              <div class="col-md-4 ps-0 mb-3">
                <label class="form-label">Email cím</label>
                <input id="email" name="email" onblur="vrfEmail(this)" type="email" class="form-control shadow-none">
              </div>

              <div class="col-md-4 ps-0 mb-3">
                <label class="form-label">Jelszó</label>
                <input id="passw" name="password" type="password" class="form-control shadow-none">
              </div>

            </div>
          </div>

          <div class="text-center my-1">
            <input class="btn btn-dark shadow-none" onclick="newUser()" type="button" value="Regisztráció">
          </div>

        </div>
      </form>

    </div>
  </div>
</div>

<script>
let user = {
  username: false,
  email: false
}


function verifyemail(str){
  let pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if(pattern.test(str))
    return true;
  else
    return false;
}


function vrfUsername(obj) {
  verifyUser('../server/verifyUser.php?username=' + obj.value, renderVryUsername);
}

function renderVryUsername(data) {
  if (data.nr == 0)
    user.username = true
  else
    user.username = false
}


function vrfEmail(obj) {

  if (!verifyemail(obj.value)) {
    user.email = false;
    return;
  }

  verifyUser('../server/verifyUser.php?email=' + obj.value, renderVryEmail);
}

function renderVryEmail(data) {
  if (data.nr == 0)
    user.email = true
  else
    user.email = false
}


async function newUser() {

  let emailValue = document.getElementById("email").value;

  if (user.username && user.email && verifyemail(emailValue)) {

    const myFormData = new FormData(document.querySelector('#registerModal form'));

    await $.ajax({
      type: "POST",
      url: '../server/insertuser.php',
      data: myFormData,
      processData: false,
      contentType: false,
      success : function (s) {

        document.getElementById("register-modal-body").innerHTML = "Ön sikeresen regisztrált honlapunkra!"

        document.getElementById("au-name").innerHTML = `
          <a class='nav-link btn btn-outline-dark my-2 my-sm-0' href='#'>${s}</a>
        `;

        document.getElementById("au-lu").innerHTML = `
          <a class='nav-link btn btn-outline-dark my-2 my-sm-0' href='index.php?prog=logout.php'>Logout</a>
        `;

      },
      error : function (e) {
        console.log(e)
      }
    });

  } else {
    alert("Hibás adatok! Ellenőrizd az emailt és a felhasználónevet!");
  }
}
</script>