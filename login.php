<?php
// MATERIALS CRUD
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name=$_POST['name']; $unit=$_POST['unit']; $qty=(int)$_POST['quantity'];
    $reorder=(int)$_POST['reorder_level']; $price=(float)$_POST['unit_price']; $sup=$_POST['supplier'];
    if ($id) {
        q("UPDATE materials SET name=?,unit=?,quantity=?,reorder_level=?,unit_price=?,supplier=? WHERE id=?",
          [$name,$unit,$qty,$reorder,$price,$sup,$id], 'ssiidsi');
        flash('Material updated');
    } else {
        q("INSERT INTO materials (name,unit,quantity,reorder_level,unit_price,supplier) VALUES (?,?,?,?,?,?)",
          [$name,$unit,$qty,$reorder,$price,$sup], 'ssiids');
        log_activity('material', "Material added: $name (qty: $qty $unit)");
        flash('Material added');
    }
    redirect('/ims/index.php?page=materials');
}

if ($action === 'delete' && $id && is_admin()) {
    q("DELETE FROM materials WHERE id=?", [$id], 'i');
    flash('Material deleted');
    redirect('/ims/index.php?page=materials');
}

$editing = null;
if ($action === 'edit' && $id) $editing = fetch_one("SELECT * FROM materials WHERE id=?", [$id], 'i');
if ($action === 'new') $editing = ['id'=>0,'name'=>'','unit'=>'pcs','quantity'=>0,'reorder_level'=>5,'unit_price'=>0,'supplier'=>''];

if ($editing): ?>
  <div class="card">
    <h3><?= $editing['id'] ? 'Edit Material' : 'New Material' ?></h3>
    <form method="post" action="/ims/index.php?page=materials&id=<?= (int)$editing['id'] ?>" class="form grid-2">
      <div><label>Name *</label><input name="name" required value="<?= h($editing['name']) ?>"></div>
      <div><label>Unit</label><input name="unit" value="<?= h($editing['unit']) ?>"></div>
      <div><label>Quantity</label><input name="quantity" type="number" value="<?= h($editing['quantity']) ?>"></div>
      <div><label>Reorder Level</label><input name="reorder_level" type="number" value="<?= h($editing['reorder_level']) ?>"></div>
      <div><label>Unit Price</label><input name="unit_price" type="number" step="0.01" value="<?= h($editing['unit_price']) ?>"></div>
      <div><label>Supplier</label><input name="supplier" value="<?= h($editing['supplier']) ?>"></div>
      <div class="col-2 actions">
        <button class="btn btn-primary">Save</button>
        <a href="/ims/index.php?page=materials" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
<?php else:
  $rows = fetch_all("SELECT * FROM materials ORDER BY id DESC");
?>
  <div class="card">
    <div class="card-head">
      <h3>Materials (<?= count($rows) ?>)</h3>
      <a href="/ims/index.php?page=materials&action=new" class="btn btn-primary">+ New Material</a>
    </div>
    <table class="table">
      <thead><tr><th>#</th><th>Name</th><th>Unit</th><th>Qty</th><th>Reorder</th><th>Price</th><th>Supplier</th><th></th></tr></thead>
      <tbody>
      <?php foreach($rows as $r):
        $low = $r['quantity'] <= $r['reorder_level']; ?>
        <tr class="<?= $low?'row-warning':'' ?>">
          <td><?= $r['id'] ?></td>
          <td><b><?= h($r['name']) ?></b></td>
          <td><?= h($r['unit']) ?></td>
          <td><?= $r['quantity'] ?> <?= $low ? '<span class="badge badge-red">LOW</span>' : '' ?></td>
          <td><?= $r['reorder_level'] ?></td>
          <td><?= money($r['unit_price']) ?></td>
          <td><?= h($r['supplier']) ?></td>
          <td class="r">
            <a class="btn btn-sm" href="/ims/index.php?page=materials&action=edit&id=<?= $r['id'] ?>">Edit</a>
            <?php if (is_admin()): ?>
              <a class="btn btn-sm btn-danger" href="/ims/index.php?page=materials&action=delete&id=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if(!$rows): ?><tr><td colspan="8" class="muted">No materials.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
