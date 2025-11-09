<?php
// Start session for admin access
session_start();

// Database connection
$host = 'localhost';
$dbname = 'college_erp';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Simple session simulation for admin (replace with proper login later)
if (!isset($_SESSION['admin_user'])) {
    $_SESSION['admin_user'] = 'admin';
    $_SESSION['admin_role'] = 'Super Admin';
}

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $form_id = $_POST['form_id'];
    $new_status = $_POST['status'];
    $admin_comments = trim($_POST['admin_comments']);
    
    $stmt = $pdo->prepare("UPDATE program_coordinator_forms SET status = ?, admin_comments = ?, last_updated = NOW() WHERE id = ?");
    $stmt->execute([$new_status, $admin_comments, $form_id]);
    
    $success_message = "Form status updated successfully!";
}

// Get filter from URL
$status_filter = $_GET['status'] ?? '';

// Get all forms with faculty information
$sql = "SELECT pcf.*, f.first_name, f.last_name, f.faculty_id as faculty_code, f.designation
        FROM program_coordinator_forms pcf
        LEFT JOIN faculty f ON pcf.faculty_id = f.id";

if ($status_filter) {
    $sql .= " WHERE pcf.status = :status";
}

$sql .= " ORDER BY pcf.submission_date DESC";

$stmt = $pdo->prepare($sql);
if ($status_filter) {
    $stmt->bindParam(':status', $status_filter);
}
$stmt->execute();
$forms = $stmt->fetchAll();

// Get statistics
$stats_sql = "SELECT status, COUNT(*) as count FROM program_coordinator_forms GROUP BY status";
$stats_stmt = $pdo->query($stats_sql);
$stats = [];
while ($row = $stats_stmt->fetch()) {
    $stats[$row['status']] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Program Coordinator Forms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stats-card { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-radius: 15px; padding: 20px; margin-bottom: 20px; }
        .form-card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .form-card:hover { transform: translateY(-5px); }
        .status-badge { font-size: 0.9rem; padding: 8px 12px; border-radius: 20px; }
        .status-Draft { background-color: #6c757d; }
        .status-Submitted { background-color: #007bff; }
        .status-Under-Review { background-color: #ffc107; color: #000; }
        .status-Approved { background-color: #28a745; }
        .status-Rejected { background-color: #dc3545; }
        .filter-tabs { background: white; border-radius: 10px; padding: 10px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-action { margin: 2px; }
        .file-list { max-height: 200px; overflow-y: auto; background: #f8f9fa; border-radius: 5px; padding: 10px; }
        .file-item { display: block; color: #007bff; text-decoration: none; padding: 5px; border-bottom: 1px solid #dee2e6; }
        .file-item:hover { background: #e9ecef; }
        .modal-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-dark">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <i class="fas fa-user-shield"></i> Admin Panel - Program Coordinator Forms
            </span>
            <div class="d-flex align-items-center text-white">
                <span class="me-3">Welcome, <?= $_SESSION['admin_user'] ?></span>
                <a href="faculty_form.php" class="btn btn-outline-light btn-sm me-2">Faculty View</a>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- Success Message -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?= $success_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="stats-card">
                    <div class="row text-center">
                        <div class="col-md-2">
                            <h3><?= $stats['Draft'] ?? 0 ?></h3>
                            <p class="mb-0">Draft</p>
                        </div>
                        <div class="col-md-2">
                            <h3><?= $stats['Submitted'] ?? 0 ?></h3>
                            <p class="mb-0">Submitted</p>
                        </div>
                        <div class="col-md-3">
                            <h3><?= $stats['Under Review'] ?? 0 ?></h3>
                            <p class="mb-0">Under Review</p>
                        </div>
                        <div class="col-md-2">
                            <h3><?= $stats['Approved'] ?? 0 ?></h3>
                            <p class="mb-0">Approved</p>
                        </div>
                        <div class="col-md-2">
                            <h3><?= $stats['Rejected'] ?? 0 ?></h3>
                            <p class="mb-0">Rejected</p>
                        </div>
                        <div class="col-md-1">
                            <h3><?= array_sum($stats) ?></h3>
                            <p class="mb-0">Total</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <div class="row">
                <div class="col-md-12">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link <?= empty($status_filter) ? 'active' : '' ?>" href="admin_view.php">
                                All Forms (<?= array_sum($stats) ?>)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $status_filter === 'Submitted' ? 'active' : '' ?>" href="?status=Submitted">
                                Submitted (<?= $stats['Submitted'] ?? 0 ?>)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $status_filter === 'Under Review' ? 'active' : '' ?>" href="?status=Under Review">
                                Under Review (<?= $stats['Under Review'] ?? 0 ?>)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $status_filter === 'Approved' ? 'active' : '' ?>" href="?status=Approved">
                                Approved (<?= $stats['Approved'] ?? 0 ?>)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $status_filter === 'Rejected' ? 'active' : '' ?>" href="?status=Rejected">
                                Rejected (<?= $stats['Rejected'] ?? 0 ?>)
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Forms List -->
        <?php if (empty($forms)): ?>
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No forms found</h4>
                <p class="text-muted">No program coordinator forms have been submitted yet.</p>
            </div>
        <?php else: ?>
            <?php foreach ($forms as $form): ?>
                <div class="form-card">
                    <div class="row">
                        <!-- Form Basic Info -->
                        <div class="col-md-8">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="mb-1">
                                        <i class="fas fa-user"></i> 
                                        <?= htmlspecialchars($form['coordinator_name']) ?>
                                    </h5>
                                    <p class="text-muted mb-1">
                                        <strong><?= htmlspecialchars($form['name_of_program']) ?></strong> 
                                        (<?= htmlspecialchars($form['program_code']) ?>)
                                    </p>
                                    <p class="text-muted mb-0">
                                        <i class="fas fa-calendar"></i> Session: <?= $form['session'] ?>
                                        <i class="fas fa-envelope ms-3"></i> <?= htmlspecialchars($form['email']) ?>
                                    </p>
                                </div>
                                <span class="badge status-<?= str_replace(' ', '-', $form['status']) ?> status-badge">
                                    <?= $form['status'] ?>
                                </span>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Faculty:</strong> 
                                        <?= htmlspecialchars($form['first_name'] . ' ' . $form['last_name']) ?>
                                        (<?= htmlspecialchars($form['faculty_code']) ?>)
                                    </p>
                                    <p class="mb-1"><strong>Designation:</strong> <?= htmlspecialchars($form['designation']) ?></p>
                                    <p class="mb-1"><strong>Year of Introduction:</strong> <?= date('M j, Y', strtotime($form['year_of_introduction'])) ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>CBCS Status:</strong> <?= $form['cbcs_implementation_status'] ?>
                                        <?php if ($form['cbcs_implementation_year']): ?>
                                            (<?= $form['cbcs_implementation_year'] ?>)
                                        <?php endif; ?>
                                    </p>
                                    <p class="mb-1"><strong>Submitted:</strong> <?= date('M j, Y g:i A', strtotime($form['submission_date'])) ?></p>
                                    <p class="mb-0"><strong>Last Updated:</strong> <?= date('M j, Y g:i A', strtotime($form['last_updated'])) ?></p>
                                </div>
                            </div>

                            <?php if ($form['admin_comments']): ?>
                                <div class="mt-3">
                                    <strong>Admin Comments:</strong>
                                    <div class="alert alert-info mt-2 mb-0">
                                        <?= htmlspecialchars($form['admin_comments']) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Actions & Files -->
                        <div class="col-md-4">
                            <div class="text-end mb-3">
                                <button class="btn btn-primary btn-action" onclick="viewDetails(<?= $form['id'] ?>)">
                                    <i class="fas fa-eye"></i> View Details
                                </button>
                                <button class="btn btn-success btn-action" onclick="updateStatus(<?= $form['id'] ?>)">
                                    <i class="fas fa-edit"></i> Update Status
                                </button>
                                <button class="btn btn-info btn-action" onclick="viewFiles(<?= $form['id'] ?>)">
                                    <i class="fas fa-download"></i> View Files
                                </button>
                            </div>

                            <!-- Quick File Count -->
                            <?php
                            $file_fields = [
                                'courses_offered_file', 'syllabus_revision_file', 'employability_courses_file',
                                'value_added_courses_file', 'econtent_development_file', 'capacity_development_file',
                                'experiential_learning_file', 'advanced_slow_learners_file', 'library_books_file',
                                'innovative_pedagogy_file', 'career_counselling_file', 'collaborative_initiatives_file',
                                'meeting_minutes_file'
                            ];
                            $uploaded_files = 0;
                            foreach ($file_fields as $field) {
                                if (!empty($form[$field])) $uploaded_files++;
                            }
                            ?>
                            <div class="text-muted">
                                <i class="fas fa-paperclip"></i> 
                                <?= $uploaded_files ?> of 13 files uploaded
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- View Details Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-file-alt"></i> Form Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="detailsContent">Loading...</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Status Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit"></i> Update Status
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" id="statusFormId" name="form_id">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Draft">Draft</option>
                                <option value="Submitted">Submitted</option>
                                <option value="Under Review">Under Review</option>
                                <option value="Approved">Approved</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="admin_comments" class="form-label">Admin Comments</label>
                            <textarea class="form-control" id="admin_comments" name="admin_comments" rows="4" 
                                      placeholder="Add comments for faculty (optional)"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Files Modal -->
    <div class="modal fade" id="filesModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-download"></i> Uploaded Files
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="filesContent">Loading...</div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Forms data for JavaScript
        const formsData = <?= json_encode($forms) ?>;

        function viewDetails(formId) {
            const form = formsData.find(f => f.id == formId);
            if (!form) return;

            const content = `
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">Basic Information</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Email:</strong></td><td>${form.email}</td></tr>
                            <tr><td><strong>Program:</strong></td><td>${form.name_of_program}</td></tr>
                            <tr><td><strong>Program Code:</strong></td><td>${form.program_code}</td></tr>
                            <tr><td><strong>Coordinator:</strong></td><td>${form.coordinator_name}</td></tr>
                            <tr><td><strong>Session:</strong></td><td>${form.session}</td></tr>
                            <tr><td><strong>Year of Introduction:</strong></td><td>${form.year_of_introduction}</td></tr>
                            <tr><td><strong>CBCS Status:</strong></td><td>${form.cbcs_implementation_status}${form.cbcs_implementation_year ? ' (' + form.cbcs_implementation_year + ')' : ''}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary">Faculty Information</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Faculty Name:</strong></td><td>${form.first_name} ${form.last_name}</td></tr>
                            <tr><td><strong>Faculty ID:</strong></td><td>${form.faculty_code}</td></tr>
                            <tr><td><strong>Designation:</strong></td><td>${form.designation || 'N/A'}</td></tr>
                            <tr><td><strong>Status:</strong></td><td><span class="badge status-${form.status.replace(' ', '-')}">${form.status}</span></td></tr>
                            <tr><td><strong>Submitted:</strong></td><td>${new Date(form.submission_date).toLocaleString()}</td></tr>
                            <tr><td><strong>Last Updated:</strong></td><td>${new Date(form.last_updated).toLocaleString()}</td></tr>
                        </table>
                    </div>
                </div>
                ${form.admin_comments ? `<div class="mt-3"><h6 class="text-primary">Admin Comments</h6><div class="alert alert-info">${form.admin_comments}</div></div>` : ''}
            `;

            document.getElementById('detailsContent').innerHTML = content;
            new bootstrap.Modal(document.getElementById('detailsModal')).show();
        }

        function updateStatus(formId) {
            const form = formsData.find(f => f.id == formId);
            if (!form) return;

            document.getElementById('statusFormId').value = formId;
            document.getElementById('status').value = form.status;
            document.getElementById('admin_comments').value = form.admin_comments || '';

            new bootstrap.Modal(document.getElementById('statusModal')).show();
        }

        function viewFiles(formId) {
            const form = formsData.find(f => f.id == formId);
            if (!form) return;

            const fileFields = {
                'courses_offered_file': 'List of courses offered',
                'syllabus_revision_file': 'Syllabus revision details',
                'employability_courses_file': 'Employability/entrepreneurship courses',
                'value_added_courses_file': 'Value-added courses',
                'econtent_development_file': 'E-content development',
                'capacity_development_file': 'Capacity development activities',
                'experiential_learning_file': 'Experiential learning components',
                'advanced_slow_learners_file': 'Advanced/slow learners measures',
                'library_books_file': 'Library book recommendations',
                'innovative_pedagogy_file': 'Innovative pedagogy methods',
                'career_counselling_file': 'Career counselling sessions',
                'collaborative_initiatives_file': 'Collaborative initiatives',
                'meeting_minutes_file': 'Meeting minutes and ATR'
            };

            let content = '<div class="file-list">';
            let hasFiles = false;

            Object.entries(fileFields).forEach(([field, label]) => {
                if (form[field]) {
                    hasFiles = true;
                    content += `
                        <a href="storage/uploads/program_coordinator/${form[field]}" 
                           target="_blank" class="file-item">
                            <i class="fas fa-file"></i> ${label}
                            <small class="text-muted d-block">${form[field]}</small>
                        </a>
                    `;
                }
            });

            if (!hasFiles) {
                content += '<p class="text-muted text-center py-3">No files uploaded yet.</p>';
            }

            content += '</div>';

            document.getElementById('filesContent').innerHTML = content;
            new bootstrap.Modal(document.getElementById('filesModal')).show();
        }
    </script>
</body>
</html>
