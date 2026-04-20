<!-- about.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Legal Help Portal</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div id="navbar-placeholder"></div>
    <main class="container">
        <section class="about-hero">
            <h1>About Legal Help Portal</h1>
            <p>Democratizing access to justice through technology and empathy.</p>
        </section>
        <section class="about-content">
            <div class="mission">
                <i class="fas fa-balance-scale"></i>
                <h2>Our Mission</h2>
                <p>We believe that legal information should be free, accessible, and understandable. Our platform bridges the gap between citizens and the complex legal system using AI and curated resources.</p>
            </div>
            <div class="team">
                <h2>Who We Serve</h2>
                <div class="team-grid">
                    <div class="team-card"><i class="fas fa-user-tie"></i> <h3>Individuals</h3><p>Know your rights</p></div>
                    <div class="team-card"><i class="fas fa-chalkboard-user"></i> <h3>Students</h3><p>Learn legal basics</p></div>
                    <div class="team-card"><i class="fas fa-hand-holding-heart"></i> <h3>NGOs</h3><p>Support communities</p></div>
                </div>
            </div>
        </section>
    </main>
    <div id="footer-placeholder"></div>
    <script src="js/main.js"></script>
    <script>
        fetch('components/navbar.html').then(res=>res.text()).then(data=>document.getElementById('navbar-placeholder').innerHTML=data);
        fetch('components/footer.html').then(res=>res.text()).then(data=>document.getElementById('footer-placeholder').innerHTML=data);
    </script>
</body>
</html>