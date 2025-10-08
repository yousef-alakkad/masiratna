<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>Badge</title>
    <style>
        body {
            width: 9cm;
            height: 14cm;
            margin: 0;
            padding: 0;
            font-family: 'dejavusans', sans-serif;
            text-align: center;
            direction: rtl;

            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;

            background-color: #f5efe4 !important;
            -webkit-print-color-adjust: exact;
        }


        .logo {
            margin-top: 15px;
            height: 70px;
        }

        .arabic-text h3 {
            color: #756437;
            margin-bottom: 10px;
        }

        .arabic-text h5 {
            margin-top: 0;
        }

        .qrcode {
            margin: 5px auto;
            width: 100px;
            height: 100px;
        }

        .member-name {
            font-size: 16px;
            font-weight: bold;
            margin: 15px 0 9px;
        }

        .footer {
            width: 100%;
        }
        h5{
            padding:0;
            margin:0;
        }

        @page {
            size: 9cm 14cm;
            margin: 0;
            background-color: #f5efe4 !important;

        }
    </style>
</head>

<body>
    <img src="{{ $logoData }}" class="logo" alt="logo">

    <div class="arabic-text">
        <h3>تأكيد الحضور</h3>
        <h5>لمعرض مسيرتنا للجامعات الأسترالية 2025</h5>
    </div>

    <img src="{{ $qrcodeData }}" class="qrcode" alt="QR">
    <h5>{{ $member->qrcode }}</h5>

    <div class="member-name">
        <p>{{ $member->name }}</p>
        <p>{{ $member->city }}</p>
    </div>

    <img src="{{ $footerData }}" class="footer" alt="footer">
</body>

</html>
