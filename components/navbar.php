<!-- components/navbar.php -->
<nav class="navbar">
    <div class="logo">
        <a href="index.php" style="text-decoration:none; color:inherit;">
            <i class="fas fa-balance-scale"></i> LegalHelpPortal
        </a>
    </div>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="chatbot.php">AI Chat</a></li>
        <li><a href="guidance.php">Guidance</a></li>
        <li><a href="tracker.php">Tracker</a></li>
        <li><a href="resources.php">Resources</a></li>
        <li><a href="awareness.php">Awareness</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
            <li><a href="dashboard.php"><i class="fas fa-user"></i> Dashboard</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        <?php else: ?>
            <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            <li><a href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
        <?php endif; ?>
    </ul>
</nav>

<style>
    .navbar {
        background: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        position: sticky;
        top: 0;
        z-index: 100;
    }
    .logo {
        font-size: 1.6rem;
        font-weight: 700;
        color: #1e3a8a;
    }
    .logo i {
        color: #2563eb;
        margin-right: 8px;
    }
    .nav-links {
        display: flex;
        gap: 1.5rem;
        list-style: none;
        margin: 0;
        padding: 0;
        flex-wrap: wrap;
    }
    .nav-links a {
        text-decoration: none;
        color: #2d3e50;
        font-weight: 500;
        transition: 0.2s;
    }
    .nav-links a:hover, .nav-links a.active {
        color: #2563eb;
    }
    @media (max-width: 768px) {
        .navbar {
            flex-direction: column;
            gap: 1rem;
        }
        .nav-links {
            justify-content: center;
        }
    }
</style>