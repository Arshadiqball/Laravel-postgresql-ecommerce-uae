    <!DOCTYPE html>
    <html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml"
        xmlns:o="urn:schemas-microsoft-com:office:office">
    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title></title>    
    </head>
    
    <body style="margin: 0; color: #ffffff; background-color:#000;">
            
        <div marginwidth="0" marginheight="0">
        <div marginwidth="0" marginheight="0" id="" dir="ltr" style="background-color: #000; margin:0;padding:20px 0 20px 0;width:100%; margin: 0;">
    
        <table border="0" cellpadding="0" cellspacing="0" height="100%" width="100% ">
            <tbody>
                <tr>
                    <td align="center" valign="top">
                        <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #eee;border: 0px solid #dadada;border-radius: 10px!important;overflow: hidden;">
                            <tbody>
                                <tr>
                                    <td style="background: #eee;">
                                        <div style="padding: 15px 20px; background:#eee; padding-bottom: 15px;">
                                            <table style="background:#eee; font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;font-size:14px;width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <td align="center" >
                                                             <img src="{{ asset('') }}admin-assets/assets/img/admin_black_logo.png" alt="" style="max-width: 190px; margin-bottom: 0px; ">
                                                             
                                                        </td>
                                                        
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            <tr>
                            <td align="center" valign="top" style="background: #FFF;">
                                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background: #000000;">
                                    <tbody>
                                    <tr>
                                        <td valign="top" style="background-color: #FFF; padding:0;">
                                            <table border="0" cellpadding="20" cellspacing="0" width="100%" style="font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                                                <tbody>
                                                <tr>
                                                    <td valign="top" style="padding-bottom: 0px;">

                                                        <div  style="color:#636363;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;font-size:14px;line-height:150%;text-align:left;margin-top: 30px">
                                                            <h4 style="font-weight: 600; font-size: 18px; color: #000000;">Dear {{$user->first_name." ".$user->last_name}},</h4>
                                                            <p style="margin:0 0 16px; font-size: 14px; line-height: 26px; color: #000000; text-align: left;">
                                                                Your account has been verified and now you can login to your {{ config('app.name') }} account using your registered email id and password .</p>

                                                               <p style="margin:0 0 16px; font-size: 14px; line-height: 26px; color: #000000; text-align: left;">
                                                                    <a style="text-decoration: none;color: #2C93FA;" href="{{$link}}" target="_blank" rel="noopener noreferrer">Click Here</a> to Login
                                                                </p>

                                                               

                                                                   
                                                        </div>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="background: #eee">
                                <div style="padding: 20px; background: #eee">
                                    <table style="background: #eee; font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;font-size:14px;width: 100%;">
                                        <tbody>
                                            
                                            <tr>
                                                <td style="width: 100%;" colspan="2">
                                                    <table style="font-size: 14px; width: 100%;">
                                                        <tbody>
                                                            

                                                            <tr>
                                                                <td colspan="2" valign="middle"
                                                                    style="padding:0;border:0;color:#aac482;font-family:Arial;font-size:12px;line-height:125%;text-align:center; background: #eee">
                                                                  
                                                                    <p style="color: #000; margin-top: 0px; margin-bottom: 20px;">
                                                                            <a href="{{ route('seller-policy') }}" style="font-size: 14px; text-decoration: none; margin-right: 15px;    color: #ff7900;">Seller Policy</a>
                                                                            <a href="{{ route('handwi-payment-policy') }}" style="font-size: 14px; text-decoration: none;    color: #ff7900;">Locaffy Payment Policy</a>
                                                                        </p>
                                                                    <p style="color: #000;">&#169;{{date('Y')}} {{ config('app.name') }}. All Rights Reserved.</p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
       
        </tbody>
    </table>

</div>
</div>

</body>

</html>