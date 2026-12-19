<?php
/**
 * Book Easy – itinerary customisation rules (BACKEND)
 *
 * A "plan" says which day each activity happens on:
 *   [activity id => day number], e.g. [101 => 1, 102 => 1, 103 => 2, ...]
 * Inside a day, activities are always shown in time order.
 *
 * The rules (the same ones are in customise-itinerary.js, so the user sees
 * problems straight away, but ONLY these PHP checks decide what is saved):
 *   1. Fixed activities cannot be moved.
 *   2. An activity can only move to a day spent in the same place (day 'base').
 *   3. A moved activity must fit the free time that day ('free_from' / 'free_until').
 *   4. Two activities on one day cannot start at the same time.
 *   5. A day can have at most MAX_ACTIVITIES_PER_DAY activities.
 *   6. Every day keeps at least one activity.
 *
 * Plans are saved in MySQL (see "Saved itineraries" and "A booking's own
 * itinerary" at the end of this file).
 */
require_once __DIR__ . '/packages.php';
require_once __DIR__ . '/auth.php';

const MAX_ACTIVITIES_PER_DAY = 5;

/* ---------- Reading the package ---------- */

/** All activities of a package, keyed by id. */
function getPackageActivities(array $package): array
{
    $activities = [];
    foreach ($package['days'] as $day) {
        foreach ($day['activities'] as $activity) {
            $activities[$activity['id']] = $activity;
        }
    }
    return $activities;
}

/** The tour operator's plan: every activity on its original day. */
function getOriginalPlan(array $package): array
{
    $plan = [];
    foreach (getPackageActivities($package) as $id => $activity) {
        $plan[$id] = $activity['original_day'];
    }
    return $plan;
}

/** Days keyed by day number. */
function getDaysByNumber(array $package): array
{
    $days = [];
    foreach ($package['days'] as $day) {
        $days[$day['day_number']] = $day;
    }
    return $days;
}

/**
 * Can this package be customised at all? True when at least one activity can
 * be moved to another day without breaking a rule. (Treks and day trips have
 * only fixed activities, and some short tours have no free time to move into.)
 */
function isCustomisable(array $package): bool
{
    $original = getOriginalPlan($package);
    foreach (getPackageActivities($package) as $id => $activity) {
        if ($activity['fixed']) {
            continue;
        }
        foreach ($package['days'] as $day) {
            if ($day['day_number'] === $activity['original_day']) {
                continue;
            }
            $plan = $original;
            $plan[$id] = $day['day_number'];
            if (!validatePlan($package, $plan)) {
                return true; // found one allowed move
            }
        }
    }
    return false;
}

/* ---------- Checking a plan ---------- */

/**
 * Check a whole plan against all the rules.
 * Returns a list of error messages (empty = the plan is allowed).
 */
function validatePlan(array $package, array $plan): array
{
    $errors     = [];
    $activities = getPackageActivities($package);
    $days       = getDaysByNumber($package);

    // The plan must contain every activity exactly once, on a real day
    $missing = array_diff_key($activities, $plan); // activities left out of the plan
    $unknown = array_diff_key($plan, $activities); // ids that are not in this package
    if ($missing || $unknown) {
        return ['The itinerary does not match this package. Please reload the page and try again.'];
    }

    $perDay = array_fill_keys(array_keys($days), []);

    foreach ($plan as $id => $dayNumber) {
        if (!is_int($dayNumber) || !isset($days[$dayNumber])) {
            return ['The itinerary contains a day that does not exist. Please reload the page and try again.'];
        }

        $activity = $activities[$id];
        $name     = '“' . $activity['name'] . '”';
        $fromDay  = $days[$activity['original_day']];
        $toDay    = $days[$dayNumber];
        $perDay[$dayNumber][] = $activity;

        if ($dayNumber === $activity['original_day']) {
            continue; // not moved: nothing more to check for this activity
        }

        // Rule 1
        if ($activity['fixed']) {
            $errors[] = "$name is fixed by the tour operator and cannot be moved.";
            continue;
        }
        // Rule 2
        if ($toDay['base'] !== $fromDay['base']) {
            $errors[] = "$name takes place in {$fromDay['base']}, but on Day $dayNumber you are in {$toDay['base']}.";
            continue;
        }
        // Rule 3
        $time = $activity['start_time'];
        if ($toDay['free_from'] !== null && $time < $toDay['free_from']) {
            $errors[] = "On Day $dayNumber you are free from {$toDay['free_from']}, but $name starts at $time.";
        }
        if ($toDay['free_until'] !== null && $time >= $toDay['free_until']) {
            $errors[] = "On Day $dayNumber activities must start before {$toDay['free_until']}, but $name starts at $time.";
        }
    }

    foreach ($perDay as $dayNumber => $dayActivities) {
        // Rule 6
        if (count($dayActivities) === 0) {
            $errors[] = "Day $dayNumber must keep at least one activity.";
        }
        // Rule 5
        if (count($dayActivities) > MAX_ACTIVITIES_PER_DAY) {
            $errors[] = "Day $dayNumber has " . count($dayActivities) . ' activities; the most for one day is ' . MAX_ACTIVITIES_PER_DAY . '.';
        }
        // Rule 4
        $seenTimes = [];
        foreach ($dayActivities as $activity) {
            $time = $activity['start_time'];
            if (isset($seenTimes[$time])) {
                $errors[] = "On Day $dayNumber, “{$seenTimes[$time]}” and “{$activity['name']}” both start at $time.";
            }
            $seenTimes[$time] = $activity['name'];
        }
    }

    return $errors;
}

/** How many activities are on a different day from the original plan. */
function countPlanChanges(array $package, array $plan): int
{
    $changes = 0;
    foreach (getOriginalPlan($package) as $id => $originalDay) {
        if (($plan[$id] ?? $originalDay) !== $originalDay) {
            $changes++;
        }
    }
    return $changes;
}

/**
 * The days with their activities for a plan, each day in time order.
 * Used to display the board.
 */
function buildPlanDays(array $package, array $plan): array
{
    $activities = getPackageActivities($package);
    $days = [];
    foreach ($package['days'] as $day) {
        $day['activities'] = [];
        $days[$day['day_number']] = $day;
    }
    foreach ($plan as $id => $dayNumber) {
        $days[$dayNumber]['activities'][] = $activities[$id];
    }
    foreach ($days as &$day) {
        usort($day['activities'], fn($a, $b) => strcmp($a['start_time'], $b['start_time']));
    }
    unset($day);
    return array_values($days);
}

/**
 * Turn the submitted form (day[activity id] = day number) into a plan.
 * Values that are not whole numbers become 0, which validatePlan() rejects.
 */
function readPlanFromForm($submitted): array
{
    $plan = [];
    if (!is_array($submitted)) {
        return $plan;
    }
    foreach ($submitted as $id => $day) {
        if (!is_int($id) && !ctype_digit((string) $id)) {
            continue;
        }
        $plan[(int) $id] = (is_string($day) && ctype_digit($day)) ? (int) $day : 0;
    }
    ksort($plan);
    return $plan;
}

/* ---------- Saved itineraries (before booking) ----------
 *
 * Logged in: stored in saved_itineraries + saved_itinerary_activities
 *            (one saved plan per user and package).
 * Visitor:   stored in the session as
 *            $_SESSION['itineraries'][package id] = ['plan' => [...], 'saved_at' => timestamp]
 *            and moved into the account when they log in or register.
 * Every plan read back is checked with validatePlan() again before it is used.
 */

/** The plan saved for this package (account or session), or null. */
function getSavedPlan(array $package): ?array
{
    $user = currentUser();
    if ($user !== null) {
        $rows = dbQuery(
            'SELECT sia.activity_id, sia.day_number
             FROM saved_itineraries s
             JOIN saved_itinerary_activities sia ON sia.saved_id = s.saved_id
             WHERE s.user_id = ? AND s.package_id = ?',
            [$user['user_id'], $package['id']]
        )->fetchAll();
        $saved = $rows ? planFromRows($rows) : null;
    } else {
        startSecureSession();
        $saved = $_SESSION['itineraries'][$package['id']]['plan'] ?? null;
    }

    // Only use it if it still matches the package and follows the rules
    if (!is_array($saved) || validatePlan($package, $saved)) {
        return null;
    }
    return $saved;
}

function savePlan(array $package, array $plan): void
{
    $user = currentUser();
    if ($user !== null) {
        savePlanForUser($user['user_id'], $package, $plan);
    } else {
        startSecureSession();
        $_SESSION['itineraries'][$package['id']] = ['plan' => $plan, 'saved_at' => time()];
    }
}

/**
 * Write a plan to the account. A transaction makes the steps all-or-nothing:
 * if anything fails, the old saved plan stays exactly as it was.
 */
function savePlanForUser(int $userId, array $package, array $plan): void
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        // Create the saved itinerary, or (if one exists) refresh its date.
        // LAST_INSERT_ID(saved_id) makes lastInsertId() return the existing id too.
        dbQuery(
            'INSERT INTO saved_itineraries (user_id, package_id) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE updated_at = NOW(), saved_id = LAST_INSERT_ID(saved_id)',
            [$userId, $package['id']]
        );
        $savedId = (int) $pdo->lastInsertId();

        dbQuery('DELETE FROM saved_itinerary_activities WHERE saved_id = ?', [$savedId]);
        $insert = $pdo->prepare('INSERT INTO saved_itinerary_activities (saved_id, activity_id, day_number) VALUES (?, ?, ?)');
        foreach ($plan as $activityId => $dayNumber) {
            $insert->execute([$savedId, $activityId, $dayNumber]);
        }
        $pdo->commit();
    } catch (Throwable $error) {
        $pdo->rollBack();
        throw $error;
    }
}

function deleteSavedPlan(array $package): void
{
    $user = currentUser();
    if ($user !== null) {
        // saved_itinerary_activities rows are removed too (ON DELETE CASCADE)
        dbQuery('DELETE FROM saved_itineraries WHERE user_id = ? AND package_id = ?', [$user['user_id'], $package['id']]);
    } else {
        startSecureSession();
        unset($_SESSION['itineraries'][$package['id']]);
    }
}

/**
 * Every saved itinerary, newest first, for the dashboard:
 * [['package' => ..., 'changes' => 2, 'saved_at' => timestamp], ...]
 */
function getSavedItineraries(): array
{
    $user = currentUser();
    if ($user !== null) {
        $rows = dbQuery(
            'SELECT package_id, UNIX_TIMESTAMP(updated_at) AS saved_at FROM saved_itineraries
             WHERE user_id = ? ORDER BY updated_at DESC, saved_id DESC',
            [$user['user_id']]
        )->fetchAll();
        $entries = array_column($rows, 'saved_at', 'package_id');
    } else {
        startSecureSession();
        $entries = array_map(fn($entry) => $entry['saved_at'] ?? time(), $_SESSION['itineraries'] ?? []);
        arsort($entries);
    }

    $list = [];
    foreach ($entries as $packageId => $savedAt) {
        $package = getPackageDetails((int) $packageId);
        $plan    = $package ? getSavedPlan($package) : null;
        if ($plan === null) {
            continue; // package removed, or the plan no longer fits it
        }
        $list[] = ['package' => $package, 'changes' => countPlanChanges($package, $plan), 'saved_at' => (int) $savedAt];
    }
    return $list;
}

/**
 * After logging in: keep the plans made as a visitor by saving them to the
 * account (unless the account already has its own plan for that package).
 */
function moveSessionItinerariesToAccount(int $userId): void
{
    foreach ($_SESSION['itineraries'] ?? [] as $packageId => $entry) {
        $package = getPackageDetails((int) $packageId);
        $plan    = $entry['plan'] ?? null;
        if ($package === null || !is_array($plan) || validatePlan($package, $plan)) {
            continue;
        }
        $exists = dbQuery('SELECT 1 FROM saved_itineraries WHERE user_id = ? AND package_id = ?', [$userId, $package['id']])->fetchColumn();
        if (!$exists) {
            savePlanForUser($userId, $package, $plan);
        }
    }
    unset($_SESSION['itineraries']);
}

/* ---------- A booking's own itinerary (booking_activities) ---------- */

/** The plan stored with a booking, or the original plan if none fits. */
function getBookingPlan(array $package, int $bookingId): array
{
    $rows = dbQuery('SELECT activity_id, day_number FROM booking_activities WHERE booking_id = ?', [$bookingId])->fetchAll();
    $plan = planFromRows($rows);
    return ($plan && !validatePlan($package, $plan)) ? $plan : getOriginalPlan($package);
}

/**
 * Store a plan with a booking: one row per activity, with its day and its
 * position inside the day (sort_order, by start time).
 * Call inside a transaction when it is part of a bigger change (createBooking).
 */
function writeBookingPlan(array $package, int $bookingId, array $plan): void
{
    dbQuery('DELETE FROM booking_activities WHERE booking_id = ?', [$bookingId]);
    $insert = db()->prepare('INSERT INTO booking_activities (booking_id, activity_id, day_number, sort_order) VALUES (?, ?, ?, ?)');
    foreach (buildPlanDays($package, $plan) as $day) {
        foreach ($day['activities'] as $position => $activity) {
            $insert->execute([$bookingId, $activity['id'], $day['day_number'], $position + 1]);
        }
    }
}

/** Replace a booking's plan in one transaction (customise page). */
function saveBookingPlan(array $package, int $bookingId, array $plan): void
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        writeBookingPlan($package, $bookingId, $plan);
        $pdo->commit();
    } catch (Throwable $error) {
        $pdo->rollBack();
        throw $error;
    }
}

/** [activity id => day number] from database rows. */
function planFromRows(array $rows): array
{
    $plan = [];
    foreach ($rows as $row) {
        $plan[(int) $row['activity_id']] = (int) $row['day_number'];
    }
    ksort($plan);
    return $plan;
}
