<?php
// Start session for user management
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

// Simple session simulation (for testing - replace with proper login later)
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 2; // faculty001 user ID
    $_SESSION['faculty_id'] = 1; // John Doe faculty ID
    $_SESSION['username'] = 'faculty001';
}

$faculty_id = $_SESSION['faculty_id'];
$session = $_GET['session'] ?? 'Jan-June-2025';

// Check if form already exists for this session
$stmt = $pdo->prepare("SELECT * FROM program_coordinator_forms WHERE faculty_id = ? AND session = ?");
$stmt->execute([$faculty_id, $session]);
$existing_form = $stmt->fetch();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Create upload directory if it doesn't exist
        $upload_dir = 'storage/uploads/program_coordinator/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Prepare form data
        $form_data = [
            'faculty_id' => $faculty_id,
            'email' => trim($_POST['email']),
            'name_of_program' => $_POST['name_of_program'],
            'program_code' => trim($_POST['program_code']),
            'coordinator_name' => trim($_POST['coordinator_name']),
            'session' => $_POST['session'],
            'year_of_introduction' => $_POST['year_of_introduction'],
            'cbcs_implementation_status' => $_POST['cbcs_implementation_status'],
            'cbcs_implementation_year' => $_POST['cbcs_implementation_year'] ?? null
        ];

        // Handle file uploads
        $file_fields = [
            'courses_offered_file',
            'syllabus_revision_file',
            'employability_courses_file',
            'value_added_courses_file',
            'econtent_development_file',
            'capacity_development_file',
            'experiential_learning_file',
            'advanced_slow_learners_file',
            'library_books_file',
            'innovative_pedagogy_file',
            'career_counselling_file',
            'collaborative_initiatives_file',
            'meeting_minutes_file'
        ];

        foreach ($file_fields as $field) {
            if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES[$field];
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = $faculty_id . '_' . $field . '_' . time() . '.' . $extension;
                $file_path = $upload_dir . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $file_path)) {
                    $form_data[$field] = $filename;
                }
            }
        }

        // Determine action (save draft or submit)
        $action = $_POST['action'] ?? 'save_draft';
        if ($action === 'submit') {
            $form_data['status'] = 'Submitted';
        } else {
            $form_data['status'] = 'Draft';
        }

        // Insert or update form
        if ($existing_form) {
            // Update existing form
            $update_fields = [];
            $update_values = [];
            foreach ($form_data as $key => $value) {
                if ($key !== 'faculty_id') { // Don't update faculty_id
                    $update_fields[] = "$key = ?";
                    $update_values[] = $value;
                }
            }
            $update_values[] = $existing_form['id'];
            
            $sql = "UPDATE program_coordinator_forms SET " . implode(', ', $update_fields) . " WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($update_values);
            
            $message = ($action === 'submit') ? 'Form submitted successfully!' : 'Form saved as draft!';
        } else {
            // Insert new form
            $fields = implode(', ', array_keys($form_data));
            $placeholders = ':' . implode(', :', array_keys($form_data));
            
            $sql = "INSERT INTO program_coordinator_forms ($fields) VALUES ($placeholders)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($form_data);
            
            $message = ($action === 'submit') ? 'Form submitted successfully!' : 'Form saved as draft!';
        }

        // Refresh form data
        $stmt = $pdo->prepare("SELECT * FROM program_coordinator_forms WHERE faculty_id = ? AND session = ?");
        $stmt->execute([$faculty_id, $session]);
        $existing_form = $stmt->fetch();

        $success_message = $message;
    } catch (Exception $e) {
        $error_message = 'Error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programme Coordinator Form - Faculty Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #2c3e50; }
        .form-section { background: white; border-radius: 10px; padding: 25px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .section-header { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-bottom: 20px; }
        .required { color: #e74c3c; }
        .file-upload-info { font-size: 0.85rem; color: #6c757d; margin-top: 5px; }
        .status-badge { position: absolute; top: 10px; right: 10px; }
        .form-actions { background: #ecf0f1; border-radius: 10px; padding: 20px; margin-top: 30px; }
        .uploaded-file { background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 5px; margin-top: 5px; display: inline-block; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-dark">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <i class="fas fa-graduation-cap"></i> Faculty Portal - Programme Coordinator Form
            </span>
            <div class="d-flex align-items-center text-white">
                <span class="me-3">Welcome, <?= $_SESSION['username'] ?></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-10 mx-auto">
                <!-- Header with Session Selector -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-primary">
                        <i class="fas fa-file-alt"></i> Programme Coordinator Form
                    </h2>
                    <div>
                        <label class="form-label fw-bold">Session:</label>
                        <select class="form-select d-inline-block" style="width: auto;" onchange="changeSession(this.value)">
                            <option value="Jan-June-2025" <?= ($session === 'Jan-June-2025') ? 'selected' : '' ?>>Jan-June-2025</option>
                            <option value="Jul-Dec-2025" <?= ($session === 'Jul-Dec-2025') ? 'selected' : '' ?>>Jul-Dec-2025</option>
                            <option value="Jan-June-2026" <?= ($session === 'Jan-June-2026') ? 'selected' : '' ?>>Jan-June-2026</option>
                        </select>
                    </div>
                </div>

                <!-- Alert Messages -->
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?= $success_message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?= $error_message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Form Status -->
                <?php if ($existing_form): ?>
                    <div class="alert alert-info position-relative">
                        <strong>Form Status:</strong> 
                        <span class="badge bg-<?= getStatusColor($existing_form['status']) ?> ms-2">
                            <?= $existing_form['status'] ?>
                        </span>
                        <?php if ($existing_form['admin_comments']): ?>
                            <br><strong>Admin Comments:</strong> <?= htmlspecialchars($existing_form['admin_comments']) ?>
                        <?php endif; ?>
                        <div class="status-badge">
                            <small class="text-muted">Last Updated: <?= date('M j, Y g:i A', strtotime($existing_form['last_updated'])) ?></small>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Main Form -->
                <form action="" method="POST" enctype="multipart/form-data" id="coordinatorForm">
                    <input type="hidden" name="session" value="<?= $session ?>">
                    
                    <!-- Basic Information Section -->
                    <div class="form-section">
                        <h4 class="section-header">
                            <i class="fas fa-info-circle"></i> Basic Information
                        </h4>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email <span class="required">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= $existing_form['email'] ?? '' ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="name_of_program" class="form-label">Name of Program <span class="required">*</span></label>
                                <select class="form-select" id="name_of_program" name="name_of_program" required>
                                    <option value="">Select Program</option>
                                    <?php 
                                    $programs = ['MBA FT', 'MBA BA', 'MBA Integrated', 'BBA', 'BCA', 'BCom', 'BA LLB (Hons.)', 'BBA LLB (Hons.)', 'BCom LLB(Hons.)', 'LLM', 'MCA'];
                                    foreach ($programs as $program): 
                                    ?>
                                        <option value="<?= $program ?>" <?= ($existing_form['name_of_program'] ?? '') === $program ? 'selected' : '' ?>>
                                            <?= $program ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="program_code" class="form-label">Program Code <span class="required">*</span></label>
                                <input type="text" class="form-control" id="program_code" name="program_code" 
                                       value="<?= $existing_form['program_code'] ?? '' ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="coordinator_name" class="form-label">Coordinator Name <span class="required">*</span></label>
                                <input type="text" class="form-control" id="coordinator_name" name="coordinator_name" 
                                       value="<?= $existing_form['coordinator_name'] ?? '' ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="year_of_introduction" class="form-label">Year of Introduction <span class="required">*</span></label>
                                <input type="date" class="form-control" id="year_of_introduction" name="year_of_introduction" 
                                       value="<?= $existing_form['year_of_introduction'] ?? '' ?>" required>
                                <div class="form-text">Example: January 7, 2019</div>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Status of implementation of CBCS / Elective Course System <span class="required">*</span></label>
                                <div class="mt-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="cbcs_implementation_status" 
                                               id="cbcs_yes" value="Yes" <?= ($existing_form['cbcs_implementation_status'] ?? '') === 'Yes' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="cbcs_yes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="cbcs_implementation_status" 
                                               id="cbcs_no" value="No" <?= ($existing_form['cbcs_implementation_status'] ?? '') === 'No' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="cbcs_no">No</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3" id="cbcs_year_section" style="display: none;">
                                <label for="cbcs_implementation_year" class="form-label">Year of implementation of CBCS</label>
                                <input type="number" class="form-control" id="cbcs_implementation_year" name="cbcs_implementation_year" 
                                       value="<?= $existing_form['cbcs_implementation_year'] ?? '' ?>" min="2000" max="2030">
                            </div>
                        </div>
                    </div>

                    <!-- File Upload Sections -->
                    <!-- Courses & Curriculum -->
                    <div class="form-section">
                        <h4 class="section-header">
                            <i class="fas fa-book"></i> Courses & Curriculum
                        </h4>
                        
                        <?php 
                        $course_fields = [
                            'courses_offered_file' => 'List of courses offered across the programme during the year (Excel sheet with S.No., Course Name, Course Code)',
                            'syllabus_revision_file' => 'Details of Programme where syllabus revision was carried out during the year (Kindly highlight and upload the Relevant Document)',
                            'employability_courses_file' => 'Details of courses offered by the institution that focus on employability/entrepreneurship/skill development/environmental sustainability/Gender/Human Values/Professional ethics during the year',
                            'value_added_courses_file' => 'Details of value-added courses for imparting transferable and life skills offered during the year',
                            'econtent_development_file' => 'E-content Development (Upload spreadsheet with: Name of teacher, Name of module developed, Platform, Date of launching, Link to document)'
                        ];
                        
                        foreach ($course_fields as $field_name => $label): 
                        ?>
                            <div class="mb-4">
                                <label for="<?= $field_name ?>" class="form-label fw-bold">
                                    <?= $label ?> <span class="required">*</span>
                                </label>
                                <input type="file" class="form-control" id="<?= $field_name ?>" name="<?= $field_name ?>" 
                                       accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.png">
                                
                                <?php if (!empty($existing_form[$field_name])): ?>
                                    <div class="uploaded-file mt-2">
                                        <i class="fas fa-file"></i> File uploaded: <?= $existing_form[$field_name] ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="file-upload-info">
                                    <i class="fas fa-info-circle"></i> 
                                    Accepted formats: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG (Max size: 10MB)
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Skill Development -->
                    <div class="form-section">
                        <h4 class="section-header">
                            <i class="fas fa-cogs"></i> Skill Development & Enhancement
                        </h4>
                        
                        <?php 
                        $skill_fields = [
                            'capacity_development_file' => 'Details of Capacity Development and Skill Enhancement activities organised for improving students\' capabilities (Soft skills, Language and communication skills, Life skills, Awareness of trends in technology)',
                            'experiential_learning_file' => 'Participative, Experiential and Problem Solving Components details in the Program (Upload document with components, objectives, rubrics, mapping with CO, geo-tagged photographs, sample assignments, projects etc.)',
                            'advanced_slow_learners_file' => 'Advanced and Slow learners Semester wise: Provide the measures taken and outcome',
                            'library_books_file' => 'List of books recommended to library for the programme'
                        ];
                        
                        foreach ($skill_fields as $field_name => $label): 
                        ?>
                            <div class="mb-4">
                                <label for="<?= $field_name ?>" class="form-label fw-bold">
                                    <?= $label ?> <span class="required">*</span>
                                </label>
                                <input type="file" class="form-control" id="<?= $field_name ?>" name="<?= $field_name ?>" 
                                       accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.png">
                                
                                <?php if (!empty($existing_form[$field_name])): ?>
                                    <div class="uploaded-file mt-2">
                                        <i class="fas fa-file"></i> File uploaded: <?= $existing_form[$field_name] ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="file-upload-info">
                                    <i class="fas fa-info-circle"></i> 
                                    Accepted formats: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG (Max size: 10MB)
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pedagogy & Activities -->
                    <div class="form-section">
                        <h4 class="section-header">
                            <i class="fas fa-chalkboard-teacher"></i> Pedagogy & Activities
                        </h4>
                        
                        <?php 
                        $pedagogy_fields = [
                            'innovative_pedagogy_file' => 'Innovative Pedagogy used in the Program during the Academic Year',
                            'career_counselling_file' => 'Sessions for competitive examinations and career counselling offered in the program (Name of Activity, Number of students participated, Resource Person, Details of career counselling, Upload relevant documents with geo-tagged photographs)',
                            'collaborative_initiatives_file' => 'Any Collaborative initiatives with alumni/external organization (Provide detail document, e.g. MoU, Event report with geo-tagged photographs)',
                            'meeting_minutes_file' => 'Upload all Minute of Meetings conducted along with ATR'
                        ];
                        
                        foreach ($pedagogy_fields as $field_name => $label): 
                        ?>
                            <div class="mb-4">
                                <label for="<?= $field_name ?>" class="form-label fw-bold">
                                    <?= $label ?> <span class="required">*</span>
                                </label>
                                <input type="file" class="form-control" id="<?= $field_name ?>" name="<?= $field_name ?>" 
                                       accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.png">
                                
                                <?php if (!empty($existing_form[$field_name])): ?>
                                    <div class="uploaded-file mt-2">
                                        <i class="fas fa-file"></i> File uploaded: <?= $existing_form[$field_name] ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="file-upload-info">
                                    <i class="fas fa-info-circle"></i> 
                                    Accepted formats: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG (Max size: 10MB)
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <div class="row">
                            <div class="col-md-8">
                                <?php if (!$existing_form || $existing_form['status'] === 'Draft'): ?>
                                    <button type="submit" name="action" value="save_draft" class="btn btn-secondary btn-lg me-3">
                                        <i class="fas fa-save"></i> Save as Draft
                                    </button>
                                    <button type="submit" name="action" value="submit" class="btn btn-primary btn-lg" 
                                            onclick="return confirm('Are you sure you want to submit this form? Once submitted, you cannot edit it.')">
                                        <i class="fas fa-paper-plane"></i> Submit Form
                                    </button>
                                <?php else: ?>
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-info-circle"></i>
                                        This form has been submitted and cannot be edited. Status: <strong><?= $existing_form['status'] ?></strong>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="admin_view.php" class="btn btn-outline-primary">
                                    <i class="fas fa-eye"></i> View All Forms (Admin)
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show/hide CBCS implementation year field
        document.addEventListener('DOMContentLoaded', function() {
            const cbcsRadios = document.querySelectorAll('input[name="cbcs_implementation_status"]');
            const cbcsYearSection = document.getElementById('cbcs_year_section');
            
            function toggleCbcsYear() {
                const selectedValue = document.querySelector('input[name="cbcs_implementation_status"]:checked')?.value;
                cbcsYearSection.style.display = (selectedValue === 'Yes') ? 'block' : 'none';
            }
            
            cbcsRadios.forEach(radio => {
                radio.addEventListener('change', toggleCbcsYear);
            });
            
            // Check initial state
            toggleCbcsYear();
        });
        
        // Change session
        function changeSession(session) {
            window.location.href = '?session=' + session;
        }
        
        // Form validation before submit
        document.getElementById('coordinatorForm').addEventListener('submit', function(e) {
            const submitButton = document.activeElement;
            
            if (submitButton.value === 'submit') {
                // Check if all required files are uploaded for final submission
                const requiredFiles = document.querySelectorAll('input[type="file"]');
                let missingFiles = [];
                
                requiredFiles.forEach(input => {
                    const hasExistingFile = input.parentElement.querySelector('.uploaded-file');
                    if (!input.files.length && !hasExistingFile) {
                        const label = input.previousElementSibling.textContent.split('(').trim();
                        missingFiles.push(label);
                    }
                });
                
                if (missingFiles.length > 0) {
                    e.preventDefault();
                    alert('Please upload all required files before submitting:\\n\\n' + missingFiles.join('\\n'));
                    return false;
                }
            }
        });
    </script>
</body>
</html>

<?php
// Helper function for status colors
function getStatusColor($status) {
    switch ($status) {
        case 'Draft': return 'secondary';
        case 'Submitted': return 'primary';
        case 'Under Review': return 'warning';
        case 'Approved': return 'success';
        case 'Rejected': return 'danger';
        default: return 'secondary';
    }
}
?>
