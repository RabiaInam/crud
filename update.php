 <?php include 'db.php';

    $id = $_GET['id'];
    $result = $conn->query("select * from images where id= $id");
    $row = $result->fetch_assoc();




    if(isset($_POST['update']))
    {

        $name=$_FILES['img']['name'];
        $tmp = $_FILES['img']['tmp_name'];
        // if user uploads new image
        if($name)
        {
            $target = "upload/".basename($name);
            move_uploaded_file($tmp,$target);
            $conn->query("update images set ImgName= '$name' where id=$id");
            header("location:index.php");
        }

    }


?>

<form method="post" enctype="multipart/form-data">
        <input type="file" name="img" value="<?php echo $row['ImgName']?>">
        <input type="text" name="img" value="<?php echo $row['ImgName']?>">
        <button name="update" value="update">Upload</button>
    </form>