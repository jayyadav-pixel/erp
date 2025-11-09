<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Initialize static exam data
$exams = isset($_SESSION['exams']) ? $_SESSION['exams'] : [
    [
        'title' => 'Mid-Term Examination',
        'course' => 'B.Tech CSE (3rd Year)',
        'datetime' => '2025-10-15 10:00 AM',
        'status' => 'Scheduled'
    ],
    [
        'title' => 'Internal Assessment',
        'course' => 'MBA (1st Year)',
        'datetime' => '2025-10-18 02:00 PM',
        'status' => 'Scheduled'
    ],
    [
        'title' => 'Practical Lab Exam',
        'course' => 'B.Tech ME (2nd Year)',
        'datetime' => '2025-10-20 09:00 AM',
        'status' => 'Scheduled'
    ]
];

// Initialize uploaded papers
$papers = isset($_SESSION['papers']) ? $_SESSION['papers'] : [];

// Initialize published results
$results = isset($_SESSION['results']) ? $_SESSION['results'] : [];

// Handle form submissions
// Schedule New Exam
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['schedule_exam'])) {
    $new_exam = [
        'title' => trim($_POST['title']),
        'course' => trim($_POST['course']),
        'datetime' => trim($_POST['date'] . ' ' . $_POST['time']),
        'status' => 'Scheduled'
    ];
    $exams[] = $new_exam;
    $_SESSION['exams'] = $exams;
    header("Location: examination.php");
    exit();
}

// Upload Paper
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_paper'])) {
    // Simulate file upload by storing filename
    $new_paper = [
        'exam_title' => trim($_POST['exam_title']),
        'filename' => trim($_POST['filename']) // In a real app, handle actual file upload
    ];
    $papers[] = $new_paper;
    $_SESSION['papers'] = $papers;
    header("Location: examination.php");
    exit();
}

// Publish Result
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['publish_result'])) {
    $new_result = [
        'exam_title' => trim($_POST['exam_title']),
        'course' => trim($_POST['course']),
        'details' => trim($_POST['details'])
    ];
    $results[] = $new_result;
    $_SESSION['results'] = $results;
    header("Location: examination.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examination Control</title>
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
            margin-bottom: 20px;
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

            .action-buttons-group {
                flex-direction: column;
                align-items: stretch;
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
            <h1>Examination Control</h1>
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </header>

        <main class="content-container">
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-calendar-alt"></i>
                    <div class="stat-info">
                        <h3><?php echo count($exams); ?></h3>
                        <p>Upcoming Exams</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-file-signature"></i>
                    <div class="stat-info">
                        <h3><?php echo max(0, 8 - count($results)); ?></h3>
                        <p>Results Awaited</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-list-ol"></i>
                    <div class="stat-info">
                        <h3><?php echo count($papers); ?></h3>
                        <p>Total Papers</p>
                    </div>
                </div>
            </div>

            <div class="controls-container">
                <h2>Quick Actions</h2>
                <div class="action-buttons-group">
                    <button class="action-button" onclick="document.getElementById('schedule-exam-modal').style.display='flex'"><i class="fas fa-calendar-plus"></i> Schedule New Exam</button>
                    <button class="action-button" onclick="document.getElementById('upload-paper-modal').style.display='flex'"><i class="fas fa-upload"></i> Upload Papers</button>
                    <button class="action-button" onclick="document.getElementById('publish-result-modal').style.display='flex'"><i class="fas fa-bullhorn"></i> Publish Results</button>
                </div>
            </div>

            <h2>Upcoming Exam Schedule</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Exam Title</th>
                            <th>Course</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exams as $exam): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($exam['title']); ?></td>
                                <td><?php echo htmlspecialchars($exam['course']); ?></td>
                                <td><?php echo htmlspecialchars($exam['datetime']); ?></td>
                                <td><span class="status-badge status-scheduled"><?php echo htmlspecialchars($exam['status']); ?></span></td>
                                <td><button class="btn-sm">View Details</button></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($exams)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center;">No exams scheduled.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <h2 class="section-title">Uploaded Papers</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Exam Title</th>
                            <th>Filename</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($papers as $paper): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($paper['exam_title']); ?></td>
                                <td><?php echo htmlspecialchars($paper['filename']); ?></td>
                                <td><button class="btn-sm">Download</button></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($papers)): ?>
                            <tr>
                                <td colspan="3" style="text-align: center;">No papers uploaded.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <h2 class="section-title">Published Results</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Exam Title</th>
                            <th>Course</th>
                            <th>Result Details</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $result): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($result['exam_title']); ?></td>
                                <td><?php echo htmlspecialchars($result['course']); ?></td>
                                <td><?php echo htmlspecialchars($result['details']); ?></td>
                                <td><button class="btn-sm">View</button></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($results)): ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">No results published.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Modal for Scheduling New Exam -->
    <div id="schedule-exam-modal" class="modal">
        <div class="modal-content">
            <h2>Schedule New Exam</h2>
            <form method="POST">
                <label for="exam-title">Exam Title</label>
                <input type="text" id="exam-title" name="title" class="modal-input" placeholder="e.g., End-Term Examination" required>
                
                <label for="exam-course">Course</label>
                <input type="text" id="exam-course" name="course" class="modal-input" placeholder="e.g., B.Tech CSE (4th Year)" required>
                
                <label for="exam-date">Date</label>
                <input type="date" id="exam-date" name="date" class="modal-input" required>
                
                <label for="exam-time">Time</label>
                <input type="time" id="exam-time" name="time" class="modal-input" required>
                
                <div class="modal-buttons">
                    <button type="button" class="modal-close" onclick="document.getElementById('schedule-exam-modal').style.display='none'">Cancel</button>
                    <button type="submit" name="schedule_exam" class="modal-submit">Schedule Exam</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal for Uploading Papers -->
    <div id="upload-paper-modal" class="modal">
        <div class="modal-content">
            <h2>Upload Exam Paper</h2>
            <form method="POST">
                <label for="paper-exam-title">Exam Title</label>
                <input type="text" id="paper-exam-title" name="exam_title" class="modal-input" placeholder="e.g., Mid-Term Examination" required>
                
                <label for="paper-file">Select File</label>
                <input type="text" id="paper-file" name="filename" class="modal-input" placeholder="e.g., midterm_cse.pdf" required>
                
                <div class="modal-buttons">
                    <button type="button" class="modal-close" onclick="document.getElementById('upload-paper-modal').style.display='none'">Cancel</button>
                    <button type="submit" name="upload_paper" class="modal-submit">Upload Paper</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal for Publishing Results -->
    <div id="publish-result-modal" class="modal">
        <div class="modal-content">
            <h2>Publish Result</h2>
            <form method="POST">
                <label for="result-exam-title">Exam Title</label>
                <input type="text" id="result-exam-title" name="exam_title" class="modal-input" placeholder="e.g., Mid-Term Examination" required>
                
                <label for="result-course">Course</label>
                <input type="text" id="result-course" name="course" class="modal-input" placeholder="e.g., B.Tech CSE (3rd Year)" required>
                
                <label for="result-details">Result Details</label>
                <textarea id="result-details" name="details" class="modal-input" placeholder="e.g., Results available at university portal" required></textarea>
                
                <div class="modal-buttons">
                    <button type="button" class="modal-close" onclick="document.getElementById('publish-result-modal').style.display='none'">Cancel</button>
                    <button type="submit" name="publish_result" class="modal-submit">Publish Result</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Close modals when clicking outside
        window.onclick = function(event) {
            const modals = ['schedule-exam-modal', 'upload-paper-modal', 'publish-result-modal'];
            modals.forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>