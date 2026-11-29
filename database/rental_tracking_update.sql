USE truck_rental;

-- Existing trucks are individual rentable units (one reservation per truck).
-- The reservation quantity is therefore one; available stock is date-based.
ALTER TABLE reservations
  MODIFY status ENUM('Pending','Approved','Rented','Returned','Rejected','Cancelled','Overdue','Completed') NOT NULL DEFAULT 'Pending',
  ADD COLUMN return_condition ENUM('Good','Damaged','Needs maintenance') NULL,
  ADD COLUMN returned_at DATETIME NULL;

CREATE TABLE IF NOT EXISTS rental_transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reservation_id INT NOT NULL UNIQUE,
  checked_out_at DATETIME NOT NULL,
  returned_at DATETIME NULL,
  return_condition ENUM('Good','Damaged','Needs maintenance') NULL,
  is_late TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rental_transaction_reservation FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  event_type VARCHAR(40) NOT NULL,
  title VARCHAR(160) NOT NULL,
  message VARCHAR(500) NOT NULL,
  reservation_id INT NULL,
  read_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_notifications_user_read (user_id, read_at, created_at),
  CONSTRAINT fk_notification_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_notification_reservation FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE SET NULL
);
