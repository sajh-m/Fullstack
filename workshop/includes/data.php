<?php
// Course data (Week 2 array, now with an id for linking).
// "category" holds Level, Length and Modules.
$courses = [
  [
    "id" => 1,
    "title" => "HTML Fundamentals",
    "description" => "Learn the structure of the web: elements, attributes, semantic tags and forms.",
    "image" => "images/html.svg",
    "alt" => "Orange illustration of HTML code brackets",
    "link" => "https://developer.mozilla.org/en-US/docs/Learn/HTML",
    "category" => ["Level" => "Beginner", "Length" => "4 weeks", "Modules" => 8]
  ],
  [
    "id" => 2,
    "title" => "CSS Layouts",
    "description" => "Style pages with Flexbox, Grid, responsive design and media queries.",
    "image" => "images/css.svg",
    "alt" => "Blue and purple illustration of a page layout made of boxes",
    "link" => "https://developer.mozilla.org/en-US/docs/Learn/CSS",
    "category" => ["Level" => "Intermediate", "Length" => "5 weeks", "Modules" => 10]
  ],
  [
    "id" => 3,
    "title" => "Web Foundations",
    "description" => "Understand how the internet, browsers, servers and HTTP work together.",
    "image" => "images/js.svg",
    "alt" => "Green and yellow illustration of a globe representing the web",
    "link" => "https://developer.mozilla.org/en-US/docs/Learn/Getting_started_with_the_web",
    "category" => ["Level" => "Beginner", "Length" => "3 weeks", "Modules" => 6]
  ],
  [
    "id" => 4,
    "title" => "PHP Basics",
    "description" => "Write your first server-side code with variables, arrays, loops and functions.",
    "image" => "images/php.svg",
    "alt" => "Purple illustration with the PHP opening tag",
    "link" => "https://www.php.net/manual/en/getting-started.php",
    "category" => ["Level" => "Intermediate", "Length" => "6 weeks", "Modules" => 12]
  ]
];

// YouTube resources for the Multimedia section (course_id matches a course above)
$videos = [
  ["course_id" => 1, "title" => "Learn HTML - Full Tutorial for Beginners", "channel" => "freeCodeCamp.org", "youtube_id" => "kUMe1FH4CHE", "length" => "4h 07m"],
  ["course_id" => 2, "title" => "CSS Full Course - Includes Flexbox and CSS Grid Tutorials", "channel" => "freeCodeCamp.org", "youtube_id" => "ieTHC78giGQ", "length" => "1h 26m"],
  ["course_id" => 3, "title" => "The Internet: Crash Course Computer Science #29", "channel" => "CrashCourse", "youtube_id" => "AEaKrq3SpW8", "length" => "12 min"],
  ["course_id" => 4, "title" => "PHP Programming Language Tutorial - Full Course", "channel" => "freeCodeCamp.org", "youtube_id" => "OK_JCtrrv-c", "length" => "4h 37m"]
];
