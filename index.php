<?php

$marks = 85;

$grade = (int)($marks / 10);

switch($grade)
{
    case 10:
    case 9:
    case 8:
        echo "Grade: A";
    break;

    case 7:
        echo "Grade: B";
    break;

    case 6:
        echo "Grade: C";
    break;

    case 5:
        echo "Grade: D";
    break;

    default:
        echo "Grade: Fail";
    break;
}
?>
