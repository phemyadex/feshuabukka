

<?php

define('CONFIG_LOADED', true);


/* ==============================
   EMAIL (PHPMailer SMTP)
================================ */
define('MAIL_HOST', 'mail.feshuabukka.com');
define('MAIL_PORT', 465);
define('MAIL_USERNAME', 'no-reply@feshuabukka.com');       // sender email
define('MAIL_PASSWORD', 'Y?hJc(NB?9-r7d[@');    // app password
define('MAIL_FROM_EMAIL', 'no-reply@feshuabukka.com');
define('MAIL_FROM_NAME', 'Feshua Bukka');


/* ==============================
   SMS (TERMII)
================================ */
define('TERMII_API_KEY', 'TLWmZJAOLVqLbKzwxLIdIXSurvCnGYBOrASZYoxFJweTWShfSqaSqYwtGzquji');
define('TERMII_SENDER_ID', 'Feshua');
define('TERMII_SMS_URL', 'https://api.ng.termii.com/api/sms/send');
