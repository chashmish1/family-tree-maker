<?php
// Get the base directory path for proper URL generation
$base = rtrim(dirname($_SERVER['PHP_SELF']), '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Build and preserve your family history with our easy-to-use Family Tree Builder. Create beautiful family trees, connect generations, and share your heritage.">
    <title>Family Tree Builder - Preserve Your Family History</title>
    <link rel="stylesheet" href="<?php echo $base; ?>/assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-landing">
        <div class="container">
            <a href="<?php echo $base; ?>/index.php" class="navbar-brand">Family Tree Builder</a>
            <div class="navbar-menu">
                <a href="<?php echo $base; ?>/auth/login.php" class="btn btn-secondary">Login</a>
                <a href="<?php echo $base; ?>/auth/register.php" class="btn btn-primary">Get Started</a>
            </div>
        </div>
    </nav>
    
    <main>
        <section class="hero">
            <div class="container">
                <h1>Preserve Your Family History</h1>
                <p class="hero-subtitle">Build beautiful family trees and connect generations with our simple, intuitive platform</p>
                <div class="hero-actions">
                    <a href="<?php echo $base; ?>/auth/register.php" class="btn btn-primary btn-large">Start Building Free</a>
                    <a href="<?php echo $base; ?>/auth/login.php" class="btn btn-secondary btn-large">Sign In</a>
                </div>
            </div>
        </section>
        
        <section class="features">
            <div class="container">
                <h2>Why Choose Family Tree Builder?</h2>
                <div class="feature-grid">
                    <div class="feature-card">
                        <div class="feature-icon">👨‍👩‍👧‍👦</div>
                        <h3>Easy to Use</h3>
                        <p>No technical knowledge required. Add family members and build your tree in minutes.</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">🌳</div>
                        <h3>Visual Family Trees</h3>
                        <p>See your family connections come to life with beautiful, interactive tree visualizations.</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">🔒</div>
                        <h3>Secure & Private</h3>
                        <p>Your family data is protected with industry-standard security measures.</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">📱</div>
                        <h3>Works Everywhere</h3>
                        <p>Access your family trees from any device - desktop, tablet, or mobile.</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">🖨️</div>
                        <h3>Print & Share</h3>
                        <p>Export and print your family trees to share with relatives.</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">💾</div>
                        <h3>Unlimited Trees</h3>
                        <p>Create as many family trees as you need for different branches of your family.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="cta">
            <div class="container">
                <h2>Start Preserving Your Family Legacy Today</h2>
                <p>Join thousands of families documenting their heritage</p>
                <a href="<?php echo $base; ?>/auth/register.php" class="btn btn-primary btn-large">Create Free Account</a>
            </div>
        </section>
    </main>
    
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Family Tree Builder. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
