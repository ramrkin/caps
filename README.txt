FINAL reservation fix. Replace old hypervic folder completely. Import database/schema.sql. Open http://localhost/hypervic/index.php. This version posts pickup_location, destination, contact_number, notes directly to PHP and gives a precise missing-field message.

DATE-BASED TRUCK AVAILABILITY
=============================
The customer now selects Start Date and End Date on Available Trucks.
Only trucks with no Pending or Approved reservation overlapping that period are shown.
Reservation dates use an inclusive overlap rule: an existing reservation blocks a truck when
existing start <= requested end AND existing end >= requested start.
Approved reservations no longer permanently change the truck to Reserved. The truck becomes
available again automatically after the reservation period ends. Maintenance remains a permanent
block until an admin changes the truck back to Available.

If you already used an older version where trucks became Reserved after approval, import
database/date_availability_update.sql once in phpMyAdmin.


PRIVACY RULES
=============
Customers can retrieve only reservations belonging to their logged-in account. The backend rejects the admin/all reservation endpoint for customers. Customers never receive other customers' names, contact numbers, destinations, purposes, or reservation details. Truck availability checks use all reservations internally but expose only Available/Unavailable status. Admins can view and manage all reservations.

RENTAL TRACKING ADDITIONS
=========================
For an existing database, import database/rental_tracking_update.sql after the original schema. New installs can import the updated database/schema.sql.

Admin reservation actions now support approval, rejection, cancel, release as rented, and return recording with condition. Every release/return is recorded in rental_transactions. Notifications are stored in notifications and shown under Notifications for each signed-in user. The UI polls the dashboard, reservation lists, truck availability, and unread count every 2.5 seconds while open.

Run database/notify_due_rentals.php once daily with Windows Task Scheduler or cron. It marks overdue rentals and creates due/overdue notifications once per reservation. Configure mail delivery separately if email notifications are required; no mail service is configured in this project.

CURRENT DATA MODEL ASSUMPTION
=============================
A truck row represents one individually rentable vehicle, so each reservation holds one vehicle. The current form has no quantity field and the fleet has no multi-unit equipment model. For a generic equipment catalog with total_stock/available_stock and quantity bookings, the schema and reservation UI need a separate inventory redesign.

VALIDATION
==========
Run tests/run_checks.ps1 in PowerShell to lint PHP and run database/acceptance_checks.sql against the configured local MySQL database. The eight end-to-end scenarios in tests/acceptance_scenarios.md require browser sessions and are a manual acceptance runbook.
