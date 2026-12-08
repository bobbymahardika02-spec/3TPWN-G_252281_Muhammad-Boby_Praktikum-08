<?php
$hash = password_hash("admin123", PASSWORD_DEFAULT);

echo "<pre>INSERT INTO pengguna (username, nama, sandi, peran)\n"
   . "VALUES ('admin', 'Idris', '" . $hash . "', 'admin');</pre>";