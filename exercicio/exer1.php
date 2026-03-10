<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio02</title>
</head>
<body>

    <center><h1>calculo de média</h1></center>
    <?php
        
        $nota1 = 10;
        $nota2 = 6;
        $nota3 = 10;
        $nota4 = 8;
        $media =  $nota1+  +$nota2  +$nota3  + $nota4 /4;
         

        echo "situação academica: <br/>" ;  
        if($media>=7){
            echo "aprovado";
        }
        elseif($media<7)
            echo "recuperação";
        else{
            echo "Aprovado";
        }





    ?>
</body>
</html>