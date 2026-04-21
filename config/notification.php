

<?php

define('CONFIG_LOADED', true);


/* ==============================
   EMAIL (PHPMailer SMTP)
================================ */
// define('MAIL_HOST', 'mail.feshuabukka.com');
// define('MAIL_PORT', 465);
// define('MAIL_USERNAME', 'no-reply@feshuabukka.com');       // sender email
// define('MAIL_PASSWORD', 'Y?hJc(NB?9-r7d[@');    // app password
// define('MAIL_FROM_EMAIL', 'no-reply@feshuabukka.com');
// define('MAIL_FROM_NAME', 'Feshua Bukka');

define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'phemytube@gmail.com');
define('MAIL_PASSWORD', 'Adufemi_01');
define('MAIL_FROM_EMAIL', 'phemytube@gmail.com');
define('MAIL_FROM_NAME', 'Feshua Bukka');
define('MAIL_ENCRYPTION', 'tls');


/* ==============================
   SMS (TERMII)
================================ */
// define('TERMII_API_KEY', 'TLxfBWfQTwgqdNoQmzPIrMudJQnXLsGgqgykJkzoqwwMvHjINtheGIzOndGvyr');
// define('TERMII_SENDER_ID', 'Feshua');
// define('TERMII_SMS_URL', 'https://api.ng.termii.com/api/sms/send');
define('TERMII_API_KEY', 'TLQWfOgexFhDysbYQqdNtYJxlLMzDNexfUxfGFjpFSqdtChyrGvWjYlKYGErAi');
define('TERMII_SENDER_ID', 'Rejigpro');
define('TERMII_SMS_URL', 'https://api.ng.termii.com/api/sms/send');