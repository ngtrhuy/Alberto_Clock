<?php
require_once '../utils.php';
require_once '../config.php';
require_once '../connect.php';
require_once './check_login.php';
if(isset($_GET['id'])){
    $id = ($_GET['id']);
    try{
        $sql = "DELETE FROM categories WHERE id = $id";
        $conn->query($sql);
    }catch(Exception $ex){
        echo $ex->getMessage();
    };
    header('location: ./categories.php');
    exit();
}else{
    echo '<script type="text/javascript>';
    echo 'alert("Failed to delete category")';
    echo '</script>';
    header('location: ./categories.php');
    exit();
}
?>