<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BankShield | Banking with Confidence</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #101d35;
            --navy-light: #1b2d4b;
            --gold: #c9a96e;
            --gold-light: #e3cca0;
            --ink: #17243a;
            --muted: #758096;
            --cream: #f8f7f3;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            background: var(--cream);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            height: 82px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--white);
            border-bottom: 1px solid #ecebe6;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: var(--navy);
            color: var(--gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: 700;
        }

        .brand-name {
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -0.7px;
            color: var(--navy);
        }

        .brand-name span {
            color: var(--gold);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 34px;
        }

        .nav-link {
            color: #596477;
            font-size: 13px;
            font-weight: 600;
            transition: color .2s;
        }

        .nav-link:hover {
            color: var(--gold);
        }

        .login-btn {
            background: var(--navy);
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .login-btn:hover {
            background: var(--navy-light);
            transform: translateY(-1px);
        }

        .hero {
            min-height: 620px;
            background:
                radial-gradient(circle at 82% 35%, rgba(201,169,110,.15), transparent 27%),
                linear-gradient(115deg, #101d35 0%, #162743 65%, #203451 100%);
            color: white;
            padding: 100px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 480px;
            height: 480px;
            border: 1px solid rgba(201,169,110,.17);
            border-radius: 50%;
            right: -120px;
            bottom: -260px;
        }

        .hero-content {
            max-width: 610px;
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--gold-light);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-bottom: 27px;
        }

        .eyebrow::before {
            content: "";
            width: 27px;
            height: 1px;
            background: var(--gold);
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(43px, 5.2vw, 69px);
            font-weight: 500;
            line-height: 1.13;
            letter-spacing: -1.5px;
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: var(--gold-light);
        }

        .hero-description {
            max-width: 490px;
            color: #c2cada;
            font-size: 15px;
            line-height: 1.9;
            margin-bottom: 36px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        .primary-btn {
            background: var(--gold);
            color: #17243a;
            padding: 15px 27px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .primary-btn:hover {
            background: var(--gold-light);
            transform: translateY(-2px);
        }

        .secondary-btn {
            color: white;
            font-size: 13px;
            font-weight: 600;
            border-bottom: 1px solid rgba(255,255,255,.5);
            padding-bottom: 5px;
        }

        .hero-visual {
            width: 390px;
            max-width: 100%;
            position: relative;
            z-index: 1;
        }

        .bank-card {
            background: linear-gradient(135deg, #263d5d, #15243d);
            border: 1px solid rgba(227,204,160,.45);
            border-radius: 17px;
            padding: 29px;
            min-height: 235px;
            box-shadow: 0 25px 65px rgba(0,0,0,.3);
            transform: rotate(3deg);
            position: relative;
            overflow: hidden;
        }

        .bank-card::after {
            content: "";
            position: absolute;
            width: 210px;
            height: 210px;
            border: 1px solid rgba(227,204,160,.2);
            border-radius: 50%;
            right: -75px;
            top: -80px;
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .card-logo {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .card-chip {
            width: 39px;
            height: 29px;
            border-radius: 6px;
            background: linear-gradient(135deg, #e3cca0, #b28b4e);
            opacity: .9;
        }

        .card-number {
            margin-top: 48px;
            font-size: 19px;
            letter-spacing: 4px;
            color: #e6e4df;
        }

        .card-bottom {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
            color: #c5cbd4;
            font-size: 10px;
            letter-spacing: 1.5px;
        }

        .card-bottom strong {
            display: block;
            color: white;
            font-size: 12px;
            margin-top: 5px;
            letter-spacing: .5px;
        }

        .security-note {
            margin-top: 35px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #d0d6df;
            font-size: 12px;
        }

        .security-icon {
            width: 35px;
            height: 35px;
            border: 1px solid rgba(227,204,160,.5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold-light);
            font-size: 16px;
        }

        .features {
            padding: 90px 8%;
            background: var(--cream);
        }

        .section-heading {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 50px;
        }

        .section-label {
            color: #a98750;
            font-size: 11px;
            letter-spacing: 2.5px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            color: var(--navy);
            font-weight: 600;
            margin-bottom: 13px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            max-width: 1120px;
            margin: auto;
        }

        .feature-card {
            background: white;
            padding: 34px 29px;
            border: 1px solid #ecebe6;
            border-radius: 9px;
            transition: .25s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: #d8c49f;
            box-shadow: 0 15px 35px rgba(20,35,58,.07);
        }

        .feature-icon {
            width: 49px;
            height: 49px;
            border-radius: 10px;
            background: #f4f0e7;
            color: #9d7941;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 22px;
        }

        .feature-card h3 {
            font-size: 17px;
            color: var(--navy);
            margin-bottom: 11px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .closing {
            background: #eeeae1;
            padding: 65px 8%;
            text-align: center;
        }

        .closing h2 {
            font-family: 'Playfair Display', serif;
            color: var(--navy);
            font-size: 34px;
            margin-bottom: 13px;
        }

        .closing p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 27px;
        }

        .footer {
            background: #0d182b;
            padding: 30px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            color: #aeb8c8;
            font-size: 12px;
        }

        .footer-brand {
            color: white;
            font-weight: 700;
            font-size: 15px;
        }

        .footer-brand span {
            color: var(--gold);
        }

        @media (max-width: 850px) {
            .hero {
                padding: 75px 7%;
                flex-direction: column;
                align-items: flex-start;
            }

            .hero-visual {
                width: 360px;
                align-self: center;
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 580px) {
            .navbar {
                padding: 0 5%;
                height: 72px;
            }

            .nav-right {
                gap: 13px;
            }

            .nav-link {
                display: none;
            }

            .login-btn {
                padding: 10px 16px;
            }

            .hero {
                padding: 70px 7%;
                min-height: auto;
            }

            .hero h1 {
                font-size: 43px;
            }

            .hero-description {
                font-size: 14px;
            }

            .hero-visual {
                width: 100%;
            }

            .bank-card {
                min-height: 210px;
                padding: 23px;
            }

            .card-number {
                font-size: 15px;
            }

            .features {
                padding: 65px 6%;
            }

            .section-heading h2 {
                font-size: 30px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .closing h2 {
                font-size: 28px;
            }

            .footer {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="/" class="brand">
            <div class="brand-mark">B</div>
            <div class="brand-name">Bank<span>Shield</span></div>
        </a>

        <div class="nav-right">
            <a href="#features" class="nav-link">Our Services</a>
            <a href="#about" class="nav-link">About</a>
            <a href="{{ route('login') }}" class="login-btn">Secure Login ↗</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <div class="eyebrow">A smarter banking experience</div>

            <h1>
                Your Money.<br>
                Your Future.<br>
                <span>Protected.</span>
            </h1>

            <p class="hero-description">
                Experience a smarter way to manage your banking.
                BankShield brings account management, financial services
                and intelligent fraud monitoring together in one secure platform.
            </p>

            <div class="hero-actions">
                <a href="{{ route('login') }}" class="primary-btn">Access Your Account →</a>
                <a href="#features" class="secondary-btn">Explore Services</a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="bank-card">
                <div class="card-top">
                    <div class="card-logo">BANKSHIELD</div>
                    <div class="card-chip"></div>
                </div>

                <div class="card-number">•••• &nbsp; •••• &nbsp; •••• &nbsp; 2048</div>

                <div class="card-bottom">
                    <div>
                        CARDHOLDER
                        <strong>BANKSHIELD CUSTOMER</strong>
                    </div>
                    <div>
                        SECURE BANKING
                        <strong>EST. 2026</strong>
                    </div>
                </div>
            </div>

            <div class="security-note">
                <div class="security-icon">✓</div>
                <span>Security-focused banking, designed around you.</span>
            </div>
        </div>
    </section>

    <section class="features" id="features">
        <div class="section-heading">
            <div class="section-label">Banking made simpler</div>
            <h2>Everything You Need, In One Place</h2>
            <p>
                Manage your banking activities through a unified platform
                designed for convenience, transparency and security.
            </p>
        </div>

        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">◈</div>
                <h3>Account Management</h3>
                <p>
                    Manage customer profiles and banking accounts
                    with convenient account management services.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">◇</div>
                <h3>Fixed Deposits</h3>
                <p>
                    Explore fixed deposit options, estimated returns
                    and maturity information in one place.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">⌁</div>
                <h3>Fraud Protection</h3>
                <p>
                    Monitor suspicious activity with rule-based
                    fraud detection and security verification.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">▤</div>
                <h3>Transaction History</h3>
                <p>
                    Review transaction activity and access organized
                    financial records through your account.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">♧</div>
                <h3>Saved Receivers</h3>
                <p>
                    Keep frequently used receiver information organized
                    for easier banking management.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">◎</div>
                <h3>Customer Support</h3>
                <p>
                    Access a dedicated support experience to help
                    with banking questions and assistance.
                </p>
            </div>
        </div>
    </section>

    <section class="closing" id="about">
        <h2>Banking with Confidence Starts Here.</h2>
        <p>
            A unified banking experience built around convenience and protection.
        </p>
        <a href="{{ route('login') }}" class="login-btn">Enter BankShield →</a>
    </section>

    <footer class="footer">
        <div class="footer-brand">Bank<span>Shield</span></div>
        <div>© {{ date('Y') }} BankShield. All rights reserved.</div>
        <div>Banking with confidence.</div>
    </footer>

</body>
</html>
