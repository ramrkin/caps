USE truck_rental;
-- Rental availability is date-based. A truck is Available unless it is under maintenance.
UPDATE trucks SET status='Available' WHERE status='Reserved';

-- Do not manually set trucks to Reserved after approval. Pending/Approved reservations
-- block the truck only for their overlapping start_date/end_date period.
