<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Initialize static student data
$students = isset($_SESSION['students']) ? $_SESSION['students'] : [
    [
        'roll_no' => '0101CS221001',
        'name' => 'Aarav Sharma',
        'admission_status' => 'Confirmed',
        'scholarship_type' => 'Merit-Based',
        'scholarship_amount' => '₹1,00,000'
    ],
    [
        'roll_no' => '0101ME231045',
        'name' => 'Diya Singh',
        'admission_status' => 'Pending',
        'scholarship_type' => 'Need-Based',
        'scholarship_amount' => '₹75,000'
    ],
    [
        'roll_no' => '0101MB241012',
        'name' => 'Rohan Gupta',
        'admission_status' => 'Confirmed',
        'scholarship_type' => 'Government',
        'scholarship_amount' => '₹50,000'
    ],
    [
        'roll_no' => '0101CS221015',
        'name' => 'Sneha Patel',
        'admission_status' => 'Rejected',
        'scholarship_type' => '-',
        'scholarship_amount' => '-'
    ]
];

// Handle form submission for new admission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admission'])) {
    $new_student = [
        'roll_no' => trim($_POST['roll_no']),
        'name' => trim($_POST['name']),
        'admission_status' => $_POST['admission_status'],
        'scholarship_type' => $_POST['scholarship_type'],
        'scholarship_amount' => $_POST['scholarship_type'] === '-' ? '-' : trim($_POST['scholarship_amount'])
    ];
    $students[] = $new_student;
    $_SESSION['students'] = $students; // Store in session for persistence
    header("Location: student.php"); // Refresh to update table
    exit();
}

// Handle search and filters
$filtered_students = $students;
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$admission_filter = isset($_GET['admission_status']) ? trim($_GET['admission_status']) : '';
$scholarship_filter = isset($_GET['scholarship_type']) ? trim($_GET['scholarship_type']) : '';

if (!empty($search_query) || !empty($admission_filter) || !empty($scholarship_filter)) {
    $filtered_students = array_filter($students, function($student) use ($search_query, $admission_filter, $scholarship_filter) {
        $name_match = empty($search_query) || stripos($student['name'], $search_query) !== false;
        $admission_match = empty($admission_filter) || $student['admission_status'] === $admission_filter;
        $scholarship_match = empty($scholarship_filter) || $student['scholarship_type'] === $scholarship_filter;
        return $name_match && $admission_match && $scholarship_match;
    });
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        /**
         * =============================================
         * TABLE OF CONTENTS
         * =============================================
         *
         * 1.  GOOGLE FONT & VARIABLES
         * 2.  GENERAL & BODY STYLES
         * 3.  MAIN LAYOUT CONTAINER
         * 4.  SHARED COMPONENTS
         *     - Header
         *     - Content Container & Controls
         * 5.  PAGE-SPECIFIC STYLES
         *     - Dashboard (index.html)
         *     - Alumni Page (alumni.html)
         *     - Student Page (student.html)
         *     - Examination Page (examination.html)
         *     - HR Page (hr.html)
         *     - Account Page (account.html)
         *     - Academics Page (academics.html)
         *     - Placements Page (placements.html)
         *     - PDIC Page (pdic.html)
         *     - Audit and Compliance Page (audit_compliance.html)
         *     - Research Page (research.html)
         *     - Extension and Outreach Page (extension_outreach.html)
         *     - Consultancy Page (consultancy.html)
         *     - Progression Page (progression.html)
         * 6.  MODAL STYLES
         * 7.  RESPONSIVE DESIGN
         *
         * =============================================
         */

        /* ------------------------------------------- */
        /* 1. GOOGLE FONT & VARIABLES                  */
        /* ------------------------------------------- */

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        :root {
            --primary-dark: #2c3e50;
            --primary-accent: #3498db;
            --background-light: #f4f6f9;
            --surface-white: #ffffff;
            --text-dark: #34495e;
            --text-light: #6c757d;
            --border-color: #e0e0e0;

            /* For Scheduled/Pending Status */
            --info-bg: #cfe2ff;
            --info-text: #0d6efd;

            /* For Active/Approved/Generated/Paid/Placed/Completed/Compliant/Ongoing Status */
            --success-bg: #d4edda;
            --success-text: #155724;

            /* For Rejected/Non-Compliant Status */
            --warning-bg: #fff3cd;
            --warning-text: #856404;
        }

        /* ------------------------------------------- */
        /* 2. GENERAL & BODY STYLES                    */
        /* ------------------------------------------- */

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-light);
            color: var(--text-dark);
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }

        /* ------------------------------------------- */
        /* 3. MAIN LAYOUT CONTAINER                    */
        /* ------------------------------------------- */

        .dashboard-container {
            width: 100%;
            max-width: 950px;
            margin-bottom: 40px;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            background-color: var(--surface-white);
            box-shadow: 0 10px 30px -15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* ------------------------------------------- */
        /* 4. SHARED COMPONENTS                        */
        /* ------------------------------------------- */

        /* Header */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 28px;
            background-color: var(--primary-dark);
            color: var(--surface-white);
        }

        .dashboard-header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }

        .dashboard-header .user-icon {
            font-size: 24px;
        }

        .back-link {
            font-size: 16px;
            color: var(--surface-white);
            text-decoration: none;
            transition: opacity 0.2s;
        }

        .back-link:hover {
            opacity: 0.8;
        }

        .back-link i {
            margin-right: 8px;
        }

        /* Content Container & Controls */
        .content-container,
        .business-process {
            padding: 28px;
        }

        .content-container h2,
        .business-process h2 {
            margin-top: 0;
            margin-bottom: 24px;
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .controls-container {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .search-input,
        .filter-select,
        .modal-input,
        .modal-select {
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: all 0.2s;
            width: 100%;
            box-sizing: border-box;
        }

        .search-input {
            flex-grow: 1;
        }

        .search-input:focus,
        .filter-select:focus,
        .modal-input:focus,
        .modal-select:focus {
            outline: none;
            border-color: var(--primary-accent);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.25);
        }

        .search-form {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-grow: 1;
        }

        /* ------------------------------------------- */
        /* 5. PAGE-SPECIFIC STYLES                     */
        /* ------------------------------------------- */

        .process-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .process-button {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-size: 15px;
            font-weight: 500;
            color: var(--text-dark);
            text-align: left;
            background-color: var(--surface-white);
            cursor: pointer;
            transition: all 0.25s ease-in-out;
            text-decoration: none;
        }

        .process-button:hover {
            border-color: var(--primary-accent);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transform: translateY(-3px) scale(1.02);
        }

        .process-button i {
            font-size: 22px;
            width: 24px;
            text-align: center;
            color: var(--primary-dark);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            padding: 24px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            background-color: #f8f9fa;
        }

        .stat-card i {
            margin-right: 16px;
            font-size: 28px;
            color: var(--primary-accent);
        }

        .stat-card h3 {
            margin: 0 0 4px 0;
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .stat-card p {
            margin: 0;
            font-size: 14px;
            color: var(--text-light);
        }

        .action-button {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: white;
            background-color: var(--primary-dark);
            cursor: pointer;
            transition: all 0.2s;
        }

        .action-button:hover {
            background-color: var(--primary-accent);
            transform: translateY(-2px);
        }

        .action-button i {
            margin-right: 8px;
        }

        .alumni-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .alumni-card {
            padding: 24px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            background-color: var(--surface-white);
            text-align: center;
            transition: all 0.25s ease-in-out;
        }

        .alumni-card:hover {
            border-color: var(--primary-accent);
            box-shadow: 0 8px 25px -8px rgba(0, 0, 0, 0.12);
            transform: translateY(-5px);
        }

        .alumni-photo {
            width: 90px;
            height: 90px;
            margin-bottom: 12px;
            border: 4px solid var(--surface-white);
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .alumni-name {
            margin: 0 0 4px 0;
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .alumni-details {
            margin: 0 0 12px 0;
            font-size: 13px;
            color: var(--text-light);
        }

        .alumni-work {
            margin: 0 0 16px 0;
            font-size: 14px;
            color: var(--text-dark);
        }

        .alumni-work i {
            margin-right: 8px;
            color: var(--primary-accent);
        }

        .alumni-contact {
            display: inline-block;
            padding: 9px 20px;
            border: 1px solid var(--primary-accent);
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--surface-white);
            background-color: var(--primary-accent);
            text-decoration: none;
            transition: all 0.2s;
        }

        .alumni-contact:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .table-container {
            overflow-x: auto;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-color);
            text-align: left;
            vertical-align: middle;
            white-space: nowrap;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        thead tr {
            background-color: #f8f9fa;
        }

        th {
            font-weight: 600;
            color: var(--text-dark);
        }

        .btn-sm {
            padding: 6px 14px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: var(--surface-white);
            color: var(--text-dark);
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-sm:hover {
            background-color: var(--primary-accent);
            color: var(--surface-white);
            border-color: var(--primary-accent);
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-scheduled, .status-pending {
            background-color: var(--info-bg);
            color: var(--info-text);
        }

        .status-active, .status-approved, .status-paid, .status-placed, .status-completed, .status-compliant, .status-ongoing, .status-confirmed {
            background-color: var(--success-bg);
            color: var(--success-text);
        }

        .status-rejected, .status-non-compliant {
            background-color: var(--warning-bg);
            color: var(--warning-text);
        }

        .controls-container h2 {
            margin-right: auto;
        }

        .action-buttons-group {
            display: flex;
            gap: 10px;
        }

        .profile-card {
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 24px;
            background-color: #f8f9fa;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            margin-bottom: 28px;
        }

        .profile-photo-lg {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid var(--surface-white);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .profile-info h3 {
            margin: 0 0 8px 0;
            font-size: 22px;
            font-weight: 600;
        }

        .profile-info p {
            margin: 4px 0;
            font-size: 15px;
            color: var(--text-light);
        }

        .profile-info p strong {
            color: var(--text-dark);
        }

        .leave-balance-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .leave-card {
            padding: 20px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            text-align: center;
        }

        .leave-card h4 {
            margin: 0 0 4px 0;
            font-size: 28px;
            font-weight: 600;
            color: var(--primary-accent);
        }

        .leave-card p {
            margin: 0;
            font-size: 14px;
            color: var(--text-light);
        }

        .leave-balance-grid .action-button {
            height: 100%;
        }

        h2.section-title {
            margin-top: 40px;
        }

        /* ------------------------------------------- */
        /* 6. MODAL STYLES                             */
        /* ------------------------------------------- */

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background-color: var(--surface-white);
            padding: 24px;
            border-radius: 12px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-content h2 {
            margin-top: 0;
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .modal-content form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .modal-content label {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .modal-buttons {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .modal-close,
        .modal-submit {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .modal-close {
            background-color: #6c757d;
            color: var(--surface-white);
        }

        .modal-close:hover {
            background-color: #5a6268;
        }

        .modal-submit {
            background-color: var(--primary-dark);
            color: var(--surface-white);
        }

        .modal-submit:hover {
            background-color: var(--primary-accent);
        }

        /* ------------------------------------------- */
        /* 7. RESPONSIVE DESIGN                        */
        /* ------------------------------------------- */

        @media (max-width: 820px) {
            .process-grid,
            .stats-grid,
            .alumni-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .controls-container {
                flex-direction: column;
                align-items: stretch;
            }

            .search-form {
                flex-direction: column;
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 20px;
            }

            .process-grid,
            .stats-grid,
            .alumni-grid {
                grid-template-columns: 1fr;
            }

            .modal-content {
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <h1>Student Management</h1>
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </header>

        <main class="content-container">
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-user-plus"></i>
                    <div class="stat-info">
                        <h3><?php echo count($students); ?></h3>
                        <p>Total Admissions</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-award"></i>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($students, fn($s) => $s['scholarship_type'] !== '-')); ?></h3>
                        <p>Scholarships Awarded</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-rupee-sign"></i>
                    <div class="stat-info">
                        <h3>₹<?php
                            $total = array_reduce($students, function($carry, $s) {
                                return $carry + (float)str_replace(['₹', ','], '', $s['scholarship_amount']);
                            }, 0);
                            echo number_format($total, 0);
                        ?></h3>
                        <p>Scholarship Amount</p>
                    </div>
                </div>
            </div>

            <div class="controls-container">
                <form method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search by name or roll no..." class="search-input" value="<?php echo htmlspecialchars($search_query); ?>">
                    <select name="admission_status" class="filter-select">
                        <option value="">Filter by Admission Status</option>
                        <option value="Confirmed" <?php echo $admission_filter === 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="Pending" <?php echo $admission_filter === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Rejected" <?php echo $admission_filter === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                    <select name="scholarship_type" class="filter-select">
                        <option value="">Filter by Scholarship Type</option>
                        <option value="Merit-Based" <?php echo $scholarship_filter === 'Merit-Based' ? 'selected' : ''; ?>>Merit-Based</option>
                        <option value="Need-Based" <?php echo $scholarship_filter === 'Need-Based' ? 'selected' : ''; ?>>Need-Based</option>
                        <option value="Government" <?php echo $scholarship_filter === 'Government' ? 'selected' : ''; ?>>Government</option>
                        <option value="-" <?php echo $scholarship_filter === '-' ? 'selected' : ''; ?>>None</option>
                    </select>
                    <button type="submit" class="action-button"><i class="fas fa-search"></i> Search</button>
                </form>
                <button class="action-button" onclick="document.getElementById('add-admission-modal').style.display='flex'"><i class="fas fa-plus"></i> Add New Admission</button>
            </div>

            <h2>Admission and Scholarship Records</h2>
            <div class="table-container">
                <table>
                    <caption>Student Records (2025)</caption>
                    <thead>
                        <tr>
                            <th>Roll No.</th>
                            <th>Student Name</th>
                            <th>Admission Status</th>
                            <th>Scholarship Type</th>
                            <th>Scholarship Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($filtered_students as $student): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['roll_no']); ?></td>
                                <td><?php echo htmlspecialchars($student['name']); ?></td>
                                <td><span class="status-badge status-<?php echo strtolower($student['admission_status']); ?>"><?php echo htmlspecialchars($student['admission_status']); ?></span></td>
                                <td><?php echo htmlspecialchars($student['scholarship_type']); ?></td>
                                <td><?php echo htmlspecialchars($student['scholarship_amount']); ?></td>
                                <td><button class="btn-sm"><i class="fas fa-eye"></i> View Details</button></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($filtered_students)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center;">No records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Modal for Adding New Admission -->
    <div id="add-admission-modal" class="modal">
        <div class="modal-content">
            <h2>Add New Admission</h2>
            <form method="POST">
                <label for="roll_no">Roll Number</label>
                <input type="text" id="roll_no" name="roll_no" class="modal-input" placeholder="e.g., 0101CS221001" required>
                
                <label for="name">Student Name</label>
                <input type="text" id="name" name="name" class="modal-input" placeholder="e.g., John Doe" required>
                
                <label for="admission_status">Admission Status</label>
                <select id="admission_status" name="admission_status" class="modal-select" required>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Pending">Pending</option>
                    <option value="Rejected">Rejected</option>
                </select>
                
                <label for="scholarship_type">Scholarship Type</label>
                <select id="scholarship_type" name="scholarship_type" class="modal-select" required>
                    <option value="Merit-Based">Merit-Based</option>
                    <option value="Need-Based">Need-Based</option>
                    <option value="Government">Government</option>
                    <option value="-">None</option>
                </select>
                
                <label for="scholarship_amount">Scholarship Amount</label>
                <input type="text" id="scholarship_amount" name="scholarship_amount" class="modal-input" placeholder="e.g., ₹50,000" required>
                
                <div class="modal-buttons">
                    <button type="button" class="modal-close" onclick="document.getElementById('add-admission-modal').style.display='none'">Cancel</button>
                    <button type="submit" name="add_admission" class="modal-submit">Add Admission</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('add-admission-modal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>