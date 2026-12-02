<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Belajar PHP</title>
</head>
 <body>
      <?php echo "Hello World"; ?>

      <?php 

      	 $a = 10;
         $b = 2;
         $c = $a + $b;
         $eko = "Eko adalah makhluk Hidup"

      	echo "<br> hasilnya adalah $c"; 
        echo "<br> $eko";
      ?>

      <?php

      	$umur = 16;
      	if ($umur >= 30) {
      		echo "<br>Eko Sudah Tua";
      	}elseif ($umur >= 17) {
      		echo "<br>Eko Sudah Remaja";
      	}else{
      		echo "<br>Eko Bocil"
      	}
      ?>

      <?php

      	$eko= "Laki-Laki"

      	if($eko == "Laki-Laki") {
      		echo "<br>Eko Adalah Lanang";
      	}else{
      		echo "<br>Eko Adalah Anomali";
      	}

 </body> 
</html>