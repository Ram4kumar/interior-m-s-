<?php
// EXPENSES CRUD
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $project_id=(int)$_POST['project_id']?:null; $cat=$_POST['category'];
    $desc=$_POST['description']; $amt=(float)$_POST['amount']; $date=$_POST['expense_date'];
    if ($id) {
        q("UPDATE expenses SET project_id=?,category=?,description=?,amount=?,expense_date=? WHERE id=?",
          [$project_id,$cat,$desc,$amt,$date,$id], 'issdsi');
        flash('Expense updated');
    } else {
        q("INSERT INTO expenses (project_id,category,description,amount,expense_date) VALUES (?,?,?,?,?)",
          [$project_id,$cat,$desc,$amt,$date], 'issds');
        log_activity('expense', "Expense recorded: $desc - " . money($amt));
        flash('Expense added');
    }
    redirect('/ims/index.php?page=expenses');
}

if ($action === 'delete' && $id && is_admin()) {
    q("DELETE FROM expenses WHERE id=?", [$id], 'i');
    flash('Expense deleted');
    redirect('/ims/index.php?page=expenses');
}

$editing = null;
if ($action === 'edit' && $id) $editing = fetch_one("SELECT * FROM expenses WHERE id=?", [$id], 'i');
if ($action === 'new') $editing = ['id'=>0,'project_id'=>'','category'=>'','description'=>'','amount'=>0,'expense_date'=>date('Y-m-d')];

$projects = fetch_all("SELECT id,name FROM projects ORDER BY name");

if ($editing): ?>
  <div class="card">
    <h3><?= $editing['id'] ? 'Edit Expense' : 'New Expense' ?></h3>
    <form method="post" action="/ims/index.php?page=expenses&id=<?= (int)$editing['id'] ?>" class="form grid-2">
      <div>
        <label>Project</label>
        <select name="project_id"><option value="">-- general --</option>
          <?php foreach($projects as $p): ?>
            <option value="<?= $p['id'] ?>" <?= $editing['project_id']==$p['id']?'selected':'' ?>><?= h($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Category</label><input name="category" value="<?= h($editing['category']) ?>" placeholder="Materials / Labor / Transport..."></div>
      <div class="col-2"><label>Description</label><input name="description" value="<?= h($editing['description']) ?>"></div>
      <div><label>Amount *</label><input name="amount" type="number" step="0.01" required value="<?= h($editing['amount']) ?>"></div>
      <div><label>Date *</label><input name="expense_date" type="date" required value="<?= h($editing['expense_date']) ?>"></div>
      <div class="col-2 actions">
        <button class="btn btn-primary">Save</button>
        <a href="/ims/index.php?page=expenses" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
<?php else:
  $rows = fetch_all("SELECT e.*, p.name AS project_name FROM expenses e
                     LEFT JOIN projects p ON p.id=e.project_id ORDER BY e.expense_date DESC, e.id DESC");
  $total = array_sum(array_column($rows,'amount'));
?>
  <div class="card">
    <div class="card-head">
      <h3>Expenses (<?= count($rows) ?>) — Total: <?= money($total) ?></h3>
      <a href="/ims/index.php?page=expenses&action=new" class="btn btn-primary">+ New Expense</a>
    </div>
    <table class="table">
      <thead><tr><th>Date</th><th>Project</th><th>Category</th><th>Description</th><th>Amount</th><th></th></tr></thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= h($r['expense_date']) ?></td>
          <td><?= h($r['project_name'] ?: '—') ?></td>
          <td><?= h($r['category']) ?></td>
          <td><?= h($r['description']) ?></td>
          <td><b><?= money($r['amount']) ?></b></td>
          <td class="r">
            <a class="btn btn-sm" href="/ims/index.php?page=expenses&action=edit&id=<?= $r['id'] ?>">Edit</a>
            <?php if (is_admin()): ?>
              <a class="btn btn-sm btn-danger" href="/ims/index.php?page=expenses&action=delete&id=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if(!$rows): ?><tr><td colspan="6" class="muted">No expenses.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
