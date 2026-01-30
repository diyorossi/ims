<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }} - Modern Image Management</title>
        
        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Styles -->
        <link href="{{ asset('css/app.css') }}" rel="stylesheet">
        
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                overflow-x: hidden;
            }
            
            .hero-section {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
                position: relative;
            }
            
            .floating-shapes {
                position: absolute;
                width: 100%;
                height: 100%;
                overflow: hidden;
                z-index: 0;
            }
            
            .shape {
                position: absolute;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 50%;
                animation: float 20s infinite ease-in-out;
            }
            
            .shape:nth-child(1) {
                width: 80px;
                height: 80px;
                top: 10%;
                left: 10%;
                animation-delay: 0s;
            }
            
            .shape:nth-child(2) {
                width: 120px;
                height: 120px;
                top: 60%;
                left: 80%;
                animation-delay: 2s;
            }
            
            .shape:nth-child(3) {
                width: 60px;
                height: 60px;
                top: 80%;
                left: 20%;
                animation-delay: 4s;
            }
            
            .shape:nth-child(4) {
                width: 100px;
                height: 100px;
                top: 20%;
                left: 70%;
                animation-delay: 1s;
            }
            
            @keyframes float {
                0%, 100% {
                    transform: translateY(0) rotate(0deg);
                }
                50% {
                    transform: translateY(-30px) rotate(180deg);
                }
            }
            
            .hero-content {
                max-width: 1200px;
                width: 100%;
                background: white;
                border-radius: 2rem;
                padding: 3rem;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                position: relative;
                z-index: 1;
                animation: fadeInUp 1s ease;
            }
            
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .top-bar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 3rem;
                flex-wrap: wrap;
                gap: 1rem;
            }
            
            .logo {
                font-size: 2rem;
                font-weight: 800;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            
            .auth-links {
                display: flex;
                gap: 1rem;
            }
            
            .btn {
                padding: 0.75rem 2rem;
                border-radius: 0.75rem;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s ease;
                display: inline-block;
                border: none;
                cursor: pointer;
            }
            
            .btn-primary {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            }
            
            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
            }
            
            .btn-outline {
                background: transparent;
                color: #667eea;
                border: 2px solid #667eea;
            }
            
            .btn-outline:hover {
                background: #667eea;
                color: white;
                transform: translateY(-2px);
            }
            
            .hero-main {
                text-align: center;
                margin-bottom: 3rem;
            }
            
            .hero-main h1 {
                font-size: 3.5rem;
                font-weight: 800;
                color: #1a202c;
                margin-bottom: 1.5rem;
                line-height: 1.2;
            }
            
            .hero-main p {
                font-size: 1.25rem;
                color: #64748b;
                margin-bottom: 2rem;
                max-width: 600px;
                margin-left: auto;
                margin-right: auto;
            }
            
            .features-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 2rem;
                margin-top: 3rem;
            }
            
            .feature-card {
                background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
                padding: 2rem;
                border-radius: 1.25rem;
                text-align: center;
                transition: all 0.3s ease;
            }
            
            .feature-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            }
            
            .feature-icon {
                width: 60px;
                height: 60px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 1rem;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1.5rem;
                font-size: 2rem;
                color: white;
            }
            
            .feature-card h3 {
                font-size: 1.25rem;
                font-weight: 700;
                color: #1a202c;
                margin-bottom: 0.75rem;
            }
            
            .feature-card p {
                color: #64748b;
                font-size: 0.95rem;
                line-height: 1.6;
            }
            
            @media (max-width: 768px) {
                .hero-content {
                    padding: 2rem 1.5rem;
                }
                
                .hero-main h1 {
                    font-size: 2rem;
                }
                
                .hero-main p {
                    font-size: 1rem;
                }
                
                .features-grid {
                    grid-template-columns: 1fr;
                }
                
                .btn {
                    padding: 0.625rem 1.5rem;
                    font-size: 0.9rem;
                }
            }
        </style>
    </head>
    <body>
        <div class="floating-shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
        </div>
        
        <div class="hero-section">
            <div class="hero-content">
                <div class="top-bar">
                    <div class="logo">
                        {{ config('app.name', 'ImageApp') }}
                    </div>
                    
                    @if (Route::has('login'))
                        <div class="auth-links">
                            @auth
                                <a href="{{ url('/home') }}" class="btn btn-primary">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                                
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
                
                <div class="hero-main">
                    <h1>Modern Image Management System</h1>
                    <p>Upload, manage, and share your images with ease. A powerful, user-friendly platform built for modern workflows.</p>
                    
                    @guest
                        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                            <a href="{{ route('register') }}" class="btn btn-primary" style="min-width: 200px;">
                                Start Free Trial
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline" style="min-width: 200px;">
                                Sign In
                            </a>
                        </div>
                    @endguest
                </div>
                
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            🚀
                        </div>
                        <h3>Fast & Efficient</h3>
                        <p>Lightning-fast image uploads with optimized storage management and quick access to all your files.</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            🔒
                        </div>
                        <h3>Secure Storage</h3>
                        <p>Your images are protected with enterprise-grade security and user-based access controls.</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            📱
                        </div>
                        <h3>Fully Responsive</h3>
                        <p>Access your images anywhere, anytime. Perfect experience on desktop, tablet, and mobile devices.</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            👥
                        </div>
                        <h3>User Management</h3>
                        <p>Powerful admin tools to manage users, roles, and permissions with ease.</p>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
