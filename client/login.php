<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form id="login-form">

        <div class="modal-header">
          <h5 class="modal-title d-flex align-items-center">
            <i class="bi bi-box-arrow-in-right fs-3 me-2"></i>Bejelentkezés
          </h5>
          <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label">Username</label>

            <input type="text" name="username" class="form-control shadow-none">
          </div>

          <div class="mb-4">
            <label class="form-label">Jelszó</label>
            <input type="password" name="password" class="form-control shadow-none">
          </div>

          <div class="d-flex align-items-center justify-content-between mb-2">
            <input class="btn btn-dark shadow-none" type="button" onclick="loginUser()" value="Sign in">
            <a href="#" class="text-secondary text-decoration-none">Elfelejtett jelszó</a>
          </div>

        </div>

      </form>

    </div>
  </div>
</div>

<script>
function loginUser() {

  console.log("CLICK");

  const myFormData = new FormData(document.getElementById('login-form'));

  fetch('../server/login.php', {
    method: 'POST',
    body: myFormData
  })
  .then(res => res.json())
  .then(data => render(data))
  .catch(err => console.error(err));
}

function render(data){
  console.log("SERVER:", data);

  if(data.msg === 'ok'){
    location.href='./index.php';
  }else{
    alert(data.msg);
  }
}
</script>