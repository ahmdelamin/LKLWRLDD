<?php
$brand_name     = $_POST["brand_name"];
$brand_category = $_POST["category"];
$brand_desc     = $_POST["description"];
$links     = $_POST["website"]; 

$conn = mysqli_connect("localhost", "root", "", "lklwrld");

if (!$conn) {
    echo "Failed connection";
    die();
}



$stmt = "INSERT INTO `brand`
(`Brand_Name`, 
`brand_category`, 
`Brand_Description`, 
`Brand_link`) 
VALUES ('$brand_name','$brand_category','$brand_desc','$links')";


$result = mysqli_query($conn, $stmt);
if ($result == TRUE) {
    header("Location: homedash.php");  //lw el email w el password mowgoden fel database yedakhalk 3la el homepage
} 
else {
    header("Location: addbrand.html");   //3shan lw el email aw el password ghalat aw already mowgoden
} 

?>
