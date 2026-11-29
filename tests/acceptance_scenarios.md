# Acceptance runbook

Run against a disposable database after importing `database/schema.sql` or applying `database/rental_tracking_update.sql`. Use two customer accounts and an admin account. Keep two trucks available and choose future dates. Do not run against production data.

1. **Concurrent last truck:** submit the same truck and dates from both customer sessions at nearly the same time. Expected: one pending reservation succeeds, the other receives HTTP 409, and the overlap count in `database/acceptance_checks.sql` remains zero.
2. **Available truck:** submit a valid reservation. Expected: it is pending and no longer appears for overlapping date searches.
3. **Unavailable overlap:** repeat the same dates. Expected: rejection with a conflict message and `next_available_date` in the JSON response.
4. **Return:** as admin, approve, release as rented, then record a return condition. Expected: status becomes returned and the linked transaction has a return timestamp and condition.
5. **Live refresh:** keep dashboard, truck list, and reservation list open in two sessions, create/approve a reservation, and confirm the pages refresh within the 2.5-second polling interval.
6. **Notifications:** verify pending request alerts appear for admins, approval notification for the customer, and run `database/notify_due_rentals.php` with test due dates to check reminder and overdue alerts.
7. **Role denial:** request `api/dashboard.php` as a customer and `api/reservations.php?action=all` as a customer. Expected: HTTP 403.
8. **Invalid fields:** submit missing fields, malformed dates, and invalid contact number. Expected: HTTP 422 with a correction message.
9. **Refresh and direct page access:** while signed in as an admin, open Truck Inventory, Reservations, and Reports from the navigation and refresh each page. Expected: the same page remains open and its `?page=` URL is retained. Open `index.php?page=reports` directly in a new tab; expected: the Reports page loads. Repeat `index.php?page=trucks` as a customer; expected: Available Trucks loads. As a customer, open `index.php?page=reports`; expected: access falls back to the customer Dashboard. While signed out, open `index.php?page=reports`; expected: the login screen appears, and after a successful admin login the requested Reports page opens. Browser Back/Forward should follow page navigation.

Run `database/acceptance_checks.sql` after the scenarios. Booking accuracy target is 100% (zero overlapping active reservations per truck); transaction closure checks should be zero. Measure response and polling latency in the browser network panel; target is <=3 seconds. These checks require a running MySQL database and authenticated browser sessions; they are not executed automatically by the app.
