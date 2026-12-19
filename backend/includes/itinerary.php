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
 * Needs packages.php (getPackageDetails) and session.php.
 */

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

/* ---------- Saving (session for now) ---------- */

/*
 * PHASE 8: instead of the session, a saved plan is written to the
 * booking_activities table (booking_id, activity_id, day_number, sort_order)
 * inside a transaction, for the logged-in user's booking.
 */

/*
 * In the session each saved itinerary is stored as
 *   $_SESSION['itineraries'][package id] = ['plan' => [...], 'saved_at' => timestamp]
 */

/** The plan saved earlier in this session, or null. */
function getSavedPlan(array $package): ?array
{
    startSecureSession();
    $saved = $_SESSION['itineraries'][$package['id']]['plan'] ?? null;
    // Only use it if it still matches the package and follows the rules
    if (!is_array($saved) || validatePlan($package, $saved)) {
        return null;
    }
    return $saved;
}

function savePlan(array $package, array $plan): void
{
    startSecureSession();
    $_SESSION['itineraries'][$package['id']] = ['plan' => $plan, 'saved_at' => time()];
}

/**
 * Every itinerary saved in this session, newest first, for the dashboard:
 * [['package' => ..., 'changes' => 2, 'saved_at' => timestamp], ...]
 */
function getSavedItineraries(): array
{
    startSecureSession();
    $list = [];
    foreach ($_SESSION['itineraries'] ?? [] as $packageId => $entry) {
        $package = getPackageDetails((int) $packageId);
        if ($package === null || getSavedPlan($package) === null) {
            continue; // package removed, or the plan no longer fits it
        }
        $list[] = [
            'package'  => $package,
            'changes'  => countPlanChanges($package, $entry['plan']),
            'saved_at' => (int) ($entry['saved_at'] ?? time()),
        ];
    }
    usort($list, fn($a, $b) => $b['saved_at'] <=> $a['saved_at']);
    return $list;
}

function deleteSavedPlan(array $package): void
{
    startSecureSession();
    unset($_SESSION['itineraries'][$package['id']]);
}
