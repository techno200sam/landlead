<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>The Future of Gaming</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/main.css">
</head>
<body>

<nav>
  <a class="nav-logo" href="./">LandLead</a>
  <div class="nav-links">
    <a class="nav-link active" href="./">Home</a>
    <a class="nav-link" href="./status.php">Lead Statuses</a>
  </div>
  <a class="nav-cta" href="#regSection">Play Now</a>
</nav>

<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-inner">

    <div class="hero-left">
      <div class="hero-badge">🔥 Season 7 Live Now</div>
      <h1 class="hero-title">
        <span class="l1">NEXT LEVEL</span>
        <span class="l2">GAMING</span>
      </h1>
      <p class="hero-desc">
        Join millions of players in the most immersive online gaming universe ever created.
        Battle, build, and dominate — your legend starts here.
      </p>
      <div class="hero-btns">
        <a class="btn-primary" href="#regSection">Join Free →</a>
        <button class="btn-ghost">Watch Trailer</button>
      </div>
    </div>

    <div class="hero-right">
      <div class="game-card c-cyan">
        <div class="glow"></div>
        <div class="game-card-icon">⚔️</div>
        <div class="game-card-title">Battle Royale X</div>
        <div class="game-card-desc">100 players. One island. Zero mercy. Drop in, gear up and be the last one standing.</div>
        <span class="tag t-hot">🔥 HOT</span>
      </div>
      <div class="game-card c-pink">
        <div class="glow"></div>
        <div class="game-card-icon">🚀</div>
        <div class="game-card-title">Void Runners</div>
        <div class="game-card-desc">Space PvP with epic ship combat across the galaxy.</div>
        <span class="tag t-new">✦ NEW</span>
      </div>
      <div class="game-card c-purp">
        <div class="glow"></div>
        <div class="game-card-icon">🏆</div>
        <div class="game-card-title">Tournament Arena</div>
        <div class="game-card-desc">Weekly tournaments with real prize pools up to $50,000.</div>
      </div>
    </div>

  </div>

  <div class="stats-bar">
    <div class="stat-item"><div class="stat-num">12M+</div><div class="stat-lbl">Active Players</div></div>
    <div class="stat-item"><div class="stat-num">150+</div><div class="stat-lbl">Countries</div></div>
    <div class="stat-item"><div class="stat-num">$2M</div><div class="stat-lbl">Prize Pool 2024</div></div>
    <div class="stat-item"><div class="stat-num">99.9%</div><div class="stat-lbl">Uptime</div></div>
    <div class="stat-item"><div class="stat-num">4.9★</div><div class="stat-lbl">Player Rating</div></div>
  </div>
</section>

<section class="features">
  <div class="sec-lbl">Why LandLead</div>
  <div class="sec-ttl">Built for Champions</div>
  <div class="feat-grid">
    <div class="feat-card"><div class="feat-icon fi1">⚡</div><div class="feat-ttl">Ultra Low Latency</div><div class="feat-dsc">Sub-20ms servers across 40+ global regions. No lag, no excuses — just pure skill.</div></div>
    <div class="feat-card"><div class="feat-icon fi2">🎮</div><div class="feat-ttl">50+ Games</div><div class="feat-dsc">From battle royale to MOBA, racing to card games — one account for everything.</div></div>
    <div class="feat-card"><div class="feat-icon fi3">🛡️</div><div class="feat-ttl">Anti-Cheat Engine</div><div class="feat-dsc">AI-powered detection system that keeps matches fair and competitive 24/7.</div></div>
    <div class="feat-card"><div class="feat-icon fi4">💰</div><div class="feat-ttl">Daily Rewards</div><div class="feat-dsc">Login bonuses, seasonal events, and exclusive drops every single day.</div></div>
    <div class="feat-card"><div class="feat-icon fi5">👥</div><div class="feat-ttl">Squad System</div><div class="feat-dsc">Form clans, build squads, challenge rivals. Gaming is better together.</div></div>
    <div class="feat-card"><div class="feat-icon fi6">📱</div><div class="feat-ttl">Cross-Platform</div><div class="feat-dsc">Play on PC, console, or mobile — progress synced across all devices.</div></div>
  </div>
</section>

<section class="reg-section" id="regSection">
  <div class="reg-card">
    <div class="reg-title">Create Account</div>
    <div class="reg-sub">Join 12 million players — it's free forever</div>

    <div class="form-row">
      <div class="field">
        <label>First Name *</label>
        <input type="text" id="firstName" placeholder="John">
        <span class="ferr" id="e-firstName">Required field</span>
      </div>
      <div class="field">
        <label>Last Name *</label>
        <input type="text" id="lastName" placeholder="Don">
        <span class="ferr" id="e-lastName">Required field</span>
      </div>
    </div>

    <div class="field">
      <label>Phone *</label>
      <input type="tel" id="phone" placeholder="+447911123456">
      <span class="ferr" id="e-phone">Required field</span>
    </div>

    <div class="field">
      <label>Email *</label>
      <input type="email" id="email" placeholder="john@example.com">
      <span class="ferr" id="e-email">Required / invalid email</span>
    </div>

    <button class="sub-btn" id="subBtn" onclick="submitLead()">Start Playing Now</button>
    <div class="fmsg" id="fmsg"></div>
  </div>
</section>

<footer>
  <div class="flogo">LandLead</div>
  <div>© 2026 LandLead All rights reserved.</div>
  <div>Terms · Privacy · Support</div>
</footer>

<script src="js/api.js"></script>
<script src="js/form.js"></script>
</body>
</html>
