
<?php include 'db.php';

$id = $_GET['id'];
$result = $conn->query("select * from images where id=$id");

$row = $result->fetch_assoc();

$img = $row['ImgName'];

$target = "upload/".$img;

if(unlink($target))
{
    $conn->query("delete from images where id=$id");
    header("location: index.php");
}
else{
    echo "Fait to delete image";
}





?>