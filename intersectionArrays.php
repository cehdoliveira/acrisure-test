<?php

function intersectionArrays($array1, $array2)
{
    return array_values(array_intersect($array1, $array2));
}
