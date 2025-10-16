<?php 
session_start();

unset($_SESSION['page']);
echo header("Location:../Aquila_System/");
session_destroy();
 ?>