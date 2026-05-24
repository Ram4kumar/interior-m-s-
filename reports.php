<?php
$total_clients     = (int) fetch_val("SELECT COUNT(*) FROM clients");
$total_projects    = (int) fetch_val("SELECT COUNT(*) FROM projects");
$ongoing_projects  = (int) fetch_val("SELECT COUNT(*) FROM projects WHERE status='ongoing'");
$completed_projects= (int) fetch_val("SELECT COUNT(*) FROM projects WHERE status='completed'");
$pending_projects  = (int) fetch_val("SELECT COUNT(*) FROM projects WHERE status='pending'");
$total_revenue     = (float) fetch_val("SELECT COALESCE(SUM(total),0) FROM invoices WHERE status='paid'");
$total_expenses    = (float) fetch_val("SELECT COALESCE(SUM(amount),0) FROM expenses");
$pending_payments  = (float) fetch_val("SELECT COALESCE(SUM(total),0) FROM invoices WHERE status IN ('pending','overdue')");
$low_stock         = (int)   fetch_val("SELECT COUNT(*) FROM materials WHERE quantity <= reorder_level");
$activity          = fetch_all("SELECT * FROM activity_log ORDER BY created_at DESC LIMIT 8");

$cards = [
  ['TOTAL CLIENTS', $total_clients, 'Active client base', 'card-purple'],
  ['TOTAL PROJECTS', $total_projects, 'All time projects', 'card-blue'],
  ['ONGOING PROJECTS', $ongoing_projects, 'Currently active', 'card-orange'],
  ['COMPLETED', $completed_projects, 'Successfully delivered', 'card-green'],
  ['TOTAL REVENUE', money($total_revenue), 'Lifetime revenue', 'card-emerald'],
  ['TOTAL EXPENSES', money($total_expenses), 'All expenses', 'card-red'],
  ['PENDING PAYMENTS', money($pending_payments), 'Awaiting collection', 'card-pink'],
  ['LOW STOCK ITEMS', $low_stock, 'Need restocking', 'card-amber'],
];
$activity_colors = ['payment'=>'#10b981','project'=>'#f59e0b','employee'=>'#06b6d4','expense'=>'#ef4444','material'=>'#a855f7','client'=>'#ec4899'];
?>
<div class="stat-grid">
  <?php foreach ($cards as [$label,$val,$sub,$cls]): ?>
    <div class="stat-card <?= $cls ?>">
      <div class="stat-label"><?= $label ?></div>
      <div class="stat-value"><?= h($val) ?></div>
      <div class="stat-sub"><?= $sub ?></div>
    </div>
  <?php endforeach; ?>
</div>

<div class="row two-col">
  <div class="card">
    <h3>Project Status</h3>
    <ul class="status-list">
      <li><span class="dot-status" style="background:#f59e0b"></span> Completed <b class="r"><?= $completed_projects ?></b></li>
      <li><span class="dot-status" style="background:#6366f1"></span> Pending <b class="r"><?= $pending_projects ?></b></li>
      <li><span class="dot-status" style="background:#10b981"></span> Ongoing <b class="r"><?= $ongoing_projects ?></b></li>
    </ul>
  </div>
  <div class="card">
    <h3>Finance Snapshot</h3>
    <ul class="status-list">
      <li>Revenue (paid) <b class="r"><?= money($total_revenue) ?></b></li>
      <li>Expenses <b class="r"><?= money($total_expenses) ?></b></li>
      <li>Pending Payments <b class="r"><?= money($pending_payments) ?></b></li>
      <li>Net <b class="r"><?= money($total_revenue - $total_expenses) ?></b></li>
    </ul>
  </div>
</div>

<div class="card">
  <h3>Recent Activity</h3>
  <ul class="activity-list">
    <?php foreach ($activity as $a):
      $c = $activity_colors[$a['type']] ?? '#94a3b8'; ?>
      <li>
        <span class="dot-status" style="background:<?= $c ?>"></span>
        <?= h($a['message']) ?>
        <span class="r muted small"><?= date('d M', strtotime($a['created_at'])) ?></span>
      </li>
    <?php endforeach; ?>
    <?php if (!$activity): ?><li class="muted">No recent activity</li><?php endif; ?>
  </ul>
</div>
