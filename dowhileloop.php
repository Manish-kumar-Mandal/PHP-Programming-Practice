<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Number do-while loop</title>
</head>
<body>
    <h2 style="color: red";> Enter the number you want to required</h2>
    <form method ="post"style="color: blue";>
    Enter Your Number:
    <input type ="Number" name="num" required >
    <input type ="Submit" name="check" value="check">
    </form>

    
    <?php
    if (isset ($_POST ['check'])){
        $num= $_POST['num'];
        $i=1;
        do{
            echo "Number: ", $i . "<br>";
            $i++;

        }while($i<=$num);
    }
    
    ?>

</body>
</html>