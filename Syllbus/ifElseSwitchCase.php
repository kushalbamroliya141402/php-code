<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <form action="" method="post">
        <input type="number" name="age">
        <button type="submit" name="btn">Submit</button>
    </form>

    <?php

    if (isset($_POST['age']) && isset($_POST['btn'])) {
        $age = $_POST['age'];
        if ($age >= 18) {
            echo "You are an adult.<br>";
        } else if ($age <= 18) {
            echo "You are a minor.<br>";
        } else {
            echo "You are not a human.<br>";
        }

        echo "<br>";


        // $age = 14;
        // switch (true) {
        //     case ($age2 >= 18):
        //         echo "You are an adult.<br>";
        //         break;

        //     case ($age2 < 18):
        //         echo "You are a minor.<br>";
        //         break;

        //     default:
        //         echo "You are not a human.<br>";
        //         break;
        // }
    }

    ?>

</body>

</html>