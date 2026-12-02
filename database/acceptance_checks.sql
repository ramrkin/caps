USE truck_rental;

-- Expected: duplicate_active_overlaps = 0. A truck is one rentable unit.
SELECT COUNT(*) AS duplicate_active_overlaps
FROM reservations a JOIN reservations b
  ON a.truck_id=b.truck_id AND a.id<b.id
 AND TIMESTAMP(a.start_date,a.start_time)<TIMESTAMP(b.end_date,b.end_time)
 AND TIMESTAMP(b.start_date,b.start_time)<TIMESTAMP(a.end_date,a.end_time)
WHERE a.status IN ('Pending','Approved','Rented','Overdue')
  AND b.status IN ('Pending','Approved','Rented','Overdue');

-- Expected: active_rentals_without_open_transaction = 0 after the migration.
SELECT COUNT(*) AS active_rentals_without_open_transaction
FROM reservations r LEFT JOIN rental_transactions t ON t.reservation_id=r.id
WHERE r.status IN ('Rented','Overdue') AND (t.id IS NULL OR t.returned_at IS NOT NULL);

-- Expected: returned_reservations_without_closed_transaction = 0.
SELECT COUNT(*) AS returned_reservations_without_closed_transaction
FROM reservations r LEFT JOIN rental_transactions t ON t.reservation_id=r.id
WHERE r.status='Returned' AND (t.id IS NULL OR t.returned_at IS NULL OR t.return_condition IS NULL);
