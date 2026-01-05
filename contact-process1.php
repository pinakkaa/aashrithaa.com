<?php

session_start();

/*define("WEBMASTER_EMAIL", 'ravi.k@imsolutions.mobi');
define("WEBMASTER_EMAIL1", 'aqib@imsolutions.mobi');
define("WEBMASTER_EMAIL2", 'ravi.k@imsolutions.mobi');
*/



define("WEBMASTER_EMAIL", 'info@imsolutions.mobi');
//define("WEBMASTER_EMAIL1", 'atul@imsolutions.mobi');
define("WEBMASTER_EMAIL2", 'info@aashrithaa.com');
define("WEBMASTER_EMAIL3", 'sales@aashrithaa.com');




error_reporting(E_ALL ^ E_NOTICE);

function ValidateEmail($value) {
    $regex = '/^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/i';
    if ($value == '') {
       return false;
    } else {
        $string = preg_replace($regex, '', $value);
    }
    return empty($string) ? true : false;
}

function validate_mobile($phone)
{
    return preg_match('/^[0-9]{10}+$/', $phone);
}

if ($_POST) {

    $name = stripslashes(trim($_POST['name']));

    $email = stripslashes(trim($_POST['email']));

    // $ccode = trim(str_replace('+','',$_POST['ccode']));

    $phone = stripslashes(trim($_POST['phone']));

    $query = stripslashes(trim($_POST['message']));

    $project = $_POST['projectname'];

    $subject = 'Enquiry from Aashrithaa Website';

    $error = '';

// Check fullname

  if (!$name || empty($name)) {

        $error .= 'Please enter your Name.<br />';

        die('<p style="color:red;width:100%;">Please enter your Name</p>');

    }

    if (!$email || empty($email)) {

        $error .= 'Please enter an e-mail address.<br />';

        die('<p style="color:red;width:100%;">Please enter an e-mail address</p>');

    }

    if ($email && !ValidateEmail($email)) {

        $error .= 'Please enter a valid e-mail address.<br />';

        die('<p style="color:red;width:100%;">Please enter a valid e-mail address</p>');

    }

    if (!$ccode) {

      //  $error .= 'Please Select your Country Code.<br />';

      //  die('<p style="color:red;width:100%;">Please Select your Country Code</p>');

    }

    if (!$phone || !validate_mobile($phone)) {

        $error .= 'Enter 10 digit mobile number.<br />';

        die('<p style="color:red;width:100%;">Enter 10 digit mobile number</p>');

    }

    if (!$phone || empty($phone)) {

        $error .= 'Please enter your phone.<br />';

        die('<p style="color:red;width:100%;">Please enter your phone</p>');

    }

    if (!$query || empty($query)) {

        $error .= 'Please enter your message.<br />';

        die('<p style="color:red;width:100%;">Please enter your message</p>');

    }

    if(strlen($query) != mb_strlen($query, 'utf-8')) {

        $error .= 'Please enter English words only.<br>';

        die('<p style="color:red;width:100%;margin:0px;">Please enter English words only</p>');

    }

        

    if(strpos($query , 'http://') !== false) {

        $error .= 'Invalid Message!.<br>';

        die('<p style="color:red;width:100%;margin:0px;">Invalid Message!</p>');

    }

        

    if(strpos($query , 'https://') !== false) {

        $error .= 'Invalid Message!.<br />';

        die('<p style="color:red;width:100%;margin:0px;">Invalid Message!</p>');

    }

        

    if(strlen($query)>200) {

        $error .= 'Characters limit 200 only!.<br />';

        die('<p style="color:red;width:100%;margin:0px;">Characters limit 200 only!</p>');

    }

        

    if(preg_match("/<[^<]+>/",$query,$m) == 1) {

        $error .= 'Invalid Message!.<br />';

        die('<p style="color:red;width:100%;margin:0px;">Invalid Message!</p>');

    }

        

    

   

    $email_name = "Aashrithaa";

    $email_to = "noreply@aashrithaa.com";

    $headers = 'MIME-Version: 2.0' . "\r\n";

    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

    $headers .= 'From: ' . $email_name . ' <' . $email_to . '>' . "\r\n";

    $message = '<table cellspacing="0" cellpadding="0" style="width:100%; border-bottom:1px solid #eee; font-size:12px; line-height:135%">

        

        

        <tr align="center">

            <td colspan="3" style="text-align:center; background-color:#fff;">

              <img src="https://aashrithaa.com/img/aa-logo.webp" style="max-height:100px !important;">

            </td>

        </tr>

        <tr style="background-color:#f5f5f5">

                <th style="vertical-align:top ;color:#222; text-align:left; padding:7px 9px 7px 9px; border-top:1px solid #eee">Name <span style="color:red">*</span></th>

                        <td style="vertical-align:top; color:#333; width:60%; padding:7px 9px 7px 0; border-top:1px solid #eee">' . $name . '</td>

        </tr>

        <tr style="">

                <th style="vertical-align: top;color:#222; text-align:left; padding:7px 9px 7px 9px; border-top:1px solid #eee">Email <span style="color:red">*</span></th>

                        <td style="vertical-align:top;color:#333;width:60%;padding:7px 9px 7px 0;border-top:1px solid #eee">' . $email . '</td>

        </tr>

        <tr style="background-color:#f5f5f5">

                <th style="vertical-align:top; color:#222; text-align:left; padding:7px 9px 7px 9px; border-top:1px solid #eee">Phone Number <span style="color:red">*</span></th>

                        <td style="vertical-align:top;c olor:#333; width:60%; padding:7px 9px 7px 0; border-top:1px solid #eee">' .$ccode.'  '. $phone . '</td>

        </tr>

        <tr>

                <th style="vertical-align:top; color:#222; text-align:left; padding:7px 9px 7px 9px; border-top:1px solid #eee">Message <span style="color:red">*</span></th>

                        <td style="vertical-align:top;c olor:#333; width:60%; padding:7px 9px 7px 0; border-top:1px solid #eee">' . $query . '</td>

        </tr>
 <tr>

                <th style="vertical-align:top; color:#222; text-align:left; padding:7px 9px 7px 9px; border-top:1px solid #eee">Message <span style="color:red">*</span></th>

                        <td style="vertical-align:top;c olor:#333; width:60%; padding:7px 9px 7px 0; border-top:1px solid #eee">' . $project . '</td>

        </tr>
        

    </table>';

    

            //ini_set("sendmail_from", 'info@imsolutions.mobi'); // for windows server

            $mail = mail(WEBMASTER_EMAIL,$subject,$message,$headers,'-freturn@aashrithaa.com');        

            $mail1 = mail(WEBMASTER_EMAIL2,$subject,$message,$headers,'-freturn@aashrithaa.com'); 
           // $mail1 = mail(WEBMASTER_EMAIL2,$subject,$message,$headers,'-freturn@aashrithaa.com'); 
            $mail1 = mail(WEBMASTER_EMAIL3,$subject,$message,$headers,'-freturn@aashrithaa.com'); 


         // if($mail ||  $mail1 )

         if(true) {

            $leaddata = array (
                "sell_do" => array(
                    "analytics" => array("utm_content" => '', "utm_term" =>'',"utm_source"=>''),
                    "campaign" => array("srd" => '647f1cc68eb6d84d9c54ae9b'),
                    "form" => array(
                        "requirement" => array("property_type" => "flat"), 
                        "custom" => array(), 
                        "note" => array('content'=>$query), 
                        "lead" => array ("name" =>$name, "phone" =>$phone,"email"=>$email)
                    )
                ),
                "api_key" =>'3b6ad2cd93ee2826d20e886e8f7e5a60'
            );
          
            $ch = curl_init('https://app.sell.do/api/leads/create.json');
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($leaddata));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            curl_close($ch);




            date_default_timezone_set('Asia/Kolkata');
            $utilities_path = __DIR__ . DIRECTORY_SEPARATOR . "./../utilities";
            $google_helper = $utilities_path . "/google/helper.php";
            require_once($google_helper);
            $data = [$name, $phone, $email, $query,'Vijayashree Enclave'];
            $sheet_id = "10K-mTaOJBqmxubyTyoiamGHcsjPI2wG1b2_UOahzK_E";
            if(saveDataToSheet($sheet_id,$data)){ 
                echo  'OK';
                die();
            }
         }

      

   

}

