<?php
// CLIENTS CRUD
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name=$_POST['name']; $email=$_POST['email']; $phone=$_POST['phone'];
    $city=$_POST['city']; $address=$_POST['address']; $notes=$_POST['notes'];
    if ($id) {
        q("UPDATE clients SET name=?,email=?,phone=?,city=?,address=?,notes=? WHERE id=?",
          [$name,$email,$phone,$city,$address,$notes,$id], 'ssssssi');
        log_activity('client', "Client updated: $name");
        flash('Client updated', 'success');
    } else {
        q("INSERT INTO clients (name,email,phone,city,address,notes) VALUES (?,?,?,?,?,?)",
          [$name,$email,$phone,$city,$address,$notes], 'ssssss');
        log_activity('client', "New client added: $name");
        flash('Client added', 'success');
    }
    redirect('/ims/index.php?page=clients');
}

if ($action === 'delete' && $id && is_admin()) {
    q("DELETE FROM clients WHERE id=?", [$id], 'i');
    log_activity('client', "Client deleted #$id");
    flash('Client deleted', 'success');
    redirect('/ims/index.php?page=clients');
}

$editing = null;
if (($action === 'edit' || $action === 'new') && $action === 'edit' && $id) {
    $editing = fetch_one("SELECT * FROM clients WHERE id=?", [$id], 'i');
}
if ($action === 'new') $editing = ['id'=>0,'name'=>'','email'=>'','phone'=>'','city'=>'','address'=>'','notes'=>''];

if ($editing): ?>
  <div class="card">
    <h3><?= $editing['id'] ? 'Edit Client' : 'New Client' ?></h3>
    <form method="post" action="/ims/index.php?page=clients&id=<?= (int)$editing['id'] ?>" class="form grid-2">
      <div><label>Name *</label><input name="name" required value="<?= h($editing['name']) ?>"></div>
      <div><label>Email</label><input name="email" type="email" value="<?= h($editing['email']) ?>"></div>
      <div><label>Phone</label><input name="phone" value="<?= h($editing['phone']) ?>"></div>
      <div><label>City</label><input name="city" value="<?= h($editing['city']) ?>"></div>
      <div class="col-2"><label>Address</label><input name="address" value="<?= h($editing['address']) ?>"></div>
      <div class="col-2"><label>Notes</label><textarea name="notes"><?= h($editing['notes']) ?></textarea></div>
      <div class="col-2 actions">
        <button class="btn btn-primary">Save</button>
        <a href="/ims/index.php?page=clients" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
<?php else:
  $clients = fetch_all("SELECT * FROM clients ORDER BY id DESC");
?>
  <div class="card">
    <div class="card-head">
      <h3>Clients (<?= count($clients) ?>)</h3>
      <a href="/ims/index.php?page=clients&action=new" class="btn btn-primary">+ New Client</a>
    </div>
    <table class="table">
      <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>City</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($clients as $c): ?>
        <tr>
          <td><?= $c['id'] ?></td>
          <td><b><?= h($c['name']) ?></b></td>
          <td><?= h($c['email']) ?></td>
          <td><?= h($c['phone']) ?></td>
          <td><?= h($c['city']) ?></td>
          <td class="r">
            <a class="btn btn-sm" href="/ims/index.php?page=clients&action=edit&id=<?= $c['id'] ?>">Edit</a>
            <?php if (is_admin()): ?>
              <a class="btn btn-sm btn-danger" href="/ims/index.php?page=clients&action=delete&id=<?= $c['id'] ?>" onclick="return confirm('Delete this client?')">Delete</a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$clients): ?><tr><td colspan="6" class="muted">No clients yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
