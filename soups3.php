<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>NO soupp for you!</title>
</head>
<h1>Mmmmm. soup </h1>
<body>
<?php // Script 7.3 - soups3.php
/* This script creates and prints out an array. */

ini_set('display_errors', 1);//let me learn from my mistakes
error_reporting(E_ALL); //show me all the possible problems!

//creathe the array:
$soups= [
	'Monday' => 'Clam chowder',
	'Tuesday' => 'White Chicken Chili',
	'Wednesday' => 'Vegetarian',
	'Thrusday' => 'Posole',
	'Friday' => 'Mole',
	'Saturday' => 'Caldo',
	'Sunday' => 'Albodigas',
];

//print each key and balue in the arry:
foreach ($soups as $day => $soup) {
	print "<p>$day: $soup</p>\n";
}

?>
</body>
</html>