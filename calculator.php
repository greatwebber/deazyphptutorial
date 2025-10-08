<?php

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>


    <style>

        .container{
            width: 100px;
            background-color:black;
            padding: 15px;

        }

       

        .cal_input{
            width: 100%;
            background-color:yellow;
            border:none;
            border-radius:2px;

        }

        .btn_cal{
             width: 20px;
            background-color: white;
            color:black;
            text-align:center;
            border-radius:2px
        }

        .btn_primary{
            background-color:blue !important;
            color:white !important
        }
    </style>
</head>
<body>
    
    <div class="container">
        <form action="">
            <table width="">
                <tr>
                    <td colspan="4">
                        <input type="text" class="cal_input">
                    </td>
                </tr>

                <tr>
                    <td class="btn_cal" id="c">C</td>
                    <td class="btn_cal btn_primary">/</td>
                    <td class="btn_cal btn_primary">*</td>
                    <td class="btn_cal btn_primary">-</td>
                </tr>
                <tr>
                    <td class="btn_cal">7</td>
                    <td class="btn_cal">8</td>
                    <td class="btn_cal">9</td>
                    <td class="btn_cal btn_primary">+</td>
                </tr>
                <tr>
                    <td class="btn_cal">4</td>
                    <td class="btn_cal">5</td>
                    <td class="btn_cal">6</td>
                    <td class="btn_cal" rowspan="3">=</td>
                </tr>

                <tr>
                    <td class="btn_cal">1</td>
                    <td class="btn_cal">2</td>
                    <td class="btn_cal">3</td>
                 
                </tr>
                <tr>
                    <td class="btn_cal">0</td>
                    <td class="btn_cal">.</td>
               

                </tr>
            </table>
        </form>
    </div>

    <script>
       console.log( document.getElementById('c').value() )
    </script>
</body>
</html>