<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Free QR Code Generator — instantly turn any URL into a scannable QR code." />
    <title>QRify — Free QR Code Generator</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet" />

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/qr.css') }}" />
</head>

<body>

    {{-- ─── NOISE OVERLAY ─────────────────────────────────── --}}
    <div class="noise-overlay" aria-hidden="true"></div>

    {{-- ─── FLOATING BG BLOBS ──────────────────────────────── --}}
    <div class="blob blob-1" aria-hidden="true"></div>
    <div class="blob blob-2" aria-hidden="true"></div>
    <div class="blob blob-3" aria-hidden="true"></div>

    {{-- ─── HEADER ─────────────────────────────────────────── --}}
    <header class="site-header">
        <div class="container">
            <a href="{{ route('qr.index') }}" class="brand">
                <span class="brand-icon"><i class="bi bi-qr-code"></i></span>
                <span class="brand-name">QRify</span>
            </a>
            <span class="header-badge">Free &amp; Open</span>
        </div>
    </header>

    {{-- ─── HERO ───────────────────────────────────────────── --}}
    <section class="hero">
        <div class="container text-center">
            <div class="hero-tag">No sign-up. No watermarks.</div>
            <h1 class="hero-title">Turn any link into a <br><span class="highlight">scannable QR code</span></h1>
            <p class="hero-sub">Paste a URL below, hit generate, and download a crisp 400 × 400 PDF — instantly.</p>
        </div>
    </section>

    {{-- ─── MAIN CARD ──────────────────────────────────────── --}}
    <main class="main-content">
        <div class="container">
            <div class="qr-card">

                {{-- ── Form Section ─────────────────────────────── --}}
                <div class="card-form-section">
                    <h2 class="section-label">
                        <i class="bi bi-link-45deg"></i> Enter URL
                    </h2>

                    <form action="{{ route('qr.generate') }}" method="POST" id="qrForm" novalidate>
                        @csrf

                        <div class="input-group-custom @error('url') has-error @enderror">
                            <span class="input-prefix"><i class="bi bi-globe2"></i></span>
                            <input type="url" name="url" id="urlInput" class="url-input"
                                placeholder="https://example.com" value="{{ old('url', $url ?? '') }}"
                                autocomplete="off" spellcheck="false" autofocus />
                            @if (!empty($url ?? ''))
                                <button type="button" class="input-clear" id="clearBtn" title="Clear">
                                    <i class="bi bi-x-circle-fill"></i>
                                </button>
                            @endif
                        </div>

                        {{-- Validation Error --}}
                        @error('url')
                            <div class="error-msg" role="alert">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-actions">
                            <button type="submit" class="btn-generate" id="generateBtn">
                                <span class="btn-text">
                                    <i class="bi bi-qr-code-scan"></i> Generate QR Code
                                </span>
                                <span class="btn-loading" hidden>
                                    <span class="spinner"></span> Generating…
                                </span>
                            </button>

                            @if (isset($success) && $success)
                                <a href="{{ route('qr.index') }}" class="btn-reset">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                                </a>
                            @endif
                        </div>
                    </form>

                    {{-- Tips --}}
                    <div class="url-tips">
                        <span class="tip"><i class="bi bi-lightbulb"></i> Tip: Include <code>https://</code> for best
                            results</span>
                    </div>
                </div>

                {{-- ── Divider ───────────────────────────────────── --}}
                <div class="card-divider">
                    <div class="divider-line"></div>
                    <div class="divider-icon"><i class="bi bi-arrow-right"></i></div>
                    <div class="divider-line"></div>
                </div>

                {{-- ── QR Preview Section ────────────────────────── --}}
                <div class="card-preview-section">
                    <h2 class="section-label">
                        <i class="bi bi-image"></i> QR Preview
                    </h2>

                    @if (isset($success) && $success)
                        {{-- SUCCESS STATE --}}
                        <div class="qr-preview-wrap" id="qrPreview">
                            <div class="qr-frame">
                                <img src="{{ $dataUri }}" alt="QR Code for {{ $url }}" class="qr-image"
                                    id="qrImage" />
                                <div class="qr-corner qr-corner--tl"></div>
                                <div class="qr-corner qr-corner--tr"></div>
                                <div class="qr-corner qr-corner--bl"></div>
                                <div class="qr-corner qr-corner--br"></div>
                            </div>

                            <div class="qr-meta">
                                <span class="qr-meta-label">Encodes:</span>
                                <span class="qr-meta-url"
                                    title="{{ $url }}">{{ Str::limit($url, 50) }}</span>
                            </div>

                            {{-- Download Button --}}
                            <form action="{{ route('qr.download.pdf') }}" method="POST" style="width: 100%;">
                                @csrf
                                <input type="hidden" name="url" value="{{ $url }}">

                                <button type="submit" class="btn-download" id="downloadBtn"
                                    style="width: 100%; border: none;">
                                    <i class="bi bi-file-earmark-pdf"></i> Download PDF
                                </button>
                            </form>

                            <p class="qr-size-note">400 × 400 px · High-quality </p>
                        </div>
                    @else
                        {{-- EMPTY STATE --}}
                        <div class="qr-empty-state" id="qrEmpty">
                            <div class="empty-icon">
                                <i class="bi bi-qr-code"></i>
                            </div>
                            <p class="empty-text">Your QR code will appear here</p>
                            <p class="empty-sub">Enter a URL and click Generate</p>
                        </div>
                    @endif
                </div>

            </div>{{-- /.qr-card --}}
        </div>
    </main>

    {{-- ─── FOOTER ─────────────────────────────────────────── --}}
    <footer class="site-footer">
        <div class="container">
            <span class="footer-brand"><i class="bi bi-qr-code"></i> QRify</span>
            <span class="footer-copy">all rights are reserved &copy; 2026 supersoft technology</span>
        </div>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Page Script --}}
    <script>
        (function() {
            // ── Loading state on form submit ──────────────────────
            const form = document.getElementById('qrForm');
            const generateBtn = document.getElementById('generateBtn');
            const urlInput = document.getElementById('urlInput');

            if (form && generateBtn) {
                form.addEventListener('submit', function(e) {
                    const val = urlInput ? urlInput.value.trim() : '';
                    if (!val) return; // let HTML5 handle empty

                    const btnText = generateBtn.querySelector('.btn-text');
                    const btnLoading = generateBtn.querySelector('.btn-loading');

                    generateBtn.disabled = true;
                    generateBtn.classList.add('loading');
                    if (btnText) btnText.setAttribute('hidden', '');
                    if (btnLoading) btnLoading.removeAttribute('hidden');
                });
            }

            // ── Clear button ──────────────────────────────────────
            const clearBtn = document.getElementById('clearBtn');
            if (clearBtn && urlInput) {
                clearBtn.addEventListener('click', function() {
                    urlInput.value = '';
                    urlInput.focus();
                    clearBtn.style.opacity = '0';
                    setTimeout(() => clearBtn.remove(), 200);
                });
            }

            // ── Download analytics hook (optional) ───────────────
            const downloadBtn = document.getElementById('downloadBtn');
            if (downloadBtn) {
                downloadBtn.addEventListener('click', function() {
                    this.innerHTML = '<i class="bi bi-check-circle-fill"></i> Downloaded!';
                    setTimeout(() => {
                        this.innerHTML = '<i class="bi bi-file-earmark-pdf"></i> Download PDF';
                    }, 2500);
                });
            }

            // ── QR image entrance animation ───────────────────────
            const qrImage = document.getElementById('qrImage');
            if (qrImage) {
                qrImage.addEventListener('load', function() {
                    this.classList.add('loaded');
                });
                // Trigger if already cached
                if (qrImage.complete) qrImage.classList.add('loaded');
            }
        })();
    </script>

</body>

</html>
