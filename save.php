<?php
$file = 'attendance.json';
$data = json_decode(file_get_contents($file), true) ?? [];
$input = json_decode(file_get_contents("php://input"), true);

$today = date('Y-m-d');
$now   = time();

/**
 * AUTO CLOSE PREVIOUS DAY
 */
if (!empty($data)) {
    $lastIndex = count($data) - 1;
    $last      = &$data[$lastIndex];

    if ($last['time_out'] === null && $last['date'] !== $today) {
        // close at 23:59 of that date
        $closeTime               = strtotime($last['date'] . ' 23:59:00');
        $last['time_out']        = $closeTime;
        $last['working_minutes'] =
            round(($closeTime - $last['time_in']) / 60);
    }
}

/**
 * TIME IN
 */
if ($input['action'] === 'time_in') {

    // prevent double time-in same day
    if (!empty($data)) {
        $last = end($data);
        if ($last['date'] === $today && $last['time_out'] === null) {
            echo json_encode($data);
            exit;
        }
    }

    $data[] = [
        'date'            => $today,
        'time_in'         => $now,
        'time_out'        => null,
        'working_minutes' => 0,
    ];
}

/**
 * TIME OUT
 */
if ($input['action'] === 'time_out') {
    $lastIndex = count($data) - 1;

    if ($lastIndex >= 0 && $data[$lastIndex]['time_out'] === null) {
        $data[$lastIndex]['time_out']        = $now;
        $data[$lastIndex]['working_minutes'] =
            round(($now - $data[$lastIndex]['time_in']) / 60);
    }
}

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
echo json_encode($data);
