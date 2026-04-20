<!-- components/footer.php -->
<footer class="footer">
    <div class="footer-content">
        <div class="footer-section">
            <h3><i class="fas fa-balance-scale"></i> LegalHelpPortal</h3>
            <p>Democratizing access to justice through technology and empathy.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
        <div class="footer-section">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="chatbot.php">AI Legal Chat</a></li>
                <li><a href="tracker.php">Case Tracker</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>Legal Resources</h4>
            <ul>
                <li><a href="resources.php">Legal Library</a></li>
                <li><a href="guidance.php">Step-by-Step Guides</a></li>
                <li><a href="awareness.php">Awareness Campaigns</a></li>
                <li><a href="#">Pro Bono Directory</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>Emergency Helplines</h4>
            <ul class="helplines">
                <li><i class="fas fa-phone-alt"></i> National Legal Aid: <strong>15100</strong></li>
                <li><i class="fas fa-female"></i> Women Helpline: <strong>1091</strong></li>
                <li><i class="fas fa-child"></i> Child Helpline: <strong>1098</strong></li>
                <li><i class="fas fa-gavel"></i> NALSA: <strong>15100</strong></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2025 Legal Help Portal. Not a substitute for professional legal advice.</p>
    </div>
</footer>

<style>
    .footer {
        background: #0f172a;
        color: #cbd5e1;
        padding: 3rem 2rem 1rem;
        margin-top: 4rem;
    }
    .footer-content {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 2rem;
    }
    .footer-section h3, .footer-section h4 {
        color: white;
        margin-bottom: 1rem;
    }
    .footer-section h3 i {
        color: #3b82f6;
        margin-right: 8px;
    }
    .footer-section p {
        line-height: 1.6;
        margin-bottom: 1rem;
    }
    .footer-section ul {
        list-style: none;
        padding: 0;
    }
    .footer-section ul li {
        margin-bottom: 0.5rem;
    }
    .footer-section ul li a {
        color: #cbd5e1;
        text-decoration: none;
        transition: color 0.2s;
    }
    .footer-section ul li a:hover {
        color: #3b82f6;
    }
    .helplines li {
        font-size: 0.85rem;
        margin-bottom: 0.6rem;
    }
    .helplines li i {
        width: 24px;
        color: #3b82f6;
    }
    .social-links {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }
    .social-links a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: #1e293b;
        border-radius: 50%;
        color: #cbd5e1;
        text-decoration: none;
        transition: all 0.2s;
    }
    .social-links a:hover {
        background: #3b82f6;
        color: white;
        transform: translateY(-2px);
    }
    .footer-bottom {
        text-align: center;
        padding-top: 2rem;
        margin-top: 2rem;
        border-top: 1px solid #1e293b;
        font-size: 0.8rem;
        color: #64748b;
    }
    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
            text-align: center;
        }
        .social-links {
            justify-content: center;
        }
        .helplines li {
            text-align: center;
        }
    }
</style>