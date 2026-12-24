<?php

// Turns a number into text: 6 -> "6 weeks", 1 -> "1 week"
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses that match one level
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// Builds a list of lines like "Web Development Basics (6 weeks)"
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
    $courses
  );
}

// Adds up all the course lengths and returns one number
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}
