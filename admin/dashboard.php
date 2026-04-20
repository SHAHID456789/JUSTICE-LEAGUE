<?php
require_once 'db.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
$user_role = $_SESSION['user_role'];

// Get user statistics with error handling
$stats = [];

// Get saved cases count
$saved_cases_result = $conn->query("SELECT COUNT(*) as count FROM user_saved_cases WHERE user_id = $user_id");
$stats['saved_cases'] = $saved_cases_result ? $saved_cases_result->fetch_assoc()['count'] : 0;

// Get chat count
$chat_count_result = $conn->query("SELECT COUNT(*) as count FROM chat_history WHERE user_id = $user_id AND is_bot = 0");
$stats['chat_count'] = $chat_count_result ? $chat_count_result->fetch_assoc()['count'] : 0;

// Get recent activity
$recent_activity = [];
$activity_result = $conn->query("SELECT * FROM activity_logs WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5");
if ($activity_result && $activity_result->num_rows > 0) {
    while ($row = $activity_result->fetch_assoc()) {
        $recent_activity[] = $row;
    }
}

// Get saved cases
$saved_cases = [];
$saved_result = $conn->query("SELECT * FROM user_saved_cases WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5");
if ($saved_result && $saved_result->num_rows > 0) {
    while ($row = $saved_result->fetch_assoc()) {
        $saved_cases[] = $row;
    }
}

// Get recent chats
$recent_chats = [];
$chats_result = $conn->query("SELECT * FROM chat_history WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5");
if ($chats_result && $chats_result->num_rows > 0) {
    while ($row = $chats_result->fetch_assoc()) {
        $recent_chats[] = $row;
    }
}

// Get user's tracked cases
$user_cases = [];
$cases_result = $conn->query("SELECT * FROM cases WHERE user_id = $user_id OR user_id IS NULL ORDER BY last_updated DESC LIMIT 5");
if ($cases_result && $cases_result->num_rows > 0) {
    while ($row = $cases_result->fetch_assoc()) {
        $user_cases[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Legal Help Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
            color: #1e293b;
        }

        /* Dashboard Container */
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Welcome Header */
        .welcome-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 24px;
            padding: 2rem;
            color: white;
            margin-bottom: 2rem;
        }

        .welcome-header h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .welcome-header p {
            opacity: 0.95;
            margin-bottom: 1.5rem;
        }

        /* Quick Actions */
        .quick-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-primary {
            background: white;
            color: #667eea;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .btn-secondary {
            background: rgba(255,255,255,0.2);
            color: white;
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #667eea;
        }

        .stat-info h3 {
            font-size: 2rem;
            margin: 0;
            color: #1e293b;
        }

        .stat-info p {
            margin: 0;
            color: #64748b;
            font-size: 0.9rem;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 1.5rem;
        }

        .dashboard-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .dashboard-card h3 {
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #1e293b;
        }

        .dashboard-card h3 i {
            color: #667eea;
        }

        /* Activity Items */
        .activity-item, .case-item, .chat-item {
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .activity-item:last-child, .case-item:last-child, .chat-item:last-child {
            border-bottom: none;
        }

        .activity-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .activity-time {
            font-size: 0.75rem;
            color: #94a3b8;
        }

        .activity-details {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 0.25rem;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-success {
            background: #dcfce7;
            color: #16a34a;
        }

        .badge-warning {
            background: #fef3c7;
            color: #d97706;
        }

        .badge-info {
            background: #dbeafe;
            color: #2563eb;
        }

        .badge-danger {
            background: #fee2e2;
            color: #dc2626;
        }

        /* Case Status */
        .case-status {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .status-pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-hearing {
            background: #dbeafe;
            color: #2563eb;
        }

        .status-resolved {
            background: #dcfce7;
            color: #16a34a;
        }

        .status-progress {
            background: #e0e7ff;
            color: #4338ca;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Text Utilities */
        .text-muted {
            color: #64748b;
        }

        .text-sm {
            font-size: 0.875rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1rem;
            }
            
            .welcome-header h1 {
                font-size: 1.5rem;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'components/navbar.php'; ?>
    
    <div class="dashboard-container">
        <div class="welcome-header">
            <h1><i class="fas fa-tachometer-alt"></i> Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>
            <p>Your legal journey starts here. Track cases, get AI assistance, and stay informed about your legal matters.</p>
            <div class="quick-actions">
                <a href="chatbot.php" class="btn btn-primary"><i class="fas fa-comments"></i> Ask Legal AI</a>
                <a href="tracker.php" class="btn btn-secondary"><i class="fas fa-search"></i> Track Case</a>
                <a href="resources.php" class="btn btn-secondary"><i class="fas fa-book"></i> Browse Resources</a>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-gavel"></i></div>
                <div class="stat-info">
                    <h3><?php echo $stats['saved_cases']; ?></h3>
                    <p>Saved Cases</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-comments"></i></div>
                <div class="stat-info">
                    <h3><?php echo $stats['chat_count']; ?></h3>
                    <p>AI Conversations</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar"></i></div>
                <div class="stat-info">
                    <h3>24/7</h3>
                    <p>Support Available</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="stat-info">
                    <h3><?php echo $user_role === 'admin' ? 'Admin' : 'Verified'; ?></h3>
                    <p>Account Status</p>
                </div>
            </div>
        </div>
        
        <div class="dashboard-grid">
            <!-- Recent Activity -->
            <div class="dashboard-card">
                <h3><i class="fas fa-history"></i> Recent Activity</h3>
                <?php if(empty($recent_activity)): ?>
                    <div class="empty-state">
                        <i class="fas fa-clock"></i>
                        <p>No recent activity yet</p>
                        <p class="text-sm">Start using the portal to see your activity here</p>
                    </div>
                <?php else: ?>
                    <?php foreach($recent_activity as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-title">
                                <?php echo ucfirst(htmlspecialchars($activity['action'])); ?>
                                <span class="activity-time"><?php echo date('M d, Y h:i A', strtotime($activity['created_at'])); ?></span>
                            </div>
                            <div class="activity-details">
                                <?php echo htmlspecialchars($activity['details']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <!-- Tracked Cases -->
            <div class="dashboard-card">
                <h3><i class="fas fa-gavel"></i> Your Cases</h3>
                <?php if(empty($user_cases)): ?>
                    <div class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>No cases tracked yet</p>
                        <a href="tracker.php" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">Track Your First Case</a>
                    </div>
                <?php else: ?>
                    <?php foreach($user_cases as $case): ?>
                        <div class="case-item">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                                <strong><?php echo htmlspecialchars($case['case_id']); ?></strong>
                                <span class="case-status status-<?php echo strtolower(str_replace(' ', '-', $case['status'])); ?>">
                                    <?php echo htmlspecialchars($case['status']); ?>
                                </span>
                            </div>
                            <div class="text-sm text-muted"><?php echo htmlspecialchars($case['case_title']); ?></div>
                            <div class="text-sm text-muted">Court: <?php echo htmlspecialchars($case['court']); ?></div>
                            <?php if($case['next_hearing']): ?>
                                <div class="text-sm text-muted">Next Hearing: <?php echo date('M d, Y', strtotime($case['next_hearing'])); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <!-- Saved Cases -->
            <div class="dashboard-card">
                <h3><i class="fas fa-bookmark"></i> Saved Cases</h3>
                <?php if(empty($saved_cases)): ?>
                    <div class="empty-state">
                        <i class="fas fa-bookmark"></i>
                        <p>No saved cases yet</p>
                        <p class="text-sm">Save cases while tracking to access them quickly</p>
                    </div>
                <?php else: ?>
                    <?php foreach($saved_cases as $saved): ?>
                        <div class="case-item">
                            <strong>Case ID: <?php echo htmlspecialchars($saved['case_id']); ?></strong>
                            <?php if($saved['notes']): ?>
                                <div class="text-sm text-muted">Notes: <?php echo htmlspecialchars($saved['notes']); ?></div>
                            <?php endif; ?>
                            <div class="activity-time">Saved on <?php echo date('M d, Y', strtotime($saved['created_at'])); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <!-- Recent AI Chats -->
            <div class="dashboard-card">
                <h3><i class="fas fa-robot"></i> Recent AI Conversations</h3>
                <?php if(empty($recent_chats)): ?>
                    <div class="empty-state">
                        <i class="fas fa-comment-dots"></i>
                        <p>No conversations yet</p>
                        <a href="chatbot.php" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">Start Chatting with AI</a>
                    </div>
                <?php else: ?>
                    <?php foreach($recent_chats as $chat): ?>
                        <div class="chat-item">
                            <div style="display: flex; gap: 0.5rem; align-items: flex-start;">
                                <i class="fas <?php echo $chat['is_bot'] ? 'fa-robot' : 'fa-user'; ?>" style="color: #667eea; margin-top: 0.25rem;"></i>
                                <div style="flex: 1;">
                                    <div class="text-sm">
                                        <?php echo htmlspecialchars(substr($chat['message'], 0, 100)); ?>
                                        <?php if(strlen($chat['message']) > 100) echo '...'; ?>
                                    </div>
                                    <div class="activity-time"><?php echo date('M d, Y h:i A', strtotime($chat['created_at'])); ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include 'components/footer.php'; ?>
    
    <script>
        // Simple script to handle any interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Dashboard loaded successfully');
        });
    </script>
</body>
</html>