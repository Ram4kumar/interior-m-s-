<?php
// PROJECTS CRUD
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name=$_POST['name']; $client_id=(int)$_POST['client_id']?:null; $manager_id=(int)$_POST['manager_id']?:null;
    $status=$_POST['status']; $budget=(float)$_POST['budget'];
    $start=$_POST['start_date']?:null; $end=$_POST['end_date']?:null; $desc=$_POST['description'];
    if ($id) {
        q("UPDATE projects SET name=?,client_id=?,manager_id=?,status=?,budget=?,start_date=?,end_date=?,description=? WHERE id=?",
          [$name,$client_id,$manager_id,$status,$budget,$start,$end,$desc,$id], 'siisdsssi');
        log_activity('project', "Project \"$name\" updated (status: $status)");
        flash('Project updated');
    } else {
        q("INSERT INTO projects (name,client_id,manager_id,status,budget,start_date,end_date,description) VALUES (?,?,?,?,?,?,?,?)",
          [$name,$client_id,$manager_id,$status,$budget,$start,$end,$desc], 'siisdsss');
        log_activity('project', "New project created: $name");
        flash('Project added');
    }
    redirect('/ims/index.php?page=projects');
}

if ($action === 'delete' && $id && is_admin()) {
    q("DELETE FROM projects WHERE id=?", [$id], 'i');
    flash('Project deleted');
    redirect('/ims/index.php?page=projects');
}

$editing = null;
if ($action === 'edit' && $id) $editing = fetch_one("SELECT * FROM projects WHERE id=?", [$id], 'i');
if ($action === 'new') $editing = ['id'=>0,'name'=>'','client_id'=>'','manager_id'=>'','status'=>'pending','budget'=>0,'start_date'=>'','end_date'=>'','description'=>''];

$clients = fetch_all("SELECT id,name FROM clients ORDER BY name");
$managers = fetch_all("SELECT id,name FROM employees ORDER BY name");

if ($editing): ?>
  <div class="card">
    <h3><?= $editing['id'] ? 'Edit Project' : 'New Project' ?></h3>
    <form method="post" action="/ims/index.php?page=projects&id=<?= (int)$editing['id'] ?>" class="form grid-2">
      <div class="col-2"><label>Project Name *</label><input name="name" required value="<?= h($editing['name']) ?>"></div>
      <div>
        <label>Client</label>
        <select name="client_id"><option value="">-- none --</option>
          <?php foreach($clients as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $editing['client_id']==$c['id']?'selected':'' ?>><?= h($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Manager</label>
        <select name="manager_id"><option value="">-- none --</option>
          <?php foreach($managers as $m): ?>
            <option value="<?= $m['id'] ?>" <?= $editing['manager_id']==$m['id']?'selected':'' ?>><?= h($m['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Status</label>
        <select name="status">
          <?php foreach (['pending','ongoing','completed','cancelled'] as $s): ?>
            <option value="<?= $s ?>" <?= $editing['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Budget</label><input name="budget" type="number" step="0.01" value="<?= h($editing['budget']) ?>"></div>
      <div><label>Start Date</label><input name="start_date" type="date" value="<?= h($editing['start_date']) ?>"></div>
      <div><label>End Date</label><input name="end_date" type="date" value="<?= h($editing['end_date']) ?>"></div>
      <div class="col-2"><label>Description</label><textarea name="description"><?= h($editing['description']) ?></textarea></div>
      <div class="col-2 actions">
        <button class="btn btn-primary">Save</button>
        <a href="/ims/index.php?page=projects" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
<?php else:
  $rows = fetch_all("SELECT p.*, c.name AS client_name, e.name AS manager_name FROM projects p
                     LEFT JOIN clients c ON c.id=p.client_id
                     LEFT JOIN employees e ON e.id=p.manager_id ORDER BY p.id DESC");
?>
  <div class="card">
    <div class="card-head">
      <h3>Projects (<?= count($rows) ?>)</h3>
      <a href="/ims/index.php?page=projects&action=new" class="btn btn-primary">+ New Project</a>
    </div>
    <table class="table">
      <thead><tr><th>#</th><th>Name</th><th>Client</th><th>Manager</th><th>Status</th><th>Budget</th><th>Dates</th><th></th></tr></thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><b><?= h($r['name']) ?></b></td>
          <td><?= h($r['client_name']) ?></td>
          <td><?= h($r['manager_name']) ?></td>
          <td><span class="pill pill-<?= h($r['status']) ?>"><?= h($r['status']) ?></span></td>
          <td><?= money($r['budget']) ?></td>
          <td class="small muted"><?= h($r['start_date']) ?> → <?= h($r['end_date']) ?></td>
          <td class="r">
            <a class="btn btn-sm" href="/ims/index.php?page=projects&action=edit&id=<?= $r['id'] ?>">Edit</a>
            <?php if (is_admin()): ?>
              <a class="btn btn-sm btn-danger" href="/ims/index.php?page=projects&action=delete&id=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if(!$rows): ?><tr><td colspan="8" class="muted">No projects.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
