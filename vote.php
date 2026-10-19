<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting Eligibilty Checker</title>
</head>
<body>
    <h2 style="color: red";> Check voting Eligiblity </h2>
    <form method ="post"style="color: blue";>
    Enter Your age:
    <input type ="Number" name="age" required >
    <input type ="Submit" name="check" value="check">
    </form>


    <?php
    if (isset ($_POST ['check'])){
        $age= $_POST['age'];
        if ($age>=18){
            echo "<h3> You are eligible to vote. </h3>";

        }
        else{
            echo"<h3> You are not eligible to vote. </h3>";
        }
    }

    
    ?>
</body>
</html>