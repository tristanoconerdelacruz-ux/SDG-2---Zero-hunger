<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HarvestHope Tech - SDG 2.1 Zero Hunger Platform</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-orange: #f39c12;
            --primary-green: #27ae60;
            --dark: #2c3e50;
            --light: #ecf0f1;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            line-height: 1.7; 
            color: var(--dark);
            overflow-x: hidden;
        }
        
        /* Navigation */
        nav { 
            background: rgba(255,255,255,0.95); 
            backdrop-filter: blur(10px); 
            position: fixed; 
            top: 0; 
            width: 100%; 
            z-index: 1000; 
            box-shadow: var(--shadow);
            padding: 1rem 0;
        }
        .nav-container { 
            max-width: 1200px; 
            margin: 0 auto; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 0 2rem;
        }
        .logo { font-size: 1.8rem; font-weight: bold; color: var(--primary-orange); }
        .nav-links { display: flex; list-style: none; gap: 2rem; }
        .nav-links a { color: var(--dark); text-decoration: none; font-weight: 500; transition: color 0.3s; }
        .nav-links a:hover { color: var(--primary-orange); }
        
        /* Hero */
        .hero { 
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--primary-green) 100%), 
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="0.5" fill="white" opacity="0.05"/></pattern></defs><rect width="1200" height="800" fill="url(%23grain)"/></svg>');
            background-blend-mode: overlay;
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            text-align: center; 
            color: white; 
            position: relative;
        }
        .hero-content h1 { 
            font-size: clamp(2.5rem, 5vw, 4.5rem); 
            margin-bottom: 1rem; 
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .hero-subtitle { 
            font-size: 1.3rem; 
            margin-bottom: 2rem; 
            opacity: 0.95;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }
        .hero p { 
            font-size: 1.2rem; 
            max-width: 700px; 
            margin: 0 auto 2rem; 
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }
        .cta-buttons { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
        .btn { 
            padding: 1rem 2rem; 
            border: none; 
            border-radius: 50px; 
            font-size: 1.1rem; 
            font-weight: 600; 
            text-decoration: none; 
            display: inline-block; 
            transition: all 0.3s ease; 
            cursor: pointer;
        }
        .btn-primary { background: var(--white); color: var(--primary-orange); }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: var(--shadow); }
        .btn-secondary { background: transparent; color: white; border: 2px solid white; }
        .btn-secondary:hover { background: white; color: var(--primary-orange); }
        
        /* Sections */
        .section { padding: 5rem 0; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; }
        .section-title { 
            text-align: center; 
            font-size: 2.5rem; 
            color: var(--primary-orange); 
            margin-bottom: 3rem; 
            position: relative;
        }
        .section-title::after { 
            content: ''; 
            position: absolute; 
            bottom: -10px; 
            left: 50%; 
            transform: translateX(-50%); 
            width: 80px; 
            height: 4px; 
            background: var(--primary-green);
        }
        
        /* Proposal */
        .proposal-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; }
        .proposal-card { 
            background: white; 
            padding: 2.5rem; 
            border-radius: 20px; 
            box-shadow: var(--shadow); 
            text-align: center; 
            transition: transform 0.3s;
        }
        .proposal-card:hover { transform: translateY(-10px); }
        .proposal-icon { font-size: 3.5rem; color: var(--primary-orange); margin-bottom: 1.5rem; }
        
        /* Tech Solution */
        .tech-solution { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            color: white; 
            text-align: center;
        }
        .tech-solution .container { position: relative; }
        .tech-solution .section-title { color: white; }
        .tech-features { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
            gap: 2rem; 
            margin-top: 3rem;
        }
        .tech-feature { 
            background: rgba(255,255,255,0.1); 
            padding: 2rem; 
            border-radius: 15px; 
            backdrop-filter: blur(10px);
        }
        
        /* Solutions */
        .solutions { background: #f8f9fa; }
        .solution-item { 
            display: flex; 
            gap: 2rem; 
            margin-bottom: 3rem; 
            padding: 2rem; 
            background: white; 
            border-radius: 15px; 
            box-shadow: var(--shadow); 
            transition: transform 0.3s;
        }
        .solution-item:hover { transform: translateX(10px); }
        .solution-icon { font-size: 3rem; color: var(--primary-green); min-width: 80px; }
        .solution-content h3 { color: var(--primary-orange); margin-bottom: 1rem; }
        
        /* Impact Stats */
        .stats { background: linear-gradient(135deg, var(--primary-orange), var(--primary-green)); color: white; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; text-align: center; }
        .stat-number { font-size: 3.5rem; font-weight: bold; display: block; }
        .stat-label { font-size: 1.1rem; opacity: 0.9; }
        
        /* Donate Section */
        .donate { text-align: center; background: var(--dark); color: white; }
        .donation-tier { 
            display: inline-block; 
            background: rgba(255,255,255,0.1); 
            padding: 2rem; 
            margin: 1rem; 
            border-radius: 15px; 
            min-width: 200px; 
            backdrop-filter: blur(10px);
        }
        .tier-amount { font-size: 2.5rem; font-weight: bold; color: var(--primary-orange); }
        
        /* Footer */
        footer { background: var(--dark); color: white; text-align: center; padding: 3rem 0 1rem; }
        .social-links { display: flex; justify-content: center; gap: 1rem; margin: 2rem 0; }
        .social-links a { color: white; font-size: 1.5rem; transition: color 0.3s; }
        .social-links a:hover { color: var(--primary-orange); }
        
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .cta-buttons { flex-direction: column; align-items: center; }
            .solution-item { flex-direction: column; text-align: center; }
            .tech-features { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <div class="logo">
                <i class="fas fa-laptop-code"></i> HarvestHope Tech
            </div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#proposal">Proposal</a></li>
                <li><a href="#tech">Technology</a></li>
                <li><a href="#solutions">Solutions</a></li>
                <li><a href="#donate">Donate</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>SDG Goal 2 | Target 2.1</h1>
            <div class="hero-subtitle">End Hunger by 2030</div>
            <p>Technology + Charity Platform: Connecting donors, farmers, and families to end hunger through SDG 2.1</p>
            <div class="cta-buttons">
                <a href="#tech" class="btn btn-primary">Our Tech Solution</a>
                <a href="#proposal" class="btn btn-secondary">View Proposal</a>
            </div>
        </div>
    </section>

    <!-- Tech Solution Section -->
    <section id="tech" class="section tech-solution">
        <div class="container">
            <h2 class="section-title">Technology-Driven Charity Solution</h2>
            <p style="font-size: 1.2rem; max-width: 900px; margin: 0 auto 4rem; opacity: 0.95;">
                This solution aims to end hunger by using technology and charity to support people in need. 
                Our online platform/mobile app connects donors with local farmers, food banks, and families, 
                while sharing nutrition education and promoting sustainable agriculture.
            </p>
            <div class="tech-features">
                <div class="tech-feature">
                    <i class="fas fa-mobile-alt" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                    <h3>Mobile-First Platform</h3>
                    <p>Real-time donations, farmer connections, family aid tracking via intuitive mobile app</p>
                </div>
                <div class="tech-feature">
                    <i class="fas fa-map-marker-alt" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                    <h3>Geo-Targeted Aid</h3>
                    <p>AI matching connects donors to nearest food banks, farmers, and families in need</p>
                </div>
                <div class="tech-feature">
                    <i class="fas fa-chart-line" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                    <h3>Impact Dashboard</h3>
                    <p>Live transparency: see meals delivered, farmers supported, sustainability metrics</p>
                </div>
                <div class="tech-feature">
                    <i class="fas fa-seedling" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                    <h3>Sustainable Tech</h3>
                    <p>Blockchain-tracked funds ensure 100% transparency and proper fund allocation</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Proposal Section -->
    <section id="proposal" class="section">
        <div class="container">
            <h2 class="section-title">SDG 2.1 Proposal - End Hunger</h2>
            <div class="proposal-grid">
                <div class="proposal-card">
                    <div class="proposal-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Tech Donation Platform</h3>
                    <p>Develop mobile app connecting 100K donors to 50K families and 10K farmers within 12 months</p>
                </div>
                <div class="proposal-card">
                    <div class="proposal-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3>Daily Meal Delivery</h3>
                    <p>1 million meals delivered annually through geo-targeted donor-farmer-family network</p>
                </div>
                <div class="proposal-card">
                    <div class="proposal-icon">
                        <i class="fas fa-tractor"></i>
                    </div>
                    <h3>Farmer Support Network</h3>
                    <p>Digital marketplace guaranteeing 500 small farmers minimum ₱50K/month income</p>
                </div>
                <div class="proposal-card">
                    <div class="proposal-icon">
                        <i class="fas fa-apple-alt"></i>
                    </div>
                    <h3>Nutrition Education App</h3>
                    <p>Reach 200K users with daily nutrition tips, recipes, sustainable farming tutorials</p>
                </div>
                <div class="proposal-card">
                    <div class="proposal-icon">
                        <i class="fas fa-recycle"></i>
                    </div>
                    <h3>Food Waste App</h3>
                    <p>Rescue platform connecting restaurants/supermarkets to 100 food banks daily</p>
                </div>
                <div class="proposal-card">
                    <div class="proposal-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Real-Time Impact Tracking</h3>
                    <p>Live dashboard showing donor impact: meals served, farmers supported, CO2 saved</p>
                </div>
                <div class="proposal-card">
                    <div class="proposal-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Community Hubs</h3>
                    <p>50 tech-enabled food distribution centers with charging stations and WiFi</p>
                </div>
                <div class="proposal-card">
                    <div class="proposal-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Blockchain Transparency</h3>
                    <p>100% fund traceability from donor to beneficiary with smart contract verification</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Solutions Section -->
    <section id="solutions" class="section solutions">
        <div class="container">
            <h2 class="section-title">How Our Platform Works</h2>
            <div class="solution-item">
                <div class="solution-icon">
                    <i class="fas fa-donate"></i>
                </div>
                <div class="solution-content">
                    <h3>1. Donors Contribute</h3>
                    <p>Simple one-tap donations via app. Choose specific impact: "Feed 5 children" or "Support 1 farmer month"</p>
                </div>
            </div>
            <div class="solution-item">
                <div class="solution-icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <div class="solution-content">
                    <h3>2. Farmers Connected</h3>
                    <p>Local farmers receive guaranteed orders and payments. Platform handles logistics and quality control</p>
                </div>
            </div>
            <div class="solution-item">
                <div class="solution-icon">
                    <i class="fas fa-home"></i>
                </div>
                <div class="solution-content">
                    <h3>3. Families Receive Aid</h3>
                    <p>Families register and receive fresh food packages weekly. Nutrition tracking via app</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Stats -->
    <section class="section stats">
        <div class="container">
            <h2 class="section-title" style="color: white; margin-bottom: 2rem;">Projected SDG 2.1 Impact</h2>
            <div class="stats-grid">
                <div>
                    <span class="stat-number">1M</span>
                    <div class="stat-label">Meals Delivered</div>
                </div>
                <div>
                    <span class="stat-number">50K</span>
                    <div class="stat-label">Families Served</div>
                </div>
                <div>
                    <span class="stat-number">10K</span>
                    <div class="stat-label">Farmers Connected</div>
                </div>
                <div>
                    <span class="stat-number">₱100M</span>
                    <div class="stat-label">Funds Raised</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Donate Section -->
    <section id="donate" class="section donate">
        <div class="container">
            <h2 class="section-title" style="color: white;">Support SDG 2.1</h2>
            <div style="max-width: 900px; margin: 0 auto;">
                <div class="donation-tier">
                    <div class="tier-amount">₱250</div>
                    <div>5 Meals Delivered</div>
                </div>
                <div class="donation-tier">
                    <div class="tier-amount">₱1,000</div>
                    <div>1 Farmer Week</div>
                </div>
                <div class="donation-tier">
                    <div class="tier-amount">₱5,000</div>
                    <div>Family Month</div>
                </div>
                <div class="donation-tier">
                    <div class="tier-amount">₱25,000</div>
                    <div>App Development</div>
                </div>
            </div>
            <a href="#" class="btn btn-primary" style="margin-top: 3rem; font-size: 1.3rem;">LAUNCH PLATFORM →</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <h3><i class="fas fa-laptop-code"></i> HarvestHope Tech</h3>
            <p>SDG Goal 2 | Target 2.1: End hunger through technology + charity platform | Olongapo City, Philippines</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-github"></i></a>
            </div>
            <p style="margin-top: 2rem; opacity: 0.8;">© 2026 HarvestHope Tech Foundation | Proposal for SDG 2.1 Zero Hunger</p>
        </div>
    </footer>
</body>
</html>