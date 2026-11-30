<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="robots" content="noindex, nofollow">
        <title>Halaman Tidak Dapat Diakses</title>

        <style>
            :root {
                --gold: #bd9851;
                --gold-light: #e8d4a8;
                --dark: #29271f;
                --muted: #858174;
                --cream: #faf8f3;
                --white: #ffffff;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                min-height: 100vh;
                min-height: 100dvh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 24px;
                background:
                    radial-gradient(circle at 15% 15%, #f0e6d1 0, transparent 32%),
                    radial-gradient(circle at 90% 90%, #f1e9d9 0, transparent 35%),
                    var(--cream);
                font-family: Inter, "Segoe UI", Arial, sans-serif;
                color: var(--dark);
            }

            .wrapper {
                width: 100%;
                max-width: 900px;
            }

            .card {
                display: grid;
                grid-template-columns: 1fr 1fr;
                background: var(--white);
                border: 1px solid #eee9df;
                border-radius: 28px;
                overflow: hidden;
                box-shadow: 0 25px 70px rgba(92, 72, 34, .08);
            }

            /* VISUAL */

            .visual {
                position: relative;
                min-height: 470px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                padding: 40px;
                background: #f5f0e6;
                overflow: hidden;
            }

            .visual::before {
                content: "";
                position: absolute;
                width: 320px;
                height: 320px;
                border: 1px solid #e6d8bb;
                border-radius: 50%;
            }

            .visual::after {
                content: "";
                position: absolute;
                width: 245px;
                height: 245px;
                border: 1px solid #e6d8bb;
                border-radius: 50%;
            }

            .artwork {
                position: relative;
                z-index: 1;
                width: 240px;
                max-width: 100%;
            }

            .visual-caption {
                position: relative;
                z-index: 1;
                margin-top: 30px;
                text-align: center;
            }

            .visual-caption p {
                color: #9b855d;
                font-size: 10px;
                font-weight: 700;
                letter-spacing: 3px;
                text-transform: uppercase;
            }

            .visual-caption h3 {
                margin-top: 10px;
                color: #514733;
                font-size: 17px;
                font-weight: 500;
                letter-spacing: .2px;
            }

            /* CONTENT */

            .content {
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding: 55px 45px;
            }

            .brand {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 65px;
                color: #8c7549;
                font-size: 12px;
                font-weight: 700;
                letter-spacing: 2px;
                text-transform: uppercase;
            }

            .brand-line {
                width: 28px;
                height: 2px;
                background: var(--gold);
            }

            .eyebrow {
                margin-bottom: 17px;
                color: var(--gold);
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 3px;
                text-transform: uppercase;
            }

            h1 {
                max-width: 360px;
                color: var(--dark);
                font-size: clamp(30px, 4vw, 40px);
                line-height: 1.18;
                letter-spacing: -1.5px;
                font-weight: 650;
            }

            .description {
                margin-top: 22px;
                color: var(--muted);
                font-size: 14px;
                line-height: 1.9;
            }

            .separator {
                display: flex;
                align-items: center;
                gap: 12px;
                margin: 32px 0;
            }

            .separator span {
                width: 35px;
                height: 1px;
                background: var(--gold-light);
            }

            .separator i {
                width: 6px;
                height: 6px;
                background: var(--gold);
                transform: rotate(45deg);
            }

            .contact {
                padding: 19px 20px;
                background: #faf8f3;
                border-left: 3px solid var(--gold);
                border-radius: 3px 12px 12px 3px;
            }

            .contact h4 {
                color: #554b37;
                font-size: 13px;
                font-weight: 650;
                margin-bottom: 8px;
            }

            .contact p {
                color: #8b8578;
                font-size: 12px;
                line-height: 1.8;
            }

            .footer {
                margin-top: 35px;
                color: #b2ac9e;
                font-size: 11px;
                letter-spacing: .3px;
            }

            /* RESPONSIVE */

            @media (max-width: 650px) {
                body {
                    padding: 16px;
                }

                .card {
                    grid-template-columns: 1fr;
                    border-radius: 22px;
                }

                .visual {
                    min-height: 260px;
                    padding: 25px;
                }

                .artwork {
                    width: 135px;
                }

                .visual-caption {
                    margin-top: 12px;
                }

                .visual-caption h3 {
                    font-size: 14px;
                }

                .content {
                    padding: 30px 26px;
                }

                .brand {
                    margin-bottom: 35px;
                }

                h1 {
                    font-size: 32px;
                }

                .footer {
                    margin-top: 25px;
                }
            }

            @media (prefers-reduced-motion: no-preference) {
                .artwork {
                    animation: float 4s ease-in-out infinite;
                }

                @keyframes float {

                    0%,
                    100% {
                        transform: translateY(0);
                    }

                    50% {
                        transform: translateY(-7px);
                    }
                }
            }
        </style>
    </head>

    <body>

        <div class="wrapper">
            <main class="card">

                <!-- LEFT ILLUSTRATION -->
                <section class="visual">

                    <svg class="artwork" viewBox="0 0 240 220" fill="none" xmlns="http://www.w3.org/2000/svg">

                        <!-- Decorative circle -->
                        <circle cx="120" cy="105" r="78" fill="#E9DFC9" />

                        <circle cx="120" cy="105" r="65" stroke="#C5A66A" stroke-width="1"
                            stroke-dasharray="3 6" />

                        <!-- Document -->
                        <rect x="66" y="39" width="108" height="140" rx="12" fill="#FFFDF8" stroke="#D8C49B"
                            stroke-width="1.5" />

                        <path d="M85 67H151" stroke="#D7C8AA" stroke-width="5" stroke-linecap="round" />

                        <path d="M85 83H151" stroke="#E6DFD1" stroke-width="4" stroke-linecap="round" />

                        <path d="M85 98H137" stroke="#E6DFD1" stroke-width="4" stroke-linecap="round" />

                        <path d="M85 113H125" stroke="#E6DFD1" stroke-width="4" stroke-linecap="round" />

                        <!-- Gold circle -->
                        <circle cx="151" cy="145" r="29" fill="#BD9851" />

                        <path d="M151 129V147" stroke="#FFFFFF" stroke-width="3.5" stroke-linecap="round" />

                        <circle cx="151" cy="155" r="2" fill="#FFFFFF" />

                        <!-- Sparkles -->
                        <path d="M39 67L42 76L51 79L42 82L39 91L36 82L27 79L36 76L39 67Z" fill="#BD9851" />

                        <path d="M195 111L198 118L205 121L198 124L195 131L192 124L185 121L192 118L195 111Z"
                            fill="#D0B477" />

                        <circle cx="57" cy="151" r="3" fill="#BD9851" />
                        <circle cx="188" cy="56" r="4" fill="#D0B477" />

                    </svg>

                    <div class="visual-caption">
                        <p>System Notice</p>
                        <h3>SIGMA - UKT1</h3>
                    </div>

                </section>

                <!-- RIGHT CONTENT -->
                <section class="content">

                    <div class="brand">
                        <span class="brand-line"></span>
                        SIGMA - UKT1
                    </div>

                    <p class="eyebrow">Pemberitahuan</p>

                    <h1>
                        Halaman Tidak Dapat Diakses
                    </h1>

                    <p class="description">
                        Mohon maaf, halaman yang Anda tuju saat ini
                        tidak dapat diakses.
                    </p>

                    <div class="separator">
                        <span></span>
                        <i></i>
                        <span></span>
                    </div>

                    <div class="contact">
                        <h4>Butuh Informasi Lebih Lanjut?</h4>
                        <p>
                            Silakan hubungi atasan Anda untuk
                            mendapatkan informasi terkait halaman ini.
                        </p>
                    </div>

                    <div class="footer">
                        SIGMA - UKT1 &copy; {{ date('Y') }}
                    </div>

                </section>

            </main>
        </div>

    </body>

</html>
