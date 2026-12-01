<?php
require __DIR__ . '/config.php';
$user = current_user();
if ($user) redirect($user['role'] === 'admin' ? 'admin.php' : 'dashboard.php');
$pageTitle = 'Turn every box into a bonus';
$bodyClass = 'landing';
require __DIR__ . '/partials/header.php';
?>
<section class="landing-hero" aria-labelledby="landing-title">
  <div class="landing-copy">
    <div class="hero-pill"><span>NEW</span> Loyalty rewards, inside every box</div>
    <h1 id="landing-title">Open the box.<br>Earn the <span class="hl">bonus.</span></h1>
    <p class="landing-lede">Every product comes with a secret code tucked inside. Enter it, collect points, and swap them for real rewards, one box at a time.</p>
    <div class="landing-actions">
      <a class="btn btn-primary" href="register.php">Start collecting <?= icon('arrow') ?></a>
      <a class="landing-text-link" href="login.php">I already have an account</a>
    </div>
    <div class="landing-proof" aria-label="How BoxBonus works">
      <div><strong>+<?= (int)POINTS_PER_BOX ?></strong><span>Points per box</span></div>
      <div><strong>1 code</strong><span>One-time redeem</span></div>
      <div><strong>₹50</strong><span>Voucher at <?= (int)REWARD_REQUEST_POINTS ?> pts</span></div>
    </div>
  </div>

  <div class="hero-visual" role="img" aria-label="Illustration of a taped cardboard box with a code ticket worth ten points.">
    <svg class="box-art" viewBox="0 0 480 490" aria-hidden="true">
      <ellipse class="ground" cx="240" cy="430" rx="175" ry="22"/>
      <!-- box body -->
      <polygon class="k1" points="90,230 330,230 330,420 90,420"/>
      <polygon class="k2" points="330,230 410,190 410,380 330,420"/>
      <!-- open top flaps -->
      <polygon class="k3" points="90,230 170,190 410,190 330,230"/>
      <!-- tape: front + top -->
      <polygon class="tape" points="190,230 232,230 232,420 190,420"/>
      <polygon class="tape-d" points="190,230 232,230 252,190 210,190"/>
      <!-- label -->
      <g transform="translate(250 290) rotate(-2)">
        <rect class="label-bg" width="62" height="86" rx="5"/>
        <rect class="label-ink" x="8" y="10" width="46" height="5" rx="2"/>
        <rect class="label-mute" x="8" y="22" width="34" height="3" rx="1.5"/>
        <rect class="label-mute" x="8" y="30" width="40" height="3" rx="1.5"/>
        <g class="label-ink">
          <rect x="8" y="46" width="2" height="26"/><rect x="12" y="46" width="4" height="26"/><rect x="18" y="46" width="2" height="26"/>
          <rect x="23" y="46" width="3" height="26"/><rect x="29" y="46" width="2" height="26"/><rect x="34" y="46" width="5" height="26"/>
          <rect x="42" y="46" width="2" height="26"/><rect x="47" y="46" width="3" height="26"/>
        </g>
      </g>
      <!-- front brand mark -->
      <text x="104" y="388" font-family="Bricolage Grotesque, sans-serif" font-weight="800" font-size="19" fill="#1b1712" opacity=".78" letter-spacing="-.5">box</text>
      <text x="136" y="388" font-family="Bricolage Grotesque, sans-serif" font-weight="800" font-size="19" fill="#cf3a08" letter-spacing="-.5">bonus</text>
      <!-- the secret code card peeking out -->
      <g transform="translate(150 118) rotate(-8)">
        <rect width="150" height="104" rx="10" fill="#fffdf8" stroke="#1b1712" stroke-width="2.5"/>
        <rect x="14" y="16" width="52" height="7" rx="3.5" fill="#cf3a08"/>
        <text x="14" y="56" font-family="DM Mono, monospace" font-size="15" fill="#1b1712" letter-spacing="2.4">AB12 CD34</text>
        <text x="14" y="78" font-family="DM Mono, monospace" font-size="15" fill="#1b1712" letter-spacing="2.4">EF56 ••••</text>
        <path d="M118 74l6 6 12-14" fill="none" stroke="#1d7a4e" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
      </g>
    </svg>
    <div class="float-card points-badge"><div><b>+<?= (int)POINTS_PER_BOX ?></b><span>points</span></div></div>
    <div class="float-card ticket-card">
      <div><small>Code redeemed</small><div class="t-code">AB12·CD34·EF56</div></div>
      <div class="t-pts">+<?= (int)POINTS_PER_BOX ?> pts</div>
    </div>
  </div>
</section>

<section class="landing-section how-section" id="how-it-works">
  <div class="section-intro"><span class="eyebrow">How it works</span><h2>Three steps from unboxing to a reward.</h2><p>No apps, no scanning, no fine print. Just a code, an account, and a balance that keeps growing.</p></div>
  <div class="how-steps">
    <article class="how-step"><span class="step-number">01</span><h3>Find your code</h3><p>Look inside the box for your unique 12-character BoxBonus code.</p></article>
    <article class="how-step"><span class="step-number">02</span><h3>Enter &amp; collect</h3><p>Sign in, type the code, and the points land in your balance instantly. Each code works once.</p></article>
    <article class="how-step"><span class="step-number">03</span><h3>Claim your reward</h3><p>Every <?= (int)REWARD_REQUEST_POINTS ?> points you earn can be traded for a <?= e(REWARD_REQUEST_NAME) ?>.</p></article>
  </div>

  <div class="reward-showcase">
    <div>
      <span class="eyebrow">Your stamp card</span>
      <h2>Fill the card. Get the voucher.</h2>
      <p>Your progress toward the next reward is always one glance away, no spreadsheets, no guessing.</p>
      <ul>
        <li><?= icon('check') ?> Points are added the moment you redeem a code</li>
        <li><?= icon('check') ?> Request a <?= e(REWARD_REQUEST_NAME) ?> every <?= (int)REWARD_REQUEST_POINTS ?> points</li>
        <li><?= icon('check') ?> Rejected? Your points come straight back</li>
      </ul>
    </div>
    <div class="stamp-demo" aria-hidden="true">
      <div class="stamp-grid">
        <?php for ($i = 0; $i < 10; $i++): ?><span class="stamp<?= $i < 7 ? ' on' : '' ?>"><?= $i < 7 ? icon('check') : '' ?></span><?php endfor; ?>
      </div>
      <div class="stamp-meta" style="margin-top:18px"><?php $demoPts = (int)round(REWARD_REQUEST_POINTS * 0.7); ?><strong><?= $demoPts ?> / <?= (int)REWARD_REQUEST_POINTS ?></strong><span><?= (int)REWARD_REQUEST_POINTS - $demoPts ?> more points to your next reward</span></div>
    </div>
  </div>
</section>

<section class="landing-banner">
  <div><span class="eyebrow">Your next little win starts here</span><h2>Ready to make<br>every box count?</h2></div>
  <a class="btn btn-primary" href="register.php">Join BoxBonus <?= icon('arrow') ?></a>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
