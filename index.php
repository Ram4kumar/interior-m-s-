<?php
// INVOICES CRUD
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no=$_POST['invoice_no']; $client=(int)$_POST['client_id']?:null; $project=(int)$_POST['project_id']?:null;
    $amt=(float)$_POST['amount']; $tax=(float)$_POST['tax']; $total=$amt+$tax;
    $status=$_POST['status']; $issue=$_POST['issue_date']?:null; $due=$_POST['due_date']?:null; $notes=$_POST['notes'];
    if ($id) {
        q("UPDATE invoices SET invoice_no=?,client_id=?,project_id=?,amount=?,tax=?,total=?,status=?,issue_date=?,due_date=?,notes=? WHERE id=?",
          [$no,$client,$project,$amt,$tax,$total,$status,$issue,$due,$notes,$id], 'siidddssssi');
        if ($status === 'paid') log_activity('payment', "Payment received for invoice $no - " . money($total));
        flash('Invoice updated');
    } else {
        q("INSERT INTO invoices (invoice_no,client_id,project_id,amount,tax,total,status,issue_date,due_date,notes) VALUES (?,?,?,?,?,?,?,?,?,?)",
          [$no,$client,$project,$amt,$tax,$total,$status,$issue,$due,$notes], 'siiddssssss');
        log_activity('payment', "Invoice $no created - " . money($total));
        flash('Invoice added');
    }
    redirect('/ims/index.php?page=invoices');
}

if ($action === 'delete' && $id && is_admin()) {
    q("DELETE FROM invoices WHERE id=?", [$id], 'i');
    flash('Invoice deleted');
    redirect('/ims/index.php?page=invoices');
}

$editing = null;
if ($action === 'edit' && $id) $editing = fetch_one("SELECT * FROM invoices WHERE id=?", [$id], 'i');
if ($action === 'new') {
    $next = 'INV-' . date('Ym') . '-' . (1000 + (int)fetch_val("SELECT COUNT(*) FROM invoices") + 1);
    $editing = ['id'=>0,'invoice_no'=>$next,'client_id'=>'','project_id'=>'','amount'=>0,'tax'=>0,'total'=>0,'status'=>'pending','issue_date'=>date('Y-m-d'),'due_date'=>date('Y-m-d', strtotime('+30 days')),'notes'=>''];
}

$clients = fetch_all("SELECT id,name FROM clients ORDER BY name");
$projects = fetch_all("SELECT id,name FROM projects ORDER BY name");

if ($editing): ?>
  <div class="card">
    <h3><?= $editing['id'] ? 'Edit Invoice' : 'New Invoice' ?></h3>
    <form method="post" action="/ims/index.php?page=invoices&id=<?= (int)$editing['id'] ?>" class="form grid-2">
      <div><label>Invoice No *</label><input name="invoice_no" required value="<?= h($editing['invoice_no']) ?>"></div>
      <div>
        <label>Status</label>
        <select name="status">
          <?php foreach (['pending','paid','overdue','cancelled'] as $s): ?>
            <option value="<?= $s ?>" <?= $editing['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Client</label>
        <select name="client_id"><option value="">-- none --</option>
          <?php foreach($clients as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $editing['client_id']==$c['id']?'selected':'' ?>><?= h($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Project</label>
        <select name="project_id"><option value="">-- none --</option>
          <?php foreach($projects as $p): ?>
            <option value="<?= $p['id'] ?>" <?= $editing['project_id']==$p['id']?'selected':'' ?>><?= h($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Amount *</label><input name="amount" type="number" step="0.01" required value="<?= h($editing['amount']) ?>"></div>
      <div><label>Tax</label><input name="tax" type="number" step="0.01" value="<?= h($editing['tax']) ?>"></div>
      <div><label>Issue Date</label><input name="issue_date" type="date" value="<?= h($editing['issue_date']) ?>"></div>
      <div><label>Due Date</label><input name="due_date" type="date" value="<?= h($editing['due_date']) ?>"></div>
      <div class="col-2"><label>Notes</label><textarea name="notes"><?= h($editing['notes']) ?></textarea></div>
      <div class="col-2 actions">
        <button class="btn btn-primary">Save</button>
        <a href="/ims/index.php?page=invoices" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
<?php else:
  $rows = fetch_all("SELECT i.*, c.name AS client_name, p.name AS project_name FROM invoices i
                     LEFT JOIN clients c ON c.id=i.client_id
                     LEFT JOIN projects p ON p.id=i.project_id ORDER BY i.id DESC");
?>
  <div class="card">
    <div class="card-head">
      <h3>Invoices (<?= count($rows) ?>)</h3>
      <a href="/ims/index.php?page=invoices&action=new" class="btn btn-primary">+ New Invoice</a>
    </div>
    <table class="table">
      <thead><tr><th>Invoice #</th><th>Client</th><th>Project</th><th>Amount</th><th>Tax</th><th>Total</th><th>Status</th><th>Due</th><th></th></tr></thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><b><?= h($r['invoice_no']) ?></b></td>
          <td><?= h($r['client_name']) ?></td>
          <td><?= h($r['project_name']) ?></td>
          <td><?= money($r['amount']) ?></td>
          <td><?= money($r['tax']) ?></td>
          <td><b><?= money($r['total']) ?></b></td>
          <td><span class="pill pill-<?= h($r['status']) ?>"><?= h($r['status']) ?></span></td>
          <td class="small muted"><?= h($r['due_date']) ?></td>
          <td class="r">
            <a class="btn btn-sm" href="/ims/index.php?page=invoices&action=edit&id=<?= $r['id'] ?>">Edit</a>
            <?php if (is_admin()): ?>
              <a class="btn btn-sm btn-danger" href="/ims/index.php?page=invoices&action=delete&id=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if(!$rows): ?><tr><td colspan="9" class="muted">No invoices.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
