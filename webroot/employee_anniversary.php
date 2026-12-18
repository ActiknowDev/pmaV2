<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// require_once('common/PHPMailerAutoload.php');
require __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$conn = mysqli_connect("localhost", "root", "Acti@n8n@know25", "pma");
// $conn = mysqli_connect("localhost", "root", "", "pmav2");

if ($conn) {

   function convertToWords($number) {
      $words = array(
          '',
          'one',
          'two',
          'three',
          'four',
          'five',
          'six',
          'seven',
          'eight',
          'nine',
          'ten',
          'eleven',
          'twelve',
          'thirteen',
          'fourteen',
          'fifteen',
          'sixteen',
          'seventeen',
          'eighteen',
          'nineteen'
      );
  
      $tens = array(
          '',
          'ten',
          'twenty',
          'thirty',
          'forty',
          'fifty',
          'sixty',
          'seventy',
          'eighty',
          'ninety'
      );
  
      if ($number == 0) {
          return 'zero';
      }
  
      if ($number < 20) {
          return $words[$number];
      }
  
      if ($number < 100) {
          return $tens[substr($number, 0, 1)] . ' ' . $words[substr($number, 1)];
      }
  
      if ($number < 1000) {
          return $words[substr($number, 0, 1)] . ' hundred ' . convertToWords(substr($number, 1));
      }
  
      return 'number too large to convert';
  }

   //=======================

   $holidaydatas = array();

   $holidays = "SELECT start FROM `holidays` WHERE `deleted` = 0 ORDER BY start ASC";
   $holiday_query = mysqli_query($conn, $holidays);

   while ($holidaydata = mysqli_fetch_assoc($holiday_query)) {
      $holidaydatas[] = date('m-d', strtotime($holidaydata['start']));
   }

   $current_date = date('Y-m-d');
   $previous_day = date('Y-m-d', strtotime($current_date . ' -1 day'));
   $previous_day_date = date('m-d', strtotime($previous_day));
   $previous_day_days = date('l', strtotime($previous_day));
   $holiday = in_array($previous_day_date, $holidaydatas);
  
   $current_day_check = date('l');
   $today = date('m-d');
   if($current_day_check=='Monday') {
     // Calculate the date of the previous Sunday
    $previous_sunday = date('m-d', strtotime('last Sunday'));
    // Calculate the date of the previous Saturday
    $previous_saturday = date('m-d', strtotime('last Saturday'));

   $employee_anniversary = "SELECT users.id as uid, users.name as name, users.email as email, employee_details.doj as doj 
      FROM users 
      INNER JOIN employee_details ON users.id = employee_details.user_id 
      WHERE users.company_id = 10 AND users.deleted = 1 AND users.status = 1 
         AND (DATE_FORMAT(employee_details.doj, '%m-%d') = '$today' OR DATE_FORMAT(employee_details.doj, '%m-%d') = '$previous_sunday' OR DATE_FORMAT(employee_details.doj, '%m-%d') = '$previous_saturday')";

   } 
   elseif($holiday==true) {
     
     $employee_anniversary = "SELECT users.id as uid, users.name as name, users.email as email, employee_details.doj as doj 
      FROM users 
      INNER JOIN employee_details ON users.id = employee_details.user_id 
      WHERE users.company_id = 10 AND users.deleted = 1 AND users.status = 1 
         AND (DATE_FORMAT(employee_details.doj, '%m-%d') = '$today' OR DATE_FORMAT(employee_details.doj, '%m-%d') = '$previous_day_date')";
      }
   else {
   
   $employee_anniversary = "SELECT users.id as uid, users.name as name, users.email as email, employee_details.doj as doj 
   FROM users 
   INNER JOIN employee_details ON users.id = employee_details.user_id 
   WHERE users.company_id = 10 AND users.deleted = 1 AND users.status = 1 
      AND DATE_FORMAT(employee_details.doj, '%m-%d') = '$today'";
   }


   if($current_day_check=='Saturday' || $current_day_check=='Sunday' || in_array($today, $holidaydatas)) {
            echo 'Failed';
            exit();
   }

   // ==============Aniversary email query====================================

   $anni_query = mysqli_query($conn, $employee_anniversary);
   $anni_row = mysqli_num_rows($anni_query);

   if ($anni_row > 0) {
      $data1 = array();
      while ($row = mysqli_fetch_assoc($anni_query)) {

         $doj =$row['doj'];
         $uid = $row['uid'];
         $employeeJoinDate = $doj;
         $currentDate = date('Y-m-d');
         if($employeeJoinDate != $currentDate) {
         $joinDateObj = new DateTime($employeeJoinDate);
         $currentDateObj = new DateTime($currentDate);
         $interval = $currentDateObj->diff($joinDateObj);
         $yearsSinceJoining = $interval->y;
         $yearinword = convertToWords($yearsSinceJoining);
         if($yearsSinceJoining==1) {
            $year_str ='Year';
         } else {
            $year_str ='Years';
         }

         if($yearsSinceJoining==0) {
            echo "current year joining..";
            exit();
         }

         if (empty($row['email'])) {
            echo "Email missing for ".$row['name']."<br>";
            continue;
         }

         // echo $yearsSinceJoining;
         // $data1[] = $row;
         // echo "<pre>";
         // print_r($data1);
         // exit();

         $users="SELECT users.id as uid, users.name as name, users.email as email, employee_details.dob as dob, employee_details.doj as doj 
         FROM users 
         INNER JOIN employee_details ON users.id = employee_details.user_id 
         WHERE users.id != $uid AND users.company_id = 10 AND users.deleted = 1 AND users.status = 1";

         $user_query = mysqli_query($conn, $users);
         $rows = mysqli_fetch_all($user_query, MYSQLI_ASSOC);
         // echo "<pre>";
         // print_r($rows);
         // exit();

         if ($rows) {
            $bccEmails = [];
      
            foreach ($rows as $rowdata) {
               if (filter_var($rowdata['email'], FILTER_VALIDATE_EMAIL)) {
                  $bccEmails[] = $rowdata['email'];
               }
            }
            // $allBccEmails = implode(',', $bccEmails);
         }

         // var_dump($bccEmails);
         // exit();

         $path1 = 'https://pma.actiknow.com/assets/anniversary_new/'.$yearsSinceJoining.'.png';
         $ribbon = 'https://pma.actiknow.com/assets/ribbons/'.$yearsSinceJoining.'.png';
	            $body = '<!doctype html>
                        <html lang="en">
                        <head>
                        <meta charset="utf-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1">
                        <title>Happy Work Anniversary!</title>
                        </head>
                        <body style="margin:0; padding:0; background-color:#f3f1ed; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f3f1ed" style="width:100%; border-collapse:collapse;">
                           <tr>
                              <td align="center" style="padding:0;">
                              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#fffdf9" style="width:100%; max-width:600px; border-top: 8px solid #8B0029; border-bottom: 8px solid #8B0029; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);">
                              <tr>
                                 <td align="center" style="padding: 4px 32px 16px 32px;">
                                    <img src="https://pma.actiknow.com/assets/actiknow-logo.png" alt="Actiknow" width="180" style="display:block; border:0;"> 
                                    <div style="width: 240px; height: 2px; background-color: #8B0029; margin: 0px auto 0 auto;"></div>
                                 </td>
                              </tr>
                                 <tr>
                                    <td align="left" style="padding:5px 7% 0; font-family:Arial, Helvetica, sans-serif; font-size:16px; line-height:27px; mso-line-height-rule:exactly; color:#111111;">
                                    <strong>Dear <span style="color: #8b0029;"> '.trim($row['name']).',</span></strong>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td align="left" style="padding:16px 7% 0; font-family:Arial, Helvetica, sans-serif; font-size:16px; line-height:27px; mso-line-height-rule:exactly; color:#111111;">
                                    Congratulations on completing <strong>'.ucwords($yearinword).' '.$year_str.' with Actiknow!</strong>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td align="left" style="padding:15px 7% 0;">
                                    <img src="'.$path1.'" width="470" style="display:block; width:470px; max-width:100%; height:auto; max-height:124px; object-fit:contain; border:0;">
                                    </td>
                                 </tr>
                                 <tr>
                                    <td align="left" style="padding:26px 7% 0; font-family:Arial, Helvetica, sans-serif; font-size:16px; line-height:27px; mso-line-height-rule:exactly; color:#111111;">
                                    Your dedication, hard work, and valuable contributions over the past year are truly appreciated. Thank you for being an important part of our journey.
                                    </td>
                                 </tr>
                                 <tr>
                                    <td align="left" style="padding:16px 7% 0;">
                                    <img src="'.$ribbon.'" width="470" alt="Happy Work Anniversary!" style="display:block; width:470px; max-width:100%; height:auto; border:0;">
                                    </td>
                                 </tr>
                                 <tr>
                                    <td align="left" style="padding:23px 7% 0; font-family:Arial, Helvetica, sans-serif; font-size:16px; line-height:27px; mso-line-height-rule:exactly; color:#111111;">
                                    We wish you continued growth, success, and many more milestones ahead!
                                    </td>
                                 </tr>
                                 <tr>
                                    <td style="padding: 18px 45px 10px 39px;">
                                    <div style="height: 1px; background-color: #8B0029; width: 100%;"></div>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td style="padding: 5px 40px 15px 40px; color: #222222; font-size: 14px; line-height: 1.6;">
                                    <p style="margin: 0 0 4px 0;">Best Regards,</p>
                                    <p style="margin: 0;">Actiknow Consulting Pvt Ltd</p>
                                    <p style="margin: 0;">M: 011 45052711</p>
                                    <p style="margin: 0;">Skype: actiknow</p>
                                    <p style="margin: 0;">
                                       <a href="https://www.actiknow.com" style="color: #8B0029; text-decoration: underline;">www.actiknow.com</a>
                                    </p>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td height="7" style="height:7px; font-size:0; line-height:7px; mso-line-height-rule:exactly;">&nbsp;</td>
                                 </tr>
                              </table>
                              </td>
                           </tr>
                        </table>
                        </body>
                        </html>';


	               // $mail = new PHPMailer;
                  $mail = new PHPMailer(true);
						$mail->isSMTP();
						$mail->SMTPDebug = 2;
						$mail->Debugoutput = 'html';
						$mail->Host = 'smtp.gmail.com';
						$mail->Port = 587;

						$mail->SMTPSecure = 'tls';
						$mail->SMTPAuth = true;
						$mail->Username = 'notifications@actiknow.com';
						// $mail->Password = 'zang kfmd pqkp spel';
						$mail->Password = 'tthf wwkz nbgu gdhx';
						$mail->setFrom('noreply.n-chatbot@actiknow.com', 'Admin Actiknow');
						$mail->Subject = 'Congratulations for Completion of '.$yearsSinceJoining.' '.$year_str.' - '.strtoupper($row['name']);
						$mail->msgHTML($body);
						$mail->addAddress($row['email'],$row['name']);

                  foreach ($bccEmails as $bcc) {
                     $mail->AddBCC($bcc);
                  }

						// if($mail->send()) {
                  //    echo "done";
                  // }

                  try {
                     if($mail->send()) {
                        echo 'done';
                     };
                     
                  } catch (Exception $e) {
                     echo "Error for ".$row['name']." : ".$mail->ErrorInfo;
                  }
         }
      }
   }

   // echo "<pre>";
   // print_r($anni_row);
   // exit();
   
   // ===================/Aniversary email query ===========================
} else {

   echo "DB connection failed...";
}
