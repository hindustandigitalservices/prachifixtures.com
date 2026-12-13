<?php



    if(isset($_POST['email'])) {

        // EDIT THE 2 LINES BELOW AS REQUIRED

     

        function died($error) {

            // your error code can go here

            echo "We are very sorry, but there were error(s) found with the form you submitted. ";

            echo "These errors appear below.<br /><br />";

            echo $error."<br /><br />";

            echo "Please go back and fix these errors.<br /><br />";

            die();

        }

        // validation expected data exists

        if(!isset($_POST['name']) ||

           !isset($_POST['company']) ||

           !isset($_POST['phone']) ||

           !isset($_POST['email']) ||

		   !isset($_POST['product']) ||

           !isset($_POST['city']) ||

           !isset($_POST['message']))

		   // !isset($_POST['cd']))

		   {

            died('We are sorry, but there appears to be a problem with the form you submitted.');       

        }

		

        $name = $_POST['name']; // required

        $company= $_POST['company']; // required

        $phone = $_POST['phone']; // required

        $email = $_POST['email']; // not required

        $message = $_POST['message']; // required

		$product = $_POST['product']; // required

        $city = $_POST['city']; // required

		

        $error_message = "";

        $email_exp = '/^[A-Za-z0-9._%-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,4}$/';

        if(!preg_match($email_exp,$email)) {

            $error_message .= 'The Email Address you entered does not appear to be valid.<br />';

        }

        $string_exp = "/^[A-Za-z .'-]+$/";

        if(!preg_match($string_exp,$name)) {

            $error_message .= 'The  Name you entered does not appear to be valid.<br />';

        }

        if(!preg_match($string_exp,$company)) {

            $error_message .= 'The company  Name you entered does not appear to be valid.<br />';

        }

        if(strlen($message) < 2) {

            $error_message .= 'The message you entered do not appear to be valid.<br />';

        }

        if(strlen($error_message) > 0) {

            died($error_message);

        }

	// 	if($_POST['cd']!=$captcha)

	// {

	

	// 	$error_message .= 'Please Enter Valid Captcha Code.';

		

	// }

        $email_message = "Form details below.\n\n";

        function clean_string($string) {

            $bad = array("content-type","bcc:","to:","cc:","href");

            return str_replace($bad,"",$string);

        }

	

	

        $email_message .= "Name: ".clean_string($name)."\n";

        $email_message .= "Company Name: ".clean_string($company)."\n";

        $email_message .= "Email: ".clean_string($email)."\n";

		$email_message .= "Phone: ".clean_string($phone)."\n";

		$email_message .= "Product Name: ".clean_string($product)."\n";

        $email_message .= "City: ".clean_string($city)."\n";

        $email_message .= "Message: ".clean_string($message)."\n";

        // create email headers

		

		$email_to = "marketing@prachifixtures.com,sales@hindustandigitalservices.com";

        $email_subject = "Enquiry From www.prachifixtures.com";

		

      $headers = 'From: '.$email."\r\n".

    'Bcc: ' . "\r\n" .

    'X-Mailer: PHP/' . phpversion();

        @mail($email_to, $email_subject, $email_message, $headers);  

		   echo "<script type='text/javascript'>alert('Your email was sent!')</script>";

echo "<script>document.location='contact-us.php'</script>";



		   }

        ?>

