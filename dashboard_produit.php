<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Produits - EcoTrack</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #10b981;
            --primary-dark: #059669;
            --secondary-color: #3b82f6;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --success-color: #22c55e;
            --dark-color: #1f2937;
            --light-color: #f9fafb;
            --gray-light: #e5e7eb;
            --gray-medium: #9ca3af;
            --gray-dark: #4b5563;
            --sidebar-width: 260px;
            --header-height: 80px;
            --border-radius: 12px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f6f7f9 0%, #eef2f7 100%);
            color: var(--dark-color);
            line-height: 1.6;
            min-height: 100vh;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--dark-color) 0%, #111827 100%);
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 1000;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
        }

        .sidebar-header {
            padding: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 700;
            color: white;
        }

        .logo i {
            color: var(--primary-color);
            font-size: 28px;
        }

        .sidebar-subtitle {
            font-size: 12px;
            color: var(--gray-medium);
            margin-top: 4px;
            letter-spacing: 1px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 24px 0;
        }

        .sidebar-nav ul {
            list-style: none;
        }

        .nav-item {
            margin: 4px 16px;
            border-radius: var(--border-radius);
            overflow: hidden;
            transition: var(--transition);
        }

        .nav-item.active {
            background: rgba(16, 185, 129, 0.15);
            border-left: 4px solid var(--primary-color);
        }

        .nav-item:hover:not(.active) {
            background: rgba(255,255,255,0.05);
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 18px;
        }

        .nav-item.active .nav-link {
            color: var(--primary-color);
        }

        .sidebar-footer {
            padding: 24px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: rgba(16, 185, 129, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--primary-color);
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
        }

        .user-role {
            font-size: 12px;
            color: var(--gray-medium);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 24px;
            min-height: 100vh;
        }

        /* Header */
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            padding: 24px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            animation: slideDown 0.5s ease-out;
        }

        .header-left h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 8px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-left p {
            color: var(--gray-dark);
            font-size: 14px;
        }

        /* Buttons */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: var(--border-radius);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 4px 6px rgba(16, 185, 129, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(16, 185, 129, 0.3);
        }

        /* Statistics Cards */
        .stats-section {
            margin-bottom: 32px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            border: 1px solid var(--gray-light);
            animation: fadeInUp 0.6s ease-out;
            animation-fill-mode: both;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stat-icon:not(.carbon-icon):not(.total-icon):not(.impact-icon) {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        }

        .carbon-icon {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        .total-icon {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        .impact-icon {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 4px;
            color: var(--dark-color);
        }

        .stat-value small {
            font-size: 14px;
            color: var(--gray-dark);
        }

        .stat-label {
            color: var(--gray-dark);
            font-size: 14px;
        }

        /* Content Sections */
        .content-section {
            background: white;
            border-radius: var(--border-radius);
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-light);
            animation: fadeIn 0.8s ease-out;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .section-header h2 {
            font-size: 20px;
            font-weight: 600;
            color: var(--dark-color);
        }

        .search-box {
            position: relative;
            width: 300px;
        }

        .search-box i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-medium);
        }

        .search-box input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 1px solid var(--gray-light);
            border-radius: var(--border-radius);
            font-size: 14px;
            transition: var(--transition);
            background: var(--light-color);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        /* Table */
        .table-container {
            overflow-x: auto;
            border-radius: var(--border-radius);
            border: 1px solid var(--gray-light);
            max-height: 500px;
            overflow-y: auto;
        }

        .modern-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .modern-table thead {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .modern-table th {
            padding: 16px;
            text-align: left;
            font-weight: 600;
            color: var(--gray-dark);
            font-size: 14px;
            border-bottom: 2px solid var(--gray-light);
            cursor: pointer;
            user-select: none;
            position: relative;
        }

        .modern-table th i {
            margin-left: 8px;
            color: var(--gray-medium);
            transition: var(--transition);
        }

        .modern-table th:hover i {
            color: var(--primary-color);
        }

        .modern-table th.sorted-asc i,
        .modern-table th.sorted-desc i {
            color: var(--primary-color);
        }

        .modern-table th::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 1px;
            height: 60%;
            background: var(--gray-light);
        }

        .modern-table th:last-child::after {
            display: none;
        }

        .modern-table td {
            padding: 16px;
            border-bottom: 1px solid var(--gray-light);
            vertical-align: middle;
        }

        .modern-table tbody tr {
            transition: var(--transition);
        }

        .modern-table tbody tr:hover {
            background: #f8fafc;
            transform: translateX(4px);
        }

        .id-cell {
            font-family: 'Poppins', monospace;
            font-weight: 600;
            color: var(--gray-dark);
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-name {
            font-weight: 500;
            color: var(--dark-color);
        }

        .category-badge {
            display: inline-block;
            padding: 6px 12px;
            background: #e0f2fe;
            color: #0369a1;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .carbon-cell {
            position: relative;
        }

        .carbon-value {
            font-weight: 600;
            color: var(--dark-color);
            font-family: 'Poppins', monospace;
        }

        .impact-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .impact-badge.high-impact {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
            box-shadow: 0 2px 4px rgba(220, 38, 38, 0.1);
        }

        .impact-badge.medium-impact {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #d97706;
            box-shadow: 0 2px 4px rgba(217, 119, 6, 0.1);
        }

        .impact-badge.low-impact {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #059669;
            box-shadow: 0 2px 4px rgba(5, 150, 105, 0.1);
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .btn-edit {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #2563eb 100%);
        }

        .btn-delete {
            background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
        }

        .btn-action:hover {
            transform: translateY(-2px) scale(1.1);
            box-shadow: var(--shadow-md);
        }

        /* No Data */
        .no-data {
            text-align: center;
            padding: 48px 24px;
            color: var(--gray-medium);
        }

        .no-data i {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        /* Top Pollutants */
        .top-pollutants {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .pollutant-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            background: #f8fafc;
            border-radius: var(--border-radius);
            border-left: 4px solid var(--danger-color);
            transition: var(--transition);
            animation: slideInRight 0.5s ease-out;
            animation-fill-mode: both;
        }

        .pollutant-item:nth-child(1) { animation-delay: 0.1s; }
        .pollutant-item:nth-child(2) { animation-delay: 0.2s; }
        .pollutant-item:nth-child(3) { animation-delay: 0.3s; }
        .pollutant-item:nth-child(4) { animation-delay: 0.4s; }
        .pollutant-item:nth-child(5) { animation-delay: 0.5s; }

        .pollutant-item:hover {
            background: #f1f5f9;
            transform: translateX(4px);
        }

        .pollutant-rank {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            box-shadow: 0 4px 6px rgba(220, 38, 38, 0.2);
        }

        .pollutant-info {
            flex: 1;
        }

        .pollutant-name {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 4px;
        }

        .pollutant-category {
            font-size: 12px;
            color: var(--gray-dark);
        }

        .pollutant-stats {
            width: 200px;
        }

        .pollutant-value {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
            text-align: right;
        }

        .pollutant-bar {
            height: 6px;
            background: var(--gray-light);
            border-radius: 3px;
            overflow: hidden;
        }

        .pollutant-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--danger-color) 0%, #dc2626 100%);
            border-radius: 3px;
            transition: width 1s ease-in-out;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: var(--border-radius);
            padding: 32px;
            max-width: 500px;
            width: 90%;
            box-shadow: var(--shadow-lg);
            animation: modalIn 0.3s ease-out;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--dark-color);
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            color: var(--gray-medium);
            cursor: pointer;
            transition: var(--transition);
        }

        .close-modal:hover {
            color: var(--danger-color);
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--gray-dark);
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--gray-light);
            border-radius: var(--border-radius);
            font-size: 14px;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .sidebar {
                width: 80px;
            }
            
            .sidebar .logo span,
            .sidebar-subtitle,
            .nav-link span,
            .user-details {
                display: none;
            }
            
            .main-content {
                margin-left: 80px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .content-header {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .section-header {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }
            
            .search-box {
                width: 100%;
            }
            
            .pollutant-item {
                flex-direction: column;
                text-align: center;
            }
            
            .pollutant-stats {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 16px;
            }
            
            .content-section {
                padding: 16px;
            }
            
            .stat-card {
                flex-direction: column;
                text-align: center;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, #1d4ed8 100%);
        }

        /* Loader */
        .loader {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.9);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .loader-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid var(--gray-light);
            border-top: 5px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }

        .loader-text {
            color: var(--gray-dark);
            font-weight: 500;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 16px 24px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 12px;
            transform: translateX(100%);
            transition: transform 0.3s ease-out;
            z-index: 1000;
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast-success {
            border-left: 4px solid var(--success-color);
        }

        .toast-error {
            border-left: 4px solid var(--danger-color);
        }

        .toast-info {
            border-left: 4px solid var(--secondary-color);
        }

        .toast-icon {
            font-size: 20px;
        }

        .toast-success .toast-icon {
            color: var(--success-color);
        }

        .toast-error .toast-icon {
            color: var(--danger-color);
        }

        .toast-info .toast-icon {
            color: var(--secondary-color);
        }

        /* Carbon Meter */
        .carbon-meter {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 4px;
        }

        .meter-bar {
            flex: 1;
            height: 6px;
            background: var(--gray-light);
            border-radius: 3px;
            overflow: hidden;
            position: relative;
        }

        .meter-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--success-color) 0%, var(--warning-color) 50%, var(--danger-color) 100%);
            border-radius: 3px;
            transition: width 1s ease-in-out;
        }

        .meter-value {
            font-size: 12px;
            color: var(--gray-dark);
            min-width: 60px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-leaf"></i>
                    <span>EcoTrack</span>
                </div>
                <div class="sidebar-subtitle">BackOffice</div>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li class="nav-item active">
                        <a href="index.php?action=dashboard-produits" class="nav-link">
                            <i class="fas fa-box"></i>
                            <span>Produits</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?action=dashboard-dechets" class="nav-link">
                            <i class="fas fa-trash"></i>
                            <span>Déchets</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?action=list-produits" class="nav-link">
                            <i class="fas fa-exchange-alt"></i>
                            <span>Front Office</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?action=analytics" class="nav-link">
                            <i class="fas fa-chart-pie"></i>
                            <span>Analytics</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?action=rapports" class="nav-link">
                            <i class="fas fa-file-alt"></i>
                            <span>Rapports</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-details">
                        <span class="user-name">Administrateur</span>
                        <span class="user-role">Gestionnaire RSE</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="content-header">
                <div class="header-left">
                    <h1>Dashboard Produits Polluants</h1>
                    <p>Surveillance et analyse des impacts environnementaux</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-primary" id="addProductBtn">
                        <i class="fas fa-plus"></i>
                        Nouveau Produit
                    </button>
                    <button class="btn btn-primary" id="exportBtn">
                        <i class="fas fa-download"></i>
                        Exporter
                    </button>
                </div>
            </header>

            <!-- Statistics Cards -->
            <section class="stats-section">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="totalProducts"><?= $stats['total_produits'] ?? 0 ?></h3>
                            <p class="stat-label">Total Produits</p>
                            <div class="carbon-meter">
                                <div class="meter-bar">
                                    <div class="meter-fill" style="width: <?= min(($stats['total_produits'] ?? 0) / 100 * 100, 100) ?>%"></div>
                                </div>
                                <span class="meter-value"><?= ($stats['total_produits'] ?? 0) ?> / 100</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon carbon-icon">
                            <i class="fas fa-industry"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="avgFootprint"><?= number_format($stats['moyenne_empreinte'] ?? 0, 2) ?> <small>kgCO2</small></h3>
                            <p class="stat-label">Empreinte Moyenne</p>
                            <div class="carbon-meter">
                                <div class="meter-bar">
                                    <div class="meter-fill" style="width: <?= min(($stats['moyenne_empreinte'] ?? 0) / 20 * 100, 100) ?>%"></div>
                                </div>
                                <span class="meter-value"><?= number_format(($stats['moyenne_empreinte'] ?? 0) / 20 * 100, 1) ?>%</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon total-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="totalFootprint"><?= number_format($stats['total_empreinte'] ?? 0, 2) ?> <small>tCO2</small></h3>
                            <p class="stat-label">Empreinte Totale</p>
                            <div class="carbon-meter">
                                <div class="meter-bar">
                                    <div class="meter-fill" style="width: <?= min(($stats['total_empreinte'] ?? 0) / 1000 * 100, 100) ?>%"></div>
                                </div>
                                <span class="meter-value"><?= number_format(($stats['total_empreinte'] ?? 0) / 1000 * 100, 1) ?>%</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon impact-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-value" id="highImpactCount">
                                <?php
                                $highImpact = 0;
                                if (!empty($produits)) {
                                    foreach ($produits as $p) {
                                        if ($p['empreinteCarbone'] > 10) $highImpact++;
                                    }
                                }
                                echo $highImpact;
                                ?>
                            </h3>
                            <p class="stat-label">Produits Haut Impact</p>
                            <div class="carbon-meter">
                                <div class="meter-bar">
                                    <div class="meter-fill" style="width: <?= !empty($produits) ? ($highImpact / count($produits) * 100) : 0 ?>%"></div>
                                </div>
                                <span class="meter-value"><?= !empty($produits) ? number_format($highImpact / count($produits) * 100, 1) : 0 ?>%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Products Table -->
            <section class="content-section">
                <div class="section-header">
                    <h2>Liste des Produits</h2>
                    <div class="section-actions">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Rechercher un produit...">
                        </div>
                        <select id="categoryFilter" class="form-control" style="width: 200px; margin-left: 12px;">
                            <option value="">Toutes catégories</option>
                            <option value="Électronique">Électronique</option>
                            <option value="Emballage">Emballage</option>
                            <option value="Textile">Textile</option>
                            <option value="Alimentaire">Alimentaire</option>
                            <option value="Mobilier">Mobilier</option>
                        </select>
                    </div>
                </div>

                <div class="table-container">
                    <table class="modern-table" id="productsTable">
                        <thead>
                            <tr>
                                <th>
                                    <span>ID</span>
                                    <i class="fas fa-sort"></i>
                                </th>
                                <th>
                                    <span>Nom</span>
                                    <i class="fas fa-sort"></i>
                                </th>
                                <th>
                                    <span>Catégorie</span>
                                    <i class="fas fa-sort"></i>
                                </th>
                                <th>
                                    <span>Empreinte Carbone</span>
                                    <i class="fas fa-sort"></i>
                                </th>
                                <th>Impact</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody">
                            <?php if (empty($produits)): ?>
                                <tr>
                                    <td colspan="6" class="no-data">
                                        <i class="fas fa-inbox"></i>
                                        <span>Aucun produit trouvé</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($produits as $produit): ?>
                                <tr data-id="<?= $produit['idProduit'] ?>" data-category="<?= htmlspecialchars($produit['categorie']) ?>">
                                    <td class="id-cell">#<?= htmlspecialchars($produit['idProduit']) ?></td>
                                    <td class="name-cell">
                                        <div class="product-info">
                                            <div class="product-name"><?= htmlspecialchars($produit['nom']) ?></div>
                                            <?php if ($produit['empreinteCarbone'] > 15): ?>
                                                <i class="fas fa-fire" style="color: var(--danger-color);" title="Très haute empreinte"></i>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="category-badge"><?= htmlspecialchars($produit['categorie']) ?></span>
                                    </td>
                                    <td class="carbon-cell">
                                        <div class="carbon-value">
                                            <?= number_format($produit['empreinteCarbone'], 2) ?> kgCO2
                                        </div>
                                        <div class="carbon-meter">
                                            <div class="meter-bar">
                                                <div class="meter-fill" style="width: <?= min($produit['empreinteCarbone'] / 50 * 100, 100) ?>%"></div>
                                            </div>
                                            <span class="meter-value"><?= number_format($produit['empreinteCarbone'] / 50 * 100, 1) ?>%</span>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                        $impact = '';
                                        $impactClass = '';
                                        $impactIcon = '';
                                        if ($produit['empreinteCarbone'] > 10) {
                                            $impact = 'Élevé';
                                            $impactClass = 'high-impact';
                                            $impactIcon = 'fas fa-skull-crossbones';
                                        } elseif ($produit['empreinteCarbone'] > 5) {
                                            $impact = 'Moyen';
                                            $impactClass = 'medium-impact';
                                            $impactIcon = 'fas fa-exclamation-triangle';
                                        } else {
                                            $impact = 'Faible';
                                            $impactClass = 'low-impact';
                                            $impactIcon = 'fas fa-leaf';
                                        }
                                        ?>
                                        <span class="impact-badge <?= $impactClass ?>">
                                            <i class="<?= $impactIcon ?>"></i>
                                            <?= $impact ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-action btn-edit" 
                                                    data-id="<?= $produit['idProduit'] ?>"
                                                    data-name="<?= htmlspecialchars($produit['nom']) ?>"
                                                    data-category="<?= htmlspecialchars($produit['categorie']) ?>"
                                                    data-empreinte="<?= $produit['empreinteCarbone'] ?>"
                                                    title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn-action btn-delete" 
                                                    data-id="<?= $produit['idProduit'] ?>"
                                                    data-name="<?= htmlspecialchars($produit['nom']) ?>"
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <button class="btn-action" 
                                                    style="background: linear-gradient(135deg, var(--success-color) 0%, #16a34a 100%);"
                                                    data-id="<?= $produit['idProduit'] ?>"
                                                    title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center;">
                    <div id="paginationInfo"></div>
                    <div>
                        <select id="rowsPerPage" class="form-control" style="width: 120px;">
                            <option value="10">10 lignes</option>
                            <option value="25" selected>25 lignes</option>
                            <option value="50">50 lignes</option>
                            <option value="100">100 lignes</option>
                        </select>
                    </div>
                </div>
            </section>

            <!-- Top Polluants Section -->
            <section class="content-section">
                <div class="section-header">
                    <h2>Top 5 des Produits les Plus Polluants</h2>
                    <button class="btn btn-primary" id="refreshTopBtn">
                        <i class="fas fa-sync-alt"></i>
                        Actualiser
                    </button>
                </div>
                
                <div class="top-pollutants" id="topPollutants">
                    <?php
                    if (!empty($produits)) {
                        usort($produits, function($a, $b) {
                            return $b['empreinteCarbone'] <=> $a['empreinteCarbone'];
                        });
                        $topPolluants = array_slice($produits, 0, 5);
                        
                        foreach ($topPolluants as $index => $produit): 
                            $percentage = ($produit['empreinteCarbone'] / max(array_column($topPolluants, 'empreinteCarbone'))) * 100;
                    ?>
                    <div class="pollutant-item">
                        <div class="pollutant-rank">#<?= $index + 1 ?></div>
                        <div class="pollutant-info">
                            <div class="pollutant-name"><?= htmlspecialchars($produit['nom']) ?></div>
                            <div class="pollutant-category"><?= htmlspecialchars($produit['categorie']) ?></div>
                        </div>
                        <div class="pollutant-stats">
                            <div class="pollutant-value"><?= number_format($produit['empreinteCarbone'], 2) ?> kgCO2</div>
                            <div class="pollutant-bar">
                                <div class="pollutant-bar-fill" style="width: <?= $percentage ?>%"></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; 
                    } else { ?>
                    <div class="no-data">
                        <i class="fas fa-chart-bar"></i>
                        <span>Aucune donnée disponible</span>
                    </div>
                    <?php } ?>
                </div>
            </section>

            <!-- Analytics Section -->
            <section class="content-section">
                <div class="section-header">
                    <h2>Analyse Environnementale</h2>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                    <div style="background: #f8fafc; padding: 20px; border-radius: var(--border-radius);">
                        <h3 style="margin-bottom: 15px; font-size: 16px; color: var(--gray-dark);">
                            <i class="fas fa-chart-pie" style="margin-right: 8px;"></i>
                            Répartition par Impact
                        </h3>
                        <div id="impactChart" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                            <canvas id="impactCanvas" width="200" height="200"></canvas>
                        </div>
                    </div>
                    <div style="background: #f8fafc; padding: 20px; border-radius: var(--border-radius);">
                        <h3 style="margin-bottom: 15px; font-size: 16px; color: var(--gray-dark);">
                            <i class="fas fa-chart-bar" style="margin-right: 8px;"></i>
                            Tendances Mensuelles
                        </h3>
                        <div id="trendChart" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                            <canvas id="trendCanvas" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Modal Add/Edit Product -->
    <div class="modal" id="productModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Nouveau Produit</h3>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>
            <form id="productForm">
                <input type="hidden" id="productId">
                <div class="form-group">
                    <label for="productName">Nom du produit</label>
                    <input type="text" id="productName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="productCategory">Catégorie</label>
                    <select id="productCategory" class="form-control" required>
                        <option value="">Sélectionner une catégorie</option>
                        <option value="Électronique">Électronique</option>
                        <option value="Emballage">Emballage</option>
                        <option value="Textile">Textile</option>
                        <option value="Alimentaire">Alimentaire</option>
                        <option value="Mobilier">Mobilier</option>
                        <option value="Automobile">Automobile</option>
                        <option value="Cosmétique">Cosmétique</option>
                        <option value="Pharmaceutique">Pharmaceutique</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="productFootprint">
                        Empreinte Carbone (kgCO2)
                        <span id="footprintValue" style="float: right; color: var(--gray-medium);">0.00</span>
                    </label>
                    <input type="range" id="productFootprint" class="form-control" min="0" max="50" step="0.1" value="0" required>
                    <div style="display: flex; justify-content: space-between; margin-top: 5px;">
                        <small>Faible (0-5)</small>
                        <small>Moyen (5-10)</small>
                        <small>Élevé (10+)</small>
                    </div>
                </div>
                <div class="form-group">
                    <label for="productDescription">Description</label>
                    <textarea id="productDescription" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="productMaterials">Matériaux principaux</label>
                    <input type="text" id="productMaterials" class="form-control" placeholder="Séparés par des virgules">
                </div>
                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        <i class="fas fa-save"></i>
                        Enregistrer
                    </button>
                    <button type="button" class="btn" id="cancelBtn" style="flex: 1; background: var(--gray-light); color: var(--gray-dark);">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Loader -->
    <div class="loader" id="loader">
        <div class="loader-spinner"></div>
        <div class="loader-text">Chargement...</div>
    </div>

    <!-- Toast -->
    <div class="toast" id="toast">
        <div class="toast-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="toast-message"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Configuration globale
        let currentPage = 1;
        let rowsPerPage = 25;
        let allProducts = <?= json_encode($produits ?? []) ?>;
        let filteredProducts = [...allProducts];

        // DOM Elements
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const rowsPerPageSelect = document.getElementById('rowsPerPage');
        const productsTableBody = document.getElementById('productsTableBody');
        const paginationInfo = document.getElementById('paginationInfo');
        const addProductBtn = document.getElementById('addProductBtn');
        const productModal = document.getElementById('productModal');
        const closeModal = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        const productForm = document.getElementById('productForm');
        const productFootprint = document.getElementById('productFootprint');
        const footprintValue = document.getElementById('footprintValue');
        const loader = document.getElementById('loader');
        const toast = document.getElementById('toast');
        const exportBtn = document.getElementById('exportBtn');
        const refreshTopBtn = document.getElementById('refreshTopBtn');

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            updateTable();
            initCharts();
            animateStats();
        });

        // Recherche en temps réel
        searchInput.addEventListener('input', function(e) {
            filterProducts();
        });

        // Filtre par catégorie
        categoryFilter.addEventListener('change', function() {
            filterProducts();
        });

        // Nombre de lignes par page
        rowsPerPageSelect.addEventListener('change', function() {
            rowsPerPage = parseInt(this.value);
            currentPage = 1;
            updateTable();
        });

        // Filtrage des produits
        function filterProducts() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedCategory = categoryFilter.value;
            
            filteredProducts = allProducts.filter(product => {
                const matchesSearch = product.nom.toLowerCase().includes(searchTerm) ||
                                     product.categorie.toLowerCase().includes(searchTerm);
                const matchesCategory = !selectedCategory || product.categorie === selectedCategory;
                return matchesSearch && matchesCategory;
            });
            
            currentPage = 1;
            updateTable();
        }

        // Mise à jour du tableau
        function updateTable() {
            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            const pageProducts = filteredProducts.slice(start, end);
            
            productsTableBody.innerHTML = '';
            
            if (pageProducts.length === 0) {
                productsTableBody.innerHTML = `
                    <tr>
                        <td colspan="6" class="no-data">
                            <i class="fas fa-inbox"></i>
                            <span>Aucun produit trouvé</span>
                        </td>
                    </tr>
                `;
            } else {
                pageProducts.forEach(product => {
                    const impact = getImpactLevel(product.empreinteCarbone);
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="id-cell">#${product.idProduit}</td>
                        <td class="name-cell">
                            <div class="product-info">
                                <div class="product-name">${escapeHtml(product.nom)}</div>
                                ${product.empreinteCarbone > 15 ? '<i class="fas fa-fire" style="color: #ef4444;" title="Très haute empreinte"></i>' : ''}
                            </div>
                        </td>
                        <td>
                            <span class="category-badge">${escapeHtml(product.categorie)}</span>
                        </td>
                        <td class="carbon-cell">
                            <div class="carbon-value">
                                ${product.empreinteCarbone.toFixed(2)} kgCO2
                            </div>
                            <div class="carbon-meter">
                                <div class="meter-bar">
                                    <div class="meter-fill" style="width: ${Math.min(product.empreinteCarbone / 50 * 100, 100)}%"></div>
                                </div>
                                <span class="meter-value">${(product.empreinteCarbone / 50 * 100).toFixed(1)}%</span>
                            </div>
                        </td>
                        <td>
                            <span class="impact-badge ${impact.class}">
                                <i class="${impact.icon}"></i>
                                ${impact.text}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-action btn-edit" 
                                        data-id="${product.idProduit}"
                                        data-name="${escapeHtml(product.nom)}"
                                        data-category="${escapeHtml(product.categorie)}"
                                        data-empreinte="${product.empreinteCarbone}"
                                        title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-action btn-delete" 
                                        data-id="${product.idProduit}"
                                        data-name="${escapeHtml(product.nom)}"
                                        title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button class="btn-action" 
                                        style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);"
                                        data-id="${product.idProduit}"
                                        title="Voir détails">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </td>
                    `;
                    productsTableBody.appendChild(row);
                });
            }
            
            updatePagination();
            attachRowEvents();
        }

        // Mise à jour de la pagination
        function updatePagination() {
            const totalPages = Math.ceil(filteredProducts.length / rowsPerPage);
            const start = Math.min((currentPage - 1) * rowsPerPage + 1, filteredProducts.length);
            const end = Math.min(currentPage * rowsPerPage, filteredProducts.length);
            
            paginationInfo.innerHTML = `
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="color: var(--gray-dark);">
                        ${start}-${end} sur ${filteredProducts.length} produits
                    </span>
                    <div style="display: flex; gap: 5px;">
                        <button class="btn-action" style="background: var(--gray-light); color: var(--gray-dark);" 
                                ${currentPage === 1 ? 'disabled' : ''} id="prevPage">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <span style="padding: 8px 12px; background: var(--primary-color); color: white; border-radius: 6px;">
                            ${currentPage}
                        </span>
                        <button class="btn-action" style="background: var(--gray-light); color: var(--gray-dark);" 
                                ${currentPage === totalPages || totalPages === 0 ? 'disabled' : ''} id="nextPage">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            `;
            
            document.getElementById('prevPage')?.addEventListener('click', () => {
                if (currentPage > 1) {
                    currentPage--;
                    updateTable();
                }
            });
            
            document.getElementById('nextPage')?.addEventListener('click', () => {
                if (currentPage < totalPages) {
                    currentPage++;
                    updateTable();
                }
            });
        }

        // Attacher les événements aux lignes
        function attachRowEvents() {
            // Boutons d'édition
            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const name = this.dataset.name;
                    const category = this.dataset.category;
                    const empreinte = this.dataset.empreinte;
                    
                    document.getElementById('modalTitle').textContent = 'Modifier Produit';
                    document.getElementById('productId').value = id;
                    document.getElementById('productName').value = name;
                    document.getElementById('productCategory').value = category;
                    document.getElementById('productFootprint').value = empreinte;
                    footprintValue.textContent = parseFloat(empreinte).toFixed(2);
                    
                    showModal();
                });
            });
            
            // Boutons de suppression
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const name = this.dataset.name;
                    
                    if (confirm(`Êtes-vous sûr de vouloir supprimer le produit "${name}" ?`)) {
                        showLoader();
                        // Simulation d'appel API
                        setTimeout(() => {
                            allProducts = allProducts.filter(p => p.idProduit != id);
                            filteredProducts = [...allProducts];
                            updateTable();
                            showToast('Produit supprimé avec succès', 'success');
                            updateStats();
                            hideLoader();
                        }, 1000);
                    }
                });
            });
        }

        // Niveau d'impact
        function getImpactLevel(empreinte) {
            if (empreinte > 10) {
                return { text: 'Élevé', class: 'high-impact', icon: 'fas fa-skull-crossbones' };
            } else if (empreinte > 5) {
                return { text: 'Moyen', class: 'medium-impact', icon: 'fas fa-exclamation-triangle' };
            } else {
                return { text: 'Faible', class: 'low-impact', icon: 'fas fa-leaf' };
            }
        }

        // Gestion du modal
        addProductBtn.addEventListener('click', function() {
            document.getElementById('modalTitle').textContent = 'Nouveau Produit';
            productForm.reset();
            document.getElementById('productId').value = '';
            footprintValue.textContent = '0.00';
            productFootprint.value = 0;
            showModal();
        });

        closeModal.addEventListener('click', hideModal);
        cancelBtn.addEventListener('click', hideModal);

        // Slider d'empreinte carbone
        productFootprint.addEventListener('input', function() {
            footprintValue.textContent = parseFloat(this.value).toFixed(2);
        });

        // Soumission du formulaire
        productForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const id = document.getElementById('productId').value;
            const name = document.getElementById('productName').value;
            const category = document.getElementById('productCategory').value;
            const footprint = parseFloat(document.getElementById('productFootprint').value);
            const description = document.getElementById('productDescription').value;
            const materials = document.getElementById('productMaterials').value;
            
            showLoader();
            
            // Simulation d'appel API
            setTimeout(() => {
                if (id) {
                    // Modification
                    const index = allProducts.findIndex(p => p.idProduit == id);
                    if (index !== -1) {
                        allProducts[index] = {
                            ...allProducts[index],
                            nom: name,
                            categorie: category,
                            empreinteCarbone: footprint
                        };
                    }
                    showToast('Produit modifié avec succès', 'success');
                } else {
                    // Nouveau produit
                    const newId = Math.max(...allProducts.map(p => p.idProduit), 0) + 1;
                    allProducts.unshift({
                        idProduit: newId,
                        nom: name,
                        categorie: category,
                        empreinteCarbone: footprint,
                        description: description,
                        materials: materials.split(',').map(m => m.trim())
                    });
                    showToast('Produit ajouté avec succès', 'success');
                }
                
                filteredProducts = [...allProducts];
                updateTable();
                updateStats();
                updateTopPollutants();
                hideModal();
                hideLoader();
            }, 1500);
        });

        // Mise à jour des statistiques
        function updateStats() {
            const total = allProducts.length;
            const avg = total > 0 ? allProducts.reduce((sum, p) => sum + p.empreinteCarbone, 0) / total : 0;
            const totalFootprint = allProducts.reduce((sum, p) => sum + p.empreinteCarbone, 0);
            const highImpact = allProducts.filter(p => p.empreinteCarbone > 10).length;
            
            document.getElementById('totalProducts').textContent = total;
            document.getElementById('avgFootprint').innerHTML = avg.toFixed(2) + ' <small>kgCO2</small>';
            document.getElementById('totalFootprint').innerHTML = (totalFootprint / 1000).toFixed(2) + ' <small>tCO2</small>';
            document.getElementById('highImpactCount').textContent = highImpact;
            
            animateStats();
        }

        // Mise à jour du top polluants
        function updateTopPollutants() {
            const sorted = [...allProducts].sort((a, b) => b.empreinteCarbone - a.empreinteCarbone);
            const top5 = sorted.slice(0, 5);
            const maxEmpreinte = Math.max(...top5.map(p => p.empreinteCarbone));
            
            const container = document.getElementById('topPollutants');
            container.innerHTML = '';
            
            if (top5.length === 0) {
                container.innerHTML = `
                    <div class="no-data">
                        <i class="fas fa-chart-bar"></i>
                        <span>Aucune donnée disponible</span>
                    </div>
                `;
            } else {
                top5.forEach((product, index) => {
                    const percentage = (product.empreinteCarbone / maxEmpreinte) * 100;
                    const item = document.createElement('div');
                    item.className = 'pollutant-item';
                    item.style.animationDelay = `${index * 0.1}s`;
                    item.innerHTML = `
                        <div class="pollutant-rank">#${index + 1}</div>
                        <div class="pollutant-info">
                            <div class="pollutant-name">${escapeHtml(product.nom)}</div>
                            <div class="pollutant-category">${escapeHtml(product.categorie)}</div>
                        </div>
                        <div class="pollutant-stats">
                            <div class="pollutant-value">${product.empreinteCarbone.toFixed(2)} kgCO2</div>
                            <div class="pollutant-bar">
                                <div class="pollutant-bar-fill" style="width: ${percentage}%"></div>
                            </div>
                        </div>
                    `;
                    container.appendChild(item);
                });
            }
        }

        // Initialisation des graphiques
        function initCharts() {
            // Données pour les graphiques
            const highImpact = allProducts.filter(p => p.empreinteCarbone > 10).length;
            const mediumImpact = allProducts.filter(p => p.empreinteCarbone > 5 && p.empreinteCarbone <= 10).length;
            const lowImpact = allProducts.filter(p => p.empreinteCarbone <= 5).length;
            
            // Graphique circulaire (impact)
            const impactCtx = document.getElementById('impactCanvas').getContext('2d');
            new Chart(impactCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Faible Impact', 'Impact Moyen', 'Haut Impact'],
                    datasets: [{
                        data: [lowImpact, mediumImpact, highImpact],
                        backgroundColor: [
                            '#22c55e',
                            '#f59e0b',
                            '#ef4444'
                        ],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        }
                    },
                    cutout: '70%'
                }
            });
            
            // Graphique de tendances
            const trendCtx = document.getElementById('trendCanvas').getContext('2d');
            const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
            const trends = months.map(() => Math.random() * 100);
            
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Empreinte Carbone (kgCO2)',
                        data: trends,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.05)'
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(0,0,0,0.05)'
                            }
                        }
                    }
                }
            });
        }

        // Animation des statistiques
        function animateStats() {
            document.querySelectorAll('.stat-card').forEach((card, index) => {
                card.style.animation = 'none';
                setTimeout(() => {
                    card.style.animation = `fadeInUp 0.6s ease-out ${index * 0.1}s forwards`;
                }, 10);
            });
        }

        // Fonctions utilitaires
        function showModal() {
            productModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function hideModal() {
            productModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            productForm.reset();
        }

        function showLoader() {
            loader.style.display = 'flex';
        }

        function hideLoader() {
            loader.style.display = 'none';
        }

        function showToast(message, type = 'success') {
            toast.className = `toast toast-${type} show`;
            toast.querySelector('.toast-icon i').className = type === 'success' ? 'fas fa-check-circle' :
                                                           type === 'error' ? 'fas fa-exclamation-circle' :
                                                           'fas fa-info-circle';
            toast.querySelector('.toast-message').textContent = message;
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Tri des colonnes
        document.querySelectorAll('.modern-table th').forEach(header => {
            header.addEventListener('click', function() {
                const table = this.closest('table');
                const headerIndex = Array.prototype.indexOf.call(this.parentElement.children, this);
                const rows = Array.from(table.querySelectorAll('tbody tr:not(.no-data)'));
                
                if (rows.length === 0) return;
                
                // Trier les lignes
                rows.sort((a, b) => {
                    let aValue, bValue;
                    
                    if (headerIndex === 0) {
                        // ID
                        aValue = parseInt(a.children[headerIndex].textContent.replace('#', ''));
                        bValue = parseInt(b.children[headerIndex].textContent.replace('#', ''));
                    } else if (headerIndex === 3) {
                        // Empreinte Carbone
                        aValue = parseFloat(a.children[headerIndex].querySelector('.carbon-value').textContent);
                        bValue = parseFloat(b.children[headerIndex].querySelector('.carbon-value').textContent);
                    } else if (headerIndex === 4) {
                        // Impact
                        aValue = a.children[headerIndex].textContent;
                        bValue = b.children[headerIndex].textContent;
                        const impactOrder = { 'Élevé': 3, 'Moyen': 2, 'Faible': 1 };
                        aValue = impactOrder[aValue] || 0;
                        bValue = impactOrder[bValue] || 0;
                    } else {
                        aValue = a.children[headerIndex].textContent;
                        bValue = b.children[headerIndex].textContent;
                    }
                    
                    const isNumeric = headerIndex === 0 || headerIndex === 3 || headerIndex === 4;
                    if (isNumeric) {
                        return aValue - bValue;
                    } else {
                        return aValue.localeCompare(bValue);
                    }
                });
                
                // Inverser l'ordre si déjà trié
                if (this.classList.contains('sorted-asc')) {
                    rows.reverse();
                    this.classList.remove('sorted-asc');
                    this.classList.add('sorted-desc');
                } else {
                    this.classList.remove('sorted-desc');
                    this.classList.add('sorted-asc');
                }
                
                // Réinitialiser les autres en-têtes
                this.parentElement.querySelectorAll('th').forEach(th => {
                    if (th !== this) {
                        th.classList.remove('sorted-asc', 'sorted-desc');
                    }
                });
                
                // Réorganiser les lignes
                const tbody = table.querySelector('tbody');
                rows.forEach(row => tbody.appendChild(row));
            });
        });

        // Export des données
        exportBtn.addEventListener('click', function() {
            showLoader();
            
            // Simulation d'export
            setTimeout(() => {
                const dataStr = JSON.stringify(allProducts, null, 2);
                const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);
                const exportFileDefaultName = 'ecotrack-produits-'+ new Date().toISOString().split('T')[0] +'.json';
                
                const linkElement = document.createElement('a');
                linkElement.setAttribute('href', dataUri);
                linkElement.setAttribute('download', exportFileDefaultName);
                linkElement.click();
                
                showToast('Données exportées avec succès', 'success');
                hideLoader();
            }, 1000);
        });

        // Actualiser le top polluants
        refreshTopBtn.addEventListener('click', function() {
            this.querySelector('i').classList.add('fa-spin');
            updateTopPollutants();
            
            setTimeout(() => {
                this.querySelector('i').classList.remove('fa-spin');
                showToast('Top polluants actualisé', 'info');
            }, 500);
        });

        // Animation des barres au chargement
        setTimeout(() => {
            document.querySelectorAll('.pollutant-bar-fill').forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 300);
            });
        }, 500);

        // Fermer le modal avec Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && productModal.style.display === 'flex') {
                hideModal();
            }
        });

        // Animation des compteurs
        function animateCounter(element, target, duration = 1000) {
            const start = parseFloat(element.textContent.replace(/[^0-9.]/g, ''));
            const increment = (target - start) / (duration / 16);
            let current = start;
            
            const timer = setInterval(() => {
                current += increment;
                if ((increment > 0 && current >= target) || (increment < 0 && current <= target)) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = current.toFixed(element.textContent.includes('.') ? 2 : 0);
            }, 16);
        }
    </script>
</body>
</html>
