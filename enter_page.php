<?php 
session_start();
if (isset($_GET["page_main"])) {
$_SESSION['page_main'] = $_GET['page_main'];
echo header("Location:".$_GET['page_main']);
}
?>