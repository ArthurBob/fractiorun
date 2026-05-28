<?php
$passe = "patate";
$hash = "$2y$10$Gi5MB7efxMQK4BEbsOy/GO.WcT2HvDCoLf8hjqtmH3DpcS0vOHKnO";
var_dump(password_verify($passe, $hash));

echo phpversion();
$passe = "patate";
$hash = password_hash($passe, PASSWORD_DEFAULT);
echo $hash;
var_dump(password_verify($passe, $hash));  // doit être true

$hash = password_hash("patate", PASSWORD_DEFAULT);
echo $hash;
?>