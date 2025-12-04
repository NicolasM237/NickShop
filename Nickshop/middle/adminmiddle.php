<?php
include('../functions/midfunction.php');

if(isset($_SESSION['auth']))
{
   if($_SESSION['role_as'] != 1)
   {
    redirect("../index.php" ,"You are You are not authorized to acces this page ");
   
   }
}
else
{
    redirect("../login.php" ,"Login to continue ");  
   
}

?>