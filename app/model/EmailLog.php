<?php 

class EmailLog extends Model{

protected $table ="email_logs";

public function logEmail($userId,$jobId,$type){
$stmt = $this->db->prepare(
    "INSERT INTO  {$this->table} (user_id,job_id,email_type) VALUES (?,?,?)"
);

$stmt->bind_param('iis',$userId,$jobId,$type);
return $stmt->execute();
}

public function alreadySend($jobID,$type){
    $stmt= $this->db->prepare(
        "SELECT id FROM {$this->table} WHERE job_id = ? AND email_type = ? LIMIT 1"
    );

    $stmt->bind_param('is',$jobID,$type);
    $stmt->execute();
    
}}