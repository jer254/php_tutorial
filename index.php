<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP tutorial</title>
</head>
<body>
    
    <?php
$first_name = 'Jeremiah';
$age=65;
$grade=8.76;
$isBaptized = true;

$num1 = 10;
$num2 = 20;
echo "My name is $first_name and my age is $age .I got a mean score of $grade and my baptism is $isBaptized";

echo '<br>'.'hello '. $first_name;

$result = $num1 + $num2;

echo "The sum is $result";
    ?>
</body>
</html>