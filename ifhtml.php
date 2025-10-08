<?php

// https://localhost/php/tutorial/ifhtml.php
// https://localhost/php/tutorial/ifhtml.php?number_1=&number_2=
// https://localhost/php/tutorial/ifhtml.php?number_1=20&number_2=89
// $_POST // ARE USED TO GET DATA ENCRYPTED
// $_GET // ARE USED TO GET DATA FROM THE URL 

// if(isset($_POST['submit'])){
//     // echo "<pre>";
//     // var_dump($_POST); 

//     // exit();

//     $a = $_POST['number_1'];
//     $b = $_POST['number_2'];
//     $operator = $_POST['operator'];

//     if($operator == '+'){
//         $sum = $a + $b;
//     }elseif($operator == '-'){
//         $sum = $a - $b;
//     }elseif($operator == '*'){
//         $sum = $a * $b;
//     }elseif($operator == '/'){
//         $sum = $a / $b;
//     }

//     // echo "a = ".$a. "<br> B = ".$b;

//     // $sum = $a + $b;

//     // echo $sum;
//     // exit();
// }

if(isset($_POST['add'])){
    $a = $_POST['number_1'];
    $b = $_POST['number_2'];

    $sum = $a + $b;
}
if(isset($_POST['minus'])){
    $a = $_POST['number_1'];
    $b = $_POST['number_2'];

    $sum = $a - $b;
}
if(isset($_POST['multiply'])){
    $a = $_POST['number_1'];
    $b = $_POST['number_2'];

    $sum = $a * $b;
}
if(isset($_POST['divide'])){
    $a = $_POST['number_1'];
    $b = $_POST['number_2'];

    $sum = $a / $b;
}




?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body{
            background-color:black;
            color:white
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <form action="" method="post">
        <div class="form-group">
            <label for="">Number 1</label>
            <input type="number" name="number_1" class="form-control">
        </div>
        <div class="form-group mb-2">
            <label for="">Number 2</label><br>
            <input type="number" name="number_2" class="form-control">
        </div>
        <div class="form-group mb-2">
            <label for="">Operator (+,-,*,/)</label><br>
            <input type="text" name="operator" class="form-control">
        </div>


        <div class="form-group">
            <button class="btn btn-primary" type="submit" name="add">Add</button>
            <button class="btn btn-primary" type="submit" name="minus">Minus</button>
            <button class="btn btn-primary" type="submit" name="multiply">Multiply</button>
            <button class="btn btn-primary" type="submit" name="divide">Divide</button>
        </div>
    </form>

    <p style="color:green;">ANSWER = <?=$sum?></p>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>


