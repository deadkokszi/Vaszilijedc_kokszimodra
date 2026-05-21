<style>
body {
    background-image: url("photos/cikkek.jpg");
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

    <h2 class="text-center mb-4">Cikkek</h2>

    <?php
    $sql = "SELECT cikkek.*, users.username 
            FROM cikkek
            JOIN users ON cikkek.user_id = users.id
            ORDER BY created_at DESC";

    $stmt = $db->query($sql);

    while($row = $stmt->fetch()){
    ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">

                <h4 class="card-title">
                    <?php echo htmlspecialchars($row['cim']); ?>
                </h4>

                <small class="text-muted">
                    Írta: <?php echo htmlspecialchars($row['username']); ?> |
                    <?php echo $row['created_at']; ?>
                </small>

                <p class="mt-3">
                    <?php echo nl2br(htmlspecialchars($row['tartalom'])); ?>
                </p>

                <?php if(isset($_SESSION['uid']) && $_SESSION['uid'] == $row['user_id']){ ?>
                    <div class="mt-3">

                        <a href="../server/cikk_delete.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-danger btn-sm me-2">
                           Törlés
                        </a>

                        <a href="index.php?prog=cikk_edit.php&id=<?php echo $row['id']; ?>" 
                           class="btn btn-warning btn-sm">
                           Szerkesztés
                        </a>

                    </div>
                <?php } ?>

            </div>
        </div>

    <?php } ?>

</div>
</div>