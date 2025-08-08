<?php 
$a= $_POST["a"];
$b= $_POST["b"];
$c= $_POST["c"];
$d= $_POST["d"];
$e= $_POST["e"];
$f= $_POST["f"];
$first= $_POST["operation-first"];
$second =  $_POST["operation-second"];function exchangeEqualFirst($first,$b){
  if ($first=="+"){
    return $b;
  }else{
    return -$b;
  }
}

function exchangeEqualSecond($second,$d){
  if($second=="+"){
    return $d;
  }else{
    return -$d;
  }
}

function calculateX($D,$X){
  return $X/$D;
}

function calculateY($D,$Y){
  return $Y/$D;
}

function judgeCalculate($D){
  if($D=="0"){
    return "0";
  }else{
    return "1";
  }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>簡易電卓</title>
  <link rel="stylesheet" href="stylesheet.css">
</head>
<body>
  <?php 
    $newb = exchangeEqualFirst($first,$b);
    $newd = exchangeEqualSecond($second,$d);
    $D= $a*$newd-$newb*$c;
    $X= $e*$newd-$newb*$f;
    $Y= $a*$f-$c*$e;
    $judge = judgeCalculate($D);
  ?>
  <h2>
    <?php if($judge=="0"){
      echo "この連立方程式は解が一意に定りません";
      exit;
    }
    ?>
  </h2>
  <?php
    $answerX= calculateX($D,$X);
    $answerY= calculateY($D,$Y);  
  ?>
  <h2>結果はX=<?php echo $answerX ?>,Y=<?php echo $answerY ?>です！</h2>
  <a href="index.php">もう一度計算してみる！</a>
</body>
</html>
