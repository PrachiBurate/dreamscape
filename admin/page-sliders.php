<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect("login.php");
}

/* ================= ADD SLIDER IMAGES ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $page_name = $_POST['page_name'] ?? '';

    if (!empty($_FILES['slider_images']['name'][0])) {

        $upload_dir = '../assets/images/sliders/';

        foreach ($_FILES['slider_images']['name'] as $key => $name) {

            if (!empty($name)) {
                $file_name = time() . '_' . basename($name);
                move_uploaded_file(
                    $_FILES['slider_images']['tmp_name'][$key],
                    $upload_dir . $file_name
                );

                $db->insert('page_sliders', [
                    'page_name' => $page_name,
                    'image_url' => 'assets/images/sliders/' . $file_name
                ]);
            }
        }
    }

    $_SESSION['success'] = 'Slider images added successfully.';
    redirect('page-sliders.php');
}

/* ================= DELETE SLIDER ================= */
if (isset($_GET['delete'])) {
    $db->delete('page_sliders', 'id = :id', ['id' => $_GET['delete']]);
    $_SESSION['success'] = 'Slider image deleted.';
    redirect('page-sliders.php');
}

/* ================= FETCH SLIDERS ================= */
$sliders = $db->select(
    "SELECT * FROM page_sliders ORDER BY page_name, id DESC"
);

$pageTitle = 'Manage Page Sliders';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= $pageTitle ?> - Admin</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap.4.5.2.min.css">
<style>
.slider-thumb{
    width:120px;
    height:70px;
    object-fit:cover;
    border-radius:6px;
}
</style>
</head>
<body>

<?php include '../includes/sidebar_template.php'; ?>

<div class="main-content" style="margin-left:260px;padding:25px;">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><?= $pageTitle ?></h2>
</div>

<?php if(isset($_SESSION['success'])): ?>
<div class="alert alert-success">
    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
</div>
<?php endif; ?>

<!-- ================= ADD FORM ================= -->
<div class="card mb-4">
    <div class="card-header"><strong>Add Slider Images</strong></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-4">
                    <label>Page</label>
                    <select name="page_name" class="form-control" required>
                        <option value="">Select Page</option>
                        <option value="about">About Page</option>
                        <option value="packages">Packages Page</option>
                        <option value="reviews">Reviews Page</option>
                        <option value="contact">Contact Page</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Slider Images</label>
                    <input type="file" name="slider_images[]" class="form-control" multiple required>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        Upload
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ================= SLIDER LIST ================= -->
<table class="table table-bordered table-hover">
    <thead class="thead-dark">
        <tr>
            <th>Image</th>
            <th>Page</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php if($sliders): foreach($sliders as $slide): ?>
        <tr>
            <td>
                <img src="<?= BASE_URL.'/'.$slide['image_url'] ?>" class="slider-thumb">
            </td>
            <td>
                <span class="badge badge-info text-uppercase">
                    <?= htmlspecialchars($slide['page_name']) ?>
                </span>
            </td>
            <td>
                <a href="?delete=<?= $slide['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this image?')">
                    Delete
                </a>
            </td>
        </tr>
    <?php endforeach; else: ?>
        <tr>
            <td colspan="3" class="text-center">No slider images found</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

</div>

</body>
</html>
