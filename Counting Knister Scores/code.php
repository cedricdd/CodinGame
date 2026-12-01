<?php

function checkLine(array $line): int {
    $minV = min($line);
    $maxV = max($line);

    $occ = array_fill(2, 11, 0);
    foreach($line as $value) $occ[$value]++; 
    $occ = array_filter($occ);

    $minO = min($occ);
    $maxO = max($occ);
    $countO = count($occ);

    //Straight
    if($countO == 5 && $maxV - $minV == 4) {
        if($maxV <= 6 || $minV >= 8) return 12;
        else return 8;
    } //Five of a kind
    elseif($maxO == 5) return 10;
    //Four of a kind
    elseif($maxO == 4) return 6;
    //Full house
    elseif($countO == 2) return 8;
    //Three of a kind
    elseif($maxO == 3) return 3;
    //Two pairs
    elseif($countO == 3) return 3;
    //Pair
    elseif($maxO == 2) return 1;

    return 0;
}

$score = 0;

for ($y = 0; $y < 5; ++$y) {
    $values = array_map('intval', explode(" ", fgets(STDIN)));

    error_log(implode("-", array_map(function($value) {
        return str_pad($value, 2, "0", STR_PAD_LEFT);
    }, $values)));

    foreach($values as $x => $value) {
        $rows[$y][] = $value;
        $cols[$x][] = $value;
        if($x == $y) $diagonals[0][] = $value;
        if($x == 4 - $y) $diagonals[1][] = $value;
    }
}


//Rows
foreach($rows as $row) $score += checkLine($row);
//Cols
foreach($cols as $col) $score += checkLine($col);
//Diagonals
foreach($diagonals as $diagonal) $score += checkLine($diagonal) * 2;

echo $score . PHP_EOL;
