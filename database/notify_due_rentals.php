<?php
// Run daily from Windows Task Scheduler or cron after importing rental_tracking_update.sql.
require_once __DIR__.'/../config/db.php';
$pdo->beginTransaction();
try {
  $pdo->exec("UPDATE reservations SET status='Overdue' WHERE status='Rented' AND end_date<CURDATE()");
  $pdo->exec("INSERT INTO notifications(user_id,event_type,title,message,reservation_id)
    SELECT r.user_id,'due_reminder','Rental due tomorrow',CONCAT('Your rental for truck ',t.truck_code,' is due tomorrow.'),r.id
    FROM reservations r JOIN trucks t ON t.id=r.truck_id
    WHERE r.status IN ('Rented','Overdue') AND r.end_date=DATE_ADD(CURDATE(),INTERVAL 1 DAY)
      AND NOT EXISTS(SELECT 1 FROM notifications n WHERE n.user_id=r.user_id AND n.event_type='due_reminder' AND n.reservation_id=r.id)");
  $pdo->exec("INSERT INTO notifications(user_id,event_type,title,message,reservation_id)
    SELECT u.id,'late_return','Overdue rental',CONCAT('Reservation #',r.id,' is past its due date.'),r.id
    FROM reservations r JOIN users u ON u.role='admin'
    WHERE r.status='Overdue' AND NOT EXISTS(SELECT 1 FROM notifications n WHERE n.user_id=u.id AND n.event_type='late_return' AND n.reservation_id=r.id)");
  $pdo->commit();
} catch(Throwable $e) { if($pdo->inTransaction())$pdo->rollBack(); fwrite(STDERR,"Reminder job failed: ".$e->getMessage().PHP_EOL); exit(1); }
