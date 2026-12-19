/**
 * Book Easy – customise-itinerary.js
 *
 * Adds drag and drop to the itinerary board. The "Day" menu on each card is the
 * real form field: dragging a card simply changes its menu, so the form, the
 * keyboard and phones (where browser drag and drop does not work) all use the
 * same path.
 *
 * The rules below match backend/includes/itinerary.php. They give instant
 * feedback, but PHP checks everything again before saving.
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('customise-form');
    const dataElement = document.getElementById('itinerary-data');
    if (!form || !dataElement) return;

    const data = JSON.parse(dataElement.textContent);
    const message = document.getElementById('move-message');
    const unsavedBadge = document.getElementById('unsaved-badge');
    const changeCount = document.getElementById('change-count');
    const changeLabel = document.getElementById('change-label');

    // Quick lookups: activity by id, day by number
    const activities = {};
    data.activities.forEach((activity) => { activities[activity.id] = activity; });
    const days = {};
    data.days.forEach((day) => { days[day.number] = day; });

    const columns = {};
    form.querySelectorAll('.day-column').forEach((column) => { columns[column.dataset.day] = column; });

    /* ---------- The plan: which day each activity is on ---------- */

    function readPlanFromPage() {
        const plan = {};
        form.querySelectorAll('[name^="day["]').forEach((field) => {
            const id = field.name.slice(4, -1); // "day[103]" -> "103"
            plan[id] = Number(field.value);
        });
        return plan;
    }

    let plan = readPlanFromPage();

    /* ---------- The six rules (same as PHP validatePlan) ---------- */

    /** Every rule broken by a plan, as messages. */
    function checkPlan(planToCheck) {
        const errors = [];
        const perDay = {};
        Object.keys(days).forEach((number) => { perDay[number] = []; });

        Object.entries(planToCheck).forEach(([id, dayNumber]) => {
            const activity = activities[id];
            const toDay = days[dayNumber];
            const fromDay = days[activity.originalDay];
            const name = `“${activity.name}”`;
            perDay[dayNumber].push(activity);

            if (dayNumber === activity.originalDay) return;

            if (activity.fixed) {                                   // 1
                errors.push(`${name} is fixed by the tour operator and cannot be moved.`);
                return;
            }
            if (toDay.base !== fromDay.base) {                      // 2
                errors.push(`${name} takes place in ${fromDay.base}, but on Day ${dayNumber} you are in ${toDay.base}.`);
                return;
            }
            if (toDay.freeFrom && activity.time < toDay.freeFrom) { // 3
                errors.push(`On Day ${dayNumber} you are free from ${toDay.freeFrom}, but ${name} starts at ${activity.time}.`);
            }
            if (toDay.freeUntil && activity.time >= toDay.freeUntil) {
                errors.push(`On Day ${dayNumber} activities must start before ${toDay.freeUntil}, but ${name} starts at ${activity.time}.`);
            }
        });

        Object.entries(perDay).forEach(([dayNumber, list]) => {
            if (list.length === 0) {                                // 6
                errors.push(`Day ${dayNumber} must keep at least one activity.`);
            }
            if (list.length > data.maxPerDay) {                     // 5
                errors.push(`Day ${dayNumber} already has ${data.maxPerDay} activities, the most for one day.`);
            }
            const seen = {};
            list.forEach((activity) => {                            // 4
                if (seen[activity.time]) {
                    errors.push(`Day ${dayNumber} already has “${seen[activity.time]}” at ${activity.time}.`);
                }
                seen[activity.time] = activity.name;
            });
        });

        return errors;
    }

    /** Why an activity may not move to a day, or '' if it may. */
    function whyNotAllowed(id, dayNumber) {
        if (plan[id] === dayNumber) return '';
        const trial = { ...plan, [id]: dayNumber };
        const errorsBefore = checkPlan(plan).length;
        const errorsAfter = checkPlan(trial);
        // Normally the board is valid, so any error means "not allowed".
        // (If it was not, e.g. after a rejected save, allow moves that make it no worse.)
        return errorsAfter.length > errorsBefore || (errorsBefore === 0 && errorsAfter.length)
            ? errorsAfter[0]
            : '';
    }

    /* ---------- Showing the plan ---------- */

    function sameAs(planA, planB) {
        return Object.keys(planA).every((id) => Number(planA[id]) === Number(planB[id]));
    }

    function showMessage(type, text) {
        message.className = `form-message form-message--${type} customise__message`;
        message.textContent = text;
        message.hidden = false;
    }

    /** Put a card in its day's column, keeping the column in time order. */
    function placeCard(card, dayNumber) {
        const list = columns[dayNumber].querySelector('.day-column__list');
        const later = Array.from(list.children).find((other) => other !== card && other.dataset.time > card.dataset.time);
        list.insertBefore(card, later || null);

        // "Moved from Day X" label
        const activity = activities[card.dataset.id];
        let label = card.querySelector('.activity-card__moved');
        if (dayNumber !== activity.originalDay) {
            if (!label) {
                label = document.createElement('span');
                label.className = 'activity-card__moved';
                card.querySelector('.activity-card__top').append(label);
            }
            label.textContent = `Moved from Day ${activity.originalDay}`;
        } else if (label) {
            label.remove();
        }
    }

    function updateSummary() {
        const changes = Object.keys(plan).filter((id) => plan[id] !== activities[id].originalDay).length;
        changeCount.textContent = String(changes);
        changeLabel.textContent = changes === 1 ? 'change' : 'changes';
        unsavedBadge.hidden = sameAs(plan, data.savedPlan);
    }

    /** Move one activity (from drag and drop or its menu). Returns true if done. */
    function moveActivity(id, dayNumber) {
        const reason = whyNotAllowed(id, dayNumber);
        const select = form.querySelector(`select[name="day[${id}]"]`);
        if (reason) {
            showMessage('error', `Not moved: ${reason}`);
            if (select) select.value = String(plan[id]); // put the menu back
            return false;
        }
        if (plan[id] === dayNumber) return false;

        plan[id] = dayNumber;
        select.value = String(dayNumber);
        const card = form.querySelector(`.activity-card[data-id="${id}"]`);
        placeCard(card, dayNumber);
        card.classList.remove('just-moved');
        void card.offsetWidth; // restart the highlight animation
        card.classList.add('just-moved');

        showMessage('success', `“${activities[id].name}” moved to Day ${dayNumber}. Remember to save.`);
        updateSummary();
        return true;
    }

    /* ---------- The "Day" menus ---------- */

    form.querySelectorAll('.activity-card__select').forEach((select) => {
        select.addEventListener('change', () => {
            const id = select.name.slice(4, -1);
            const moved = moveActivity(id, Number(select.value));
            if (moved) select.focus(); // keep keyboard focus on the moved card's menu
        });
    });

    /* ---------- Drag and drop ---------- */

    let draggedId = null;

    form.querySelectorAll('.activity-card:not(.activity-card--fixed)').forEach((card) => {
        card.draggable = true;

        card.addEventListener('dragstart', (event) => {
            draggedId = card.dataset.id;
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', draggedId); // needed by Firefox
            card.classList.add('is-dragging');

            // Show every day as allowed or blocked for this activity
            Object.entries(columns).forEach(([dayNumber, column]) => {
                const reason = whyNotAllowed(draggedId, Number(dayNumber));
                column.classList.add(reason ? 'is-drop-blocked' : 'is-drop-allowed');
            });
        });

        card.addEventListener('dragend', () => {
            card.classList.remove('is-dragging');
            draggedId = null;
            Object.values(columns).forEach((column) => {
                column.classList.remove('is-drop-allowed', 'is-drop-blocked', 'is-over');
            });
        });
    });

    Object.entries(columns).forEach(([dayNumber, column]) => {
        // preventDefault on dragover means "you may drop here". We allow it on
        // every column so a drop on a blocked day can explain why it failed.
        column.addEventListener('dragover', (event) => {
            if (draggedId === null) return;
            event.preventDefault();
            const allowed = column.classList.contains('is-drop-allowed');
            event.dataTransfer.dropEffect = allowed ? 'move' : 'none';
            column.classList.toggle('is-over', allowed);
        });

        column.addEventListener('dragleave', (event) => {
            if (!column.contains(event.relatedTarget)) column.classList.remove('is-over');
        });

        column.addEventListener('drop', (event) => {
            event.preventDefault();
            if (draggedId !== null) moveActivity(draggedId, Number(dayNumber));
        });
    });

    /* ---------- Reset, save and leaving the page ---------- */

    document.getElementById('reset-button').addEventListener('click', (event) => {
        event.preventDefault(); // with JavaScript, reset on the page instead of asking the server
        Object.entries(data.originalPlan).forEach(([id, dayNumber]) => {
            plan[id] = dayNumber;
            const select = form.querySelector(`select[name="day[${id}]"]`);
            if (select) select.value = String(dayNumber);
            placeCard(form.querySelector(`.activity-card[data-id="${id}"]`), dayNumber);
        });
        showMessage('success', 'Back to the tour operator\'s original plan. Press “Save Itinerary” to keep it.');
        updateSummary();
    });

    let isSubmitting = false;

    form.addEventListener('submit', (event) => {
        const errors = checkPlan(plan);
        if (errors.length) {
            event.preventDefault();
            showMessage('error', `Cannot save yet: ${errors[0]}`);
            return;
        }
        isSubmitting = true;
    });

    // Warn before leaving with unsaved changes
    window.addEventListener('beforeunload', (event) => {
        if (!isSubmitting && !sameAs(plan, data.savedPlan)) {
            event.preventDefault();
            event.returnValue = ''; // older browsers need this to show the warning
        }
    });

    updateSummary();
});
