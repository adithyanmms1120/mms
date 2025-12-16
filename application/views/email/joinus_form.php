<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Join Us Form Submission</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background-color: #ffffff; border: 1px solid #e0e0e0;">
        <tr>
            <td style="text-align: center; padding: 20px;">
                <!-- Logo -->
                <img src="https://academystjosephs.com/assets/images/logo-dark.png" alt="Your Logo" style="max-width: 150px;">
            </td>
        </tr>
        <tr>
            <td style="padding: 20px;">
                <h2 style="margin-bottom: 10px;">New Join Us Form Submission</h2>
                <p style="margin-top: 0;">Here are the details submitted via the Join Us form:</p>
                <table cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse;">
                    <tr style="background-color: #f2f2f2;">
                        <td style="border: 1px solid #ddd;"><strong>Full Name</strong></td>
                        <td style="border: 1px solid #ddd;"><?php echo $full_name ?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>Email</strong></td>
                        <td style="border: 1px solid #ddd;"><?php echo $email ?></td>
                    </tr>
                    <tr style="background-color: #f2f2f2;">
                        <td style="border: 1px solid #ddd;"><strong>Phone Number</strong></td>
                        <td style="border: 1px solid #ddd;"><?php echo $phone_number ?></td>
                    </tr>
                    <tr style="background-color: #f2f2f2;">
                        <td style="border: 1px solid #ddd;"><strong>Parent/Guardian Phone Number</strong></td>
                        <td style="border: 1px solid #ddd;"><?php echo $parent_phone_number ?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>Gender</strong></td>
                        <td style="border: 1px solid #ddd;"><?php echo $gender ?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>DOB</strong></td>
                        <td style="border: 1px solid #ddd;"><?php echo $dob ?></td>
                    </tr>
                    <tr style="background-color: #f2f2f2;">
                        <td style="border: 1px solid #ddd;"><strong>Course</strong></td>
                        <td style="border: 1px solid #ddd;"><?php echo $course ?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>State</strong></td>
                        <td style="border: 1px solid #ddd;"><?php echo $state ?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #ddd;"><strong>District</strong></td>
                        <td style="border: 1px solid #ddd;"><?php echo $district ?></td>
                    </tr>
                </table>
                <p style="margin-top: 20px;">Regards,<br>Dynomiz Team</p>
            </td>
        </tr>
    </table>
</body>

</html>