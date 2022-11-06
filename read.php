<?php 
 require_once "config.php";
 if(isset($_GET["note_id"]) && !empty(trim($_GET["note_id"]))){
    // Get URL Parameter
    $note_id = trim($_GET["note_id"]);

    // Prepare statement select
    $sql = "SELECT * FROM notes WHERE note_id=?";
    if($stmt = mysqli_prepare($conn, $sql)){
        // Kumpulkan variable ke dalam prepared statement sebagai parameter
        mysqli_stmt_bind_param($stmt, "i", $para_note_id);

        // Set parameter
        $para_note_id = $note_id;

        // Excute prepared statement
        if(mysqli_stmt_execute($stmt)){
            $result = mysqli_stmt_get_result($stmt);

            if(mysqli_num_rows($result) == 1){
                // Fetch result row as associative array
                $row = mysqli_fetch_array($result, MYSQLI_ASSOC);

                // Mengambil nilai individu setiap field
                $title = $row["title"];
                $note_list = $row["note_list"];
                $pict = $row["pict"];
                $note_id = $row["note_id"];
            } else{
                // URL tidak memiliki id yang valid akan diarahkan ke error page
                header("location: error.php");
                exit();
            }
        } else{
            echo "Oops! Something went wrong. Please try again later.";
        }
    }
    // Close Statement
    mysqli_stmt_close($stmt);

    // Close Connection
    mysqli_close($conn);
} else{
    // Jika URL parameter id tidak ditemukan akan redirect ke halaman error
    header("location: error.php");
    exit();
}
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
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
    <title>| Read Notes</title>
    <style>
        .wrapper{
            width: 870px;
            margin: 0 auto;
        }
        h1{
            margin-left: 19px;
            margin-top: 30px;
            font-family: 'Libre Baskerville', serif;
        }
        h2{
            margin-left: -6px;
        }
        p{
            margin-right: 25px;
        }
        .card-me-2{
            margin:auto;
            height: 30rem; 
            width: 50rem; 
            border-radius: 15px;
            margin-top: 15px;
        }
    </style>
</head>
<body style="background-color:#D9D9D9">
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h1>Your Notes</h1>
                </div>
            </div>
            <div class="row">
                 <div class="col-12">
                    <div class="card card-me-2">
                        <div class="card-body" style="margin-left: 50px">
                            <div class="row">
                                <div class="col-9">
                                    <input type="hidden" name="note_id" value="<?php echo $row["note_id"] ?>">
                                    <h2><?php echo $row["title"]?></h2> <br>
                                </div>

                            </div>
                                <img src="<?= $row['pict'] ?>" alt="No choosen picture" style="width: 150px;height: 150px; margin-top: 5px; margin-left: -10px"> 
                                <p><?php echo $row["note_list"] ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12" style="margin-left: 750px; margin-top: 10px">
                <p><a href="index.php" class="btn btn-primary">Back</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>