
<?php 
  
  session_start();

  if(isset($_SESSION['auth']))
  {
    $_SESSION['message'] = "You are already logged In";
    header('Location: index.php');
    exit();
  }


include('includes/header.php'); 
?>
   
 <div class = "py-5">

   
 <div class = "container" >
        <div class = "rows justify-content-center" >

            <div class = "col-md-6" >
                <?php 
                if(isset($_SESSION['message'])) 
                
                { 
                    ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Hey !</strong> <?= $_SESSION['message']; ?>.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

               <?php 
               unset($_SESSION['message']);
          }

       ?>
            <div class = "card" >
            <div class = "card-header" >
            <h3> Registration Form </h3>
            </div >
            <div class = "card-body" >

            <form  action ="functions/authcode.php" method ="POST">
  <div class="mb-3">
    <label  class="form-label">Name</label>
    <input type="text" class="form-control" name ="name" placeholder ="Enter your name" >
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="mail" class="form-control" name ="email" placeholder ="Enter your email" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>


  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">phone</label>
    <input type="number" class="form-control" name ="phone" placeholder ="Enter your phone number" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>

  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" class="form-control" name ="password"  placeholder ="Enter your password" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input type="password" class="form-control" name ="cpassword" placeholder ="Confirm password">
  </div>
  <button type="submit" name ="register_btn" class="btn btn-primary">Submit</button>
   </form>
            </div >
            </div >

          </div>
       </div>
   </div>
</div>




<?php include('includes/footer.php'); ?>
   