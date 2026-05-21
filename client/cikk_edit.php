<?php
require_once '../server/configDb.php';

if(!isset($_SESSION['uid'])){
    die("Nem vagy bejelentkezve!");
}

$id = $_GET['id'];

$sql = "SELECT * FROM cikkek WHERE id = ? AND user_id = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$id, $_SESSION['uid']]);

$cikk = $stmt->fetch();

if(!$cikk){
    die("Nincs jogosultság!");
}
?>

<div class="container mt-5">

<h2>Cikk szerkesztése</h2>

<form id="editForm">

    <input type="hidden" name="id" value="<?php echo $cikk['id']; ?>">

    <input type="text" name="cim" class="form-control mb-3" 
           value="<?php echo htmlspecialchars($cikk['cim']); ?>">

    <textarea name="tartalom" class="form-control mb-3" rows="6"><?php echo htmlspecialchars($cikk['tartalom']); ?></textarea>

    <button type="button" onclick="updateCikk()" class="btn btn-dark">Mentés</button>

</form>

</div>

<!-- popup -->
<div class="modal fade" id="msgModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Üzenet</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body" id="msgText"></div>

    </div>
  </div>
</div>

<script>
function updateCikk(){

    const form = document.getElementById('editForm');
    const data = new FormData(form);

    fetch('../server/cikk_update.php', {
        method: 'POST',
        body: data,
        credentials: 'same-origin' // EZ A LÉNYEG
    })
    .then(res => res.text())
    .then(msg => {
        document.getElementById('msgText').innerHTML = msg;

        var modal = new bootstrap.Modal(document.getElementById('msgModal'));
        modal.show();

        setTimeout(() => {
            window.location.href = 'index.php?prog=cikkek.php';
        }, 1500);
    });

}
</script>