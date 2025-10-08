<?php
$firstname = "Kehinde";
$lastname = "Ayokunle";


echo $firstname. " ".$lastname;

$fullname = $firstname . " ". $lastname;

$length = strlen($fullname);
echo "<br>";
$a = 3;
$b = 5;
$b %= $a;

echo $b;


?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p style= "margin-top:50px; color:red">
        <span style="color:blue;">
             my full name is 
             
             <?=
                 strtoupper($fullname)
             ?>
        </span>
        <?= $length?>
    </p>
</body>
</html>