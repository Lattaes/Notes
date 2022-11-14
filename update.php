<?php 
    require_once "config.php";    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="./Asset/CSS/style.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
    <title>| Update Notes</title>

</head>
<body style="background-color:#D9D9D9">
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h1>Update Your Notes</h1>
                </div>
            </div>
            <div class="row"> 
                <div class="col-12">               
                    <?php
                        if($_GET['note_id'] == null) {
                            header("location:index.php");
                        }
                        $note_id = $_GET['note_id']; 
                        $script = "SELECT * FROM notes WHERE note_id = '$note_id'"; 
                        $query = mysqli_query($conn, $script); 
                        $data = mysqli_fetch_array($query); 
                        if(isset($_POST['submit'])){
                            if(isset($_FILES['pict'])){
                                $title = $_POST['title']; 
                                $note_list = $_POST['note_list'];  
                                $file_tmp = $_FILES['pict']['tmp_name'];
                    
                                if($file_tmp == null) {
                                    $pict = $data['pict']; 
                                    $script = "UPDATE notes SET title='$title', note_list='$note_list', pict='$pict' WHERE note_id='$note_id'"; 
                                }else{
                                    $type = pathinfo($file_tmp, PATHINFO_EXTENSION); 
                                    $data = file_get_contents($file_tmp); 
                                    $pict = 'data:Asset/Img' .$type.';base64,'.base64_encode($data); 
                                    $script = "UPDATE notes SET title='$title', note_list='$note_list', pict='$pict' WHERE note_id='$note_id'"; 
                                }
                    
                                $query = mysqli_query($conn, $script); 
                                if($query){
                                    header("location: index.php"); 
                                    exit();
                                }else{
                                    echo "Gagal mengupload data";
                                }
                            }
                        }
                    ?>

                    <form method="post" enctype="multipart/form-data">    
                        <!-- INPUT TITLE -->
                        <div class="row">
                            <div class="col-12 card card-me-2">
                                <div class="card-body">
                                    <label><b>Title</b></label>
                                    <input style="margin-top: 5px;" type="text" name="title" class="form-control" value="<?= $data['title']?>"/>
                                </div>
                            </div>
                        </div>
                        <!-- INPUT IMAGE -->
                        <div class="row">
                            <div class="col-12 card card-me-2">
                                <div class="card-body">
                                    <label><b>Photo</b></label>
                                    <input style="margin-top: 5px;" type="file" name="pict" class="form-control" required/>
                                </div>
                            </div>
                        </div>
                        <!-- INPUT NOTES -->
                        <div class="row">
                            <div class="col-12 card card-me-2" style="height: 20rem">
                                <div class="card-body">
                                    <label><b>Notes</b></label>
                                    <textarea style="margin-top: 5px;" type="text" name="note_list" class="form-control" id="exampleFormControlTextarea1" rows="9"><?= $data['note_list']?></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12" style="margin-left: 680px; margin-top: 10px">
                                <input type="submit" class="btn btn-primary" name="submit" value="Submit" style="padding: 6px">
                                <a href="index.php" style="background-color: white" class="btn btn-outline-secondary">cancel</a>
                            </div>
                        </div>              
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>