<?php

if(isset($_POST['submit'])){
$name = $_POST['name'];
$mailFrom = $_POST['mail'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$mailTo = "usaidkhan.r@somaiya.edu";
$headers = "From: ".$mailFrom;
$txt = "You have recieved an e-mail from".$name.".\n\n".$message;





mail($mailTo, $subject, $txt, $headers);
header("Location: mail.html");
}
?>







