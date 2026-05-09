// wirte a code to reverse a string in php whithout using strrev function.
// write a code of php to sort an assocuative array by values in decending order maniting the ey val

<?php
// Function to reverse a string without using strrev
function reverseString($str) {
    $reversed = '';
    for ($i = strlen($str) - 1; $i >= 0; $i--) {
        $reversed .= $str[$i];
    }
    return $reversed;
}

// Function to sort an associative array by values in descending order maintaining the key-value pairs
function sortArrayDescending($array) {
    arsort($array);
    return $array;
}
// Example usage
$string = "Hello, World!";
$reversedString = reverseString($string);
echo "Reversed String: " . $reversedString . "\n";
$assocArray = array("a" => 3, "b" => 1, "c" => 2);
$sortedArray = sortArrayDescending($assocArray);
echo "Sorted Array: \n";
print_r($sortedArray);

?>