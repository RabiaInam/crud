<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="img">
        <button name="btn">Upload</button>
    </form>
 <?php

     include 'db.php';

    if (isset($_POST['btn'])) {
        $name=$_FILES['img']['name'];
        $type=$_FILES['img']['type'];
        $tmp_name=$_FILES['img']['tmp_name'];
        $size=$_FILES['img']['size'];
        $folder='upload/' . basename($name);

        $allowed_ext = ['jpg','jpeg','png'];
        $ext = strtolower(pathinfo($name,PATHINFO_EXTENSION));

        if(in_array($ext,$allowed_ext) && $size > 0)
         {           
                move_uploaded_file($tmp_name, $folder);
                $insert="INSERT INTO `images`(`ImgName`) VALUES ('$folder')";
                $run=mysqli_query($conn, $insert);
                if($run)
                {
                    //echo "uploaded successfully";
                    header("location:index.php");
                }
                else
                {
                    echo "upload Failed";
                }
             
            }       
        }
        else{
            echo"please upload a valid file.";
        }
    
    ?>
</body>
</html>
