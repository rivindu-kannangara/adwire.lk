<?php

  include 'headerss.php';
?>


<h1>artical page</h1>

<div class="artical-container">
    <?php
      
     $title = mysqli_real_escape_string($conn, $_GET['title']);
     $date = mysqli_real_escape_string($conn, $_GET['date']);

      $sql = "SELECT * FROM products WHERE proname='$title' ";
      $result = mysqli_query($conn, $sql);
      $queryResult = mysqli_num_rows($result);

      if ($queryResult > 0){
        while($row = mysqli_fetch_assoc($result)){
           echo"<div class='artical-box'>
           <h3>".$row['proname']."</h3>
          <img src=".$row['a_filename'].">
            <p>".$row['google_map_code']."</p>
           <p>".$row['description_about_your_place']."</p>
           </div>";
        }
       

      }
      ?>
</div>

</body>
</html>