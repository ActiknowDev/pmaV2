<?php
error_reporting(0);
require __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
$conn = mysqli_connect("localhost", "root", "Acti@n8n@know25", "pma");
// $conn = mysqli_connect("localhost", "root", "", "pmav2");

if ($conn) {
   
   $holidaydatas = [];

   // ================== Fetch Holidays ==================
   $holidays = "SELECT start FROM holidays WHERE deleted = 0";
   $holiday_query = mysqli_query($conn, $holidays);

   while ($holidaydata = mysqli_fetch_assoc($holiday_query)) {
      $holidaydatas[] = date('m-d', strtotime($holidaydata['start']));
   }

   // ================== Current Day Check ==================
   $current_day = date('l');
   $today_md = date('m-d');

   // ❌ Do nothing on non-working day
   if ($current_day == 'Saturday' || $current_day == 'Sunday' || in_array($today_md, $holidaydatas)) {
      echo 'Failed';
      exit();
   }

   // ================== Build Birthday Date List ==================
   $check_dates = [];
   $today = new DateTime();
   $check_dates[] = $today->format('m-d');

   $loop_date = clone $today;

   while (true) {
      $loop_date->modify('-1 day');

      $day_name = $loop_date->format('l');
      $md = $loop_date->format('m-d');

      // If holiday OR weekend → include
      if ($day_name == 'Saturday' || $day_name == 'Sunday' || in_array($md, $holidaydatas)) {
         $check_dates[] = $md;
      } else {
         break; // stop at last working day
      }
   }

   // ================== Build SQL Conditions ==================
   $date_conditions = [];
   foreach ($check_dates as $date) {
      $date_conditions[] = "DATE_FORMAT(employee_details.email_dob, '%m-%d') = '$date'";
   }

   $date_sql = implode(' OR ', $date_conditions);

   // ================== Final Birthday Query ==================
   $employee_birthday = "
   SELECT 
      users.id AS uid,
      users.name,
      users.email,
      employee_details.email_dob AS dob,
      employee_details.doj AS doj
   FROM users
   INNER JOIN employee_details ON users.id = employee_details.user_id
   WHERE users.company_id = 10
   AND users.deleted = 1
   AND users.status = 1
   AND ($date_sql)
   ";

   // ================== Execute ==================
   $query = mysqli_query($conn, $employee_birthday);

   // var_dump($query);
   // exit();

   if (!$query) {
      die("Query failed: " . mysqli_error($conn));
   }

   $row = mysqli_num_rows($query);
   if ($row > 0) {
      $data = array();

      while ($row = mysqli_fetch_assoc($query)) {
        $dob = $row['dob'];
        $uid = $row['uid'];
        $dob_date = date('d', strtotime($dob));
        $current_date = date('d');
      //   var_dump($row);
      //    exit();

        if ($dob_date != $current_date) {
            $beleted = 'belated';
        } else {
            $beleted = 'very';
        }

        if (empty($row['email'])) {
            echo "Email missing for ".$row['name']."<br>";
            continue;
         }

   $image_array = array("https://pma.actiknow.com/assets/birthday_new/1.jpg", "https://pma.actiknow.com/assets/birthday_new/2.jpg", "https://pma.actiknow.com/assets/birthday_new/3.jpg", "https://pma.actiknow.com/assets/birthday_new/4.jpg", "https://pma.actiknow.com/assets/birthday_new/5.jpg","https://pma.actiknow.com/assets/birthday_new/6.jpg","https://pma.actiknow.com/assets/birthday_new/7.jpg","https://pma.actiknow.com/assets/birthday_new/8.jpg","https://pma.actiknow.com/assets/birthday_new/9.jpg","https://pma.actiknow.com/assets/birthday_new/10.jpg");
   $randomImage = array_rand($image_array);
   $randomImageGet = $image_array[$randomImage];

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
   // $bccEmails = ['devendra.singh@actiknow.com','devendra.singh+1@actiknow.com','seema.rawat@actiknow.com','pinkey.yadav@actiknowbi.com'];
      // var_dump($bccEmails);
      // exit();
         $path = $randomImageGet;
	            $body = '
	                    <!DOCTYPE html>
                        <html lang="en">
                        <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Happy Birthday, '.trim($row['name']).'!</title>
                        </head>
                        <body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, Helvetica, sans-serif;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f4f4f4; padding: 24px 0;">
                           <tr>
                              <td align="center">
                              <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; width: 100%; background-color: #ffffff; border-top: 8px solid #8B0029; border-bottom: 8px solid #8B0029; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
                                 <tr>
                                    <td align="center" style="padding: 32px 32px 16px 32px;">
                                 <img src="https://pma.actiknow.com/assets/actiknow-logo.png" alt="Actiknow" width="180" style="display:block; border:0;"> 
                                    <div style="width: 240px; height: 2px; background-color: #8B0029; margin: 14px auto 0 auto;"></div>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td style="padding: 16px 24px 24px 24px; color: #222222; font-size: 16px; line-height: 1.6;">
                                    <p style="margin: 0 0 14px 0;">Hi everyone,</p>
                                    <p style="margin: 0 0 14px 0;">
                                       Let\'s take a moment to wish <strong style="color: #8B0029;">'.trim($row['name']).'</strong> a '.$beleted.' Happy Birthday!
                                    </p>
                                    <p style="margin: 0;">
                                       May your special day be filled with happiness, laughter, and wonderful memories. Wishing you good health, continued success, and a fantastic year ahead!
                                    </p>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td align="center" style="padding: 0 24px;">
                                    <img src="'.$path.'"
                                          alt="Happy Birthday Cake"
                                          width="552"
                                          style="display: block; width: 100%; max-width: 552px; height: auto; border: 0; border-radius: 6px;">
                                    </td>
                                 </tr>
                                 <tr>
                                    <td align="center" style="padding: 16px 24px 24px 24px;">
                                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="background-color: #8B0029; border-radius: 4px;">
                                       <tr>
                                          <td align="center" style="padding: 12px 36px; color: #ffffff; font-size: 22px; font-weight: bold; letter-spacing: 0.4px;">
                                          Happy Birthday, '.trim($row['name']).'!
                                          </td>
                                       </tr>
                                    </table>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td style="padding: 0 24px;">
                                    <div style="height: 1px; background-color: #8B0029; width: 100%;"></div>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td style="padding: 16px 24px 24px 24px; color: #222222; font-size: 14px; line-height: 1.6;">
                                    <p style="margin: 0 0 4px 0;">Best Regards,</p>
                                    <p style="margin: 0;">Actiknow Consulting Pvt Ltd</p>
                                    <p style="margin: 0;">M: 011 45052711</p>
                                    <p style="margin: 0;">Skype: actiknow</p>
                                    <p style="margin: 0;">
                                       <a href="https://www.actiknow.com" style="color: #8B0029; text-decoration: underline;">www.actiknow.com</a>
                                    </p>
                                    </td>
                                 </tr>

                              </table>

                              </td>
                           </tr>
                        </table>

                        </body>
                        </html>';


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
						$mail->Subject = 'BIRTHDAY WISHES - '.strtoupper($row['name']);
						$mail->msgHTML($body);
						$mail->addAddress($row['email'],$row['name']);

                  foreach ($bccEmails as $bcc) {
                     $mail->AddBCC($bcc);
                  }
                  
						try {
                     if($mail->send()) {
                        echo 'done';
                     };
                     
                  } catch (Exception $e) {
                     echo "Error for ".$row['name']." : ".$mail->ErrorInfo;
                  }
      }
   
      // echo "<pre>";
      // print_r($data);
   }

   // ===================/Birthday Emails========================================
} else {

   echo "DB connection failed...";
}
