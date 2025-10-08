<?php

if(isset($_GET['submit_get_form'])){

    $first_name = $_GET['first_name'];
    $last_name = $_GET['last_name'];

}

if(isset($_POST['submit_post_form'])){
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
}

if(isset($_POST['submit_post_plus'])){
    $first_num = $_POST['first_num'];
    $second_number = $_POST['second_number'];

    $answer = $first_num + $second_number;
    $is_answer = true;
}

if(isset($_POST['submit_post_minus'])){
    $first_num = $_POST['first_num'];
    $second_number = $_POST['second_number'];

    $answer = $first_num - $second_number;
    $is_answer = true;
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
</head>
<body>
    
   <div>
        <form action="" method="GET">
            <input type="text" name="first_name"><br>
            <input type="text" name="last_name"><br>
            <input type="submit" name="submit_get_form" value="Submit">
   
        </form>
   </div>


    <div>
        <form action="" method="POST">
            <input type="text" name="first_name"><br>
            <input type="text" name="last_name"><br>
            <input type="submit" name="submit_post_form" value="Submit">

        </form>
   </div>

      <div>
        <form action="" method="POST">
            <input type="number" name="first_num"><br>
            <input type="number" name="second_number"><br>
            <input type="submit" name="submit_post_plus" value="+">
            <input type="submit" name="submit_post_minus" value="-">
            <input type="submit" name="submit_post_divide" value="/">
            <input type="submit" name="submit_post_mul" value="*">

        </form>
   </div>

   <?php
        if($is_answer){
    ?>

    
    <p>Answer = <?=$answer?></p>


    <?php
        }
    ?>

  <?php
    if(isset($_GET['submit_get_form']) || isset($_POST['submit_post_form'])){
    ?>

   <P>
    my first name = <span style="color:red"><?=$first_name?></span>
   </P>




   <?php
    }
    ?>

    



</body>
</html>