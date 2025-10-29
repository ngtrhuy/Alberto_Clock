<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';
if(isset($_GET['id'])){
    $id = ($_GET['id']);
    try{
        $sql = "DELETE FROM franchising WHERE id = $id";
        $conn->query($sql);
    }catch(Exception $ex){
        echo $ex->getMessage();
    };
    header('location: ./franchising.php');
    exit();
}else{
    echo '<script type="text/javascript>';
    echo 'alert("Failed to delete franchise")';
    echo '</script>';
    header('location: ./franchising.php');
    exit();
}
?>