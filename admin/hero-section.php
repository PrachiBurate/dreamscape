<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/sidebar.php';

if (!isLoggedIn()) {
    redirect("login.php");
}

// ADD / UPDATE HERO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['hero_id'] ?? '';
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $button_link = $_POST['button_link'] ?? '';
$button_text = $_POST['button_text'] ?? '';

    $image_url = $_POST['current_image'] ?? '';

    if (!empty($_FILES['hero_image']['name'])) {
        $upload_dir = '../assets/images/';
        $file_name = time() . '_' . basename($_FILES['hero_image']['name']);
        $target_path = $upload_dir . $file_name;
        move_uploaded_file($_FILES['hero_image']['tmp_name'], $target_path);
        $image_url = 'assets/images/' . $file_name;
    }

    if ($id) {
$db->update('hero_section', [
    'title' => $title,
    'description' => $description,
    'image_url' => $image_url,
    'button_link' => $button_link,
    'button_text' => $button_text
], 'id = :id', ['id' => $id]);

        $_SESSION['success'] = 'Hero updated successfully.';
    } else {
     $db->insert('hero_section', [
    'title' => $title,
    'description' => $description,
    'image_url' => $image_url,
    'button_link' => $button_link,
    'button_text' => $button_text
]);

        $_SESSION['success'] = 'Hero added successfully.';
    }
    header("Location: hero-section.php"); exit;
}

// DELETE HERO
if (isset($_GET['delete'])) {
    $db->delete('hero_section', 'id = :id', ['id' => $_GET['delete']]);
    $_SESSION['success'] = 'Hero deleted successfully.';
    header("Location: hero-section.php"); exit;
}

$heroes = $db->select("SELECT * FROM hero_section ORDER BY id DESC");
$pageTitle = 'Manage Hero Section';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= $pageTitle ?> - <?= SITE_NAME ?> Admin</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap.4.5.2.min.css">
<style>
.modal{z-index:1055!important}
.modal-backdrop{z-index:1040!important}
</style>
</head>
<body>

<?php include '../includes/sidebar_template.php'; ?>

<div class="main-content" style="margin-left:260px;padding:25px;">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><?= $pageTitle ?></h2>
    <button type="button" class="btn btn-primary" onclick="openAddModal()">Add Hero</button>
</div>

<?php if(isset($_SESSION['success'])): ?>
<div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<table class="table table-bordered table-hover">
    <thead class="thead-dark">
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Description</th>
            <th>Button</th>

            <th style="width:160px;">Action</th>
            
        </tr>
    </thead>
    <tbody>
    <?php foreach($heroes as $hero): ?>
        <tr>
            <td><img src="<?= BASE_URL . '/' . $hero['image_url'] ?>" style="width:120px;height:70px;object-fit:cover;"></td>
            <td><?= htmlspecialchars($hero['title']) ?></td>
            <td><?= htmlspecialchars($hero['description']) ?></td>
            <td>
    <a href="<?= htmlspecialchars($hero['button_link']) ?>" target="_blank">
        <?= htmlspecialchars($hero['button_text']) ?>
    </a>
</td>

            <td>
                <button class="btn btn-warning btn-sm" onclick='openEditModal(<?= json_encode($hero) ?>)'>Edit</button>
                <a href="?delete=<?= $hero['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this hero?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<!-- HERO MODAL -->
<div class="modal fade" id="heroModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" enctype="multipart/form-data">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle">Add Hero</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="hero_id" id="hero_id">
            <input type="hidden" name="current_image" id="current_image">
            <div class="form-group">
                <label>Hero Image</label>
                <input type="file" name="hero_image" class="form-control">
                <img id="previewImage" style="width:100%;margin-top:10px;border-radius:8px;display:none;">
            </div>
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="description" class="form-control" rows="4" required></textarea>
            </div>
            
            <div class="form-group">
    <label>Button Link</label>
    <input type="text"
           name="button_link"
           id="button_link"
           class="form-control"
           placeholder="https://example.com/contact"
           required>
</div>

<div class="form-group">
    <label>Button Text</label>
    <input type="text"
           name="button_text"
           id="button_text"
           class="form-control"
           placeholder="Show Trips"
           required>
</div>

        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-success">Save Hero</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
function openAddModal() {
    $('#heroModal').modal({backdrop:'static',keyboard:false});
    document.getElementById('modalTitle').innerText = 'Add Hero';
    document.getElementById('hero_id').value = '';
    document.getElementById('title').value = '';
    document.getElementById('description').value = '';
        document.getElementById('button_link').value = '';
document.getElementById('button_text').value = 'Show Trips';
    document.getElementById('previewImage').style.display = 'none';


}
function openEditModal(hero) {
    $('#heroModal').modal({backdrop:'static',keyboard:false});
    document.getElementById('modalTitle').innerText = 'Edit Hero';
    document.getElementById('hero_id').value = hero.id;
    document.getElementById('title').value = hero.title;
    document.getElementById('description').value = hero.description;
    document.getElementById('current_image').value = hero.image_url;
    document.getElementById('button_link').value = hero.button_link || '';
document.getElementById('button_text').value = hero.button_text || 'Show Trips';

    let img = document.getElementById('previewImage');
    img.src = '<?= BASE_URL ?>/' + hero.image_url;
    img.style.display = 'block';
}
</script>
</body>
</html>