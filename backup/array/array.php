<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $arr = [88,24,34,88,59,5,1,145,2,12,1];

    $asc = $arr;
    for ($i = 0; $i < count($asc) - 1; $i++){
        for ($j = $i + 1; $j < count($asc); $j++){
            if ($asc[$i]> $asc [$j]) {
                $temp = $asc[$i];
                $asc[$i] = $asc[$j];
                $asc[$j] = $temp;
            }
        }
    }

    echo "Ascending Order: ";
    for ($i=0; $i < count($asc); $i++){
        echo $asc[$i] . "";
    }
    echo "<br>";

    $desc = $arr;
    for ($i = 0; $i < count($desc) - 1; $i++){
        for ($j = $i + 1; $j < count($desc); $j++){
            if ($desc[$i] < $desc[$j]){
                $temp = $desc[$i];
                $desc[$i] = $desc[$j];
                $desc[$j] = $temp;
            }
        }
    }

    echo "Descending Order: ";
    for ($i =0; $i < count($desc); $i++){
        echo $desc[$i]. "";
    }
    echo "<br>";
    
      $uniqueArr = [];
      $duplicates = [];

      for ($i = 0; $i < count($arr); $i++){
        $found = false;
        for ($j =0; $j < count($uniqueArr); $j++){
            if ($arr[$i] === $uniqueArr[$j]){
                $found = true;
                break;
            }
        }
        if ($found){
            $alreadyAdded = false;
            for ($k =0; $k < count($duplicates); $k++){
                if ($arr[$i]=== $duplicates[$k]){
                    $alreadyAdded = true;
                    break;
                }
            }
            if (!$alreadyAdded){
                $duplicates[] = $arr[$i];
            }
        } else{
            $uniqueArr[] = $arr[$i];
        }
      }

      echo "Array after removing duplicates:";
      for ($i=0; $i < count($uniqueArr); $i++){
        echo $uniqueArr[$i] . "";
      }
      echo "<br>";

      echo "removed duplicate values: ";
      for ($i = 0; $i < count($duplicates); $i++){
        echo $duplicates[$i],"";
      } 
      echo "<br>";

      $uniqueOnly = [];

      for ($i =0; $i< count($arr); $i++) {
          $count=0;
          for ($j = 0; $j < count($arr); $j++){
            if ($arr[$i]=== $arr[$j]) {
                $count++;
            }
          }
          if ($count === 1){
            $uniqueOnly[] = $arr[$i];
          }
      }
      echo "Unique values (only appear once): ";
      for ($i = 0; $i< count($uniqueOnly); $i++){
        echo $uniqueOnly[$i] . "";
      }
    ?>
</body>
</html>