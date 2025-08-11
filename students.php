<?php
require_once __DIR__ . '/classes/SessionManager.php';
require_once __DIR__ . '/classes/Student.php';
SessionManager::requireLogin();
$M = new Student(__DIR__.'/data/students.json');
$view = $_GET['view'] ?? 'list';
$msg = '';

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (($_POST['action'] ?? '')==='add') {
    $n = ['id'=>trim($_POST['id']),'name'=>trim($_POST['name']),'age'=>(int)$_POST['age'],'email'=>trim($_POST['email']),'course'=>trim($_POST['course'])];
    if (!$n['id'] || !$n['name']) $msg="ID and Name are required.";
    else { $M->add($n); $msg="Student added."; $view='list'; }
  } elseif (($_POST['action'] ?? '')==='edit') {
    $id=$_POST['id'];
    $d=['name'=>trim($_POST['name']),'age'=>(int)$_POST['age'],'email'=>trim($_POST['email']),'course'=>trim($_POST['course'])];
    $msg = $M->update($id,$d) ? "Student updated." : "Student not found.";
    $view='list';
  }
}
if (($_GET['action'] ?? '')==='delete' && isset($_GET['id'])) { $M->delete($_GET['id']); $msg="Student deleted."; $view='list'; }

?><!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Students</title></head>
<body>
<h2>Students</h2>
<p>
  <a href="dashboard.php">Dashboard</a> |
  <a href="students.php?view=list">List</a> |
  <a href="students.php?view=add">Add New</a> |
  <a href="logout.php">Logout</a>
</p>
<?php if ($msg): ?><p><b><?php echo h($msg); ?></b></p><?php endif; ?>

<?php if ($view==='list'):
  $q = trim($_GET['q'] ?? '');
  $rows = $M->all();
  if ($q !== '') {
    $qq = strtolower($q);
    $rows = array_values(array_filter($rows, function($s) use($qq){
      return strpos(strtolower($s['id'].' '.$s['name'].' '.$s['email'].' '.$s['course']), $qq) !== false;
    }));
  }
  $allowedSort = ['id','name','age','email','course'];
  $sort = in_array(($_GET['sort'] ?? 'id'), $allowedSort, true) ? $_GET['sort'] : 'id';
  $dir = (($_GET['dir'] ?? 'asc') === 'desc') ? 'desc' : 'asc';
  usort($rows, function($a,$b) use($sort,$dir){
    $va = $a[$sort]; $vb = $b[$sort];
    if (is_string($va)) { $va = strtolower($va); $vb = strtolower($vb); }
    if ($va == $vb) return 0;
    $cmp = ($va < $vb) ? -1 : 1;
    return $dir==='asc' ? $cmp : -$cmp;
  });
  $per = max(1, (int)($_GET['per'] ?? 5));
  $page = max(1, (int)($_GET['page'] ?? 1));
  $total = count($rows);
  $pages = max(1, (int)ceil($total / $per));
  if ($page > $pages) $page = $pages;
  $start = ($page-1)*$per;
  $slice = array_slice($rows, $start, $per);
  function qs($overrides = []) {
    $params = array_merge($_GET, $overrides);
    return 'students.php?'.http_build_query($params);
  }
?>
<form method="get" action="students.php">
  <input type="hidden" name="view" value="list">
  <label>Search: <input type="text" name="q" value="<?php echo h($q); ?>"></label>
  <label>Per page:
    <select name="per">
      <?php foreach ([5,10,20,50] as $opt): ?>
        <option value="<?php echo $opt; ?>" <?php if ((int)$per===$opt) echo 'selected'; ?>><?php echo $opt; ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button type="submit">Apply</button>
  <?php if ($q!==''): ?><a href="students.php?view=list">Clear</a><?php endif; ?>
</form>
<br>
<table border="1" cellpadding="6" cellspacing="0">
  <tr>
    <?php
      $cols = ['id'=>'ID','name'=>'Name','age'=>'Age','email'=>'Email','course'=>'Course'];
      foreach ($cols as $key=>$label) {
        $toggle = ($sort===$key && $dir==='asc') ? 'desc' : 'asc';
        echo '<th><a href="'.h(qs(['sort'=>$key,'dir'=>$toggle,'page'=>1])).'">'.$label.($sort===$key?($dir==='asc'?' ▲':' ▼'):'').'</a></th>';
      }
    ?>
    <th>Actions</th>
  </tr>
  <?php foreach ($slice as $s): ?>
  <tr>
    <td><?php echo h($s['id']); ?></td>
    <td><?php echo h($s['name']); ?></td>
    <td><?php echo h($s['age']); ?></td>
    <td><?php echo h($s['email']); ?></td>
    <td><?php echo h($s['course']); ?></td>
    <td>
      <a href="students.php?view=edit&id=<?php echo urlencode($s['id']); ?>">Edit</a> |
      <a href="students.php?action=delete&id=<?php echo urlencode($s['id']); ?>" onclick="return confirm('Delete this student?');">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<p>Showing <?php echo ($total?($start+1):0); ?>–<?php echo ($start+count($slice)); ?> of <?php echo $total; ?> | Page <?php echo $page; ?> of <?php echo $pages; ?></p>
<p>
  <a href="<?php echo h(qs(['page'=>1])); ?>">First</a>
  <?php if ($page>1): ?> | <a href="<?php echo h(qs(['page'=>$page-1])); ?>">Prev</a><?php endif; ?>
  <?php if ($page<$pages): ?> | <a href="<?php echo h(qs(['page'=>$page+1])); ?>">Next</a><?php endif; ?>
  | <a href="<?php echo h(qs(['page'=>$pages])); ?>">Last</a>
</p>

<?php elseif ($view==='add'): ?>
<form method="post" action="students.php?view=add">
  <input type="hidden" name="action" value="add">
  <fieldset>
    <legend>Add Student</legend>
    <p><label>ID: <input name="id" required placeholder="S-1009"></label></p>
    <p><label>Name: <input name="name" required placeholder="Full Name"></label></p>
    <p><label>Age: <input type="number" name="age" min="1" required></label></p>
    <p><label>Email: <input type="email" name="email" placeholder="name@example.com"></label></p>
    <p><label>Course: <input name="course" placeholder="CSE/EEE/CE/..."></label></p>
    <p><button type="submit">Save</button> <a href="students.php?view=list">Cancel</a></p>
  </fieldset>
</form>

<?php elseif ($view==='edit' && isset($_GET['id'])):
  $st = $M->findById($_GET['id']);
  if (!$st): ?>
    <p>Student not found. <a href="students.php?view=list">Back</a></p>
  <?php else: ?>
  <form method="post" action="students.php?view=edit&id=<?php echo urlencode($st['id']); ?>">
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="id" value="<?php echo h($st['id']); ?>">
    <fieldset>
      <legend>Edit Student (ID: <?php echo h($st['id']); ?>)</legend>
      <p><label>Name: <input name="name" value="<?php echo h($st['name']); ?>" required></label></p>
      <p><label>Age: <input type="number" name="age" min="1" value="<?php echo h($st['age']); ?>" required></label></p>
      <p><label>Email: <input type="email" name="email" value="<?php echo h($st['email']); ?>"></label></p>
      <p><label>Course: <input name="course" value="<?php echo h($st['course']); ?>"></label></p>
      <p><button type="submit">Update</button> <a href="students.php?view=list">Cancel</a></p>
    </fieldset>
  </form>
  <?php endif; ?>
<?php endif; ?>
</body></html>
