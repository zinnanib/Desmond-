<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$type = isset($_GET['type']) ? $_GET['type'] : null;
$resources = getResources($type);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (addResource($_POST)) {
        $_SESSION['success'] = 'Resource added successfully';
        redirect('resources.php');
    } else {
        $_SESSION['error'] = 'Failed to add resource';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Resources | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Add the same styles from appointments.php plus these additional ones */
        
        .resource-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .resource-types {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .resource-types a {
            padding: 0.5rem 1rem;
            border-radius: 5px;
            text-decoration: none;
            color: var(--text-color);
            background-color: var(--light-color);
        }
        .resource-types a.active {
            background-color: var(--primary-color);
            color: var(--white);
        }
        .resource-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        .resource-card {
            background-color: var(--white);
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            transition: var(--transition);
        }
        .resource-card:hover {
            transform: translateY(-5px);
        }
        .resource-card h3 {
            margin-bottom: 0.5rem;
            color: var(--secondary-color);
        }
        .resource-card p {
            margin-bottom: 1rem;
            color: var(--text-light);
        }
        .resource-actions {
            display: flex;
            gap: 0.5rem;
        }
        .add-resource-form {
            background-color: var(--white);
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            margin-top: 2rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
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
                    <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                    <li><a href="resources.php" class="active"><i class="fas fa-book"></i> Resources</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="content-header">
                <h1>Manage Resources</h1>
            </div>
            
            <div class="resource-container">
                <div class="resource-types">
                    <a href="resources.php" class="<?= !$type ? 'active' : '' ?>">All Resources</a>
                    <a href="resources.php?type=article" class="<?= $type == 'article' ? 'active' : '' ?>">Articles</a>
                    <a href="resources.php?type=media" class="<?= $type == 'media' ? 'active' : '' ?>">Media</a>
                    <a href="resources.php?type=organization" class="<?= $type == 'organization' ? 'active' : '' ?>">Organizations</a>
                    <a href="resources.php?type=tool" class="<?= $type == 'tool' ? 'active' : '' ?>">Tools</a>
                </div>
                
                <div class="resource-grid">
                    <?php if (count($resources) > 0): ?>
                        <?php foreach ($resources as $resource): ?>
                            <div class="resource-card">
                                <h3><?= $resource['title'] ?></h3>
                                <p><?= $resource['description'] ?></p>
                                <div class="resource-actions">
                                    <a href="#" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="#" class="btn btn-danger btn-sm">Delete</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-data" style="grid-column: 1 / -1; text-align: center; padding: 2rem;">
                            <p>No resources found.</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="add-resource-form">
                    <h2>Add New Resource</h2>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" id="title" name="title" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="type">Type</label>
                            <select id="type" name="type" required>
                                <option value="">Select a type</option>
                                <option value="article">Article</option>
                                <option value="media">Media</option>
                                <option value="organization">Organization</option>
                                <option value="tool">Tool</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="file">File (optional)</label>
                            <input type="file" id="file" name="file">
                        </div>
                        <div class="form-group">
                            <label for="url">URL (optional)</label>
                            <input type="url" id="url" name="url">
                        </div>
                        <button type="submit" class="btn btn-primary">Add Resource</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>