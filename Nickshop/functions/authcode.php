<?php

session_start();
include('../config/dbcon.php');
include('midfunction.php');

if(isset($_POST['register_btn'])) {

    $name = pg_escape_string($con,$_POST['name']) ;
    $email = pg_escape_string($con,$_POST['email']) ;
    $phone = pg_escape_string($con,$_POST['phone']) ;
    $password = pg_escape_string($con,$_POST['password']) ;
    $cpassword = pg_escape_string($con,$_POST['cpassword']) ;

    $check_email_query = "SELECT email FROM users WHERE email='$email'";
    $check_email_query_run = pg_query($con, $check_email_query);
    
    if(pg_num_rows($check_email_query_run) > 0) {
        $_SESSION['message'] = "Email already registered";
        header('location: ../register.php');
        exit();
    } else {
        if($password == $cpassword) {
            $insert_query = "INSERT INTO users(name,email,phone,password) VALUES('$name','$email','$phone','$password')";
            $insert_query_run = pg_query($con, $insert_query);

            if($insert_query_run) {
                $_SESSION['message'] = "Registered successfully";
                header('location: ../login.php');
                exit();
            } else {
                $_SESSION['message'] = "Something went wrong";
                header('location: ../register.php');
                exit();
            }
        } else {
            $_SESSION['message'] = "Passwords do not match";
            header('location: ../register.php');
            exit();
        }
    }
}


else if(isset($_POST['login_btn']))
{
    $email = pg_escape_string($con, $_POST['email']);
    $password = pg_escape_string($con, $_POST['password']);

    $login_query = "SELECT * FROM users WHERE email= '$email' AND password ='$password' ";
    $login_query_run = pg_query($con, $login_query);

    if(pg_num_rows($login_query_run) > 0)
    {
       $_SESSION['auth'] = true;

       $userdata = pg_fetch_array($login_query_run);
       $username = $userdata['name'];
       $useremail = $userdata['email'];
       $role_as = $userdata['role_as'];

       $_SESSION['auth_user'] = [
        'name' => $username,
        'email' => $useremail,
       ];
       $_SESSION['role_as'] = $role_as ;

       if($role_as == 1)
       {
        redirect("../admin/index.php","Welcome To Dashbord");
       }
       else
       {
        redirect("../index.php","Logged In Successfuly");
       }
    }
    else
    {
        redirect("../login.php","Invalid Credentials");
    }
}

?>