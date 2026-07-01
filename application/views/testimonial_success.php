<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih — <?= htmlspecialchars($profile->nama_bisnis ?? '2Arah Tech') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0055FF;
            --pure-white: #FFFFFF;
            --dark-text: #0A0A0A;
            --gray-200: #E2E2E2;
            --gray-400: #9CA3AF;
            --gray-500: #6B7280;
            --border-thick: 2px solid #000000;
            --border-thin: 1px solid #E2E2E2;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--pure-white);
            color: var(--dark-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            -webkit-font-smoothing: antialiased;
        }

        .wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2.5rem;
        }

        @media (max-width: 768px) {
            .wrap {
                padding: 0 1rem;
            }
        }

        .success-box {
            text-align: center;
            padding: 4rem 2rem;
            max-width: 520px;
        }

        .success-icon {
            width: 72px;
            height: 72px;
            border: var(--border-thick);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            color: var(--primary-blue);
            margin: 0 auto 2rem;
            animation: scaleIn .4s ease;
        }

        @keyframes scaleIn {
            0% {
                transform: scale(0) rotate(-10deg);
                opacity: 0;
            }

            60% {
                transform: scale(1.1) rotate(2deg);
            }

            100% {
                transform: scale(1) rotate(0);
                opacity: 1;
            }
        }

        .eyepill {
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .4em;
            color: var(--primary-blue);
            display: block;
            margin-bottom: 1rem;
        }

        .success-box h1 {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.04em;
            line-height: .95;
            margin-bottom: 1.25rem;
        }

        .success-box p {
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--gray-400);
            line-height: 1.8;
            margin-bottom: 2.5rem;
            max-width: 380px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .875rem 1.75rem;
            background: var(--primary-blue);
            color: #fff;
            border: 1px solid var(--primary-blue);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .15em;
            text-decoration: none;
            transition: all .25s;
        }

        .btn-back:hover {
            background: #000;
            border-color: #000;
            color: #fff;
        }

        .ft-copy {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            padding: 1.5rem;
            font-size: .625rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--gray-400);
        }
    </style>
</head>

<body>
    <div class="success-box">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        <span class="eyepill">Sukses</span>
        <h1>Terima Kasih!</h1>
        <p>
            Testimoni Anda telah berhasil dikirim dan sedang dalam proses review.
            Setelah disetujui, testimoni Anda akan tampil di website kami.
        </p>
        <a href="<?= base_url() ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kunjungi Website
        </a>
    </div>
    <div class="ft-copy">
        &copy; <?= date('Y') ?> <?= htmlspecialchars($profile->nama_bisnis ?? '2Arah Tech') ?>
    </div>
</body>

</html>
