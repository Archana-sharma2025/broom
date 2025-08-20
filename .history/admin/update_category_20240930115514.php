<?php
session_start();

$userprofile = $_SESSION['user_name'];

if ($userprofile == true) {
} else {

  header('location:index.php');
}

$conn = mysqli_connect("localhost","root","","profspgp_deepakjyoti");



