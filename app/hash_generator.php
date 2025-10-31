<?php
// app/hash_generator.php
$password = 'gopi@123';
$hashed_password = password_hash($password, PASSWORD_BCRYPT);
echo "New Valid Hash for 'gopi@123': <br><strong>" . $hashed_password . "</strong>";
?>