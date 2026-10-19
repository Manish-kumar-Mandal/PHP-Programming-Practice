<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Even odd Checker</title>
</head>
<body>
    <h2 style="color: red";> Checking Even and Odd</h2>
    <form method ="post"style="color: blue";>
    Enter Your Number:
    <input type ="Number" name="num" required >
    <input type ="Submit" name="check" value="check">
    </form>


    <?php
    if (isset ($_POST ['check'])){
        $num= $_POST['num'];
        if ($num%2==0){
            echo "<h3> Number is even. </h3>";

        }
        else{
            echo"<h3> Number is odd. </h3>";
        }
    }

    
    ?>
</body>
</html>