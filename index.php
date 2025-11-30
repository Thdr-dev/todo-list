<?php
    include "connec.php";

    $stmt = $pdo->prepare("SELECT * FROM todo ORDER BY created_at");
    $stmt->execute();
    $taches = $stmt->fetchAll(PDO::FETCH_OBJ);

    
    $user_ip = $_SERVER['REMOTE_ADDR'];
    if ($user_ip === '::1') {
        $user_ip = '127.0.0.1';
    }
    
    // foreach($_SERVER as $key => $value){
    //     echo "<p class='p-0 m-0'>$key = $value</p>";
    // }

    if(isset($_POST["action"])){
        $loc = "/todo-git";
        switch($_POST["action"]){
            case "new":
                $title = trim(htmlspecialchars($_POST["title"]));
                if(!empty($title) && strlen($title) <= 255){
                    $insert = $pdo->prepare("INSERT INTO todo (title) values (:title)");
                    $insert->execute(["title" => $title]);
                    header("Location: $loc");
                }
                break;
                
            case "delete":
                $id = $_POST["id"];
                $delete = $pdo->prepare("DELETE FROM todo WHERE id = :id");
                $delete->bindParam("id", $id);
                $delete->execute();
                header("Location: $loc");
                break;
                    
            case "toggle":
                $id = $_POST["id"];
                $toggle = $pdo->prepare("UPDATE todo SET done = 1 - done WHERE id = :id");
                $toggle->execute(["id" => $id]);
                header("Location: $loc");
                break;
            
            default:
                break;
        }

        unset($_POST["action"]);

    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <title>Todo</title>
</head>

<body>
    <nav class="nav bg-dark px-5 py-1 fs-6">
        <a href="" class="nav-link text-light">TodoList</a>
        <a href="" class="nav-link text-light"><?= $user_ip ?></a>
    </nav>

    <main class="container">
        <section>
            <div class="my-4">
                <form action="" method="post">
                    <div class="d-flex">
                        <input type="text" name="title" class="form-control" placeholder="Task Title">
                        <button type="submit" class="ms-2 btn btn-primary" name="action" value="new">Add</button>
                    </div>
                </form>
            </div>

            <div>
                <ul class="list-group">
                    <?php
                        if(!empty($taches)){
                            foreach($taches as $tache){ ?>
                    <li
                        class='d-flex gap-4 justify-content-between align-items-center list-group-item list-group-item-<?= $tache->done ? "success" : "warning" ?> ?>'>
                        <span style="word-break: break-all;"><?=$tache->title ?></span>
                        <form action="" method="post">
                            <input type="hidden" max="255" name="id" value='<?= $tache->id ?>'>
                            <div class="btn-group">
                                <button type="submit" class="btn btn-<?= $tache->done ? 'warning' : 'success' ?>"
                                    name="action" value="toggle"><?= $tache->done ? "Undo" : "Done" ?>
                                </button>
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are u sure ?')"
                                    name="action" value="delete">X</button>
                            </div>
                        </form>
                    </li>
                    <?php } }
                    else{
                        echo "<li class='list-group-item list-group-item-danger'>Aucun taches !</li>";
                    }
                    ?>

                </ul>
            </div>

        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
</body>

</html>