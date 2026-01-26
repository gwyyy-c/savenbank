<?php

echo "TERMINAL OUTPUT - PHP \n \n";

// DATA TYPES
echo "======================= \n";
echo "DATA TYPES\n";
echo "======================= \n";

$string_var = "Gwyneth Cataylo";
$integer_var = 42;
$float_var = 3.14159;
$boolean_var = true;
$array_var = [1, 2, 3, 4, 5];
$null_var = null;

echo "String: $string_var \n";
echo "Integer: $integer_var \n";
echo "Float: $float_var \n";
echo "Boolean: ($boolean_var ? 'true' : 'false') \n";
echo "Array: [" . implode(", ", $array_var) . "] \n";
echo "Null: null \n";

// STRING
echo "======================= \n";
echo "STRING \n";
echo "======================= \n";

$sample_text = "PHP";
$text2 = "INTRODUCTION";
$message = $sample_text . " " . $text2; 

echo "Text: '$sample_text'\n";
echo "Lenght:" .strlen($sample_text) . "\n";
echo "Uppercase: " . strtoupper($sample_text) . "\n";
echo "Lowercase: " . strtolower($sample_text) . "\n";
echo "Position of 'PHP': " . strpos($sample_text, "PHP") . "\n";
echo "Concantenate: '$message' \n";
echo "Slicing: " . substr($sample_text, 0, 5) . "\n";

//OPERATORS
echo "=======================\n";
echo "OPERATORS \n";
echo "=======================\n";
$a = 20;
$b = 4;
echo "Arithmetic Operators \n";
echo "  Addition: $a + $b = " . ($a + $b) . "\n";
echo "  Subtraction: $a - $b = " . ($a - $b) . "\n";
echo "  Multiplication: $a * $b = " . ($a * $b) . "\n";
echo "  Division: $a / $b = " . ($a / $b) . "\n";
echo "  Modulus: $a % $b = " . ($a % $b) . "\n";
echo "  Exponentiation: $a ** $b = " . ($a ** $b) . "\n \n";

// Comparison operators
echo "  $a == $b: " . ($a == $b ? 'true' : 'false') . "\n";
echo "  $a != $b: " . ($a != $b ? 'true' : 'false') . "\n";
echo "  $a > $b: " . ($a > $b ? 'true' : 'false') . "\n";
echo "  $a < $b: " . ($a < $b ? 'true' : 'false') . "\n";
echo "  $a >= $b: " . ($a >= $b ? 'true' : 'false') . "\n";
echo "  $a <= $b: " . ($a <= $b ? 'true' : 'false') . "\n \n";

// Logical operators
$x = true;
$y = false;
echo "  true && false: " . ($x && $y ? 'true' : 'false') . "\n";
echo "  true || false: " . ($x || $y ? 'true' : 'false') . "\n";
echo "  !true: " . (!$x ? 'true' : 'false') . "\n\n";


//CONDITIONALS
echo "======================= \n";
echo "CONDITIONALS \n";
echo "======================= \n";
$grade = 80;
echo "Score: $grade\n";

// If-Else Conditions
if ($grade >= 95) {
    echo "Grade: 4.0 (Excellent!)\n";
} elseif ($grade <= 94 && $grade >=91) {
    echo "Grade: 3.5 (Very Good!)\n";
} elseif ($grade <=90 && $grade >=87) {
    echo "Grade: 3.0 (Good)\n";
} elseif ($grade <=86 && $grade >=83) {
    echo "Grade: 2.5 (Above Satisfactory)\n";
} elseif ($grade <=82 && $grade >=79) {
    echo "Grade: 2.0 (Satisfactory)\n";
} elseif ($grade <=78 && $grade >=75) {
    echo "Grade: 1.5 (Fair)\n";
} elseif ($grade <=74 && $grade >=70) {
    echo "Grade: 1.0 (Pass)\n";
} elseif ($grade <70) {
    echo "Grade: R (Repeat)\n";
} else {
    echo "Grade: 0.0(Failed)\n";
}

// Ternary operator
$age = 20;
$status = ($age >= 18) ? "Adult" : "Minor";
echo "\nAge: $age -> Status: $status\n";

// Switch statement
$day = "Monday";
echo "\nDay: $day\n";
switch ($day) {
    case "Monday":
        echo "Start of the work week!\n";
        break;
    case "Friday":
        echo "Almost weekend!\n";
        break;
    case "Saturday":
    case "Sunday":
        echo "Weekend!\n";
        break;
    default:
        echo "Midweek day\n";

}

// LOOPS
echo "\n";
echo "======================= \n";
echo "LOOPS\n";
echo "======================= \n \n";

// For loop
echo "For loop (1-5):\n";
for ($i = 0; $i <= 5; $i++) {
    echo "  Iteration $i\n";
    break;
}

echo "For loop (10-1):\n";
for ($i = 1; $i <= 10; --$i) {
    echo "  Decrement $i\n";
    break;
}

// While loop
echo "\nWhile loop (countdown from 5):\n";
$count = 5;
while ($count > 0) {
    echo "  Count: $count\n";
    $count--;
    continue;

}

// Do-while loop
echo "\nDo-While loop:\n";
$num = 1;
do {
    echo "  Number: $num\n";
    $num++;
} while ($num <= 3); 

// Foreach loop with array
echo "\nForeach loop with indexed array:\n";
$breads = ["Croissant", "Bagel", "Pandesal", "Sourdough", "Spanish Bread"];
foreach ($breads as $index => $bread) {
    echo "  [$index] $bread\n";
}



?>

