<?php
$num = readline();
$arr = [];
for($i=0;$i<$num;$i++) $arr[] = str_split(readline());
$winner = 0;
for($i=0;$i<$num;$i++){
    $win = $arr[$i][0];
    for($j=0;$j<$num;$j++) if($arr[$i][$j]!=$win) $win = "?";
    if($win=="X") $winner++;
    if($win=="O") $winner--;
}
for($i=0;$i<$num;$i++){
    $win = $arr[0][$i];
    for($j=0;$j<$num;$j++) if($arr[$j][$i]!=$win) $win = "?";
    if($win=="X") $winner++;
    if($win=="O") $winner--;
}
$win = $arr[0][0];
for($i=0;$i<$num;$i++) if($win!==$arr[$i][$i])$win = "?";
if($win=="X") $winner++;
if($win=="O") $winner--;
$win = $arr[$num-1][$num-1];
for($i=$num-1;$i>=0;$i--) if($win!==$arr[$i][$num-$i-1])$win = "?";
if($win=="X") $winner++;
if($win=="O") $winner--;
if($winner>0) echo "X";
else if($winner<0) echo "O";
else echo "?";