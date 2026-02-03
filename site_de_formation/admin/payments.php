<?php
// 1. confirmer paiement 

$db->prepare(
 "UPDATE payments SET status='confirmed' WHERE id=?"
)->execute([$payment_id]);

// 2. donner accès premium

$db->prepare(
 "UPDATE users SET premium=1 WHERE id=?"
)->execute([$user_id]);

?>