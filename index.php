
<?php include 'db.php';

$result = $conn->query("select * from images");


?>

<?php  while($row = $result->fetch_assoc())  : ?>

<div>
   <img src="upload/<?php echo $row['ImgName'] ?>" alt="" style="width:100px;height:100px">
   <a href="update.php?id=<?php echo $row['id']?>">Update</a>
    <a href="delete.php?id=<?php echo $row['id']?>" onclick="return confirm('are you sure you want to delete')">Delete</a>

</div>




<?php  endwhile; ?>