<?php
/**
 * Book Easy – handles the "Customise Your Itinerary" form (BACKEND)
 * Required by frontend/pages/customise-itinerary.php when the form is POSTed.
 *
 * Steps (the usual order for any form that changes data):
 *   1. Check the CSRF token
 *   2. Read and check every submitted value (never trust the browser)
 *   3. Save, then redirect (Post/Redirect/Get), so refreshing the page
 *      does not send the form again
 *
 * $booking: when customising an existing booking, the plan is saved in
 * booking_activities; otherwise it is the user's saved itinerary.
 *
 * Returns a list of error messages when the plan cannot be saved,
 * plus the submitted plan so the page can show it again.
 */
function handleItineraryForm(array $package, array $post, string $redirectUrl, ?array $booking = null): array
{
    if (!isValidCsrfToken($post['csrf_token'] ?? null)) {
        return ['errors' => ['Your session has expired. Please try again.'], 'plan' => null];
    }

    $action = $post['action'] ?? 'save';

    // "Reset to original" without JavaScript
    if ($action === 'reset') {
        if ($booking) {
            saveBookingPlan($package, $booking['booking_id'], getOriginalPlan($package));
        } else {
            deleteSavedPlan($package);
        }
        setFlash('success', 'The itinerary has been reset to the tour operator\'s original plan.');
        redirectTo($redirectUrl);
    }

    $plan   = readPlanFromForm($post['day'] ?? null);
    $errors = validatePlan($package, $plan);
    if ($errors) {
        return ['errors' => $errors, 'plan' => $plan];
    }

    if ($booking) {
        saveBookingPlan($package, $booking['booking_id'], $plan);
        $message = 'The itinerary for booking ' . $booking['booking_ref'] . ' has been saved.';
    } else {
        if (countPlanChanges($package, $plan) === 0) {
            deleteSavedPlan($package); // same as the original: nothing to keep
        } else {
            savePlan($package, $plan);
        }
        $message = isLoggedIn()
            ? 'Itinerary saved to your account. It will be used when you book this tour.'
            : 'Itinerary saved for this browser session. Log in or register to keep it in your account.';
    }
    setFlash('success', $message);
    redirectTo($redirectUrl);
}
