USE truck_rental;

-- Legacy date-only reservations remain exclusive for their entire dates.
ALTER TABLE reservations
  ADD COLUMN start_time TIME NOT NULL DEFAULT '00:00:00' AFTER start_date,
  ADD COLUMN end_time TIME NOT NULL DEFAULT '23:59:59' AFTER end_date,
  ADD INDEX idx_reservation_datetime (truck_id,start_date,start_time,end_date,end_time,status);
