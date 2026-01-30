<?php

use PHPMailer\PHPMailer\PHPMailer;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';


date_default_timezone_set('Asia/Kathmandu');

$db = Database::getInstance()->getConnection();
$now = time();
$today = date('Y-m-d');

logMsg("Cron started");


//  Firebase Init
$factory = (new Factory)
    ->withServiceAccount(__DIR__ . '/../app/config/sameer-baiju-firebase-adminsdk-yeo5v-fad89a5512.json');

$messaging = $factory->createMessaging();

//  Follo Up  Reminder
$stmt = $db->prepare("
    SELECT j.id AS job_id, j.company_name, j.job_role,
           u.id AS user_id, u.name, u.email
    FROM jobs j
    JOIN users u ON u.id = j.user_id
    WHERE j.follow_up_date = ? AND j.status = 'Applied'
");
$stmt->bind_param("s", $today);
$stmt->execute();
$result = $stmt->get_result();

while ($job = $result->fetch_assoc()) {

    if (alreadySent($db, $job['user_id'], $job['job_id'], 'followup')) {
        continue;
    }

    sendEmail(
        $job['email'],
        "Follow-Up Reminder",
        "Hi {$job['name']},\nPlease follow up with {$job['company_name']} ({$job['job_role']})."
    );

    sendPush(
        $messaging,
        $db,
        $job['user_id'],
        "Follow-Up Reminder",
        "{$job['company_name']} - {$job['job_role']}"
    );

    logEmail($db, $job['user_id'], $job['job_id'], 'followup');
}

logMsg("Follow-up reminders done");

//  Interview Reminder
$sql = "
    SELECT i.*, j.company_name, j.job_role,
           u.id AS user_id, u.name, u.email
    FROM interviews i
    JOIN jobs j ON j.id = i.job_id
    JOIN users u ON u.id = j.user_id
";
$result = $db->query($sql);

while ($row = $result->fetch_assoc()) {

    $interviewTs = strtotime($row['interview_datetime']);
    if (!$interviewTs) continue;

    $diff = $interviewTs - $now;
    $interviewTime = date('d M Y, h:i A', $interviewTs);

    /* ---- 24 HOURS BEFORE ---- */
    if (
        $diff <= 86400 &&
        $diff > 3600 &&
        empty($row['reminder_sent_day'])
    ) {
        notifyInterview($messaging, $db, $row, "24 hours", $interviewTime);
        $db->query("UPDATE interviews SET reminder_sent_day = 1 WHERE id = {$row['id']}");
    }

    /* ---- 1 HOUR BEFORE ---- */
    if (
        $diff <= 3600 &&
        $diff > 0 &&
        empty($row['reminder_sent_hour'])
    ) {
        notifyInterview($messaging, $db, $row, "1 hour", $interviewTime);
        $db->query("UPDATE interviews SET reminder_sent_hour = 1 WHERE id = {$row['id']}");
    }
}


logMsg("Interview reminders done");
logMsg("Cron finished");



function sendEmail($to, $subject, $body)
{
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'sameerbaiju792@gmail.com';
        $mail->Password = 'xjda amyy pwcn txtn';
        $mail->Port = 587;

        $mail->setFrom('no-reply@jobtracker.com', 'Job Tracker');
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->send();

        logMsg("Email sent → $to");
    } catch (Exception $e) {
        logMsg("Email failed → $to");
    }
}



function sendPush($messaging, $db, $userId, $title, $body)
{
    $stmt = $db->prepare("SELECT token FROM device_tokens WHERE user_id=?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) return;

    $tokens = array_column($res->fetch_all(MYSQLI_ASSOC), 'token');

    foreach ($tokens as $token) {
        try {
            $message = CloudMessage::withTarget('token', $token)
                ->withNotification(Notification::create($title, $body));
            $messaging->send($message);
        } catch (Exception $e) {}
    }
}


function notifyInterview($messaging, $db, $data, $time, $when)
{
    sendEmail(
        $data['email'],
        "Interview Reminder ($time)",
        "Hi {$data['name']},\nYour interview at {$data['company_name']} is on {$when}."
    );

    sendPush(
        $messaging,
        $db,
        $data['user_id'],
        "Interview Reminder ($time)",
        "{$data['company_name']} interview at {$when}"
    );

    logEmail($db, $data['user_id'], $data['job_id'], 'interview');
}

function alreadySent($db, $userId, $jobId, $type)
{
    $stmt = $db->prepare(
        "SELECT id FROM email_logs WHERE user_id=? AND job_id=? AND email_type=?"
    );
    $stmt->bind_param("iis", $userId, $jobId, $type);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

function logEmail($db, $userId, $jobId, $type)
{
    $stmt = $db->prepare(
        "INSERT INTO email_logs (user_id, job_id, email_type) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("iis", $userId, $jobId, $type);
    $stmt->execute();
}

function logMsg($msg)
{
    echo "[" . date('Y-m-d H:i:s') . "] $msg\n";
}
