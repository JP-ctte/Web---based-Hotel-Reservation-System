<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="/cisco1.0/intern/calendar.css">
    <title>Two Month Calendar</title>
    <link href="https://fonts.googleapis.com/css2?family=PT+Sans&display=swap" rel="stylesheet" />
</head>

<body>

    <div class="calendar-container" role="region" aria-label="Two month calendar">
        <?php
        $monthNames = [
            'January 2025',
            'February 2025',
            'March 2025',
            'April 2025',
            'May 2025',
            'June 2025',
            'July 2025',
            'August 2025',
            'September 2025',
            'October 2025',
            'November 2025',
            'December 2025'
        ];

        $currentMonthIndex = isset($_GET['month']) ? (int)$_GET['month'] : 7; // Default: August
        $currentMonthIndex = ($currentMonthIndex + 12) % 12; // Prevent negative indices
        $nextMonthIndex = ($currentMonthIndex + 1) % 12;

        $calendarData = [
            $currentMonthIndex => [
                'name' => $monthNames[$currentMonthIndex],
                'days' => cal_days_in_month(CAL_GREGORIAN, $currentMonthIndex + 1, 2025),
                'start_day' => date('w', strtotime("2025-" . ($currentMonthIndex + 1) . "-01"))
            ],
            $nextMonthIndex => [
                'name' => $monthNames[$nextMonthIndex],
                'days' => cal_days_in_month(CAL_GREGORIAN, $nextMonthIndex + 1, 2025),
                'start_day' => date('w', strtotime("2025-" . ($nextMonthIndex + 1) . "-01"))
            ]
        ];

        date_default_timezone_set('Asia/Manila'); // Set your timezone
        $currentDate = date('Y-m-d'); // Today's date (YYYY-MM-DD)

        foreach ($calendarData as $index => $data) {
            echo '<section class="month">';

            echo '<calendar class="month-header">';

            if ($index === $currentMonthIndex) {
                echo '<div style="display: flex; align-items: center; gap:60px;">';
                echo '<button onclick="changeMonth(' . ($currentMonthIndex - 1) . ')">
            <svg viewBox="0 0 20 20"><path d="M13 15l-5-5 5-5" stroke="currentColor" stroke-width="2" fill="none"/></svg>
        </button>';
                echo '<div>' . $data['name'] . '</div>';
                echo '</div>';
            } else {
                echo '<div style="display: flex; margin-left: 30%; justify-content: space-between; width: 100%;">';
                echo '<div>' . $data['name'] . '</div>';
                echo '<button onclick="changeMonth(' . ($currentMonthIndex + 1) . ')">
            <svg viewBox="0 0 20 20"><path d="M7 5l5 5-5 5" stroke="currentColor" stroke-width="2" fill="none"/></svg>
        </button>';
                echo '</div>';
            }

            echo '</calendar>';

            echo '<div class="weekdays">
        <div>SUN</div><div>MON</div><div>TUE</div><div>WED</div><div>THU</div><div>FRI</div><div>SAT</div>
    </div>';

            echo '<div class="days">';

            for ($i = 0; $i < $data['start_day']; $i++) {
                echo '<div class="empty"></div>';
            }

            for ($day = 1; $day <= $data['days']; $day++) {
                // Full date for this cell
                $cellDate = date('Y-m-d', strtotime("2025-" . ($index + 1) . "-$day"));

                if ($cellDate < $currentDate) {
                    // Past date → Disabled
                    echo "<div class='disabled-date'>$day</div>";
                } else {
                    // Future or today → Clickable
                    echo "<div onclick=\"selectDate('{$data['name']}', $day)\">$day</div>";
                }
            }

            $total = $data['start_day'] + $data['days'];
            $remainder = 7 - ($total % 7);
            if ($remainder < 7) {
                for ($i = 0; $i < $remainder; $i++) {
                    echo '<div class="empty"></div>';
                }
            }

            echo '</div>'; // .days
            echo '</section>'; // .month
        }
        ?>
    </div>

</body>

</html>