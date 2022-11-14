<?php
    session_start();
    require_once "config.php";
    if(isset($_POST["delete_data"]))
    {
        $note_id= mysqli_real_escape_string($conn, $_POST["delete_data"]);
        $sql = "DELETE FROM notes WHERE note_id='$note_id'";
        $query_run = mysqli_query($conn, $sql);

        if($query_run)
        {
            $_SESSION['message'] = "Successfully delete data";
            header("Location: index.php");
            exit(0);
        }
        else
        {
            $_SESSION['message'] = "Failed to delete data";
            header("Location: index.php");
            exit(0);
        }
        mysqli_close($conn);

    }
?>