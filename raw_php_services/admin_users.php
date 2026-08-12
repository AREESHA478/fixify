<?php
/**
 * Admin Users Management Dashboard
 * 
 * Requirements:
 * 1. RBAC (Admin only)
 * 2. Fetch all users (id, name, email, role, created_at)
 * 3. Separate sections (Customers vs Providers)
 * 4. PDO prepared statements
 * 5. Order by latest registration first
 */

session_start();
require_once 'db_connection.php';

// 1. Role-Based Access Control (RBAC)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Optionally redirect: header('Location: /login.php');
    die("<div style='font-family:sans-serif; text-align:center; margin-top:100px;'><h1>403 Forbidden</h1><p>Access Denied: Only users with the <strong>admin</strong> role can access this page.</p></div>");
}

// 2. SQL Queries & Data Fetching (PDO)
try {
    // Fetch Customers
    $sql_customers = "SELECT id, name, email, role, created_at 
                      FROM users 
                      WHERE role = 'customer' 
                      ORDER BY created_at DESC";
    $stmt_customers = $pdo->prepare($sql_customers);
    $stmt_customers->execute();
    $customers = $stmt_customers->fetchAll();

    // Fetch Service Providers
    $sql_providers = "SELECT id, name, email, role, created_at 
                      FROM users 
                      WHERE role = 'service_provider' 
                      ORDER BY created_at DESC";
    $stmt_providers = $pdo->prepare($sql_providers);
    $stmt_providers->execute();
    $providers = $stmt_providers->fetchAll();

    // Stats for summary cards
    $total_users = count($customers) + count($providers);
    $total_customers = count($customers);
    $total_providers = count($providers);

} catch (\PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - User Management | MAZDOOR</title>
    <!-- Google Fonts & FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #D4A017;
            --primary-dark: #B8860B;
            --secondary: #1e293b;
            --bg-page: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --success: #10b981;
            --info: #3b82f6;
            --radius: 12px;
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-page); color: var(--text-main); line-height: 1.6; }

        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }

        /* HEADER */
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .logo { font-weight: 800; font-size: 1.5rem; color: var(--secondary); display: flex; align-items: center; gap: 8px; }
        .logo i { color: var(--primary); }
        .user-profile { display: flex; align-items: center; gap: 12px; }
        .badge { padding: 4px 10px; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
        .badge-admin { background: #fee2e2; color: #ef4444; }

        /* STATS */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: var(--bg-card); padding: 24px; border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--border-color); display: flex; align-items: center; gap: 20px; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .icon-users { background: #dbeafe; color: #3b82f6; }
        .icon-cust { background: #dcfce7; color: #10b981; }
        .icon-prov { background: #fef3c7; color: #d97706; }
        .stat-content h3 { font-size: 1.8rem; font-weight: 700; margin-bottom: 2px; }
        .stat-content p { color: var(--text-muted); font-size: 0.875rem; font-weight: 500; }

        /* SECTIONS */
        .section-header { margin: 40px 0 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--border-color); padding-bottom: 12px; }
        .section-header i { color: var(--primary); font-size: 1.4rem; }
        .section-header h2 { font-size: 1.4rem; font-weight: 700; color: var(--secondary); }

        .data-table-container { background: var(--bg-card); border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--border-color); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        thead { background: #f8fafc; }
        th { padding: 16px; font-weight: 600; font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid var(--border-color); }
        td { padding: 18px 16px; border-bottom: 1px solid var(--border-color); font-size: 0.95rem; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #fafbfc; }

        .role-pill { font-size: 0.75rem; padding: 4px 10px; border-radius: 9999px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; }
        .role-customer { background: #dcfce7; color: #166534; }
        .role-provider { background: #fef3c7; color: #92400e; }

        .date-cell { color: var(--text-muted); font-size: 0.875rem; font-weight: 500; }
        .empty-state { padding: 60px; text-align: center; color: var(--text-muted); }
        .empty-state i { font-size: 3rem; margin-bottom: 15px; display: block; opacity: 0.3; }

        /* USER NAME STYLE */
        .user-name { font-weight: 600; color: var(--secondary); }
        .user-email { color: var(--text-muted); font-size: 0.85rem; margin-top: 2px; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <div class="logo">
            <i class="fa-solid fa-screwdriver-wrench"></i> 
            MAZDOOR <span style="font-weight:300; color:var(--text-muted);">Admin Panel</span>
        </div>
        <div class="user-profile">
            <span class="badge badge-admin">Administrator Access</span>
            <img src="https://ui-avatars.com/api/?name=Admin&background=B8860B&color=fff" style="width:38px; height:38px; border-radius:10px; border:2px solid var(--primary);" alt="Admin">
        </div>
    </header>

    <!-- Summary Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon icon-users"><i class="fa-solid fa-users"></i></div>
            <div class="stat-content">
                <h3><?= number_format($total_users) ?></h3>
                <p>Total Registered Users</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-cust"><i class="fa-solid fa-user-check"></i></div>
            <div class="stat-content">
                <h3><?= number_format($total_customers) ?></h3>
                <p>Active Customers</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-prov"><i class="fa-solid fa-certificate"></i></div>
            <div class="stat-content">
                <h3><?= number_format($total_providers) ?></h3>
                <p>Service Providers</p>
            </div>
        </div>
    </div>

    <!-- Customers Section -->
    <div class="section-header">
        <i class="fa-solid fa-user-group"></i>
        <h2>List of Customers</h2>
    </div>
    <div class="data-table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>User Information</th>
                    <th style="width: 200px;">Role Status</th>
                    <th style="width: 200px;">Registration Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($customers)): ?>
                    <tr>
                        <td colspan="4" class="empty-state">
                            <i class="fa-solid fa-user-slash"></i>
                            No customers registered yet.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($customers as $row): ?>
                        <tr>
                            <td><span style="color:var(--text-muted);">#</span><?= $row['id'] ?></td>
                            <td>
                                <div class="user-name"><?= htmlspecialchars($row['name']) ?></div>
                                <div class="user-email"><?= htmlspecialchars($row['email']) ?></div>
                            </td>
                            <td>
                                <span class="role-pill role-customer">
                                    <i class="fa-solid fa-circle" style="font-size:0.4rem;"></i>
                                    CUSTOMER
                                </span>
                            </td>
                            <td class="date-cell">
                                <i class="fa-regular fa-calendar-check" style="margin-right:5px; opacity:0.6;"></i>
                                <?= date('M d, Y', strtotime($row['created_at'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Service Providers Section -->
    <div class="section-header">
        <i class="fa-solid fa-user-tie"></i>
        <h2>List of Service Providers</h2>
    </div>
    <div class="data-table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Provider Information</th>
                    <th style="width: 200px;">Role Status</th>
                    <th style="width: 200px;">Registration Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($providers)): ?>
                    <tr>
                        <td colspan="4" class="empty-state">
                            <i class="fa-solid fa-user-tie" style="opacity:0.2;"></i>
                            No service providers registered yet.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($providers as $row): ?>
                        <tr>
                            <td><span style="color:var(--text-muted);">#</span><?= $row['id'] ?></td>
                            <td>
                                <div class="user-name"><?= htmlspecialchars($row['name']) ?></div>
                                <div class="user-email"><?= htmlspecialchars($row['email']) ?></div>
                            </td>
                            <td>
                                <span class="role-pill role-provider">
                                    <i class="fa-solid fa-star" style="font-size:0.6rem;"></i>
                                    PROVIDER
                                </span>
                            </td>
                            <td class="date-cell">
                                <i class="fa-regular fa-id-card" style="margin-right:5px; opacity:0.6;"></i>
                                <?= date('M d, Y', strtotime($row['created_at'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
