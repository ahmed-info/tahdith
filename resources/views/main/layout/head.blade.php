<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>وكالة تحديث الاخبار</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body[dir="rtl"] {
            font-family: 'Tajawal', sans-serif;
        }

        body[dir="ltr"] {
            font-family: 'Inter', sans-serif;
        }

        .breaking-news-ticker {
            animation: ticker 30s linear infinite;
        }

        @keyframes ticker {
            0% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        .language-switcher {
            transition: all 0.3s ease;
        }

        .activeColor {
            color: #DC2626 !important;
        }

        .ad-container2 {
            transition: transform 0.3s ease;
        }


        .ad-container2:hover {
            transform: translateY(-5px);

        }



        .ad-label {
            font-size: 0.7rem;
            letter-spacing: 0.5px;
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            /* نسبة 16:9 */
            height: 0;
            overflow: hidden;
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }
    </style>
</head>
