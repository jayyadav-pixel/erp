<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultancy Services Portal</title>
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
         * 6.  RESPONSIVE DESIGN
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

            /* For Approved/Generated/Paid/Active/Placed/Completed/Compliant/Ongoing Status */
            --success-bg: #d4edda;
            --success-text: #155724;

            /* For Non-Compliant Status */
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
            flex-wrap: wrap; /* Added for responsiveness */
        }

        .search-input,
        .filter-select {
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: all 0.2s;
        }

        .search-input {
            flex-grow: 1;
        }

        .search-input:focus,
        .filter-select:focus {
            outline: none;
            border-color: var(--primary-accent);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.25);
        }

        /* ------------------------------------------- */
        /* 5. PAGE-SPECIFIC STYLES                     */
        /* ------------------------------------------- */

        /* Dashboard (index.html) */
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

        /* Alumni Page (alumni.html) & Others */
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

        /* Student & Examination Page Tables */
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

        .status-approved, .status-paid, .status-active, .status-placed, .status-completed, .status-compliant, .status-ongoing {
            background-color: #d4edda;
            color: #155724;
        }

        .status-non-compliant {
            background-color: var(--warning-bg);
            color: var(--warning-text);
        }

        /* Examination Page Specific */
        .controls-container h2 {
            margin-right: auto;
        }

        .action-buttons-group {
            display: flex;
            gap: 10px;
        }

        /* HR Dept Page (hr.html) */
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

        /* For spacing between sections */
        h2.section-title {
            margin-top: 40px;
        }

        /* ------------------------------------------- */
        /* 6. RESPONSIVE DESIGN                        */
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
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <h1>Consultancy Services Portal</h1>
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </header>

        <main class="content-container">
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-briefcase"></i>
                    <div class="stat-info">
                        <h3>12</h3>
                        <p>Active Projects</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-building"></i>
                    <div class="stat-info">
                        <h3>8</h3>
                        <p>Clients Engaged</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-rupee-sign"></i>
                    <div class="stat-info">
                        <h3>₹1,80,00,000</h3>
                        <p>Revenue Generated</p>
                    </div>
                </div>
            </div>

            <div class="controls-container">
                <input type="text" placeholder="Search by project or client..." class="search-input">
                <select class="filter-select">
                    <option value="">Filter by Type</option>
                    <option>Technical Consultancy</option>
                    <option>Management Consultancy</option>
                    <option>Training Program</option>
                </select>
                <select class="filter-select">
                    <option value="">Filter by Year</option>
                    <option>2025</option>
                    <option>2024</option>
                    <option>2023</option>
                </select>
                <button class="action-button"><i class="fas fa-plus"></i> Add New Project</button>
            </div>

            <h2>Consultancy Project Records</h2>
            <div class="table-container">
                <table>
                    <caption>Consultancy Records (2025)</caption>
                    <thead>
                        <tr>
                            <th>Project ID</th>
                            <th>Project Name</th>
                            <th>Client</th>
                            <th>Type</th>
                            <th>Lead Consultant</th>
                            <th>Revenue</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>CON20251001</td>
                            <td>AI System Optimization</td>
                            <td>TechCorp Ltd.</td>
                            <td>Technical Consultancy</td>
                            <td>Dr. Alok Verma</td>
                            <td>₹45,00,000</td>
                            <td><span class="status-badge status-ongoing">Ongoing</span></td>
                            <td><button class="btn-sm"><i class="fas fa-eye"></i> View Details</button></td>
                        </tr>
                        <tr>
                            <td>CON20251002</td>
                            <td>Leadership Training Program</td>
                            <td>Global Enterprises</td>
                            <td>Training Program</td>
                            <td>Prof. Neha Sharma</td>
                            <td>₹20,00,000</td>
                            <td><span class="status-badge status-completed">Completed</span></td>
                            <td><button class="btn-sm"><i class="fas fa-eye"></i> View Details</button></td>
                        </tr>
                        <tr>
                            <td>CON20251003</td>
                            <td>Supply Chain Optimization</td>
                            <td>Logistics Inc.</td>
                            <td>Management Consultancy</td>
                            <td>Dr. Rajesh Gupta</td>
                            <td>₹35,00,000</td>
                            <td><span class="status-badge status-pending">Pending</span></td>
                            <td><button class="btn-sm"><i class="fas fa-eye"></i> View Details</button></td>
                        </tr>
                        <tr>
                            <td>CON20251004</td>
                            <td>Data Security Audit</td>
                            <td>SecureNet Pvt. Ltd.</td>
                            <td>Technical Consultancy</td>
                            <td>Ms. Neeta Sharma</td>
                            <td>₹25,00,000</td>
                            <td><span class="status-badge status-completed">Completed</span></td>
                            <td><button class="btn-sm"><i class="fas fa-eye"></i> View Details</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>