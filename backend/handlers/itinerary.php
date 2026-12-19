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
 * Returns a list of error messages when the plan cannot be saved,
 * plus the submitted plan so the page can show it again.
 */
function handleItineraryForm(array $package, array $post, string $redirectUrl): array
{
    if (!isValidCsrfToken($post['csrf_token'] ?? null)) {
        return ['errors' => ['Your session has expired. Please try again.'], 'plan' => null];
    }

    $action = $post['action'] ?? 'save';

    // "Reset to original" without JavaScript: forget the saved version
    if ($action === 'reset') {
        deleteSavedPlan($package);
        setFlash('success', 'The itinerary has been reset to the tour operator\'s original plan.');
        header('Location: ' . $redirectUrl, true, 303);
        exit;
    }

    $plan   = readPlanFromForm($post['day'] ?? null);
    $errors = validatePlan($package, $plan);
    if ($errors) {
        return ['errors' => $errors, 'plan' => $plan];
    }

    if (countPlanChanges($package, $plan) === 0) {
        deleteSavedPlan($package); // same as the original: nothing to keep
    } else {
        savePlan($package, $plan);
    }
    setFlash('success', 'Itinerary saved for this browser session. It will be stored with your booking once accounts and bookings are connected.');
    header('Location: ' . $redirectUrl, true, 303);
    exit;
}
