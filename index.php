<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Start</title>
</head>
<body>
    <div class="container">
        This is My PHP file.
        <br>
        Today My task is About variables.
        <div class="variables">
            <?php
            $variable1 = 20;
            $variable2 = 30;
            echo $variable1; 
            echo $variable2; 
/*         Sum of these is =
 */        echo $variable1 + $variable2;
 echo "<br>";
 // Operators in Php
//  Arithmetic Operators
echo "--> Arithemetic operators";
echo "The value of variable1 + variable2 is =";
echo $variable1 + $variable2;
echo "<br>";
echo "The value of variable1 - variable2 is =";
echo $variable1 - $variable2;
echo "<br>";
echo "The value of variable1 * variable2 is =";
echo $variable1 * $variable2;
echo "<br>";
echo "The value of variable1 / variable2 is =";
echo $variable1 / $variable2;
echo "<br>";


// Assignment Operators
Echo "--> Assignment Operators";
Echo "<br>";
 $newVar = $variable1;
 $newVar +=1;
 echo "the value of new variable is ";
echo $newVar;
echo "<br>";
 //comparisson Operators
 //Increment/decrement Operators
 //Logical Operators  
            ?>
        </div>
    </div>
</body>
</html>