<?php
 include ("dashboardHeader.php");

 session_start();

 echo "Welcome , ".$_SESSION['user_name']."!";

 ?>

        <h2>
            <?php echo "Welcome, ".$_SESSION['user_name']."!";
?>
        </h2>

<?php


include("dashboardVerticalContent.php")

include("footer.php");
?>