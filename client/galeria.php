<style>
body {
    background-image: url("photos/galeria.jpg");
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
<?php
require_once '../server/configDb.php';

?>
<div class="content-box">
<div class="container mt-5">

    <h2 class="text-center mb-4">Galéria</h2>

    <div class="row">

<?php
$sql = "SELECT kepek.*, users.username 
        FROM kepek
        JOIN users ON kepek.user_id = users.id";

$stmt = $db->query($sql);

while($row = $stmt->fetch()){
?>

    <div class="col-lg-4 col-md-6 mb-4 text-center">

        <img src="uploads/<?php echo $row['filename']; ?>" 
             style="width:100%; height:200px; object-fit:cover;">

        <small><?php echo $row['username']; ?></small>

        <?php if(isset($_SESSION['uid']) && $_SESSION['uid'] == $row['user_id']){ ?>
            <div>
                <a href="../server/kep_delete.php?id=<?php echo $row['id']; ?>" 
                   class="btn btn-danger btn-sm mt-2">
                   Törlés
                </a>
            </div>
        <?php } ?>

    </div>

<?php } ?>

    </div>
</div>
</div>