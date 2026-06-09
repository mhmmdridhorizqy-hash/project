<?php

session_start();

if(!isset($_SESSION['id_user'])){
    header("location:login.php");
}else{
    header("location:dashboard.php");

}