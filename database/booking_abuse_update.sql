USE truck_rental;

-- Reservation submission audit and idempotency. One row records each create,
-- availability check, or cancellation attempt. Null idempotency keys are allowed.
CREATE TABLE IF NOT EXISTS booking_attempts (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  idempotency_key VARCHAR(80) NULL,
  request_hash CHAR(64) NULL,
  reservation_id INT NULL,
  event_type ENUM('created','duplicate','conflict','unavailable','rate_limited','cancelled','cancel_attempt','invalid') NOT NULL,
  reason VARCHAR(255) NULL,
  http_status SMALLINT NOT NULL DEFAULT 200,
  response_message VARCHAR(255) NULL,
  ip_hash CHAR(64) NULL,
  schedule_hash CHAR(64) NULL,
  reviewed_at DATETIME NULL,
  reviewed_by INT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_booking_idempotency (user_id,idempotency_key),
  INDEX idx_booking_attempt_user_time (user_id,created_at,event_type),
  INDEX idx_booking_attempt_review (reviewed_at,event_type,created_at),
  INDEX idx_booking_attempt_schedule (schedule_hash,created_at),
  CONSTRAINT fk_booking_attempt_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_booking_attempt_reservation FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE SET NULL,
  CONSTRAINT fk_booking_attempt_reviewer FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS booking_restrictions (
  user_id INT PRIMARY KEY,
  restricted_until DATETIME NOT NULL,
  reason VARCHAR(255) NOT NULL,
  updated_by INT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_booking_restriction_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_booking_restriction_admin FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS booking_security_settings (
  setting_key VARCHAR(60) PRIMARY KEY,
  setting_value INT NOT NULL
);
INSERT IGNORE INTO booking_security_settings(setting_key,setting_value) VALUES
  ('rate_window_minutes',10),('rate_limit_attempts',8),('cooldown_minutes',15),('cancel_review_threshold',3);
