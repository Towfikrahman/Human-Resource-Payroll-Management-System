<?php require 'inc/form.php'; // Sites ar Departments er common CRUD
$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  try {
    if (isset($_POST['delete'])) $db->execute_query("DELETE FROM $table WHERE $key=?", [$_POST['delete']]);
    else {
      $vals = array_map(fn($f)=>trim($_POST[$f]), array_keys($fields));
      if (!empty($_POST['id'])) $db->execute_query("UPDATE $table SET ".implode('=?,', array_keys($fields))."=? WHERE $key=?", [...$vals, $_POST['id']]);
      else $db->execute_query("INSERT INTO $table(".implode(',', array_keys($fields)).") VALUES(".rtrim(str_repeat('?,', count($vals)), ',').")", $vals);
    }
    header("Location: $table.php"); exit;
  } catch (mysqli_sql_exception $ex) { $msg = 'Could not save. This record already exists.'; }
}
$edit = isset($_GET['edit']) ? $db->execute_query("SELECT * FROM $table WHERE $key=?", [$_GET['edit']])->fetch_assoc() : null;
require 'inc/header.php'; ?>
<div class="panel"><p class="error"><?= e($msg) ?></p>
<button class="btn big-btn" onclick="m.showModal()">Add New <?= $one ?></button>
<h2><?= $one ?>s List</h2><div class="cards">
<?php foreach ($db->query("SELECT * FROM $table ORDER BY $key") as $r): ?><section class="card item">
<form method="post" class="acts" onsubmit="return confirm('Are you sure you want to delete this <?= strtolower($one) ?>?')"><?= csrf() ?>
<a href="?edit=<?= $r[$key] ?>">Edit</a><button class="link" name="delete" value="<?= $r[$key] ?>">Delete</button></form>
<?php foreach ($fields as $f=>$label): ?><p><b><?= $label ?>:</b> <span><?= e($r[$f]) ?></span></p><?php endforeach ?></section>
<?php endforeach ?></div></div>
<dialog id="m"><form method="post"><?= csrf() ?><h2><?= $edit ? 'Update' : 'Create' ?> <?= $one ?></h2><input type="hidden" name="id" value="<?= e($edit[$key] ?? '') ?>">
<?php foreach ($fields as $f=>$label): ?><input name="<?= $f ?>" placeholder="<?= $label ?>" value="<?= e($edit[$f] ?? '') ?>" required><?php endforeach ?>
<div class="two"><button class="btn"><?= $edit ? 'Update' : 'Create' ?></button><button type="button" class="logout" onclick="window.location='<?= $table ?>.php'">Cancel</button></div></form></dialog>
<?php if ($edit): ?><script>m.showModal()</script><?php endif ?></main></div></body>
