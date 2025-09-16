<?php
require_once 'config.php';

$articles = getResources('article');
$media = getResources('media');
$organizations = getResources('organization');
$tools = getResources('tool');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resources - Mindful Guidance</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>



 <!-- Header/Navigation -->
 <header>
        <div class="container">
            <div class="logo">
                <h1><a href="index.html">Mindful<span>Guidance And Counseling</span></a></h1>
            </div>
            <nav>
                <ul>
                    <li><a href="health.html" class="active">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="resources.php">Resources</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="appointments.PHP">appointment</a></li>
                </ul>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>
    <!-- Same header as before -->
    
    <!-- Resources Banner -->
    <section class="page-banner">
        <div class="container">
            <h2>Helpful Resources</h2>
            <p>Tools, articles, and links to support your mental health journey</p>
        </div>
    </section>
    
    <!-- Resources Content -->
    <section class="resources-content">
        <div class="container">
            <div class="resources-grid">
                <div class="resource-category">
                    <h3><i class="fas fa-book"></i> Self-Help Articles</h3>
                    <div class="article-list">
                        <?php foreach ($articles as $article): ?>
                        <div class="article">
                            <h4><?= $article['title'] ?></h4>
                            <p><?= $article['description'] ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="resource-category">
                    <h3><i class="fas fa-headphones"></i> Recommended Media</h3>
                    <div class="media-list">
                        <?php foreach ($media as $item): ?>
                        <div class="media-item">
                            <h4><?= $item['title'] ?></h4>
                            <p><?= $item['description'] ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="resource-category">
                    <h3><i class="fas fa-globe-americas"></i> Community Resources</h3>
                    <div class="org-list">
                        <?php foreach ($organizations as $org): ?>
                        <div class="org">
                            <h4><a href="<?= $org['url'] ?>" target="_blank"><?= $org['title'] ?></a></h4>
                            <p><?= $org['description'] ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="resource-category">
                    <h3><i class="fas fa-file-pdf"></i> Worksheets & Tools</h3>
                    <div class="tools-list">
                        <?php foreach ($tools as $tool): ?>
                        <div class="tool">
                            <h4><a href="<?= $tool['file_path'] ?>" download><?= $tool['title'] ?></a></h4>
                            <p><?= $tool['description'] ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="faq-section">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <div class="faq-list">
                    <div class="faq-item">
                        <button class="faq-question">How do I know if I need counseling?<i class="fas fa-chevron-down"></i></button>
                        <div class="faq-answer">
                            <p>Counseling can be helpful for anyone experiencing emotional distress, relationship difficulties, major life transitions, or simply wanting personal growth. Common signs you might benefit include persistent sadness or anxiety, trouble functioning in daily life, relationship conflicts, or feeling "stuck."</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">What can I expect in my first session?<i class="fas fa-chevron-down"></i></button>
                        <div class="faq-answer">
                            <p>The first session is primarily an assessment where your therapist will ask about your concerns, history, and goals. You'll also discuss confidentiality, treatment approaches, and what to expect moving forward. It's normal to feel nervous - your therapist will guide you through the process.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">How long does therapy typically last?<i class="fas fa-chevron-down"></i></button>
                        <div class="faq-answer">
                            <p>The duration varies depending on your needs and goals. Some people benefit from short-term therapy (6-12 sessions) for specific issues, while others engage in longer-term work for deeper concerns. Your therapist will regularly check in about progress.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Same footer as before -->
    
    <script src="js/script.js"></script>
    <script>
        // FAQ functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const answer = question.nextElementSibling;
                const icon = question.querySelector('i');
                
                answer.classList.toggle('active');
                icon.classList.toggle('fa-chevron-up');
                icon.classList.toggle('fa-chevron-down');
            });
        });
    </script>
</body>
</html>