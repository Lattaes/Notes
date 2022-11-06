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
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
    <title>| Your Notes</title>
    <style>
        .wrapper{
            width: 870px;
            margin: 0 auto;
        }
        h1{
            margin-left: -8px;
            margin-top: 30px;
            font-family: 'Libre Baskerville', serif;

        }
        h2{
            margin-left: -6px;
        }
        .card-me{
            background-color: #151E4E;
            margin:auto;
            height: 4rem; 
            width: 61rem; 
            border-radius: 15px;
            margin-top: 15px;
        }
        .card-me-2{
            margin:auto; 
            width: 50rem; 
            border-radius: 15px;
            margin-top: 15px;
            height: 16.5rem;
        }
        .search-me{
            border-radius: 8px;
            margin-right: 8px;
            padding: 4px;
            width: 18rem;
        }
    </style>
</head>
<body style="background-color:#D9D9D9">
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h1>Your Notes Page</h1>
                </div>
                <!-- START SEARCH AND ADD NOTES SECTION -->
                <div class="row">
                    <div class="col-12 card card-me">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6">
                                    <form method="get" style="margin-top: -5px">
                                                <div class="input-grup">
                                                    <input class="search-me" type="search" name="search" id="form1" placeholder="Search your notes here...">
                                                    <input type="submit" class="btn btn-secondary" style="margin-top:-5.5px" value="Search">
                                                </div>
                                        </form>
                                </div>
                                <div class="col-6">
                                    <a href="create.php" class="btn btn-success float-right" style="margin-left: 250px; margin-top: -5px">[+] Add Notes</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END SEARCH AND ADD NOTES SECTION -->
                <?php 
                    $limit = 2;
                    $page = $_GET['page']?? null;
                    if(empty($page)){
                        $position = 0;
                        $page =1;
                    } else{
                        $position = ($page-1) * $limit;
                    }

                    if(isset($_GET['search'])){
                        $search = $_GET['search'];
                        $sql = "SELECT * FROM notes WHERE title LIKE '%$search%' OR note_list LIKE '%$search%' ORDER BY note_id DESC LIMIT $position, $limit";
                    } else{
                        $sql = "SELECT * FROM notes ORDER BY note_id DESC LIMIT $position, $limit";
                    }
                
                    if($result = mysqli_query($conn, $sql)){
                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_array($result)){
                ?>
                <div class="row">
                    <div class="col-12">
                        <div class="card card-me-2">
                            <div class="card-body" style="margin-left: 50px">
                                <div class="row">
                                    <div class="col-9">
                                        <input type="hidden" name="note_id" value="<?php echo $row['note_id'] ?>">
                                        <h2><?php echo $row['title']?></h2>                              
                                    </div>
                                    <div class="col-3">

                                        <!-- READ BUTTON -->
                                        <a href="read.php?note_id=<?= $row['note_id']; ?>" title='View Record' data-toggle='tooltip'><span><i class='btn bx bx-book-open'></i></span></a>

                                        <!-- UPDATE BUTTON -->
                                        <a href="update.php?note_id=<?=$row['note_id']; ?>" title='Update Record' data-toggle='tooltip' style="margin-left: -10px"><span><i class='btn bx bxs-edit'></i></span></a>

                                        <!-- DELETE BUTTON -->
                                        <form action="delete.php" method="POST" class="d-inline">  
                                            <button type="submit" style="border: none;background: none;" name="delete_data" value=<?=$row['note_id']; ?> class="bx bxs-trash" onclick="return confirm ('Are you sure want to delete this notes?')"></button>
                                        </form>
                                    </div>
                                </div>
                                        <img src="<?= $row['pict'] ?>" alt="No choosen picture" style="width: 150px;height: 150px; margin-top: 5px; margin-left: -10px"> 
                                        <br>
                                        <p style="margin-top: 8px;"><?php echo substr($row['note_list'],0, 100) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                        }
                    } else {
                ?>
                <div class="row">
                    <div class="col-12">
                        <div class="card card-me-2">
                            <div class="card-body" style="margin-left: 50px">
                                <p style="text-align: center">The searching notes not found...</p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                        }
                    }

                    if(isset($_GET['search'])){
                        $search = $_GET['search'];
                        $query2 = "SELECT * FROM notes WHERE title LIKE '%$search%' OR note_list LIKE '%$search%' ORDER BY note_id DESC";
                    } else{
                        $query2 = "SELECT * FROM notes ORDER BY note_id
                        DESC";
                    }
                    $result2 = mysqli_query($conn, $query2);
                    $jmlhdata = mysqli_num_rows($result2);
                    $jmlhalaman = ceil($jmlhdata/$limit);

                    mysqli_close($conn);
                ?>
                    <div class="row">
                        <div clas="col-12" style="margin-left: 345px; margin-top: 10px">
                            <nav aria-label="Page navigation example">
                                <ul class="pagination">
                                    <?php 
                                    if($page > 1){
                                        $before = $page - 1;
                                        echo "<li class='page-item'>
                                            <a class='page-link' href='index.php?page=$before' aria-label='Previous'  style='color: black;'>
                                            <span aria-hidden='true'>&laquo;</span>
                                            </a>
                                        </li>";
                                        }

                                    for($i = 1; $i <= $jmlhalaman; $i++){
                                        if($i != $page){
                                            if(isset($_GET['search'])){
                                                $search = $_GET['search'];
                                                echo "<li class='page-item'>
                                                    <a class='page-link' href='index.php?page=$i&search=$search' style='color: black;'>$i</a>
                                                </li>";
                                            } else{
                                                echo"<li class='page-item'>
                                                    <a class='page-link' href='index.php?page=$i' style='color: black;'>$i</a>
                                                    </li>";
                                                } 
                                        } else{
                                            echo "<li class='page-item'>
                                                <a class='page-link' href='?page=$i;' style='color: #80b1b3;'>$i</a>
                                                </li>";
                                            }
                                        }
                                        if($page < $jmlhalaman){
                                            $after = $page + 1;
                                            echo "<li class='page-item'>
                                            <a class='page-link' href='index.php?page=$after' aria-label='Next' style='color: black;'>
                                            <span aria-hidden='true'>&raquo;</span>
                                            </a>
                                        </li>";
                                        }
                                    ?>                           
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>