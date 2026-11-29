<?php
header('Content-Type: application/json'); session_start();
require_once __DIR__.'/../config/db.php';
if(empty($_SESSION['user_id'])){http_response_code(401);exit(json_encode(['success'=>false,'message'=>'Please log in.']));}
$user=(int)$_SESSION['user_id']; $action=$_GET['action']??'list';
if($action==='count'){
  $q=$pdo->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND read_at IS NULL'); $q->execute([$user]);
  exit(json_encode(['success'=>true,'unread'=>(int)$q->fetchColumn()]));
}
if($action==='read'){
  $q=$pdo->prepare('UPDATE notifications SET read_at=NOW() WHERE user_id=? AND read_at IS NULL'); $q->execute([$user]);
  exit(json_encode(['success'=>true]));
}
$q=$pdo->prepare('SELECT id,event_type,title,message,reservation_id,read_at,created_at FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 100'); $q->execute([$user]);
echo json_encode(['success'=>true,'notifications'=>$q->fetchAll()]);
