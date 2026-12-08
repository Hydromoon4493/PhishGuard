<?php
// PhishGuard - simple local phishing URL checker
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhishGuard | URL Security Checker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <nav class="topbar">
            <a class="brand" href="index.php">
                <span class="brand-icon">盾</span>
                <span>PhishGuard</span>
            </a>
            <span class="top-tag">MACHINE LEARNING DEMO</span>
        </nav>

        <section class="hero">
            <div class="eyebrow"><span class="pulse"></span> URL THREAT ANALYSIS</div>
            <h1>Think before<br><span>you click.</span></h1>
            <p class="intro">Check a suspicious link with our machine-learning phishing detector. Paste a URL below to analyze its characteristics.</p>

            <section class="checker card">
                <form id="checkForm">
                    <label for="urlInput">Website URL</label>
                    <div class="input-wrap">
                        <span class="input-icon">↗</span>
                        <input id="urlInput" name="url" type="text" placeholder="https://example.com/login" autocomplete="url" required>
                    </div>
                    <div class="model-switch" role="radiogroup" aria-label="Choose model">
                        <span class="model-label">MODEL</span>
                        <label class="model-option">
                            <input type="radio" name="model" value="lr" checked>
                            <span>Logistic Regression</span>
                        </label>
                        <label class="model-option">
                            <input type="radio" name="model" value="knn">
                            <span>KNN</span>
                        </label>
                    </div>
                    <button id="analyzeButton" type="submit">
                        <span>Analyze URL</span><span aria-hidden="true">→</span>
                    </button>
                </form>
                <p class="privacy-note"><span>●</span> Analysis uses URL text only. The website is not opened.</p>
                <div class="password-warning">
                    <strong>⚠ Never enter your password</strong> on a site just because this tool says it looks safe. Only log in on sites you reached yourself, not through a link someone sent you.
                </div>
            </section>

            <section id="result" class="result card hidden" aria-live="polite">
                <div class="result-heading">
                    <div>
                        <div class="eyebrow">ANALYSIS RESULT</div>
                        <h2 id="resultTitle">Prediction</h2>
                    </div>
                    <div id="resultIcon" class="result-icon">✓</div>
                </div>
                <p id="resultMessage"></p>
                <!-- <div class="password-warning" id="resultWarning"></div> -->
                <div class="probability-row">
                    <span>Model phishing score</span>
                    <strong id="probability">—</strong>
                </div>
                <div class="meter"><div id="meterFill"></div></div>
                <p class="small-note" id="thresholdNote"></p>
                <div class="url-result"><span>ANALYZED URL</span><strong id="analyzedUrl"></strong></div>
            </section>

            <section class="how card">
                <div class="section-kicker">BEHIND THE RESULT</div>
                <h2>How it works</h2>
                <div class="steps">
                    <div class="step"><span>01</span><strong>Enter a URL</strong><p>Paste the link you want to check.</p></div>
                    <div class="step"><span>02</span><strong>Extract features</strong><p>We measure 14 characteristics of the URL text.</p></div>
                    <div class="step"><span>03</span><strong>Get a prediction</strong><p>Choose Logistic Regression or KNN to estimate phishing risk.</p></div>
                </div>
            </section>

            <div class="disclaimer">
                <strong>Important:</strong> This is an educational project, not a complete security product. A benign result does not guarantee that a website is safe. Always use caution with unexpected links.
            </div>
        </section>
        <footer>CS250 Foundations of AI &amp; Data Science · Final Project</footer>
    </main>
    <script src="app.js"></script>
</body>
</html>
