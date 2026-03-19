<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Lead Statuses</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/main.css">
</head>
<body>

<nav>
  <a class="nav-logo" href="./">LandLead</a>
  <div class="nav-links">
    <a class="nav-link" href="./">Home</a>
    <a class="nav-link active" href="./status.php">Lead Statuses</a>
  </div>
  <a class="nav-cta" href="./#regSection">Play Now</a>
</nav>

<div class="stat-page">

  <div class="pg-head">
    <div class="pg-head-ttl">Lead <span>Statuses</span></div>
    <div class="filters">
      <div class="ff">
        <label>Date From</label>
        <input type="date" id="dateFrom">
      </div>
      <div class="ff">
        <label>Date To</label>
        <input type="date" id="dateTo">
      </div>
      <button class="flt-btn" onclick="loadStatuses(0)">Apply →</button>
    </div>
  </div>

  <div class="tbl-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>ID</th>
          <th>Email</th>
          <th>Status</th>
          <th>FTD</th>
        </tr>
      </thead>
      <tbody id="tBody">
        <tr><td colspan="5" class="tmsg">Select dates and click Apply to load leads</td></tr>
      </tbody>
    </table>
    <div class="pgn" id="pgn" style="display:none">
      <span id="pgInfo">Page 1</span>
      <button class="pgb" id="prevBtn" onclick="changePage(-1)" disabled>← Prev</button>
      <button class="pgb" id="nextBtn" onclick="changePage(1)">Next →</button>
    </div>
  </div>

</div>

<footer>
  <div class="flogo">LandLead</div>
  <div>© 2026 LandLead All rights reserved.</div>
  <div>Terms · Privacy · Support</div>
</footer>

<script src="js/api.js"></script>
<script src="js/status.js"></script>
</body>
</html>
