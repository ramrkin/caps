# Booking abuse protection update

Apply `reservation_time_update.sql` first, then apply `booking_abuse_update.sql` to the existing `truck_rental` database after `rental_tracking_update.sql` (if that update has not already been applied). The time update adds start/end times while keeping older date-only reservations blocked for their full dates. The abuse update adds audit/idempotency records, temporary restrictions, and configurable security settings. Neither migration alters reservation relationships.

From the XAMPP shell, run the migrations in this order (skip rental tracking only if that update is already applied):

```powershell
mysql -u root truck_rental < database/rental_tracking_update.sql
mysql -u root truck_rental < database/reservation_time_update.sql
mysql -u root truck_rental < database/booking_abuse_update.sql
```

Skip the rental tracking command if that migration is already applied.

Default settings are 8 reservation attempts per 10 minutes, followed by a 15 minute automatic cooldown; 3 customer cancellations in 30 days are flagged for review. To tune the limits, update the values in `booking_security_settings`:

```sql
UPDATE booking_security_settings SET setting_value=10 WHERE setting_key='rate_limit_attempts';
UPDATE booking_security_settings SET setting_value=20 WHERE setting_key='rate_window_minutes';
UPDATE booking_security_settings SET setting_value=30 WHERE setting_key='cooldown_minutes';
UPDATE booking_security_settings SET setting_value=4 WHERE setting_key='cancel_review_threshold';
```

The create endpoint locks the customer row and selected truck row in one transaction, then checks the customer's active date/time overlaps and the truck's availability before inserting. Adjacent time ranges are allowed; intersecting ranges are rejected. Existing reservations without explicit times default to occupying the full day. The lock serializes simultaneous requests for the same customer or truck; the unique `(user_id, idempotency_key)` index makes retries safe. Active statuses are Pending, Approved, Rented, and Overdue. Rejected, Cancelled, Returned, and Completed reservations do not block dates.

Use `tests/acceptance_scenarios.md` for the manual two-account and concurrent-request checks. The existing integrity script expects the rental tracking migration to have been applied first.
