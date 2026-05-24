<?php
// REPORTS
$rev_paid    = (float) fetch_val("SELECT COALESCE(SUM(total),0) FROM invoices WHERE status='paid'");
$rev_pending = (float) fetch_val("SELECT COALESCE(SUM(total),0) FROM invoices WHERE status='pending'");
$rev_overdue = (float) fetch_val("SELECT COALESCE(SUM(total),0) FROM invoices WHERE status='overdue'");
$exp_total   = (float) fetch_val("SELECT COALESCE(SUM(amount),0) FROM expenses");

$by_status = fetch_all("SELECT status, COUNT(*) c, COALESCE(SUM(budget),0) b FROM projects GROUP BY status");
$by_cat    = fetch_all("SELECT category, COALESCE(SUM(amount),0) total FROM expenses GROUP BY category ORDER BY total DESC");
$top_clients = fetch_all("SELECT c.name, COALESCE(SUM(i.total),0) revenue FROM clients c LEFT JOIN invoices i ON i.client_id=c.id GROUP BY c.id ORDER BY revenue DESC LIMIT 5");
?>
<div class="row two-col">
  <div class="card">
    <h3>Revenue Summary</h3>
    <ul class="status-list">
      <li>Paid <b class="r"><?= money($rev_paid) ?></b></li>
      <li>Pending <b class="r"><?= money($rev_pending) ?></b></li>
      <li>Overdue <b class="r"><?= money($rev_overdue) ?></b></li>
      <li>Total Expenses <b class="r"><?= money($exp_total) ?></b></li>
      <li><b>Net Profit</b> <b class="r"><?= money($rev_paid - $exp_total) ?></b></li>
    </ul>
  </div>
  <div class="card">
    <h3>Projects by Status</h3>
    <table class="table">
      <thead><tr><th>Status</th><th>Count</th><th>Total Budget</th></tr></thead>
      <tbody>
        <?php foreach($by_status as $s): ?>
          <tr><td><span class="pill pill-<?= h($s['status']) ?>"><?= h($s['status']) ?></span></td>
              <td><?= $s['c'] ?></td><td><?= money($s['b']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="row two-col">
  <div class="card">
    <h3>Expenses by Category</h3>
    <table class="table">
      <thead><tr><th>Category</th><th>Total</th></tr></thead>
      <tbody>
        <?php foreach($by_cat as $c): ?>
          <tr><td><?= h($c['category']) ?: '<em>Uncategorized</em>' ?></td><td><b><?= money($c['total']) ?></b></td></tr>
        <?php endforeach; ?>
        <?php if (!$by_cat): ?><tr><td colspan="2" class="muted">No data</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="card">
    <h3>Top Clients by Revenue</h3>
    <table class="table">
      <thead><tr><th>Client</th><th>Revenue</th></tr></thead>
      <tbody>
        <?php foreach($top_clients as $c): ?>
          <tr><td><?= h($c['name']) ?></td><td><b><?= money($c['revenue']) ?></b></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
