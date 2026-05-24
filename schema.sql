<?php
// EMPLOYEES CRUD
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name=$_POST['name']; $email=$_POST['email']; $phone=$_POST['phone'];
    $role=$_POST['role']; $salary=(float)$_POST['salary']; $joined=$_POST['joined_on'] ?: null;
    if ($id) {
        q("UPDATE employees SET name=?,email=?,phone=?,role=?,salary=?,joined_on=? WHERE id=?",
          [$name,$email,$phone,$role,$salary,$joined,$id], 'ssssdsi');
        flash('Employee updated');
    } else {
        q("INSERT INTO employees (name,email,phone,role,salary,joined_on) VALUES (?,?,?,?,?,?)",
          [$name,$email,$phone,$role,$salary,$joined], 'ssssds');
        log_activity('employee', "New employee added: $name ($role)");
        flash('Employee added');
    }
    redirect('/ims/index.php?page=employees');
}

if ($action === 'delete' && $id && is_admin()) {
    q("DELETE FROM employees WHERE id=?", [$id], 'i');
    flash('Employee deleted');
    redirect('/ims/index.php?page=employees');
}

$editing = null;
if ($action === 'edit' && $id) $editing = fetch_one("SELECT * FROM employees WHERE id=?", [$id], 'i');
if ($action === 'new') $editing = ['id'=>0,'name'=>'','email'=>'','phone'=>'','role'=>'','salary'=>0,'joined_on'=>''];

if ($editing): ?>
  <div class="card">
    <h3><?= $editing['id'] ? 'Edit Employee' : 'New Employee' ?></h3>
    <form method="post" action="/ims/index.php?page=employees&id=<?= (int)$editing['id'] ?>" class="form grid-2">
      <div><label>Name *</label><input name="name" required value="<?= h($editing['name']) ?>"></div>
      <div><label>Role</label><input name="role" value="<?= h($editing['role']) ?>" placeholder="Designer / Manager..."></div>
      <div><label>Email</label><input name="email" type="email" value="<?= h($editing['email']) ?>"></div>
      <div><label>Phone</label><input name="phone" value="<?= h($editing['phone']) ?>"></div>
      <div><label>Salary</label><input name="salary" type="number" step="0.01" value="<?= h($editing['salary']) ?>"></div>
      <div><label>Joined On</label><input name="joined_on" type="date" value="<?= h($editing['joined_on']) ?>"></div>
      <div class="col-2 actions">
        <button class="btn btn-primary">Save</button>
        <a href="/ims/index.php?page=employees" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
<?php else:
  $rows = fetch_all("SELECT * FROM employees ORDER BY id DESC");
?>
  <div class="card">
    <div class="card-head">
      <h3>Employees (<?= count($rows) ?>)</h3>
      <a href="/ims/index.php?page=employees&action=new" class="btn btn-primary">+ New Employee</a>
    </div>
    <table class="table">
      <thead><tr><th>#</th><th>Name</th><th>Role</th><th>Email</th><th>Phone</th><th>Salary</th><th>Joined</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><b><?= h($r['name']) ?></b></td>
          <td><?= h($r['role']) ?></td>
          <td><?= h($r['email']) ?></td>
          <td><?= h($r['phone']) ?></td>
          <td><?= money($r['salary']) ?></td>
          <td><?= h($r['joined_on']) ?></td>
          <td class="r">
            <a class="btn btn-sm" href="/ims/index.php?page=employees&action=edit&id=<?= $r['id'] ?>">Edit</a>
            <?php if (is_admin()): ?>
              <a class="btn btn-sm btn-danger" href="/ims/index.php?page=employees&action=delete&id=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if(!$rows): ?><tr><td colspan="8" class="muted">No employees yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
