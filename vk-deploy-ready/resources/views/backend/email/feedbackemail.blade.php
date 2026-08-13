<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training Approval/Rejection</title>
<style type="text/css">

.header-top .logo img.Stamplogo {width: 40px;}
p {font-size: 15px;}
.content {width: 100%;max-width: 600px;margin: 20px auto;padding-bottom: 70px;border-bottom: 6px solid #dc3226;}
.header img {margin: auto;display: table;width: 120px;position: relative;margin-top: -50px;}
.innerpadding {padding: 30px 30px 0 30px;}
.h1, .h2 {color: #153643;}
.h1 {font-size: 28px;line-height: 36px;font-weight: bold;}
.h2 {padding: 0 30px 15px 30px;line-height: 24px;font-weight: 700;font-size: 24px;text-align: center;margin-bottom: 0;color: #444758;}

.Apply_btn:hover {background: #dc3226;}
.HeaderLogo{ width: 100%;max-width: 600px; margin: 10px auto 0;}
.HeaderLogo .mainLogo img.nicLogo{width: 140px;vertical-align: middle;filter: brightness(0) invert(1);}
.HeaderLogo .mainLogo img.stampLogo{width: 28px;vertical-align: middle;filter: brightness(0) invert(1);margin-right: 5px;}
.HeaderLogo .mainLogo img.vidyakoshLogo{width: 180px;vertical-align: middle;filter: brightness(0) invert(1);}
.socialLogo {text-align: center;}
.socialLogo img {width: 42px;margin: 0 2px;}
</style>
</head>
<body style="margin: 0;padding: 0;min-width: 100%!important;background: linear-gradient(180deg, rgba(220,50,38,1) 0%, rgba(220,50,38,1) 35%, rgba(236,236,236) 35%);">

<table width="100%" class="HeaderLogo">
    <tr>
        <td width="50%">
            <table align="left" width="100%">
                <tr class="mainLogo">
                    <td>
                        <img src="{{asset('email/stampLogo.png')}}" class="stampLogo">
                        <img src="{{asset('email/nicLogo.png')}}" class="nicLogo"></td>
                </tr>
            </table>
        </td>
            <td width="50%">
            <table align="right" width="100%">
                <tr class="mainLogo">
                    <td align="right">
                        <img src="{{asset('email/vidyakoshLogo.png')}}" class="vidyakoshLogo">
                </tr>
            </table>
        </td>
    </tr>
</table>
<div >
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td><table style="margin-top: 25px;margin-left: 170px;"bgcolor="#ffffff" class="content" align="center" cellpadding="0" cellspacing="0" border="0" >
        <!--<tr>
          <td class="header-top"><table align="left" border="0" cellpadding="0" cellspacing="0" width="100%;">
              <tr class="logo">
                <td><img src="{{asset('email/emailer_Topshape.png')}}"></td>
              </tr>
            </table>
          </td>
        </tr>
        <!-- <tr>
          <td class="header"><table align="left" border="0" cellpadding="0" cellspacing="0" width="100%;">
              <tr>
                <td> 
                    <img src="{{asset('email/verifyemail_icon.png')}}">
                </td>
              </tr>
            </table></td>
        </tr>
        <tr>
          <td class="innerpadding"><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><p>Hello {{$name}},</p></td>
              </tr>
              <tr>
                <td class="h2" style="text-align: center;">Check Your Training Approval Request</td>
              </tr>
            </table></td>
        </tr> -->
        <tr> 
          <!-- Sec 1 -->
          <td style="margin: 20px 30px 0;display: flex;"><table align="left" border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td><p style="color: #606879;margin-top: 0; font-size: 14px;padding: 0 25px;"><?php echo $content; ?></p></td>
              </tr>
              <tr>
                <td>
                
                </td>
              </tr>
            </table></td>
        </tr>
        
      </table>
      
     </td>
  </tr>
</table>
<table width="100%" class="HeaderLogo" style="margin-top: 0; margin-bottom: 10px;">
  <tr>
    <td>
      <table align="left" width="100%">
        <tr class="socialLogo">
          <td>
            <img src="{{asset('email/facebook.png')}}">
            <img src="{{asset('email/youtube.png')}}">
            <img src="{{asset('email/twitter.png')}}">
            <img src="{{asset('email/instagram.png')}}">
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</div>
</body>
</html>