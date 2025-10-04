<?php
require 'config.php';

// Get current user IP
$user_ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM urls WHERE id = ? AND ip_address = ?");
    $stmt->execute([$id, $user_ip]);
    header("Location: dashboard.php");
    exit;
}

// Fetch all links created by this IP
$stmt = $pdo->prepare("SELECT * FROM urls WHERE ip_address = ? ORDER BY created_at DESC");
$stmt->execute([$user_ip]);
$links = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Dashboard - URL Shortener</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
        --dark-blue: #1a365d;
        --orange: #f66b0e;
        --white: #ffffff;
        --light-gray: #f8f9fa;
        --dark-blue-light: #2c5282;
        --gray-200: #e2e8f0;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, var(--dark-blue) 0%, var(--dark-blue-light) 100%);
        min-height: 100vh;
        margin: 0;
        padding: 0;
        color: var(--white);
    }
    
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
    }
    
    .dashboard-header {
        text-align: center;
        margin-bottom: 2.5rem;
        padding: 2rem 0;
    }
    
    .dashboard-title {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, var(--orange) 0%, #ff8c42 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .dashboard-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }
    
    .stat-card {
        background: var(--white);
        border-radius: 20px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
    }
    
    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        color: var(--dark-blue);
    }
    
    .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: var(--dark-blue);
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        font-size: 0.9rem;
        color: #64748b;
        font-weight: 600;
    }
    
    .dashboard-actions {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-bottom: 2.5rem;
        flex-wrap: wrap;
    }
    
    .btn-create {
        background: linear-gradient(135deg, var(--orange) 0%, #ff8c42 100%);
        border: none;
        padding: 12px 28px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(246, 107, 14, 0.4);
    }
    
    .btn-refresh {
        background: var(--white);
        color: var(--dark-blue);
        border: 2px solid var(--white);
        padding: 12px 28px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .btn-refresh:hover {
        background: transparent;
        color: var(--white);
        transform: translateY(-2px);
    }
    
    .links-container {
        background: var(--white);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        padding: 2rem;
        overflow: hidden;
    }
    
    .links-header {
        color: var(--dark-blue);
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
    }
    
    .empty-icon {
        font-size: 4rem;
        color: var(--gray-200);
        margin-bottom: 1.5rem;
    }
    
    .empty-text {
        font-size: 1.2rem;
        color: #64748b;
        margin-bottom: 1.5rem;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .empty-link {
        color: var(--orange);
        font-weight: 600;
        text-decoration: none;
    }
    
    .empty-link:hover {
        text-decoration: underline;
    }
    
    .links-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .links-table th {
        background: linear-gradient(135deg, var(--dark-blue) 0%, var(--dark-blue-light) 100%);
        color: var(--white);
        font-weight: 600;
        padding: 1rem;
        text-align: left;
        position: sticky;
        top: 0;
    }
    
    .links-table td {
        padding: 1.2rem 1rem;
        border-bottom: 1px solid var(--gray-200);
        vertical-align: middle;
    }
    
    .links-table tr:last-child td {
        border-bottom: none;
    }
    
    .links-table tr:hover {
        background: rgba(246, 107, 14, 0.05);
    }
    
    .short-url-cell {
        font-weight: 600;
        color: var(--orange);
        cursor: pointer;
        transition: color 0.2s ease;
    }
    
    .short-url-cell:hover {
        color: #ff8c42;
        text-decoration: underline;
    }
    
    .original-url-cell {
        color: #4a5568;
        font-size: 0.9rem;
        max-width: 300px;
        word-break: break-all;
    }
    
    .clicks-cell {
        font-weight: 700;
        color: var(--dark-blue);
        font-size: 1.1rem;
    }
    
    .date-cell {
        color: #64748b;
        font-size: 0.9rem;
    }
    
    .action-cell {
        text-align: right;
    }
    
    .btn-delete {
        background: #ef4444;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-delete:hover {
        background: #dc2626;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }
    
    .copy-icon {
        margin-left: 8px;
        color: var(--dark-blue);
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    
    .copy-icon:hover {
        transform: scale(1.2);
        color: var(--orange);
    }
    
    @media (max-width: 768px) {
        .container {
            padding: 1rem;
        }
        
        .dashboard-title {
            font-size: 2rem;
        }
        
        .stats-cards {
            grid-template-columns: 1fr;
        }
        
        .dashboard-actions {
            flex-direction: column;
            align-items: center;
        }
        
        .btn-create,
        .btn-refresh {
            width: 100%;
            max-width: 300px;
        }
        
        .links-header {
            flex-direction: column;
            text-align: center;
        }
        
        .original-url-cell {
            max-width: 200px;
        }
        
        .action-cell {
            text-align: center;
        }
    }
    
    /* Loading animation for refresh */
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: var(--white);
        animation: spin 1s ease-in-out infinite;
        margin-right: 8px;
        display: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="dashboard-header">
      <h1 class="dashboard-title"><i class="fas fa-chart-line"></i> My URL Dashboard</h1>
      <p class="dashboard-subtitle">Manage all your shortened URLs in one place</p>
    </div>
    
    <!-- Stats Cards -->
    <div class="stats-cards">
      <div class="stat-card">
        <div class="stat-icon">
          <i class="fas fa-link"></i>
        </div>
        <div class="stat-number"><?php echo count($links); ?></div>
        <div class="stat-label">Total Links</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <i class="fas fa-mouse-pointer"></i>
        </div>
        <div class="stat-number"><?php echo array_sum(array_column($links, 'clicks')); ?></div>
        <div class="stat-label">Total Clicks</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-number">
          <?php 
          $total_links = count($links);
          $total_clicks = array_sum(array_column($links, 'clicks'));
          echo $total_links > 0 ? round($total_clicks / $total_links, 1) : 0;
          ?>
        </div>
        <div class="stat-label">Avg. Clicks/Link</div>
      </div>
    </div>
    
    <!-- Dashboard Actions -->
    <div class="dashboard-actions">
      <a href="index.php" class="btn btn-create">
        <i class="fas fa-plus me-2"></i> Create New Link
      </a>
      <button class="btn btn-refresh" onclick="location.reload()">
        <span class="loading-spinner" id="refreshSpinner"></span>
        <span id="refreshText">Refresh Data</span>
      </button>
    </div>
    
    <!-- Links Table -->
    <div class="links-container">
      <div class="links-header">
        <span>My Shortened URLs</span>
        <span><?php echo count($links); ?> links</span>
      </div>
      
      <?php if (count($links) > 0): ?>
        <div class="table-responsive">
          <table class="links-table">
            <thead>
              <tr>
                <th>Short URL</th>
                <th>Original URL</th>
                <th>Clicks</th>
                <th>Created At</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($links as $link): ?>
                <tr>
                  <td>
                    <span class="short-url-cell" onclick="copyToClipboard('<?php echo $_SERVER['HTTP_HOST'] . '/shortener/' . htmlspecialchars($link['short_code']); ?>')">
                      <?php echo $_SERVER['HTTP_HOST'] . '/shortener/' . htmlspecialchars($link['short_code']); ?>
                    </span>
                    <i class="fas fa-copy copy-icon" onclick="copyToClipboard('<?php echo $_SERVER['HTTP_HOST'] . '/' . htmlspecialchars($link['short_code']); ?>')"></i>
                  </td>
                  <td class="original-url-cell">
                    <?php echo htmlspecialchars($link['original_url']); ?>
                  </td>
                  <td class="clicks-cell">
                    <?php echo $link['clicks']; ?>
                  </td>
                  <td class="date-cell">
                    <?php echo date("M j, Y", strtotime($link['created_at'])); ?><br>
                    <small><?php echo date("g:i A", strtotime($link['created_at'])); ?></small>
                  </td>
                  <td class="action-cell">
                    <a href="dashboard.php?delete=<?php echo $link['id']; ?>" class="btn btn-delete"
                       onclick="return confirm('Are you sure you want to delete this link? This action cannot be undone.')">
                      <i class="fas fa-trash me-1"></i> Delete
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="empty-state">
          <div class="empty-icon">
            <i class="fas fa-link"></i>
          </div>
          <p class="empty-text">You haven't created any shortened URLs yet.</p>
          <a href="index.php" class="empty-link">
            <i class="fas fa-plus me-2"></i> Create Your First Link
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <script>
    function copyToClipboard(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        
        // Show visual feedback
        const originalText = document.querySelector('.dashboard-title').textContent;
        document.querySelector('.dashboard-title').textContent = '✅ Copied to clipboard!';
        setTimeout(() => {
            document.querySelector('.dashboard-title').textContent = originalText;
        }, 2000);
    }
    
    // Add loading animation to refresh button
    document.querySelector('.btn-refresh').addEventListener('click', function() {
        const spinner = document.getElementById('refreshSpinner');
        const text = document.getElementById('refreshText');
        spinner.style.display = 'inline-block';
        text.textContent = 'Refreshing...';
    });
  </script>
</body>
</html>