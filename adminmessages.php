<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$unread = isset($_GET['unread']) ? true : false;
$messages = $unread ? getContactMessages(true) : getContactMessages();

// Mark message as read if viewing single message
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    markMessageAsRead($id);
    $message = $conn->query("SELECT * FROM contacts WHERE id = $id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Messages | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Add the same styles from appointments.php plus these additional ones */
        
        .message-container {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 1.5rem;
        }
        .message-list {
            background-color: var(--white);
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            max-height: 80vh;
            overflow-y: auto;
        }
        .message-item {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: var(--transition);
        }
        .message-item:hover {
            background-color: rgba(74, 111, 165, 0.05);
        }
        .message-item.unread {
            background-color: rgba(74, 111, 165, 0.1);
            font-weight: 600;
        }
        .message-item .subject {
            margin-bottom: 0.5rem;
        }
        .message-item .meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            color: var(--text-light);
        }
        .message-detail {
            background-color: var(--white);
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
        }
        .message-header {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        .message-header h2 {
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }
        .message-header .meta {
            display: flex;
            justify-content: space-between;
            color: var(--text-light);
        }
        .message-content {
            line-height: 1.6;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: var(--primary-color);
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar (same as index.php) -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><?= SITE_NAME ?></h2>
                <p>Admin Dashboard</p>
            </div>
            <nav class="sidebar-menu">
                <ul>
                    <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="appointments.php"><i class="fas fa-calendar-check"></i> Appointments</a></li>
                    <li><a href="messages.php" class="active"><i class="fas fa-envelope"></i> Messages</a></li>
                    <li><a href="resources.php"><i class="fas fa-book"></i> Resources</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="content-header">
                <h1>Manage Messages</h1>
                <div class="status-filter">
                    <a href="messages.php" class="<?= !$unread ? 'active' : '' ?>">All Messages</a>
                    <a href="messages.php?unread=true" class="<?= $unread ? 'active' : '' ?>">Unread Messages</a>
                </div>
            </div>
            
            <?php if (isset($_GET['id'])): ?>
                <a href="messages.php<?= $unread ? '?unread=true' : '' ?>" class="back-link"><i class="fas fa-arrow-left"></i> Back to messages</a>
                
                <div class="message-detail">
                    <div class="message-header">
                        <h2><?= $message['subject'] ?></h2>
                        <div class="meta">
                            <span><?= $message['name'] ?> &lt;<?= $message['email'] ?>&gt;</span>
                            <span><?= date('M j, Y g:i a', strtotime($message['created_at'])) ?></span>
                        </div>
                    </div>
                    <div class="message-content">
                        <p><?= nl2br($message['message']) ?></p>
                    </div>
                </div>
            <?php else: ?>
                <div class="message-container">
                    <div class="message-list">
                        <?php if (count($messages) > 0): ?>
                            <?php foreach ($messages as $msg): ?>
                                <a href="messages.php?id=<?= $msg['id'] ?><?= $unread ? '&unread=true' : '' ?>" class="message-item <?= !$msg['is_read'] ? 'unread' : '' ?>">
                                    <div class="subject"><?= $msg['subject'] ?></div>
                                    <div class="meta">
                                        <span><?= $msg['name'] ?></span>
                                        <span><?= date('M j', strtotime($msg['created_at'])) ?></span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-data" style="padding: 2rem; text-align: center;">
                                <p>No messages found.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="message-detail" style="display: flex; align-items: center; justify-content: center;">
                        <div style="text-align: center; color: var(--text-light);">
                            <i class="fas fa-envelope-open-text" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                            <p>Select a message to view</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>