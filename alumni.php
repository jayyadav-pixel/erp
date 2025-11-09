<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Initialize static alumni data
$alumni = isset($_SESSION['alumni']) ? $_SESSION['alumni'] : [
    [
        'name' => 'Rohan Verma',
        'batch' => '2022',
        'program' => 'B.Tech CSE',
        'company' => 'Google',
        'job_title' => 'Software Engineer',
        'photo' => 'https://i.pravatar.cc/150?img=11'
    ],
    [
        'name' => 'Anjali Singh',
        'batch' => '2021',
        'program' => 'MBA',
        'company' => 'Microsoft',
        'job_title' => 'Product Manager',
        'photo' => 'https://i.pravatar.cc/150?img=35'
    ],
    [
        'name' => 'Vikram Rathore',
        'batch' => '2023',
        'program' => 'B.Tech ME',
        'company' => 'Tata Motors',
        'job_title' => 'Mechanical Engineer',
        'photo' => 'https://i.pravatar.cc/150?img=68'
    ],
    [
        'name' => 'Priya Desai',
        'batch' => '2022',
        'program' => 'MCA',
        'company' => 'AWS',
        'job_title' => 'Cloud Architect',
        'photo' => 'https://i.pravatar.cc/150?img=47'
    ],
    [
        'name' => 'Sameer Khan',
        'batch' => '2020',
        'program' => 'B.Tech IT',
        'company' => 'Infosys',
        'job_title' => 'Sr. DevOps Engineer',
        'photo' => 'https://i.pravatar.cc/150?img=5'
    ],
    [
        'name' => 'Neha Gupta',
        'batch' => '2021',
        'program' => 'MBA Finance',
        'company' => 'Deloitte',
        'job_title' => 'Financial Analyst',
        'photo' => 'https://i.pravatar.cc/150?img=25'
    ]
];

// Handle form submission for new alumnus
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_alumnus'])) {
    $new_alumnus = [
        'name' => trim($_POST['name']),
        'batch' => trim($_POST['batch']),
        'program' => trim($_POST['program']),
        'company' => trim($_POST['company']),
        'job_title' => trim($_POST['job_title']),
        'photo' => 'https://i.pravatar.cc/150?img=' . rand(1, 70) // Random placeholder image
    ];
    $alumni[] = $new_alumnus;
    $_SESSION['alumni'] = $alumni; // Store in session for persistence
    header("Location: alumni.php"); // Refresh to update grid
    exit();
}

// Handle search and filter
$filtered_alumni = $alumni;
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$year_filter = isset($_GET['batch']) ? trim($_GET['batch']) : '';

if (!empty($search_query) || !empty($year_filter)) {
    $filtered_alumni = array_filter($alumni, function($alumnus) use ($search_query, $year_filter) {
        $name_match = empty($search_query) || stripos($alumnus['name'], $search_query) !== false;
        $year_match = empty($year_filter) || $alumnus['batch'] === $year_filter;
        return $name_match && $year_match;
    });
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Network</title>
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

            /* For Scheduled Status */
            --info-bg: #cfe2ff;
            --info-text: #0d6efd;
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

        .status-scheduled {
            background-color: var(--info-bg);
            color: var(--info-text);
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
            <h1>Alumni Network</h1>
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </header>

        <main class="content-container">
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <div class="stat-info">
                        <h3><?php echo count($alumni); ?>+</h3>
                        <p>Total Alumni</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-building"></i>
                    <div class="stat-info">
                        <h3><?php echo count(array_unique(array_column($alumni, 'company'))); ?>+</h3>
                        <p>Partner Companies</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-handshake-angle"></i>
                    <div class="stat-info">
                        <h3><?php echo count($alumni) * 0.05; ?>+</h3>
                        <p>Active Mentors</p>
                    </div>
                </div>
            </div>

            <div class="controls-container">
                <form method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search by name..." class="search-input" value="<?php echo htmlspecialchars($search_query); ?>">
                    <select name="batch" class="filter-select">
                        <option value="">Filter by Year</option>
                        <option value="2024" <?php echo $year_filter === '2024' ? 'selected' : ''; ?>>2024</option>
                        <option value="2023" <?php echo $year_filter === '2023' ? 'selected' : ''; ?>>2023</option>
                        <option value="2022" <?php echo $year_filter === '2022' ? 'selected' : ''; ?>>2022</option>
                        <option value="2021" <?php echo $year_filter === '2021' ? 'selected' : ''; ?>>2021</option>
                        <option value="2020" <?php echo $year_filter === '2020' ? 'selected' : ''; ?>>2020</option>
                    </select>
                    <button type="submit" class="action-button"><i class="fas fa-search"></i> Search</button>
                </form>
                <button class="action-button" onclick="document.getElementById('add-alumnus-modal').style.display='flex'"><i class="fas fa-plus"></i> Add New Alumnus</button>
            </div>

            <div class="alumni-grid">
                <?php foreach ($filtered_alumni as $alumnus): ?>
                    <div class="alumni-card">
                        <img src="<?php echo htmlspecialchars($alumnus['photo']); ?>" alt="Alumni Photo" class="alumni-photo">
                        <h4 class="alumni-name"><?php echo htmlspecialchars($alumnus['name']); ?></h4>
                        <p class="alumni-details">Batch <?php echo htmlspecialchars($alumnus['batch']); ?> | <?php echo htmlspecialchars($alumnus['program']); ?></p>
                        <p class="alumni-work"><i class="fas fa-briefcase"></i> <?php echo htmlspecialchars($alumnus['job_title']); ?> at <?php echo htmlspecialchars($alumnus['company']); ?></p>
                        <a href="#" class="alumni-contact">View Profile</a>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($filtered_alumni)): ?>
                    <div style="text-align: center; grid-column: 1 / -1; padding: 20px;">
                        <p>No alumni found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Modal for Adding New Alumnus -->
    <div id="add-alumnus-modal" class="modal">
        <div class="modal-content">
            <h2>Add New Alumnus</h2>
            <form method="POST">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="modal-input" placeholder="e.g., John Doe" required>
                
                <label for="batch">Batch Year</label>
                <input type="text" id="batch" name="batch" class="modal-input" placeholder="e.g., 2023" required>
                
                <label for="program">Program</label>
                <input type="text" id="program" name="program" class="modal-input" placeholder="e.g., B.Tech CSE" required>
                
                <label for="company">Company</label>
                <input type="text" id="company" name="company" class="modal-input" placeholder="e.g., Google" required>
                
                <label for="job_title">Job Title</label>
                <input type="text" id="job_title" name="job_title" class="modal-input" placeholder="e.g., Software Engineer" required>
                
                <div class="modal-buttons">
                    <button type="button" class="modal-close" onclick="document.getElementById('add-alumnus-modal').style.display='none'">Cancel</button>
                    <button type="submit" name="add_alumnus" class="modal-submit">Add Alumnus</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('add-alumnus-modal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>