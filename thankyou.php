<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>:: balajihospital ::</title>

    <link rel="shortcut icon" href="assets/images/favicon.png">
    <link rel="icon" href="assets/images/favicon.png">

    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family: Roboto,sans-serif;
        }

        .thank-you-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, .1);
            padding: 3rem 2rem;
            border-top: 5px solid #5a1515;
            transition: .3s;
        }

        .thank-you-card:hover {
            transform: translateY(-4px);
        }

        .success-icon {
            font-size: 70px;
            background: linear-gradient(to right, #b96e16, #5a1515);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }

        .title-text {
            font-weight: 700;
            font-size: 36px;
            color: #0f172a;
        }

        .subtitle-text {
            color: #475569;
            font-size: 18px;
            margin-top: 15px;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .btn-home {
            background: linear-gradient(to right, #b96e16, #5a1515);
            color: #fff;
            padding: 10px 30px;
            border-radius: 6px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-home:hover {
            color: #fff;
            text-decoration: none;
            transform: translateY(-2px);
        }

        .logo-box img {
            max-width: 250px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">

            <div class="col-12 col-md-10 col-lg-6">

                <div class="thank-you-card text-center">

                    <div class="logo-box mb-4">
                        <img src="https://ydci.asia/images/top.jpg" alt="Spandan Hospital Logo">
                    </div>

                    <!-- <div class="success-icon">
                        <i class="bi bi-patch-check-fill"></i>
                    </div> -->

                    <h1 class="title-text">Thank You!</h1>

                    <p class="subtitle-text">
                        Your inquiry has been successfully submitted.
                        Our team at <strong>Yogi Dye Chem Industries</strong> will review your request and get back to you shortly.
                    </p>

                    <a href="default.html" class="btn-home">
                        <i ></i> Back To Home
                    </a>

                </div>

            </div>

        </div>
    </div>

</body>

</html>