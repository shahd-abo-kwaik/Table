<?php
// Second assignment – web programming_2
// Name : shahd abo kwaik 
// Id :  220222413

//  Constant
const MESSAGE = "Hello World";

//  Math functions demo
$neg = -15.7;
$absVal   = abs($neg);        
$rounded  = round($neg);      
$piValue  = pi();             
$minValue = min([3, 10, -2, 9]);

// Print directory and full file path
$dir   = __DIR__;
$full  = __FILE__;

// Two int variables + operators
$a = 12;
$b = 5;

// Arithmetic
$add = $a + $b;
$sub = $a - $b;
$mul = $a * $b;
$div = $a / $b;   
$mod = $a % $b;    

// Comparison
$eq  = ($a == $b);
$neq = ($a != $b);
$gt  = ($a > $b);
$lt  = ($a < $b);
$ge  = ($a >= $b);
$le  = ($a <= $b);

// Increment / Decrement 
$preIncA = ++$a;   
$postDecB = $b--;  

//  String variable + length check
$str = "webprog";
$msg = (strlen($str) >= 7) ? "accepted value" : "rejected value";

// Indexed array
$idx = [7, 2, 11, 4];
$idx_print_before = implode(", ", $idx);
sort($idx);  // sort ascending modifies in-place
$idx_print_after  = implode(", ", $idx);

// Associative array
$assoc = [
    "name"  => "Alice",
    "city"  => "Gaza",
    "score" => 95
];
$assoc_values = implode(", ", array_values($assoc));

// Build "key: value" lines
$assoc_kv_lines = [];
foreach ($assoc as $k => $v) {
    $assoc_kv_lines[] = "$k: $v";
}
$assoc_kv_text = implode(" | ", $assoc_kv_lines);

// Function: return true if number is even, else false
function isEven(int $n): bool {
    return $n % 2 === 0;
}

// -------- Output (منسق بشكل بسيط) --------
echo "<h2>Second assignment – web programming_2</h2>";

echo "<h3>Constant</h3>";
echo "MESSAGE: " . MESSAGE . "<br>";

echo "<h3>Math functions</h3>";
echo "abs(-15.7) = $absVal<br>";
echo "round(-15.7) = $rounded<br>";
echo "pi() = $piValue<br>";
echo "min(3,10,-2,9) = $minValue<br>";

echo "<h3>Paths</h3>";
echo "Directory: $dir<br>";
echo "Full file path: $full<br>";

echo "<h3>Arithmetic / Comparison / Inc/Dec</h3>";
echo "a+b=$add, a-b=$sub, a*b=$mul, a/b=$div, a% b=$mod<br>";
echo "a==b? " . ($eq?'true':'false') . " | a!=b? " . ($neq?'true':'false') .
     " | a>b? " . ($gt?'true':'false') . " | a<b? " . ($lt?'true':'false') .
     " | a>=b? " . ($ge?'true':'false') . " | a<=b? " . ($le?'true':'false') . "<br>";
echo "++a = $preIncA | b-- (returned $postDecB, now b=$b)<br>";

echo "<h3>String length check</h3>";
echo "String: '$str' => $msg<br>";

echo "<h3>Indexed array</h3>";
echo "Before sort: [$idx_print_before]<br>";
echo "After sort:  [$idx_print_after]<br>";

echo "<h3>Associative array</h3>";
echo "Values only: $assoc_values<br>";
echo "Keys & Values: $assoc_kv_text<br>";

echo "<h3>isEven()</h3>";
echo "isEven(10)? " . (isEven(10)?'true':'false') . "<br>";
echo "isEven(7)? "  . (isEven(7)?'true':'false')  . "<br>";
