<?php
$conn=mysqli_connect("localhost","root","","yaun");
if(!$conn){
    die("liwata");

}
$username=$_POST['username'];
$password=$_POST['password'];
$sql="SELECT * FROM students WHERE username='$username' AND password='$password'";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result) >0){
    header("location: home.html");
    exit();
}else{
    echo"login failed :((";

}
mysqli_close($conn);
?>
