<?php require 'inc/form.php'; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['delete'])) $db->execute_query('DELETE FROM notes WHERE note_id=?', [$_POST['delete']]);
        elseif (isset($_POST['pin'])) $db->execute_query('UPDATE notes SET is_pinned=1-is_pinned WHERE note_id=?', [$_POST['pin']]);
        else {
            $adv = $_POST['amount'] !== '';
            $db->execute_query('INSERT INTO notes(title,content,employee_id,advance_amount,deduct_month) VALUES(?,?,?,?,?)',
                [$_POST['title'], $_POST['content'], $adv ? ($_POST['emp'] ?: null) : null, $adv ? $_POST['amount'] : null,
                 $adv && $_POST['month'] ? $_POST['month'].'-01' : null]);
        }
        header('Location: notes.php'); exit;
    } catch (mysqli_sql_exception $ex) { $msg = 'An advance needs an employee, a month and a positive amount.'; }
}
$s = '%'.($_GET['q'] ?? '').'%';
require 'inc/header.php'; ?>
<h2>Notes Manager</h2><p class="error"><?= $msg ?></p>
<form class="row"><input name="q" placeholder="Search notes..." value="<?= e($_GET['q'] ?? '') ?>"><button class="btn">Search</button></form>
<form method="post" class="card"><?= csrf() ?><input name="title" placeholder="Title" required><input name="content" placeholder="Content">
<div class="row"><select name="emp"><option value="">Employee (for advance)</option>
<?php foreach ($db->query('SELECT employee_id,name FROM employees') as $x) echo "<option value=\"{$x['employee_id']}\">".e($x['name']).'</option>'; ?></select>
<input type="number" step="0.01" name="amount" placeholder="Advance amount ($)"><input type="month" name="month"></div><button class="btn">Save Note</button></form>
<div class="cards"><?php foreach ($db->execute_query('SELECT n.*, e.name FROM notes n LEFT JOIN employees e USING(employee_id) WHERE title LIKE ? OR content LIKE ? ORDER BY is_pinned DESC, note_id DESC', [$s, $s]) as $n): ?>
<section class="card item"><form method="post" class="acts"><?= csrf() ?><button class="link" name="pin" value="<?= $n['note_id'] ?>"><?= $n['is_pinned'] ? '📌 Unpin' : 'Pin' ?></button><button class="link" name="delete" value="<?= $n['note_id'] ?>">Delete</button></form>
<h3><?= e($n['title']) ?></h3><p><?= e($n['content']) ?></p>
<?php if ($n['advance_amount']): ?><p><span><?= money($n['advance_amount']) ?></span> · <?= e($n['name']) ?> · <?= date('M Y', strtotime($n['deduct_month'])) ?></p><?php endif ?></section>
<?php endforeach ?></div></main></div></body>
