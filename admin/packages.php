<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/sidebar.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect("login.php");
}

// Process messages
$success_message = '';
$error_message = '';

if (isset($_SESSION['success'])) {
    $success_message = $_SESSION['success'];
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    $error_message = $_SESSION['error'];
    unset($_SESSION['error']);
}
// Handle feature toggle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_feature'])) {
    $packageId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if ($packageId <= 0) {
        $error_message[] = "Invalid package ID";
    } else {
        try {
            $table = 'packages';
            $data = ['is_featured' => $is_featured];
            $where = 'id = :id';
            $whereParams = ['id' => $packageId];
            $db->update($table, $data, $where, $whereParams);
            $_SESSION['success'] = "Feature status updated successfully for package ID: $packageId";
        } catch (Exception $e) {
            error_log("Error updating feature status for package ID $packageId: " . $e->getMessage());
            $_SESSION['error'] = "Failed to update feature status: " . $e->getMessage();
        }
    }
    redirect("packages.php");
}

// Pagination settings
$packagesPerPage = 10; // Number of packages per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page); // Ensure page is at least 1
$offset = ($page - 1) * $packagesPerPage;

// Search filter and sorting
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$sortBy = isset($_GET['sort']) && in_array($_GET['sort'], ['id_asc', 'id_desc', 'created_asc', 'created_desc']) ? $_GET['sort'] : 'created_desc';
$orderBy = 'created_at DESC';
if ($sortBy == 'id_asc') {
    $orderBy = 'id ASC';
} elseif ($sortBy == 'id_desc') {
    $orderBy = 'id DESC';
} elseif ($sortBy == 'created_asc') {
    $orderBy = 'created_at ASC';
}

$whereClause = '';
$params = [
    'limit' => $packagesPerPage,
    'offset' => $offset
];

// Get total number of packages
try {
    if (!empty($searchTerm)) {
        $whereClause = "WHERE id = :search OR name LIKE :searchLike";
        $params['search'] = (int)$searchTerm;
        $params['searchLike'] = '%' . $searchTerm . '%';
    }

    $totalPackagesQuery = "SELECT COUNT(*) as total FROM packages $whereClause";
    $totalResult = $db->select($totalPackagesQuery, array_filter($params, fn($key) => $key !== 'limit' && $key !== 'offset', ARRAY_FILTER_USE_KEY));
    $totalPackages = $totalResult[0]['total'] ?? 0;
    $totalPages = max(1, ceil($totalPackages / $packagesPerPage)); // Ensure at least 1 page
    error_log("Total packages count in manage-packages.php: " . $totalPackages);
    error_log("Total pages calculated: " . $totalPages . ", Current page: " . $page . ", Offset: " . $offset);
} catch (Exception $e) {
    error_log("Error fetching total packages: " . $e->getMessage());
    $totalPackages = 0;
    $totalPages = 1;
}

// Get packages for the current page
try {
    $packagesQuery = "SELECT * FROM packages $whereClause ORDER BY $orderBy LIMIT :limit OFFSET :offset";
    $packages = $db->select($packagesQuery, $params);

    // Debug: Log all packages (to check all data in the table)
    $allPackagesQuery = "SELECT id, created_at FROM packages ORDER BY $orderBy";
    $allPackages = $db->select($allPackagesQuery);
    error_log("All packages in manage-packages.php: " . print_r($allPackages, true));

    // Debug: Log total number of packages fetched for the current page
    error_log("Total packages fetched in manage-packages.php: " . count($packages));
    error_log("Raw packages fetched in manage-packages.php: " . print_r($packages, true));

    // Check specifically for package ID 24
    $package24Found = false;
    foreach ($packages as $pkg) {
        if ($pkg['id'] == 24) {
            $package24Found = true;
            error_log("Package ID 24 found in raw fetch: Name: {$pkg['name']}, Featured: {$pkg['is_featured']}");
        }
    }
    if (!$package24Found) {
        error_log("Package ID 24 NOT found in raw packages fetch");
    }

    // Log fetched IDs
    $fetchedIds = array_column($packages, 'id');
    error_log("Fetched package IDs in manage-packages.php: " . implode(", ", $fetchedIds));

    // Decode JSON fields
    foreach ($packages as &$package) {
        $package['highlights'] = isset($package['highlights']) && $package['highlights'] !== null ? json_decode($package['highlights'], true) ?? [] : [];
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("JSON decode error for highlights in package ID: {$package['id']}, Error: " . json_last_error_msg());
            $package['highlights'] = [];
        }
        $package['destinations'] = isset($package['destinations']) && $package['destinations'] !== null ? json_decode($package['destinations'], true) ?? [] : [];
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("JSON decode error for destinations in package ID: {$package['id']}, Error: " . json_last_error_msg());
            $package['destinations'] = [];
        }
        $package['itinerary'] = isset($package['itinerary']) && $package['itinerary'] !== null ? json_decode($package['itinerary'], true) ?? [] : [];
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("JSON decode error for itinerary in package ID: {$package['id']}, Error: " . json_last_error_msg());
            $package['itinerary'] = [];
        }
        $package['gallery'] = isset($package['gallery']) && $package['gallery'] !== null ? json_decode($package['gallery'], true) ?? [] : [];
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("JSON decode error for gallery in package ID: {$package['id']}, Error: " . json_last_error_msg());
            $package['gallery'] = [];
        }
        $package['reviews'] = isset($package['reviews']) && $package['reviews'] !== null ? json_decode($package['reviews'], true) ?? [] : [];
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("JSON decode error for reviews in package ID: {$package['id']}, Error: " . json_last_error_msg());
            $package['reviews'] = [];
        }

        if ($package['id'] == 24) {
            error_log("Processed package ID 24: Name: {$package['name']}, Highlights count: " . count($package['highlights']));
        }
    }

    error_log("Final processed packages in manage-packages.php: " . print_r($packages, true));

    echo "<!-- Debug: Packages fetched -->\n";
    foreach ($packages as $package) {
        echo "<!-- ID: {$package['id']}, Name: {$package['name']}, Featured: {$package['is_featured']}, Image: {$package['featured_image']}, Slug: {$package['slug']} -->\n";
    }
} catch (Exception $e) {
    error_log("Error fetching packages in manage-packages.php: " . $e->getMessage());
    $packages = [];
}

$pageTitle = 'Manage Packages';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - <?= SITE_NAME ?> Admin</title>
    <link rel="shortcut icon" href="<?= BASE_URL ?>/assets/images/favicon.ico" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap.4.5.2.min.css">
    <style>
    
    
         .switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
}

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  background-color: red;
  transition: 0.4s;
  border-radius: 24px;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
}

.slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: 0.4s;
  border-radius: 50%;
}

input:checked + .slider {
  background-color: #4CAF50;
}

input:checked + .slider:before {
  transform: translateX(26px);
}
  
        :root {
            --primary: #eec41e;
            --secondary: #0396e8;
            --accent: #ffd700;
            --text-dark: #333333;
            --text-light: #777777;
            --background: #ffffff;
            --background-alt: #f8f9fa;
            --border-color: #e0e0e0;
            --border-radius-sm: 4px;
            --border-radius: 8px;
            --border-radius-lg: 12px;
            --spacing-xs: 5px;
            --spacing-sm: 10px;
            --spacing-md: 20px;
            --spacing-lg: 30px;
            --spacing-xl: 50px;
            --box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --box-shadow-lg: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: var(--background-alt);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            box-shadow: var(--box-shadow);
        }

        .sidebar-header {
            padding: var(--spacing-md);
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand {
            font-size: 24px;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }

        .sidebar-brand span {
            color: var(--primary);
        }

        .sidebar-menu {
            padding: var(--spacing-md) 0;
        }

        .menu-item {
            padding: 12px var(--spacing-md);
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .menu-item:hover, .menu-item.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--primary);
        }

        .menu-item i {
            margin-right: var(--spacing-sm);
            width: 20px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: var(--spacing-md);
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-lg);
            background-color: var(--background);
            padding: var(--spacing-md);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-name {
            margin-right: var(--spacing-md);
            font-weight: 500;
            color: var(--text-dark);
        }

        .logout-btn {
            color: var(--text-dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }

        .logout-btn:hover {
            color: #e74c3c;
        }

        .logout-btn i {
            margin-left: var(--spacing-xs);
        }

        /* Content Section Styles */
        .content-section {
            background-color: var(--background);
            padding: var(--spacing-lg);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--box-shadow);
            margin-bottom: var(--spacing-lg);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-md);
        }

        .section-title {
            font-size: 22px;
            font-weight: 600;
            color: var(--text-dark);
        }

        /* Table Styles */
        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background-color: var(--background);
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .table th {
            text-align: left;
            padding: var(--spacing-md);
            background-color: var(--background-alt);
            color: var(--text-dark);
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .table th a {
            color: var(--text-dark);
            text-decoration: none;
        }

        .table th a:hover {
            color: var(--primary);
        }

        .table td {
            padding: var(--spacing-md);
            border-top: 1px solid var(--border-color);
            color: var(--text-dark);
        }

        .table tr {
            transition: var(--transition);
        }

        .table tr:hover {
            background-color: rgba(0, 0, 0, 0.03);
            transform: translateY(-2px);
        }

        .table .actions {
            display: flex;
            gap: var(--spacing-sm);
        }

        /* Button Styles */
        .btn {
            padding: 8px 15px;
            border-radius: var(--border-radius);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: var(--transition);
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background-color: #d4b01a;
            transform: translateY(-2px);
        }

        .btn-info {
            background-color: #3498db;
            color: white;
            border: none;
        }

        .btn-info:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: #e74c3c;
            color: white;
            border: none;
        }

        .btn-danger:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }

        /* Alert Styles */
        .alert {
            padding: var(--spacing-md);
            border-radius: var(--border-radius);
            margin-bottom: var(--spacing-md);
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Badge Styles */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
        }

        /* Pagination Styles */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: var(--spacing-lg);
        }

        .pagination a {
            padding: 8px 16px;
            margin: 0 4px;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            text-decoration: none;
            color: var(--text-dark);
            transition: var(--transition);
        }

        .pagination a:hover {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .pagination a.disabled {
            color: var(--text-light);
            pointer-events: none;
            border-color: var(--border-color);
        }

        .pagination a.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                flex-direction: column;
                gap: var(--spacing-sm);
                align-items: flex-start;
            }

            .user-info {
                width: 100%;
                justify-content: space-between;
            }

            .table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }

        @media (max-width: 480px) {
            .section-title {
                font-size: 18px;
            }

            .btn {
                padding: 6px 12px;
                font-size: 12px;
            }

            .btn-sm {
                padding: 4px 8px;
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <?php include '../includes/sidebar_template.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1 class="page-title"><?= $pageTitle ?></h1>
            <div class="user-info">
                <span class="user-name">Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
                <a href="logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>

        <!-- Messages -->
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success_message ?>
            </div>
        <?php endif; ?>
  <?php if (!empty($error_message)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <ul style="margin-bottom: 0;">
            <?php foreach ($error_message as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

        <!-- Packages Table -->
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">All Packages</h2>
                <div>
                    <form method="GET" action="" class="mb-3">
                        <input type="text" name="search" placeholder="Search by ID or Name" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" style="margin-right:8px;padding: 5px; border-radius: 4px; border: 1px solid var(--border-color);">
                        <button type="submit" class="btn btn-primary btn-sm">Search</button>
                    </form>
                    <a href="add-package.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Package
                    </a>
                </div>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>
                            ID
                            <a href="?sort=id_asc<?= !empty($searchTerm) ? '&search=' . urlencode($searchTerm) : '' ?>&page=<?= $page ?>"><i class="fas fa-arrow-up"></i></a>
                            <a href="?sort=id_desc<?= !empty($searchTerm) ? '&search=' . urlencode($searchTerm) : '' ?>&page=<?= $page ?>"><i class="fas fa-arrow-down"></i></a>
                        </th>
                        <th>Name</th>
                        <th>Country</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Featured</th>
                        <th>
                            Created
                            <a href="?sort=created_asc<?= !empty($searchTerm) ? '&search=' . urlencode($searchTerm) : '' ?>&page=<?= $page ?>"><i class="fas fa-arrow-up"></i></a>
                            <a href="?sort=created_desc<?= !empty($searchTerm) ? '&search=' . urlencode($searchTerm) : '' ?>&page=<?= $page ?>"><i class="fas fa-arrow-down"></i></a>
                        </th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="package-table-body">
                    <?php if (empty($packages)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No packages found</td>
                        </tr>
                    <?php else: ?>
                        <?php
                        $packageIndex = 0;
                        $displayedIds = [];
                        ?>
                        <!-- Debug: Total packages to render: <?= count($packages) ?> -->
                        <?php foreach ($packages as $package): ?>
                        <?php
                            $packageIndex++;
                            if (in_array($package['id'], $displayedIds)) {
                                error_log("Duplicate package ID skipped during rendering: ID: {$package['id']}, Name: {$package['name']}");
                                continue;
                            }
                            $displayedIds[] = $package['id'];
                        ?>
                            <!-- Debug: Rendering Package ID: <?= $package['id'] ?>, Name: <?= htmlspecialchars($package['name']) ?> -->
                            <tr data-debug="Package ID: <?= $package['id'] ?>, Array Index: <?= $packageIndex ?>">
                                <td><?= $package['id'] ?></td>
                                <td><?= htmlspecialchars($package['name']) ?></td>
                                <td><?= htmlspecialchars($package['country']) ?></td>
                                <td>₹<?= number_format($package['price'], 2) ?></td>
                                <td><?= htmlspecialchars($package['duration']) ?></td>
                                <td>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?= $package['id'] ?>">
        <input type="hidden" name="toggle_feature" value="1">
        <label class="switch">
            <input type="checkbox" name="is_featured" value="1" <?= $package['is_featured'] ? 'checked' : '' ?> onchange="this.form.submit()">
            <span class="slider round"></span>
        </label>
    </form>
</td>
                                <td><?= date('M d, Y', strtotime($package['created_at'])) ?></td>
                                <td class="actions">
                                    <a href="edit-package.php?id=<?= $package['id'] ?>" class="btn btn-info btn-sm">Edit</a>
                                    <a href="javascript:void(0);" onclick="confirmDelete(<?= $package['id'] ?>)" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Pagination Controls -->
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&sort=<?= $sortBy ?><?= !empty($searchTerm) ? '&search=' . urlencode($searchTerm) : '' ?>">Previous</a>
                <?php else: ?>
                    <a href="#" class="disabled">Previous</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>&sort=<?= $sortBy ?><?= !empty($searchTerm) ? '&search=' . urlencode($searchTerm) : '' ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>&sort=<?= $sortBy ?><?= !empty($searchTerm) ? '&search=' . urlencode($searchTerm) : '' ?>">Next</a>
                <?php else: ?>
                    <a href="#" class="disabled">Next</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete(id) {
            if (confirm('Are you sure you want to delete this package? This action cannot be undone.')) {
                window.location.href = 'delete-package.php?id=' + id;
            }
        }
    </script>
</body>
</html>