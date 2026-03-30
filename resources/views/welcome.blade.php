<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    @php
        $whatsappUrl = '#contact';
        $metrics = [
            ['value' => '10,000+', 'label' => 'Clients'],
            ['value' => '20-30 min', 'label' => 'Delivery'],
            ['value' => '24/7', 'label' => 'Support'],
            ['value' => 'Verified', 'label' => 'Systems'],
            ['value' => '0%', 'label' => 'Storage'],
        ];

        $services = [
            ['title' => 'Turnitin Check', 'description' => 'Authentic similarity reports with secure handling'],
            ['title' => 'Drillbit Analysis', 'description' => 'UGC-compliant reports for regional language research'],
            ['title' => 'AI Detection', 'description' => 'Detect AI-generated content with precision'],
            ['title' => 'Grammar Review', 'description' => 'Clean, structured, submission-ready writing'],
            ['title' => 'Expert Paraphrasing', 'description' => 'Ethical rewriting to reduce similarity'],
            ['title' => 'Reference Formatting', 'description' => 'APA, MLA, IEEE perfectly aligned'],
            ['title' => 'Journal Submission', 'description' => 'Final checks before publisher submission'],
        ];

        $pricing = [
            ['label' => '1 File', 'price' => 'Rs 99', 'note' => 'Single report delivery', 'badge' => null],
            ['label' => '5 Files', 'price' => 'Rs 450', 'note' => 'Rs 90 per file', 'badge' => 'Most Popular'],
            ['label' => '15 Files', 'price' => 'Rs 1275', 'note' => 'Rs 85 per file', 'badge' => null],
            ['label' => '30 Files', 'price' => 'Rs 2400', 'note' => 'Rs 80 per file', 'badge' => null],
        ];

        $steps = [
            ['title' => 'Choose Your Plan', 'description' => 'Select Turnitin, Drillbit, or iThenticate based on your needs.'],
            ['title' => 'Pay via WhatsApp', 'description' => 'Secure payment via UPI, cards, or wallet.'],
            ['title' => 'Get Login Credentials', 'description' => 'Receive your PlagExpert dashboard access.'],
            ['title' => 'Upload & Receive Report', 'description' => 'Delivered within 20-30 minutes.'],
        ];

        $trustItems = [
            ['title' => 'No Repository Storage', 'description' => 'Your file is never added to any database.'],
            ['title' => 'End-to-End Confidential', 'description' => 'Only you can access your report.'],
            ['title' => 'Fast & Secure Processing', 'description' => 'Automated, encrypted workflows.'],
            ['title' => 'Verified Report Handling', 'description' => 'Processed through controlled access systems.'],
        ];

        $faqs = [
            [
                'question' => 'Is this an official Turnitin report?',
                'answer' => 'Reports are processed through verified academic access systems used by professionals.',
            ],
            [
                'question' => 'Will my file be stored or reused?',
                'answer' => 'No. Your file is not stored in any public repository or reused.',
            ],
            [
                'question' => 'How fast will I get my report?',
                'answer' => 'Most reports arrive within 20-30 minutes.',
            ],
            [
                'question' => 'Is AI detection included?',
                'answer' => 'Yes, where applicable.',
            ],
            [
                'question' => 'Is this safe for journal submission?',
                'answer' => 'Yes, it is suitable for academic and journal-level review.',
            ],
            [
                'question' => 'How do I submit my file?',
                'answer' => 'Message us on WhatsApp, make payment, and share your file. We handle the rest.',
            ],
        ];
    @endphp

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>PlagExpert | Secure Plagiarism & AI Reports</title>
        <meta
            name="description"
            content="Secure plagiarism and AI report services with fast turnaround, confidential handling, and zero repository storage."
        >
        <link rel="icon" type="image/jpeg" href="{{ asset('favicon.jpeg') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,700,800|manrope:400,500,600,700,800" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body>
        <div class="site-shell">
            <header class="site-header">
                <div class="container site-header__inner">
                    <a class="brand" href="#top" aria-label="PlagExpert home">
                        <img src="{{ asset('logo.png.jpeg') }}" alt="PlagExpert logo">
                    </a>

                    <nav class="site-nav" aria-label="Primary navigation">
                        <a href="#services">Services</a>
                        <a href="#pricing">Pricing</a>
                        <a href="#how-it-works">How It Works</a>
                        <a href="#faq">FAQ</a>
                        <a href="#contact">Contact</a>
                    </nav>

                    <a class="button button--primary site-header__cta" href="{{ $whatsappUrl }}">WhatsApp Us</a>
                </div>
            </header>

            <header class="hero" id="top">
                <div class="hero__backdrop"></div>
                <div class="container hero__grid">
                    <div class="hero__content">
                        <div class="eyebrow-group">
                            <span class="eyebrow">Trusted by 10,000+ researchers across India</span>
                            <p class="hero__credibility">Used by students, PhD scholars & research professionals</p>
                        </div>

                        <h1>Publish with Confidence<br>Get Secure Plagiarism & AI Reports Fast</h1>

                        <p class="hero__lead">
                            Secure report generation handled via verified systems, with zero repository storage and
                            confidential delivery for serious academic work.
                        </p>

                        <div class="hero__audience">Used daily for urgent checks, final review, and submission-ready reports.</div>

                        <div class="hero__actions">
                            <a class="button button--primary" href="{{ $whatsappUrl }}">Get Your Report in 30 Minutes</a>
                            <a class="button button--secondary" href="#pricing">View Pricing</a>
                        </div>

                        <p class="hero__support">20-30 min delivery | Secure handling | No repository storage</p>
                    </div>

                    <div class="hero__visual" aria-hidden="true">
                        <div class="security-panel">
                            <div class="security-panel__header">
                                <span class="security-dot"></span>
                                <span>Secure handling live</span>
                            </div>

                            <div class="security-panel__core">
                                <div class="vault-ring">
                                    <div class="vault-ring__inner">PRIVATE</div>
                                </div>
                            </div>

                            <div class="security-panel__footer">
                                <div>
                                    <strong>Verified access</strong>
                                    <span>Controlled academic processing</span>
                                </div>
                                <div>
                                    <strong>0% storage</strong>
                                    <span>No public repository submission</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <div class="ticker">
                <div class="container ticker__row">
                    @foreach ($metrics as $metric)
                        <div class="ticker__item">
                            <span class="ticker__icon"></span>
                            <span>{{ $metric['value'] }}</span>
                            <small>{{ $metric['label'] }}</small>
                        </div>
                    @endforeach
                </div>
            </div>

            <main>
                <section class="section section--services" id="services">
                    <div class="container">
                        <div class="section__heading">
                            <span class="section__label">Services</span>
                            <h2>Everything You Need to Publish Without Risk</h2>
                            <p>Focused support for similarity checks, AI review, clean-up, and final submission readiness.</p>
                        </div>

                        <div class="card-grid card-grid--services">
                            @foreach ($services as $service)
                                <article class="info-card">
                                    <span class="info-card__index">{{ str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT) }}</span>
                                    <h3>{{ $service['title'] }}</h3>
                                    <p>{{ $service['description'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="section section--pricing" id="pricing">
                    <div class="container">
                        <div class="section__heading section__heading--center">
                            <span class="section__label">Simple, Transparent Pricing</span>
                            <h2>Choose a plan that matches your document flow</h2>
                            <p>Designed to keep pricing easy to scan and even easier to act on.</p>
                        </div>

                        <div class="pricing-grid">
                            @foreach ($pricing as $plan)
                                <article class="price-card {{ $plan['badge'] ? 'price-card--featured' : '' }}">
                                    @if ($plan['badge'])
                                        <span class="price-card__badge">{{ $plan['badge'] }}</span>
                                    @endif

                                    <p class="price-card__label">{{ $plan['label'] }}</p>
                                    <h3>{{ $plan['price'] }}</h3>
                                    <p class="price-card__note">{{ $plan['note'] }}</p>
                                </article>
                            @endforeach

                            <article class="price-card price-card--alt">
                                <p class="price-card__label">Drillbit Plan</p>
                                <h3>Rs 200</h3>
                                <p class="price-card__note">Per file</p>
                            </article>
                        </div>

                        <div class="cta-banner">
                            <div>
                                <strong>Start Your Plagiarism Check Now</strong>
                                <p>WhatsApp us now and get a response in under 2 minutes.</p>
                            </div>
                            <a class="button button--primary" href="{{ $whatsappUrl }}">WhatsApp Us</a>
                        </div>
                    </div>
                </section>

                <section class="section section--steps" id="how-it-works">
                    <div class="container">
                        <div class="section__heading">
                            <span class="section__label">How It Works</span>
                            <h2>Simple, Secure & Fully Automated</h2>
                            <p>Four clear steps to receive official-style plagiarism and AI reports without friction.</p>
                        </div>

                        <div class="steps-grid">
                            @foreach ($steps as $step)
                                <article class="step-card">
                                    <div class="step-card__number">{{ $loop->iteration }}</div>
                                    <h3>{{ $step['title'] }}</h3>
                                    <p>{{ $step['description'] }}</p>
                                </article>
                                @if (! $loop->last)
                                    <div class="step-connector" aria-hidden="true">
                                        <span></span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="section section--trust" id="trust">
                    <div class="container trust-shell">
                        <div class="section__heading">
                            <span class="section__label">Trust Zone</span>
                            <h2>Your Research Stays 100% Private</h2>
                            <p>A vault-style section built around the exact concerns users have before they upload.</p>
                        </div>

                        <div class="trust-grid">
                            @foreach ($trustItems as $item)
                                <article class="trust-card">
                                    <div class="trust-card__icon"></div>
                                    <h3>{{ $item['title'] }}</h3>
                                    <p>{{ $item['description'] }}</p>
                                </article>
                            @endforeach
                        </div>

                        <div class="statement-box">
                            <strong>Your document is never reused, shared, or stored publicly. Ever.</strong>
                            <p>We respect your intellectual property.</p>
                        </div>
                    </div>
                </section>

                <section class="section section--faq" id="faq">
                    <div class="container">
                        <div class="section__heading section__heading--center">
                            <span class="section__label">FAQ</span>
                            <h2>Answers that remove hesitation fast</h2>
                            <p>Quick reassurance for the questions users ask right before they decide.</p>
                        </div>

                        <div class="faq-list">
                            @foreach ($faqs as $faq)
                                <details class="faq-item">
                                    <summary>{{ $faq['question'] }}</summary>
                                    <p>{{ $faq['answer'] }}</p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </section>
            </main>

            <footer class="footer" id="contact">
                <div class="container footer__grid">
                    <div>
                        <span class="section__label">Ready to Check Your Document?</span>
                        <h2>Start Your Plagiarism Check Now</h2>
                    </div>

                    <div class="footer__actions">
                        <a class="button button--primary" href="{{ $whatsappUrl }}">WhatsApp Us</a>
                        <a class="footer__link" href="mailto:hello@example.com">hello@example.com</a>
                        <div class="footer__meta">
                            <a href="#top">Back to top</a>
                            <a href="#faq">FAQ</a>
                            <a href="#trust">Privacy Promise</a>
                        </div>
                    </div>
                </div>
            </footer>

            <a class="floating-whatsapp" href="{{ $whatsappUrl }}" aria-label="Chat with us">
                <span>Chat with us</span>
            </a>
        </div>
    </body>
</html>
