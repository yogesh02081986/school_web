<?php
$schoolName = 'Green Valley Public School';
$today = date('l, d M Y');

$menuItems = [
    'index.php' => 'Home',
    'about.php' => 'About Us',
    'functions.php' => 'Functions',
    'timetable.php' => 'Time Table',
    'contact.php' => 'Contact Us',
];

$schoolFunctions = [
    ['title' => 'Morning Assembly', 'description' => 'Daily gathering with prayer, school updates, and thought for the day.'],
    ['title' => 'Science Exhibition', 'description' => 'Students present models and projects based on practical learning.'],
    ['title' => 'Sports Day', 'description' => 'Track and field events that build confidence, fitness, and teamwork.'],
    ['title' => 'Cultural Fest', 'description' => 'Dance, drama, and music performances to celebrate creativity.'],
];

$timeTable = [
    ['time' => '08:30 - 09:15', 'subject' => 'English'],
    ['time' => '09:15 - 10:00', 'subject' => 'Mathematics'],
    ['time' => '10:00 - 10:45', 'subject' => 'Science'],
    ['time' => '10:45 - 11:00', 'subject' => 'Break'],
    ['time' => '11:00 - 11:45', 'subject' => 'Social Studies'],
    ['time' => '11:45 - 12:30', 'subject' => 'Computer Science'],
    ['time' => '12:30 - 01:15', 'subject' => 'Physical Education'],
];
