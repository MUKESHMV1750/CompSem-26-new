<?php
$hash = '$2y$10$tZu7NOsZ0hsDHBQko4IKk.wgHut7sKybAxvz6Btf1Fxfo5UGGAW7O';
$password = 'admin123';

if (password_verify($password, $hash)) {
    echo "Password is valid!";
} else {
    echo "Password is INVALID.";
    echo "\nNew Hash for 'admin123': " . password_hash($password, PASSWORD_DEFAULT);
}
?>