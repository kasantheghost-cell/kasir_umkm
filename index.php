<?php
session_start();

// Check authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir UMKM</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        /* Custom styles untuk tampilan baru */
        :root {
            --primary-color: #6366f1;
            --secondary-color: #8b5cf6;
            --accent-color: #ec4899;
            --dark-color: #1e293b;
            --light-color: #f8fafc;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #3b82f6;
        }
        
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #eef2f7 100%);
            color: var(--dark-color);
            margin: 0;
            padding: 0;
        }
        
        /* Sidebar Navigation */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            z-index: 1000;
            transition: all 0.3s;
            overflow-y: auto;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-header {
            padding: 25px 20px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }
        
        .sidebar-header i {
            font-size: 28px;
            color: white;
        }
        
        .sidebar-header span {
            font-weight: 700;
            font-size: 1.2rem;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu li {
            list-style: none;
            margin: 5px 0;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.3s;
            gap: 12px;
            position: relative;
        }
        
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(99, 102, 241, 0.15);
            color: white;
        }
        
        .sidebar-menu a.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: var(--primary-color);
            border-radius: 0 4px 4px 0;
        }
        
        .sidebar-menu i {
            font-size: 20px;
            width: 24px;
            text-align: center;
        }
        
        .sidebar-user {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px;
            background: rgba(15, 23, 42, 0.5);
            color: white;
            display: flex;
            flex-direction: column;
            gap: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.3);
        }
        
        .btn-logout {
            background: linear-gradient(90deg, var(--danger-color), #f97316);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
            font-weight: 600;
            box-shadow: 0 4px 8px rgba(239, 68, 68, 0.2);
        }
        
        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(239, 68, 68, 0.3);
        }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 25px;
            transition: all 0.3s;
        }
        
        .page-header {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 25px;
            border-left: 5px solid var(--primary-color);
        }
        
        .page-header h2 {
            margin: 0 0 8px 0;
            color: var(--dark-color);
            font-weight: 700;
            font-size: 1.8rem;
        }
        
        .page-header p {
            margin: 0;
            color: #64748b;
            font-size: 1.1rem;
        }
        
        /* Dashboard Cards */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .dashboard-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 25px;
            transition: all 0.3s;
            overflow: hidden;
            position: relative;
        }
        
        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
            border-radius: 0 0 0 100px;
            z-index: 0;
        }
        
        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        
        .card-title {
            margin: 0;
            font-size: 1.2rem;
            color: var(--dark-color);
            font-weight: 600;
        }
        
        .card-badge {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.2);
        }
        
        /* Stat Cards */
        .stat-card {
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
            z-index: 1;
        }
        
        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon.revenue {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        
        .stat-icon.transaction {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }
        
        .stat-icon.product {
            background: linear-gradient(135deg, var(--warning-color), #d97706);
            color: white;
        }
        
        .stat-icon.customer {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
        }
        
        .stat-info h3 {
            margin: 0 0 5px 0;
            font-size: 28px;
            color: var(--dark-color);
            font-weight: 700;
        }
        
        .stat-info p {
            margin: 0;
            color: #64748b;
            font-size: 16px;
        }
        
        /* Form Styles */
        .form-section {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 25px;
            border-top: 5px solid var(--primary-color);
        }
        
        .form-section h3 {
            margin-top: 0;
            margin-bottom: 20px;
            color: var(--dark-color);
            font-weight: 600;
            font-size: 1.3rem;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f5f9;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-color);
            font-size: 15px;
        }
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #f8fafc;
        }
        
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: var(--primary-color);
            outline: none;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        
        /* Button Styles */
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(99, 102, 241, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(90deg, var(--success-color), #059669);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        
        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(16, 185, 129, 0.4);
        }
        
        .btn-danger {
            background: linear-gradient(90deg, var(--danger-color), #dc2626);
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }
        
        .btn-danger:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(239, 68, 68, 0.4);
        }
        
        .btn-block {
            display: flex;
            width: 100%;
        }
        
        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 25px;
            background: linear-gradient(90deg, #f8fafc, #e2e8f0);
            border-bottom: 2px solid #e2e8f0;
        }
        
        .table-header h3 {
            margin: 0;
            color: var(--dark-color);
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .table-controls {
            display: flex;
            gap: 12px;
        }
        
        .table-controls input {
            padding: 10px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            background-color: white;
            transition: all 0.3s;
        }
        
        .table-controls input:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th, .data-table td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .data-table th {
            background-color: #f8fafc;
            font-weight: 600;
            color: var(--dark-color);
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .data-table tr:hover {
            background-color: #f8fafc;
        }
        
        /* POS Layout */
        .pos-layout {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 25px;
        }
        
        .products-section {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 25px;
        }
        
        .search-bar {
            margin-bottom: 25px;
        }
        
        .search-bar input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            background-color: #f8fafc;
            transition: all 0.3s;
        }
        
        .search-bar input:focus {
            border-color: var(--primary-color);
            outline: none;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 20px;
        }
        
        .product-card {
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background-color: white;
        }
        
        .product-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.15);
            transform: translateY(-5px);
        }
        
        .product-card.selected {
            border-color: var(--primary-color);
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.2);
        }
        
        .product-image {
            width: 70px;
            height: 70px;
            margin: 0 auto 15px;
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 28px;
        }
        
        .product-name {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--dark-color);
            font-size: 16px;
        }
        
        .product-price {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 18px;
        }
        
        .cart-section {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 25px;
            display: flex;
            flex-direction: column;
            height: fit-content;
            border-top: 5px solid var(--primary-color);
        }
        
        .customer-select {
            margin-bottom: 20px;
        }
        
        .customer-select label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .customer-select select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            background-color: #f8fafc;
            transition: all 0.3s;
        }
        
        .customer-select select:focus {
            border-color: var(--primary-color);
            outline: none;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        
        .cart-items {
            flex-grow: 1;
            margin-bottom: 25px;
            max-height: 300px;
            overflow-y: auto;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .cart-item-info {
            flex-grow: 1;
        }
        
        .cart-item-name {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 5px;
        }
        
        .cart-item-price {
            color: #64748b;
            font-size: 14px;
        }
        
        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 2px solid #e2e8f0;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            color: var(--dark-color);
        }
        
        .quantity-btn:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background-color: rgba(99, 102, 241, 0.1);
        }
        
        .cart-summary {
            margin-top: auto;
            padding-top: 20px;
            border-top: 2px solid #f1f5f9;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 16px;
        }
        
        .summary-row.total {
            font-weight: 700;
            font-size: 20px;
            color: var(--primary-color);
            padding-top: 10px;
            border-top: 1px dashed #e2e8f0;
        }
        
        .payment-section {
            margin-top: 20px;
        }
        
        .payment-section label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .payment-section input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            background-color: #f8fafc;
            transition: all 0.3s;
        }
        
        .payment-section input:focus {
            border-color: var(--primary-color);
            outline: none;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        
        .change-display {
            margin-top: 20px;
            padding: 15px;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.1));
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid var(--success-color);
        }
        
        .change-display .label {
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .change-display .amount {
            font-weight: 700;
            color: var(--success-color);
            font-size: 18px;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
            }
            
            .sidebar-header span, .sidebar-menu span, .sidebar-user span {
                display: none;
            }
            
            .main-content {
                margin-left: 80px;
            }
            
            .pos-layout {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Mobile menu toggle */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }
        
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
        }
        
        /* Loading state */
        .loading-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px;
            color: #64748b;
        }
        
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f1f5f9;
            border-top: 4px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 15px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Empty cart state */
        .empty-cart {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            color: #64748b;
        }
        
        .empty-cart i {
            font-size: 60px;
            color: #cbd5e1;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <button class="menu-toggle" id="menuToggle">
        <i class="bi bi-list"></i>
    </button>
    
    <!-- Sidebar Navigation -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i class="bi bi-cart3"></i>
            <span>Aplikasi Kasir</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="nav-link active" data-page="dashboard"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a></li>
            <li><a href="#" class="nav-link" data-page="kasir"><i class="bi bi-cash-stack"></i><span>Kasir</span></a></li>
            <li><a href="#" class="nav-link" data-page="stok"><i class="bi bi-box-seam"></i><span>Stok Barang</span></a></li>
            <li><a href="#" class="nav-link" data-page="pelanggan"><i class="bi bi-people"></i><span>Pelanggan</span></a></li>
            <li><a href="#" class="nav-link" data-page="riwayat"><i class="bi bi-clock-history"></i><span>Riwayat</span></a></li>
        </ul>
        <div class="sidebar-user">
            <div class="user-info">
                <div class="user-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>
                <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </div>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- ==========================================
             HALAMAN DASHBOARD
             ========================================== -->
        <div id="dashboardPage" class="page active">
            <div class="page-header">
                <h2>Dashboard</h2>
                <p>Selamat datang kembali, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</p>
            </div>

            <div class="dashboard-grid">
                <!-- Stat Cards -->
                <div class="dashboard-card">
                    <div class="stat-card">
                        <div class="stat-icon revenue">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="revenueToday">Rp 0</h3>
                            <p>Pendapatan Hari Ini</p>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="stat-card">
                        <div class="stat-icon transaction">
                            <i class="bi bi-receipt"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="transactionCount">0</h3>
                            <p>Transaksi Hari Ini</p>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="stat-card">
                        <div class="stat-icon product">
                            <i class="bi bi-box"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="productCount">0</h3>
                            <p>Total Produk</p>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="stat-card">
                        <div class="stat-icon customer">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="stat-info">
                            <h3 id="customerCount">0</h3>
                            <p>Total Pelanggan</p>
                        </div>
                    </div>
                </div>

                <!-- Chart Section -->
                <div class="dashboard-card" style="grid-column: span 2;">
                    <div class="card-header">
                        <h3 class="card-title">Penjualan 7 Hari Terakhir</h3>
                        <div class="card-badge">Grafik</div>
                    </div>
                    <div class="chart-container">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3 class="card-title">Transaksi Terbaru</h3>
                        <div class="card-badge">Hari Ini</div>
                    </div>
                    <div class="transactions-list" id="recentTransactionsList">
                        <div class="loading-state">
                            <div class="loading-spinner"></div>
                            <p>Memuat data...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ==========================================
             HALAMAN KASIR
             ========================================== -->
        <div id="kasirPage" class="page">
            <div class="page-header">
                <h2>Point of Sale</h2>
                <p>Pilih produk dan lakukan transaksi penjualan</p>
            </div>
            
            <div class="pos-layout">
                <!-- Products Section -->
                <div class="products-section">
                    <div class="search-bar">
                        <input type="text" id="searchProduct" placeholder=" Cari produk...">
                    </div>
                    <div class="products-grid" id="productsGrid">
                        <!-- Products akan dimuat di sini -->
                    </div>
                </div>

                <!-- Cart Section -->
                <div class="cart-section">
                    <div class="customer-select">
                        <label>Pilih Pelanggan:</label>
                        <select id="customerSelect">
                            <option value="1">Pelanggan Umum</option>
                        </select>
                    </div>

                    <div class="cart-items" id="cartItems">
                        <div class="empty-cart">
                            <i class="bi bi-cart2"></i>
                            <p>Keranjang Kosong</p>
                        </div>
                    </div>

                    <div class="cart-summary">
                        <div class="summary-row">
                            <span>Total Items:</span>
                            <span id="totalItems">0</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span id="totalPrice">Rp 0</span>
                        </div>
                    </div>

                    <div class="payment-section">
                        <label>Jumlah Bayar:</label>
                        <input type="number" id="paymentAmount" placeholder="0" min="0">
                    </div>

                    <div class="change-display" id="changeDisplay" style="display: none;">
                        <div class="label">Kembalian:</div>
                        <div class="amount" id="changeAmount">Rp 0</div>
                    </div>

                    <button class="btn btn-primary btn-block" id="btnCheckout" disabled>
                        <i class="bi bi-credit-card"></i> Bayar
                    </button>
                </div>
            </div>
        </div>

        <!-- ==========================================
             HALAMAN MANAJEMEN STOK
             ========================================== -->
        <div id="stokPage" class="page">
            <div class="page-header">
                <h2>Manajemen Stok</h2>
                <p>Kelola data produk dan stok barang</p>
            </div>
            
            <div class="form-section">
                <h3>Tambah Produk Baru</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Produk *</label>
                        <input type="text" id="namaProduk" placeholder="Masukkan nama produk">
                    </div>
                    <div class="form-group">
                        <label>Harga *</label>
                        <input type="number" id="hargaProduk" placeholder="0" min="0">
                    </div>
                    <div class="form-group">
                        <label>Stok Awal *</label>
                        <input type="number" id="stokProduk" placeholder="0" min="0">
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" id="kategoriProduk" placeholder="Contoh: Minuman, Makanan">
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea id="deskripsiProduk" placeholder="Deskripsi produk (opsional)"></textarea>
                </div>
                <button class="btn btn-primary" id="btnAddProduct">
                    <i class="bi bi-plus-circle"></i> Tambah Produk
                </button>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h3>Daftar Produk</h3>
                    <div class="table-controls">
                        <input type="text" id="searchProductTable" placeholder="Cari produk...">
                    </div>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok Saat Ini</th>
                            <th>Status Stok</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="productTableBody">
                        <tr><td colspan="6" class="text-center">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ==========================================
             HALAMAN MANAJEMEN PELANGGAN
             ========================================== -->
        <div id="pelangganPage" class="page">
            <div class="page-header">
                <h2>Manajemen Pelanggan</h2>
                <p>Kelola data pelanggan</p>
            </div>
            
            <div class="form-section">
                <h3>Tambah Pelanggan Baru</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Pelanggan *</label>
                        <input type="text" id="namaPelanggan" placeholder="Masukkan nama pelanggan">
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="text" id="noTelepon" placeholder="08xxxxxxxxxx">
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea id="alamatPelanggan" placeholder="Alamat lengkap (opsional)"></textarea>
                </div>
                <button class="btn btn-primary" id="btnAddCustomer">
                    <i class="bi bi-person-plus"></i> Tambah Pelanggan
                </button>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h3>Daftar Pelanggan</h3>
                    <div class="table-controls">
                        <input type="text" id="searchCustomerTable" placeholder=" Cari pelanggan...">
                    </div>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Pelanggan</th>
                            <th>Nomor Telepon</th>
                            <th>Alamat</th>
                            <th>Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="customerTableBody">
                        <tr><td colspan="5" class="text-center">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ==========================================
             HALAMAN RIWAYAT TRANSAKSI
             ========================================== -->
        <div id="riwayatPage" class="page">
            <div class="page-header">
                <h2>Riwayat Transaksi</h2>
                <p>Riwayat transaksi penjualan</p>
            </div>
            
            <div class="table-container">
                <div class="table-header">
                    <h3>Riwayat Transaksi Penjualan</h3>
                    <div class="table-controls">
                        <input type="date" id="filterDate">
                        <button class="btn btn-sm btn-primary" onclick="filterByDate()">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                    </div>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No. Nota</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="salesHistoryBody">
                        <tr><td colspan="5" class="text-center">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Receipt Print Template (Hidden) -->
    <div id="receiptTemplate" style="display: none;">
        <!-- Template will be populated by JavaScript -->
    </div>

    <!-- JavaScript Files -->
    <script>
        // Mobile menu toggle
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="app.js"></script>
    <script src="stok-manager.js"></script>
    <script src="customer-manager.js"></script>
    <script src="dashboard.js"></script>
    <script src="receipt.js"></script>
</body>
</html>