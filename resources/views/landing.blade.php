<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>shaqo-yar</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/shaqo-yar-mark.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body { background: #020617; color: #e2e8f0; font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; -webkit-font-smoothing: antialiased; }
        a { color: inherit; text-decoration: none; }

        .hm-nav { position: fixed; inset: 0 0 auto 0; z-index: 20; background: rgba(2, 6, 23, .94); border-bottom: 1px solid rgba(255, 255, 255, .10); }
        .hm-nav-inner { max-width: 1280px; min-height: 64px; margin: 0 auto; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: nowrap; }
        .hm-brand { flex: 0 0 auto; white-space: nowrap; font-size: 16px; font-weight: 700; letter-spacing: -.01em; color: #f8fafc; display: inline-flex; align-items: center; }
        .hm-brand img { height: 42px; width: auto; display: block; }
        .hm-brand-accent { color: #34d399; }

        .hm-search-slot { flex: 1 1 320px; min-width: 140px; max-width: 420px; display: block; }
        .hm-search-slot label { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        .hm-search-slot form { display: flex; align-items: center; gap: 8px; width: 100%; margin: 0; }
        .hm-search-slot form > div { position: relative; flex: 1 1 auto; width: 100%; min-width: 0; }
        .hm-search-slot input[type="search"] { width: 100%; min-width: 0; height: 38px; padding: 0 10px 0 34px; border: 1px solid rgba(255, 255, 255, .12); border-radius: 8px; background: rgba(15, 23, 42, .9); color: #e2e8f0; font-size: 14px; outline: none; }
        .hm-search-slot input[type="search"]::placeholder { color: #64748b; }
        .hm-search-slot input[type="search"]:focus { border-color: rgba(52, 211, 153, .55); box-shadow: 0 0 0 3px rgba(52, 211, 153, .12); }
        .hm-search-slot svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #64748b; pointer-events: none; }
        .hm-search-slot button { flex: 0 0 auto; height: 38px; padding: 0 14px; border: 1px solid rgba(255, 255, 255, .12); border-radius: 8px; background: rgba(15, 23, 42, .9); color: #cbd5e1; font-size: 13px; font-weight: 600; cursor: pointer; }
        .hm-search-slot button:hover { border-color: rgba(255, 255, 255, .28); color: #fff; }

        .hm-nav-actions { flex: 0 0 auto; display: flex; align-items: center; gap: 8px; white-space: nowrap; }
        .hm-nav-link { display: inline-flex; align-items: center; padding: 9px 14px; border-radius: 8px; color: #cbd5e1; font-size: 14px; }
        .hm-nav-link:hover { color: #fff; background: rgba(255, 255, 255, .05); }
        .hm-nav-cta { display: inline-flex; align-items: center; padding: 9px 16px; border-radius: 8px; background: #34d399; color: #020617; font-size: 14px; font-weight: 700; }
        .hm-nav-cta:hover { background: #6ee7b7; }

        .hm-hero { max-width: 1280px; margin: 0 auto; padding: 136px 24px 88px; display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr); gap: 56px; align-items: center; }
        .hm-hero-copy { min-width: 0; }
        .hm-badge { display: inline-block; padding: 6px 12px; border: 1px solid rgba(52, 211, 153, .3); border-radius: 999px; background: rgba(52, 211, 153, .1); color: #6ee7b7; font-size: 12px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
        .hm-title { margin: 22px 0 0; color: #fff; font-size: clamp(2.5rem, 5vw, 4.25rem); font-weight: 800; line-height: 1.08; letter-spacing: -.03em; overflow-wrap: break-word; }
        .hm-title span { color: #34d399; }
        .hm-lead { margin: 20px 0 0; max-width: 560px; color: #94a3b8; font-size: 17px; line-height: 1.7; }
        .hm-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin-top: 28px; }
        .hm-btn { display: inline-flex; align-items: center; justify-content: center; padding: 12px 22px; border-radius: 10px; font-size: 14px; font-weight: 700; white-space: nowrap; }
        .hm-btn-primary { background: #34d399; color: #020617; }
        .hm-btn-primary:hover { background: #6ee7b7; }
        .hm-btn-secondary { border: 1px solid rgba(255, 255, 255, .15); background: rgba(15, 23, 42, .7); color: #e2e8f0; }
        .hm-btn-secondary:hover { border-color: rgba(255, 255, 255, .3); background: #1e293b; }

        .hm-stats { display: flex; flex-wrap: wrap; align-items: flex-start; gap: 16px 0; margin-top: 40px; }
        .hm-stat { padding: 0 28px; margin-right: 28px; border-right: 1px solid rgba(148, 163, 184, .25); }
        .hm-stat:last-child { padding: 0; margin: 0; border: 0; }
        .hm-stat-value { display: block; color: #f8fafc; font-size: 24px; font-weight: 700; line-height: 1.2; white-space: nowrap; }
        .hm-stat-label { display: block; margin-top: 6px; color: #64748b; font-size: 11px; font-weight: 600; letter-spacing: .1em; line-height: 1.4; text-transform: uppercase; white-space: nowrap; }

        .hm-preview { width: 100%; max-width: 520px; margin: 0 auto; padding: 28px; border: 1px solid rgba(255, 255, 255, .10); border-radius: 18px; background: rgba(15, 23, 42, .78); box-shadow: 0 24px 60px rgba(2, 6, 23, .45); }
        .hm-preview-head { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-bottom: 20px; border-bottom: 1px solid rgba(255, 255, 255, .10); }
        .hm-eyebrow { margin: 0; color: #94a3b8; font-size: 11px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; }
        .hm-preview-title { margin: 6px 0 0; color: #fff; font-size: 18px; font-weight: 700; }
        .hm-badge-live { padding: 6px 12px; border-radius: 999px; background: rgba(52, 211, 153, .15); color: #6ee7b7; font-size: 12px; font-weight: 600; white-space: nowrap; }
        .hm-preview-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-top: 24px; }
        .hm-mini-card { min-width: 0; padding: 16px; border: 1px solid rgba(255, 255, 255, .10); border-radius: 12px; background: rgba(2, 6, 23, .6); }
        .hm-mini-label { margin: 0; color: #64748b; font-size: 11px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
        .hm-mini-value { margin: 8px 0 0; color: #f8fafc; font-size: 28px; font-weight: 700; line-height: 1.1; }
        .hm-mini-value.green { color: #34d399; }
        .hm-mini-value.amber { color: #fbbf24; }
        .hm-preview-rows { display: flex; flex-direction: column; gap: 12px; margin-top: 24px; }
        .hm-preview-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 14px; border: 1px solid rgba(255, 255, 255, .10); border-radius: 10px; background: rgba(2, 6, 23, .6); }
        .hm-row-label { color: #cbd5e1; font-size: 14px; }
        .hm-status { padding: 5px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; white-space: nowrap; }
        .hm-status.pending { background: rgba(251, 191, 36, .15); color: #fcd34d; }
        .hm-status.paid { background: rgba(52, 211, 153, .15); color: #6ee7b7; }
        .hm-preview-cta { display: block; margin-top: 24px; padding: 12px; border-radius: 10px; background: #34d399; color: #020617; text-align: center; font-size: 14px; font-weight: 700; }
        .hm-preview-cta:hover { background: #6ee7b7; }

        .hm-section { border-top: 1px solid rgba(255, 255, 255, .10); border-bottom: 1px solid rgba(255, 255, 255, .10); background: rgba(255, 255, 255, .02); }
        .hm-section-inner { max-width: 1280px; margin: 0 auto; padding: 72px 24px; }
        .hm-section-label { margin: 0; color: #34d399; font-size: 11px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; }
        .hm-section-title { margin: 12px 0 0; color: #fff; font-size: 30px; font-weight: 700; letter-spacing: -.02em; }
        .hm-section-copy { margin: 12px 0 0; max-width: 640px; color: #94a3b8; line-height: 1.7; }
        .hm-cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-top: 36px; }
        .hm-card { min-width: 0; padding: 24px; border: 1px solid rgba(255, 255, 255, .10); border-radius: 12px; background: rgba(15, 23, 42, .6); }
        .hm-card-num { color: #34d399; font-size: 14px; font-weight: 700; }
        .hm-card-num.sky { color: #38bdf8; }
        .hm-card-num.amber { color: #fbbf24; }
        .hm-card-title { margin: 18px 0 0; color: #fff; font-size: 20px; font-weight: 700; }
        .hm-card-copy { margin: 10px 0 0; color: #94a3b8; font-size: 14px; line-height: 1.7; }

        .hm-split-section { max-width: 1280px; margin: 0 auto; padding: 72px 24px; }
        .hm-split { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 48px; align-items: center; }
        .hm-steps { display: flex; flex-direction: column; gap: 12px; }
        .hm-step { display: flex; gap: 16px; padding: 20px; border: 1px solid rgba(255, 255, 255, .10); border-radius: 12px; background: rgba(15, 23, 42, .6); }
        .hm-step-num { flex: 0 0 auto; color: #34d399; font-size: 14px; font-weight: 700; }
        .hm-step-num.sky { color: #38bdf8; }
        .hm-step-num.amber { color: #fbbf24; }
        .hm-step-title { margin: 0; color: #fff; font-weight: 700; }
        .hm-step-copy { margin: 6px 0 0; color: #94a3b8; font-size: 14px; line-height: 1.6; }

        .hm-about-contact { border-top: 1px solid rgba(255, 255, 255, .10); background: rgba(255, 255, 255, .02); }
        .hm-about-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 48px; }
        .hm-socials { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 22px; }
        .hm-social { display: inline-flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1px solid rgba(255, 255, 255, .12); border-radius: 10px; background: rgba(15, 23, 42, .7); color: #e2e8f0; font-size: 14px; font-weight: 600; }
        .hm-social:hover { border-color: rgba(52, 211, 153, .45); color: #6ee7b7; background: rgba(52, 211, 153, .08); }
        .hm-social svg { width: 18px; height: 18px; }

        .hm-footer { border-top: 1px solid rgba(255, 255, 255, .10); background: rgba(2, 6, 23, .6); }
        .hm-footer-inner { max-width: 1280px; margin: 0 auto; padding: 28px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; color: #64748b; font-size: 14px; }
        .hm-footer-links { display: flex; gap: 20px; }
        .hm-footer a:hover { color: #e2e8f0; }

        @media (max-width: 1024px) {
            .hm-hero { grid-template-columns: minmax(0, 1fr); gap: 40px; padding-top: 120px; }
            .hm-preview { max-width: 600px; }
            .hm-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .hm-split { grid-template-columns: minmax(0, 1fr); gap: 32px; }
            .hm-about-grid { grid-template-columns: minmax(0, 1fr); gap: 32px; }
        }
        @media (max-width: 720px) {
            .hm-nav-inner { min-height: 56px; padding: 10px 16px; gap: 10px; }
            .hm-brand-full { display: none; }
            .hm-search-slot { flex-basis: 120px; min-width: 110px; max-width: 200px; }
            .hm-search-slot button { display: none; }
            .hm-nav-actions { gap: 6px; }
            .hm-nav-link, .hm-nav-cta { padding: 8px 10px; font-size: 12px; }
            .hm-hero { padding: 104px 16px 64px; }
            .hm-title { font-size: 2.5rem; }
            .hm-lead { font-size: 16px; }
            .hm-stats { flex-direction: column; gap: 14px; }
            .hm-stat, .hm-stat:last-child { padding: 0 0 0 14px; margin: 0; border: 0; border-left: 1px solid rgba(148, 163, 184, .25); }
            .hm-preview { padding: 20px; }
            .hm-preview-grid { grid-template-columns: minmax(0, 1fr); }
            .hm-cards { grid-template-columns: minmax(0, 1fr); }
            .hm-card { padding: 20px; }
            .hm-section-inner, .hm-split-section { padding: 56px 16px; }
            .hm-section-title { font-size: 26px; }
            .hm-footer-inner { padding: 24px 16px; }
        }
        @media (max-width: 420px) {
            .hm-search-slot { flex-basis: 80px; min-width: 80px; max-width: 100px; }
            .hm-search-slot input[type="search"]::placeholder { color: transparent; }
            .hm-nav-link, .hm-nav-cta { padding: 7px 8px; font-size: 11px; }
            .hm-preview-head { gap: 8px; }
            .hm-preview-title { font-size: 16px; }
        }
    </style>
</head>
<body>
    <nav class="hm-nav">
        <div class="hm-nav-inner">
            <a href="{{ route('home') }}" class="hm-brand"><img src="{{ asset(config('site.logo')) }}" alt="shaqo-yar"></a>
            <div class="hm-nav-actions">
                <a href="#about" class="hm-nav-link">About</a>
                <a href="{{ route('login') }}" class="hm-nav-link">Log in</a>
                <a href="{{ route('register') }}" class="hm-nav-cta">Create account</a>
            </div>
        </div>
    </nav>

    <main>
        <section class="hm-hero">
            <div class="hm-hero-copy">
                <span class="hm-badge">Verified task rewards</span>
                <h1 class="hm-title">Complete tasks.<br><span>Get rewarded.</span></h1>
                <p class="hm-lead">Submit your Gmail account and password, track every review, and withdraw your earnings through Zaad, Edahab, or EVC Plus.</p>
                <div class="hm-actions">
                    <a href="{{ route('register') }}" class="hm-btn hm-btn-primary">Start earning</a>
                    <a href="#features" class="hm-btn hm-btn-secondary">Explore features</a>
                </div>
                <div class="hm-stats">
                    <div class="hm-stat">
                        <span class="hm-stat-value">$0.14</span>
                        <span class="hm-stat-label">Per approved Gmail</span>
                    </div>
                    <div class="hm-stat">
                        <span class="hm-stat-value">3</span>
                        <span class="hm-stat-label">Payout methods</span>
                    </div>
                </div>
            </div>

            <div class="hm-preview">
                <div class="hm-preview-head">
                    <div>
                        <p class="hm-eyebrow">Overview</p>
                        <h2 class="hm-preview-title">Your earning dashboard</h2>
                    </div>
                    <span class="hm-badge-live">Live</span>
                </div>
                <div class="hm-preview-grid">
                    <div class="hm-mini-card">
                        <p class="hm-mini-label">Active balance</p>
                        <p class="hm-mini-value green">$0.00</p>
                    </div>
                    <div class="hm-mini-card">
                        <p class="hm-mini-label">On hold</p>
                        <p class="hm-mini-value amber">$0.00</p>
                    </div>
                </div>
                <div class="hm-preview-rows">
                    <div class="hm-preview-row">
                        <span class="hm-row-label">Task submission</span>
                        <span class="hm-status pending">Pending</span>
                    </div>
                    <div class="hm-preview-row">
                        <span class="hm-row-label">Withdrawal request</span>
                        <span class="hm-status paid">Paid</span>
                    </div>
                </div>
                <a href="{{ route('register') }}" class="hm-preview-cta">Create your account</a>
            </div>
        </section>

        <section id="features" class="hm-section">
            <div class="hm-section-inner">
                <p class="hm-section-label">Features</p>
                <h2 class="hm-section-title">Built for fast, transparent rewards</h2>
                <p class="hm-section-copy">A straightforward workflow from submission to payout, with every status visible in your dashboard.</p>
                <div class="hm-cards">
                    <article data-search-item class="hm-card">
                        <p class="hm-card-num">01</p>
                        <h3 class="hm-card-title">Submit account</h3>
                        <p class="hm-card-copy">Share the Gmail account and password for admin review.</p>
                    </article>
                    <article data-search-item class="hm-card">
                        <p class="hm-card-num sky">02</p>
                        <h3 class="hm-card-title">Track reviews</h3>
                        <p class="hm-card-copy">See approved, pending, and rejected tasks with submission dates.</p>
                    </article>
                    <article data-search-item class="hm-card">
                        <p class="hm-card-num amber">03</p>
                        <h3 class="hm-card-title">Withdraw locally</h3>
                        <p class="hm-card-copy">Request payouts through Zaad, Edahab, or EVC Plus.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="hm-split-section">
            <div class="hm-split">
                <div>
                    <p class="hm-section-label">How it works</p>
                    <h2 class="hm-section-title">Three steps from task to payout</h2>
                    <p class="hm-section-copy">No complicated setup. Submit, wait for review, then cash out when your balance is ready.</p>
                    <a href="{{ route('register') }}" class="hm-btn hm-btn-primary" style="margin-top: 24px;">Get started</a>
                </div>
                <div class="hm-steps">
                    <div data-search-item class="hm-step">
                        <span class="hm-step-num">01</span>
                        <div>
                            <h3 class="hm-step-title">Submit your account</h3>
                            <p class="hm-step-copy">Add the Gmail account and password you created.</p>
                        </div>
                    </div>
                    <div data-search-item class="hm-step">
                        <span class="hm-step-num sky">02</span>
                        <div>
                            <h3 class="hm-step-title">Get reviewed</h3>
                            <p class="hm-step-copy">Admins review each submission and update its status.</p>
                        </div>
                    </div>
                    <div data-search-item class="hm-step">
                        <span class="hm-step-num amber">03</span>
                        <div>
                            <h3 class="hm-step-title">Request withdrawal</h3>
                            <p class="hm-step-copy">Choose your local payment method and receive your reward.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="hm-about-contact">
            <div class="hm-section-inner">
                <div class="hm-about-grid">
                    <div>
                        <p class="hm-section-label">About us</p>
                        <h2 class="hm-section-title">A simple reward platform built for tasks</h2>
                        <p class="hm-section-label">English</p>
                        <p class="hm-section-copy">
                            shaqo-yar helps members earn small, transparent rewards by completing verified micro-tasks on social media platforms such as Instagram, Facebook, and Telegram. Every submission is reviewed by an admin, every payout goes through Zaad, Edahab, or EVC Plus, and withdrawals are limited to exactly $1.00 per request.
                        </p>
                        <p class="hm-section-copy">
                            We keep the process clear: submit your proof (including an image when needed), follow the review status by day and time, and then collect your approved money.
                        </p>

                        <div style="margin-top: 28px; padding-top: 24px; border-top: 1px solid rgba(255, 255, 255, .10);">
                            <p class="hm-section-label">Somali</p>
                            <p class="hm-section-copy">
                                shaqo-yar waxay xubnaha ka caawisaa inay kasbadaan abaal-marinno yaryar oo hufan iyagoo dhammaystiraya hawlaha yaryar ee xaqiijinta leh ee baraha bulshada sida Instagram, Facebook, iyo Telegram. Soo-gudbin kasta waxaa dib u eegis ku sameeya admin, lacag-bixin kasta waxay martaa Zaad, Edahab, ama EVC Plus, lacag-bixinnadana waxaa lagu xaddiday $1.00 oo keliya codsi kasta.
                            </p>
                            <p class="hm-section-copy">
                                Waxaan hawsha u haynaa mid cad: soo gudbi caddayntaada (oo ay ku jirto sawir marka loo baahdo), la soco heerka dib-u-eegista maalin iyo waqti ahaan, kadibna ka qaado lacagtaada la ansixiyay.
                            </p>
                        </div>
                    </div>
                    <div>
                        <p class="hm-section-label">Follow us</p>
                        <h2 class="hm-section-title">Official social media links</h2>
                        <p class="hm-section-copy">Stay connected with shaqo-yar on Instagram, Facebook, Telegram, TikTok, and YouTube. These links are managed by the admin.</p>
                        @include('partials.social-links', [
                            'socialLinks' => $socialLinks,
                            'wrapperClass' => 'hm-socials',
                            'linkClass' => 'hm-social',
                        ])

                        <div style="margin-top: 28px; padding-top: 24px; border-top: 1px solid rgba(255, 255, 255, .10);">
                            <p class="hm-section-label">WhatsApp</p>
                            <div class="hm-socials">
                                <a href="https://wa.me/252638715258" target="_blank" rel="noopener noreferrer" class="hm-social" title="Chat on WhatsApp">
                                    <svg viewBox="0 0 24 24" fill="currentColor" class="h-[18px] w-[18px]" aria-hidden="true">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                                    </svg>
                                    <span>0638715258</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="hm-footer">
        <div class="hm-footer-inner">
            <p>shaqo-yar · TASKS</p>
            <div class="hm-footer-links">
                <a href="#about">About</a>
                <a href="{{ route('login') }}">Log in</a>
                <a href="{{ route('register') }}">Register</a>
            </div>
        </div>
    </footer>
</body>
</html>
