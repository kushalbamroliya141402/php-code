<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <h1>enter your marks</h1>
    <form action="" method="post">
        <input type="number" name="php" placeholder="php">
        <br>
        <input type="number" name="java" placeholder="java">
        <br>
        <input type="number" name="python" placeholder="python">
        <br>
        <input type="number" name="C++" placeholder="C++">
        <br>
        <button type="submit" name="submit">click</button>
    </form>
    <?php

    if (isset($_GET['success'])) {
        // Sanitize and display message
        $success = htmlspecialchars(stripslashes($_GET['success']));
        echo "<div class='alert alert-primary mt-3' role='alert'>$success</div>";
    }

    if (isset($_GET["error"])) {
        $error = htmlspecialchars(stripslashes($_GET["error"]));
        echo "<div class='alert alert-danger mt-3' role='alert'>$error</div>";
    };
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>

<?php

if (isset($_POST['submit'])) {
    if (!isset($_POST["php"], $_POST['java'], $_POST['python'], $_POST['C++']) && $_POST["php"] = '' && $_POST['java'] = '' && $_POST['python'] = '' && $_POST['C++'] = '') {
        echo "please enter all marks";
    } else {
        $php = (int)$_POST['php'];
        $java = (int)$_POST['java'];
        $python = (int)$_POST['python'];
        $c = (int)$_POST['C++'];

        $result = $php + $java + $python + $c;
        echo "your total marks are $result";
        if ($result >= 80) {
            stripcslashes($em = "you are pass");
            header('location: http://localhost/4072/unit-1/printResult.php?success=' . urldecode($em));
            exit();
        }else{
            stripcslashes($em = "you are fail");
            header('location: http://localhost/4072/unit-1/printResult.php?error=' . urldecode($em));
            exit();
        }

    }
}
?>