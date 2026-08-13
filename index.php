<?php

// My nickname: Jis
/*
Name: Jisecca Anigan
Age: 20
Address: Malolos, Bulacan
Hobbies: Watching movies and listening to music
Dream Job: Software Developer
Course: Associate in Computer Technology
School: Bulacan Polytechnic College
*/

// Associative Array
$me = [
    "name" => "Jisecca Anigan",
    "age" => 20,
    "address" => "Malolos, Bulacan",
    "hobbies" => "Watching movies and listening to music",
    "dream_job" => "Software Developer",
    "course" => "Associate in Computer Technology",
    "school" => "Bulacan Polytechnic College"
];

// Using echo
echo "<h1>My Personal Information</h1>";

echo "<p><strong>Name:</strong> " . $me["name"] . "</p>";
echo "<p><strong>Age:</strong> " . $me["age"] . "</p>";
echo "<p><strong>Address:</strong> " . $me["address"] . "</p>";
echo "<p><strong>Hobbies:</strong> " . $me["hobbies"] . "</p>";
echo "<p><strong>Dream Job:</strong> " . $me["dream_job"] . "</p>";
echo "<p><strong>Course:</strong> " . $me["course"] . "</p>";
echo "<p><strong>School:</strong> " . $me["school"] . "</p>";

// Using print and concatenation operator
print "<h2>I am " . $me["name"] . ", a " 
    . $me["course"] . " student of " 
    . $me["school"] . ".</h2>";

?>
