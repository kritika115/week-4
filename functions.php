<?php

// Format a number of weeks as "1 week" or "6 weeks".
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Return only courses that match the requested level.
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Create a short title-and-duration summary for each course.
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );
}

// Add the number of weeks for all courses.
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}

?>
