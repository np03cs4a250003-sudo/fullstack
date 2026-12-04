<?php

function formatDuration($weeks) {
    if ($weeks == 1) {
        return "1 week";
    } else {
        return $weeks . " weeks";
    }
}

function getCoursesByLevel($courses, $level) {
    $result = [];

    foreach ($courses as $course) {
        if ($course["category"]["Level"] == $level) {
            $result[] = $course;
        }
    }

    return $result;
}

function getCourseSummaries($courses) {
    $result = [];

    foreach ($courses as $course) {
        $result[] = $course["title"] . " (" . $course["category"]["Length"] . ")";
    }

    return $result;
}

function getTotalWeeks($courses) {
    $total = 0;

    foreach ($courses as $course) {
        $total += (int)$course["category"]["Length"];
    }

    return $total;
}

?>