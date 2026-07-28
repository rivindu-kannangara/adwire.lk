<?php 
$pageTitle = "services";
include('includes/header.php');
 ?>

</div>

<div class="py-5 bg-light">
    <div class="container">
        <div class="row">

        <?php

$serviceQuery = "SELECT * FROM spareparts WHERE status='0'";
$result = mysqli_query($conn, $serviceQuery);

if($result){
    if(mysqli_num_rows($result) > 0){
        foreach($result as $row){
            ?>


<div class="col-md-3 mb-3">
                <div class="card shadow-sm">
                    
                <?php if($row['image'] != '') :?>
                    <img src="<?= $row['image']; ?>" class="w-100 rounded" alt="img" style="min-height:200px; max-height:100px;">
        <?php else: ?>
                    <img src="assets/images/no-img.jpg" class="w-100 round" alt="img" style="min-height:200px; max-height:200px;">
                    <?php endif; ?>

                    <div class="card-body">
                         <h5><?= $row['name']; ?></h5>
                         <p>
                         <?= $row['small_description']; ?>
                         </p>
                         <div>
                            <a href="service.php?slug=<?= $row['slug']; ?>" class="text-primary">read more</a>
                         </div>
                    </div>
                </div>
            </div>

            <?php
        }
    }else{
        echo "<h5>No Record Found</h5>";
    }
}else{
    echo "<h5>Something Went Wrong!</h5>";
}

?>



        </div>
    </div>
</div>



<?php include('includes/footer.php'); ?>