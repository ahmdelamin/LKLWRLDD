<?php
$conn=mysqli_connect("localhost","root","","lklwrld");
if ($conn == TRUE)
echo"Successfully connected to the Database";
else
{
echo"failed connection";
die();
}
?>