<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>تأكيد التسجيل</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- استدعاء خط Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Tajawal", Arial, sans-serif;
            background-color: #f5efe4;
            color: #000;
            text-align: center;
        }

        h1,
        h2,
        h3 {
            margin: 0;
            font-weight: bold;
        }

        p {
            margin: 0 0 20px;
            line-height: 1.9;
        }

        a {
            text-decoration: none;
        }

        /* للهواتف */
        @media screen and (max-width: 615px) {
            table.main-container {
                width: 100% !important;
            }

            td,
            span,
            div {
                font-size: 16px !important;
            }

            img.responsive {
                width: 100% !important;
                height: auto !important;
            }
        }
    </style>
</head>

<body>

    <!-- Wrapper -->
    <table width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f5efe4" role="presentation">
        <tr>
            <td align="center">

                <table class="main-container" width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#f5efe4"
                    align="center" style="max-width:600px; margin:0 auto; text-align:center;">

                    <!-- العنوان -->
                    <tr>
                        <td align="center">
                            <div
                                style="display:inline-block; background:#756437; color:#f5efe4; font-size:36px; font-weight:800; padding:16px 32px; border-bottom-left-radius:14px; border-bottom-right-radius:14px; line-height:1.4;">
                                تأكيــد التسجيـــل
                            </div>
                        </td>
                    </tr>

                    <!-- الشعارات -->
                    <tr>
                        <td align="center" style="padding:30px 0 15px;">
                            <img src="https://expo2025.masiratna.com/public/masiratna/assets/Images/logos.png"
                                width="700" alt="الراعي الرسمي"
                                style="display:block; max-width:100%; height:auto; margin-bottom:40px;">
                        </td>
                    </tr>

                    <!-- المحتوى -->
                    <tr>
                        <td style="padding:0 25px 35px; text-align:center; color:#000;">
                            <div
                                style="display:inline-block; background:#c09c58; color:#fff; padding:12px 32px; border-radius:22px; font-size:30px; font-weight:700; margin-bottom:30px;">
                                معرض مسيرتنا للجامعات الأسترالية 2025
                            </div>

                            <p style="font-size:25px; font-weight:600; color:#000;">
                                ،شكرًا لتسجيلك في معرض مسيرتنا الثالث للدراسة في أستراليا<br>
                                فريقنا متحمس لشوفتك
                            </p>

                            <p style="font-size:20px; color:#222;">
                                تم تأكيد تسجيلك، ولا عليك أمر وصل الخبر لحبايبك.<br>
                                وترانا في مسيرتنا نقول<br>
                                <strong style="font-size:20px;">!هالسنة غير</strong>
                            </p>

                            <a href="{{ route('masiratna.download_pdf', $member->id) }}" download
                                style="display:inline-block; background-color:#c09c58; color:#fff; padding:14px 34px; border-radius:35px; font-size:30px; font-weight:700; margin:25px 0;">
                                تحميل البادج
                            </a>

                            <p style="font-size:20px; color:#333;">
                                ولا تنسَ التسجيل في نادي الخطوط القطرية للطلاب<br>
                                 <strong style="font-size:20px;">MASIRATNA3</strong>:بالكود<br>
                                ... تراهم مدلعينك بالعروض<br>
                                <strong style="font-size:20px;">Qatar Airways | انضم إلى نادي الطلاب</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- صورة خلفية -->
                    <tr>
                        <td>
                            <img src="https://expo2025.masiratna.com/public/masiratna/assets/Images/bg.png"
                                width="600" alt="خلفية"
                                style="display:block; max-width:100%; height:auto; margin:0 auto;">
                        </td>
                    </tr>

                    <!-- الفوتر -->
                    <tr>
                        <td style="background-color:#756437; text-align:center; padding:18px;">
                            <table width="100%" cellpadding="0" cellspacing="0" align="center" role="presentation">
                                <tr>
                                    <td align="center">

                                        <!-- رقم الجوال -->
                                        <span
                                            style="display:inline-block; margin:0 14px; color:#ffffff; font-size:18px; font-weight:600;">
                                            <img src="https://expo2025.masiratna.com/public/masiratna/assets/Images/wp.png"
                                                width="34" height="34"
                                                style="vertical-align:middle; margin-left:6px; border:0;"> +966 59 236
                                            4444
                                        </span>

                                        <span
                                            style="display:inline-block; margin:0 14px; color:#ffffff; font-size:18px; font-weight:600;">
                                            <img src="https://expo2025.masiratna.com/public/masiratna/assets/Images/wp.png"
                                                width="34" height="34"
                                                style="vertical-align:middle; margin-left:6px; border:0;"> +966 55 146
                                            8888
                                        </span>

                                        <!-- الإيميل -->
                                        <span
                                            style="display:inline-block; margin:0 14px; color:#ffffff; font-size:18px; font-weight:600;">
                                            <img src="https://expo2025.masiratna.com/public/masiratna/assets/Images/email.png"
                                                width="34" height="34"
                                                style="vertical-align:middle; margin-left:6px; border:0;">
                                            <a href="mailto:info@masiratna.com"
                                                style="color:#ffffff; text-decoration:none;"> info@masiratna.com </a>
                                        </span>

                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>
                <!-- End main container -->

            </td>
        </tr>
    </table>

</body>

</html>
