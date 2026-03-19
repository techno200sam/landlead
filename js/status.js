let currentPage = 0;
const PAGE_LIMIT = 100;

function setDefaultDates() {
  const now  = new Date();
  const from = new Date();
  from.setDate(from.getDate() - 30);

  document.getElementById('dateTo').value   = now.toISOString().split('T')[0];
  document.getElementById('dateFrom').value = from.toISOString().split('T')[0];
}

function statusBadge(status) {
  const s = (status || '').toLowerCase();
  if (s === 'new')       return '<span class="badge b-new">NEW</span>';
  if (s === 'ftd')       return '<span class="badge b-ftd">FTD</span>';
  if (s === 'duplicate') return '<span class="badge b-no">DUP</span>';
  return `<span class="badge b-oth">${status || '—'}</span>`;
}

function ftdBadge(ftd) {
  return ftd == 1
    ? '<span class="badge b-ftd">Yes</span>'
    : '<span class="badge b-no">No</span>';
}

async function loadStatuses(page) {
  currentPage = page;

  const tbody = document.getElementById('tBody');
  const pgn   = document.getElementById('pgn');

  tbody.innerHTML = '<tr><td colspan="5" class="tmsg"><span class="dot">Loading</span></td></tr>';
  pgn.style.display = 'none';

  const dateFrom = document.getElementById('dateFrom').value;
  const dateTo   = document.getElementById('dateTo').value;

  try {
    const raw = await API.getStatuses({
      dateFrom,
      dateTo,
      page  : currentPage,
      limit : PAGE_LIMIT,
    });

    if (raw.status !== true && raw.status !== 'true') {
      tbody.innerHTML = `<tr><td colspan="5" class="tmsg">Error: ${raw.error || 'Unknown error'}</td></tr>`;
      return;
    }

    let rows = raw.data;
    if (typeof rows === 'string') {
      try { rows = JSON.parse(rows); } catch { rows = []; }
    }

    if (!rows || rows.length === 0) {
      tbody.innerHTML = '<tr><td colspan="5" class="tmsg">No leads found for this period</td></tr>';
      return;
    }

    const offset = currentPage * PAGE_LIMIT;

    tbody.innerHTML = rows.map((lead, i) => `
      <tr>
        <td style="color:var(--muted)">${offset + i + 1}</td>
        <td style="color:var(--accent);font-family:'Orbitron',sans-serif;font-size:0.78rem">${lead.id}</td>
        <td>${lead.email}</td>
        <td>${statusBadge(lead.status)}</td>
        <td>${ftdBadge(lead.ftd)}</td>
      </tr>
    `).join('');

    const limit   = parseInt(raw.limit) || PAGE_LIMIT;
    const hasNext = rows.length >= limit;

    document.getElementById('pgInfo').textContent = `Page ${currentPage + 1}`;
    document.getElementById('prevBtn').disabled   = currentPage === 0;
    document.getElementById('nextBtn').disabled   = !hasNext;
    pgn.style.display = 'flex';

  } catch {
    tbody.innerHTML = '<tr><td colspan="5" class="tmsg">Network error. Check your connection.</td></tr>';
  }
}

function changePage(direction) {
  loadStatuses(currentPage + direction);
}

document.addEventListener('DOMContentLoaded', () => {
  setDefaultDates();
  loadStatuses(0);
});
