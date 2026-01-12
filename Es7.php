<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form >
        Nome: <input type='text' name='nome'>
        <input type='submit' value='login'>
    </form>

    <?php
        // echo $_SERVER['PHP_SELF'];

        $nome=$_REQUEST['nome'];
        
        if(empty($nome)){
            echo 'nessun nome';
        }else{
            echo $nome;
        }
    ?>
</body>
</html>