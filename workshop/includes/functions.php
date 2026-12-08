<?php

// Escapes text before it is printed in HTML
function e($text) {
  return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Formats a number of weeks as text: 1 -> "1 week", 6 -> "6 weeks"
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level (e.g. "Beginner")
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// Returns the list of different levels found in the courses
function getLevels($courses) {
  return array_values(array_unique(
    array_map(fn($course) => $course["category"]["Level"], $courses)
  ));
}

// Adds up all the course lengths and returns a number of weeks
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}

// Finds one course by its id (or null)
function findCourse($courses, $id) {
  foreach ($courses as $course) {
    if ($course["id"] === $id) return $course;
  }
  return null;
}
