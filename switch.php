<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Switch statements</title>
</head>
<body>
    <h2 style="color: red";> Days Switch statements</h2>
    <form method ="post"style="color: blue";>
    Enter Your Number:
    <input type ="Number" name="day" required >
    <input type ="Submit" name="check" value="check">
    </form>


    <?php
    if (isset ($_POST ['check'])){
        $day= $_POST['day']; 
        switch($day){
                case 1:
                echo "<h3>Monday</h3>";
                break;
            case 2:
                echo "<h3>Tuesday</h3>";
                break;
            case 3:
                echo "<h3>Wednesday</h3>";
                break;
            case 4:
                echo "<h3>Thursday</h3>";
                break;
            case 5:
                echo "<h3>Friday</h3>";
                break;
            case 6:
                echo "<h3>Saturday</h3>";
                break;
            case 7:
                echo "<h3>Sunday</h3>";
                break;
            default:
                echo "<h3>Invalid Number! Please enter a number between 1 and 7.</h3>";
                break;
        }
    }
    ?>
    
</body>
</html>