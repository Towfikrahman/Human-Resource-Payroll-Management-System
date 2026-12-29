<?php require 'inc/form.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove'])) $db->execute_query('DELETE FROM holidays WHERE holiday_id=?', [$_POST['remove']]);
    elseif ($_POST['date']) $db->execute_query('INSERT IGNORE INTO holidays(holiday_date) VALUES(?)', [$_POST['date']]);
    header('Location: holidays.php'); exit;
}
require 'inc/header.php'; ?>
<h2>Holiday Manager</h2>
<form method="post" class="row"><?= csrf() ?><input type="date" name="date" required><button class="btn">+ Add Holiday</button></form>
<table><tr><th>Date<th>Day<th>Action</tr>
<?php foreach ($db->query('SELECT * FROM holidays ORDER BY holiday_date') as $h): ?>
<tr><td><?= date('d M Y', strtotime($h['holiday_date'])) ?><td><?= date('l', strtotime($h['holiday_date'])) ?>
<td><form method="post"><?= csrf() ?><button class="link" name="remove" value="<?= $h['holiday_id'] ?>">Remove</button></form></tr>
<?php endforeach ?></table></main></div></body>
