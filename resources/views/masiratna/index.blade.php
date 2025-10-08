<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/png" href="{{ asset('public/masiratna/assets/favicon/favicon-96x96.png') }}"
        sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('public/masiratna/assets/favicon/favicon.svg') }}" />
    
    <link rel="apple-touch-icon" sizes="180x180"
        href="{{ asset('public/masiratna/assets/favicon/apple-touch-icon.png') }}" />
    <meta name="apple-mobile-web-app-title" content="Masiratna" />
    <link rel="manifest" href="{{ asset('public/masiratna/assets/favicon/site.webmanifest') }}" />
    <title>معرض مسيرتنا للدراسة في أستراليا 2025</title>
    <style>
        @font-face {
            font-family: "Tajawal";
            src: url("public/masiratna/assets/Fonts/Arabic-Tajawal/Tajawal-Regular.ttf") format("truetype");
            font-weight: 400;
        }

        @font-face {
            font-family: "Tajawal";
            src: url("public/masiratna/assets/Fonts/Arabic-Tajawal/Tajawal-Bold.ttf") format("truetype");
            font-weight: 700;
        }

        @font-face {
            font-family: "Tajawal";
            src: url("public/masiratna/assets/Fonts/Arabic-Tajawal/Tajawal-Black.ttf") format("truetype");
            font-weight: 900;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Tajawal", sans-serif;
            background: #f5efe4;
            color: #2c2c2c;
            line-height: 1.8;
        }

        /* ✅ الهيدر */
        .header {
            padding: 20px 0;
            text-align: center;
        }

        /* ✅ صورة الهيدر مع الهوامش */
        .header img {
            width: 100%;
            max-width: 1120px;
            height: auto;
            margin: 0 auto;
            display: block;
            padding-left: 20px;
            /* هامش يسار */
            padding-right: 20px;
            /* هامش يمين */
        }

        /* العناوين */
        h1 {
            font-weight: 900;
            font-size: 38px;
        }

        h2 {
            font-weight: 800;
            font-size: 32px;
        }

        h3 {
            font-weight: 700;
            font-size: 28px;
        }

        p {
            font-weight: 700;
            font-size: 20px;
            color: #000;
        }

        /* ✅ الأزرار بشكل ثابت */
        .btn {
            font-size: 31px;
            font-weight: 700;
            background: #c09c58;
            color: #fff;
            border-radius: 8px;
            width: 193px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background 0.3s;
            white-space: nowrap;
            margin-left: 25px;
            margin-right: 45px;
        }

        .btn:hover {
            background: #a47e47;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            margin: auto;
            padding: 0 15px;
        }

        /* البانر */
        .hero {
            text-align: center;
            padding: 100px 20px 0;
        }

        .hero h1 {
            margin-bottom: 20px;
        }

        .subtitle {
            margin-bottom: 30px;
            padding-top: 40px;
        }

        .city {
            text-align: center;
        }

        .city-subtitle {
            font-size: 20px;
            font-weight: 700;
            margin-top: 8px;
            color: #101010;

        }

        .buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            /* ✅ لو ما فيه مساحة تنزل الأزرار تحت بعض */
        }

        .hero-img {
            margin-top: 20px;
        }

        .hero-img img {
            width: 100%;
            height: auto;
            object-fit: cover;
            display: block;
        }

        /* عن المعرض */
        .about {
            padding: 40px 20px 30px;
            text-align: center;
        }

        .about h2 {
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
            padding-bottom: 8px;
        }

        .about h2::after {
            content: "";
            width: 40px;
            height: 3px;
            background: #c09c58;
            position: absolute;
            bottom: 0;
            right: 50%;
            transform: translateX(50%);
        }

        .about p {
            margin: 15px 0;
            max-width: 800px;
            margin-inline: auto;
        }

        .about img {
            max-width: 90%;
            height: auto;
            margin-top: 30px;
        }

        /* الفوتر */
        .footer {
            padding: 20px 0;
            margin-top: 30px;
            background: #000;
            color: #fff;
            text-align: center;
            font-size: 18px;
        }

        /* ✅ Media Queries */
        @media (max-width: 992px) {
            h1 {
                font-size: 30px;
            }

            h2 {
                font-size: 24px;
            }

            p {
                font-size: 18px;
            }
        }

        @media (max-width: 768px) {
            .header img {
                padding-left: 15px;
                padding-right: 15px;
            }

            .hero {
                padding: 60px 10px 0;
            }

            .hero h1 {
                font-size: 26px;
                line-height: 1.4;
            }

            .subtitle {
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 22px;
            }

            h2 {
                font-size: 20px;
            }

            p {
                font-size: 16px;
            }

            .hero {
                padding: 30px 10px 0;
            }

            .about img {
                max-width: 100%;
            }

            .header img {
                padding-left: 10px;
                padding-right: 10px;
            }
        }
    </style>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-984850681"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'AW-984850681');
    </script>

    <!-- Meta Pixel Code -->
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '3991251947793865');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" src="https://www.facebook.com/tr?id=3991251947793865&ev=PageView&noscript=1" />
    </noscript>

    <script type="text/javascript">
        _linkedin_partner_id = "8634081";
        window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
        window._linkedin_data_partner_ids.push(_linkedin_partner_id);
    </script>
    <script type="text/javascript">
        (function(l) {
            if (!l) {
                window.lintrk = function(a, b) {
                    window.lintrk.q.push([a, b])
                };
                window.lintrk.q = []
            }
            var s = document.getElementsByTagName("script")[0];
            var b = document.createElement("script");
            b.type = "text/javascript";
            b.async = true;
            b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
            s.parentNode.insertBefore(b, s);
        })(window.lintrk);
    </script>
    <noscript>
        <img height="1" width="1" style="display:none;" alt=""
            src="https://px.ads.linkedin.com/collect/?pid=8634081&fmt=gif" />
    </noscript>

    <script>
        ! function(e, t, n, s, u, a) {
            e.twq || (s = e.twq = function() {
                    s.exe ? s.exe.apply(s, arguments) : s.queue.push(arguments);
                },
                s.version = '1.1', s.queue = [], u = t.createElement(n), u.async = !0, u.src =
                'https://static.ads-twitter.com/uwt.js',
                a = t.getElementsByTagName(n)[0], a.parentNode.insertBefore(u, a))
        }(window, document, 'script');
        twq('init', 'o0dbp'); // Twitter/X Pixel ID
        twq('track', 'PageView');
    </script>


</head>

<body>
    <!-- ✅ الهيدر صورة واحدة -->
    <header class="header">
        <img src="{{ asset('public/masiratna/assets/Images/header.png') }}" alt="Masiratna Header" />
    </header>

    <!-- البانر -->
    <section class="hero">
        <div class="container hero-content">
            <h1>معرض مسيرتنا للدراسة في أستراليا 2025</h1>
            <h2 class="subtitle">للتسجيل اختر المدينـــــــة</h2>
            <div class="buttons">
                <div class="city">
                    <a href="{{ route('masiratna.JeddahIndex') }}" class="btn">جــــــــدة</a>
                    <p class="city-subtitle"><span> 7 </span>سبتمبر </p>
                </div>

                <div class="city">
                    <a href="{{ route('masiratna.RiyadhIndex') }}" class="btn">الريـــــاض</a>
                    <p class="city-subtitle"><span> 9 </span>سبتمبر </p>
                </div>
            </div>

        </div>
    </section>

    <div class="hero-img">
        <img src="{{ asset('public/masiratna/assets/Images/homepage_bg.png') }}" alt="معرض مسيرتنا" />
    </div>

    <!-- عن المعرض -->
    <section class="about">
        <div class="container">
            <h2>عن معرض مسيــــــرتنا</h2>
            <p>
                يسرنا في مسيرتنا، وبالتعاون مع السفارة الأسترالية والخطوط الجوية القطرية، أن ندعوكم
                لحضور معرض مسيرتنا للدراسة في أستراليا ،2025 بمشاركة نخبة من أعرق الجامعات
                الأسترالية المصنفة عالميا والمعتمدة لدى وزارة التعليم وبرامج الابتعاث.
            </p>
            <p>
                يشرفنا حضوركم والتواصل مباشرة مع ممثلي الجامعات، والتعرف على التخصصات الحديثة،
                وخيارات الدراسة، وخطوات التقديم. وأيضا لتبدأ رحلتك بثقة، استمع إلى قصص حقيقية من
                خريجين عاشوا التجربة، واسألهم عن التحديات والفرص.
            </p>
            <p>ننتظركم في فعالية تجمع الطموحين، وتفتح أبواب المستقبل.</p>
        </div>
        <img src="{{ asset('public/masiratna/assets/Images/section-1-logos.png') }}" alt="Australian Embassy" />
    </section>

    <!-- الفوتر -->
    <footer class="footer">Masiratna 2025©</footer>


</body>

</html>
