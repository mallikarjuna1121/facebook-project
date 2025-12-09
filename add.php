<?php
include("config.php");
$uid=$_SESSION["user_id"];
$content=$_GET["content"];
$sql="insert into tWall values('$uid','$contnet')";
if($conn->query($sql)){
    $msg="Post added successfully";
}
else{
    $msg=$conn->error;
}
echo $msg;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><?$uid?></h1>
</body>
</html>


