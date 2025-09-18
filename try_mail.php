<?php
require 'ClassAutoLoad.php';

$mailCnt = [
    'name_from' => 'Task-App',
    'mail_from' => 'vivian.mbocu@strathmore.edu',
    'name_to' => 'Vivian',
    'mail_to' => 'vmbocu@gmail.com',
    'subject' => 'Welcome to BBIT Enterprise',
    'body' => 'This is a new semester <b>Let\'s get started!</b>'
];

$ObjSendMail->Send_Mail($conf, $mailCnt);