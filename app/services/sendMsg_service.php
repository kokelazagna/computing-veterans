<?php
    require __DIR__ .'/../helpers/mailer_helper.php';

    function userSendMsgService ($data){
        $name = $data['name'];
        $email = $data['email'];
        $phone = $data['phone'];
        $message = $data['message'];
        
        $toEmail = 'hirwapatience29@gmail.com';
        $toName = 'Computing Veterans';
        $subject = 'New Message from ' . $data['name'];
        
         $body = "
            <h3>New Message from Website Contact Form</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Message:</strong><br>$message</p>
        ";

        $result = sendEmail($toEmail, $toName, $subject, $body);

        if ($result['success']) {
            return successMsg('Message sent successfully');
        } else {
            return errorMsg('Failed to send message: ' . $result['msg']);
        }
    }
?>