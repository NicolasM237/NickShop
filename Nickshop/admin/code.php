<?php

if (isset($_POST['newcategorie'])) {

   $name = $_POST['name'];
   $slug = $_POST['slug'];
   $description = $_POST['description'];
   $meta_title = $_POST['meta_title'];
   $meta_descriptions = $_POST['meta_descriptions'];
   $meta_keywords = $_POST['meta_keywords'];
   $status = isset($_POST['status']) ? '1': "0" ;
   $popular =isset($_POST['popular']) ? '1': "0" ;
   
   $filename = $_FILES["image"]["name"];
   $tempname = $_FILES["image"]["tmp_name"];

   $folder = "uploads/" . $filename;

   if (move_uploaded_file($_FILES["image"]["tmp_name"], $folder)) {
      header("Location: displaycategory.php");
  } else {
      echo "<h3>  Failed to upload image!</h3>";
  }

   $db = mysqli_connect("localhost", "root", "", "phpmacshopping");

   $sql = "INSERT INTO categories 
    (name,slug,description,meta_title,meta_descriptions,meta_keywords,status,popular,image)
    VALUES ( '$name','$slug','$description','$meta_title','$meta_descriptions','$meta_keywords','$status','$popular','$filename')" ;

   mysqli_query($db, $sql);
   
  
}

?>