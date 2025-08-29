<h1>array paring</h1>
<?php
   $array = [1,2,3,4,5,6,7];

   $pairs = [];
   $usedIndexes = [];

   for ($i=0; $i < count ($array); $i++){
    if (!in_array($i, $usedIndexes) && ($i +2) < count($array)){
        $pairs[] = [$array[$i], $array[$i + 2]];
        $usedIndexes[] = $i;
        $usedIndexes[] = $i +2;
    }
   }

   $unpaired = null;
   for ($i = 0; $i < count($array); $i++){
    if (!in_array($i, $usedIndexes)){
        $unpaired = $array[$i];
        break;
    }

   }
   echo "Pairs:<br>";
   foreach ($pairs as $pair) {
    echo "(". $pair[0] ."," . $pair[1] . ")<br>";
   }
   echo "<br>Unpaired element: " . $unpaired;
?>