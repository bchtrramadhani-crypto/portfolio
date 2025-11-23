<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class contact extends Controller
{
    function showContactForm(){
      return view('contact-form');
    }
    function sendMail (require $_REQUEST){
        $subject = "contact dari " . $_REQUEST->input('name');
        $name = $request->input('name');
        $emailAddress = $request->input('email');
        $message = $request->input('message');

        $mail = new PHPMailer(true);
// Passing `true` enables exceptions
try{
    //pengaturan server
    // $mail->SMTPDebug = 2;
// Enable verbose debug output
        $mail->isSMTP();
// set mailer to use SMTP
        $mail->Host = 'smtp.mail.yahoo.com';
//specify main and backup SMTP servers
        $mail->SMTPAuth = true;
//Enable SMTP authentication
        $mail->Username = 'lamatemailkamu@yahoo.com';
// SMTP username
        $mail->Password = 'Passw0rdEmailKamu';
}
    }