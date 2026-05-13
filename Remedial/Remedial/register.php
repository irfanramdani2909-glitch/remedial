<!DOCTYPE html>
<html lang="id">
    <style>
        /* Import Font Poppins */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

:root {
    --primary-color: #0ea5e9; /* Biru cerah */
    --primary-dark: #0284c7;
    --text-main: #1e293b;
    --text-muted: #64748b;
    --bg-gradient: linear-gradient(135deg, #e0f2fe 0%, #7dd3fc 100%);
    --white: #ffffff;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: var(--bg-gradient);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* --- Navigation Bar --- */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem 8%;
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.logo-text {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-dark);
    text-decoration: none;
}

.nav-links a {
    text-decoration: none;
    color: var(--text-main);
    margin-left: 20px;
    font-weight: 500;
    transition: 0.3s;
}

.nav-links a:hover {
    color: var(--primary-color);
}

/* --- Container Utama --- */
.container {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 2rem;
}

/* --- Card Styles (Sign Up & Login) --- */
.card, .login-card {
    background: var(--white);
    width: 100%;
    max-width: 900px;
    display: flex;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.card-content, .login-form {
    flex: 1;
    padding: 3rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

h1 {
    font-size: 2.2rem;
    color: var(--text-main);
    margin-bottom: 1.5rem;
    font-weight: 600;
}

/* --- Form Elements --- */
.input-field, .input-group {
    margin-bottom: 1.2rem;
}

label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--text-muted);
    font-size: 0.9rem;
}

input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 0.8rem 1rem;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    outline: none;
    transition: 0.3s;
    font-size: 0.95rem;
}

input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
}

.options, .checkbox-group {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 1.5rem;
    font-size: 0.85rem;
    color: var(--text-muted);
}

/* --- Buttons --- */
button {
    width: 100%;
    padding: 0.8rem;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.btn-login, .btn-signup {
    background-color: var(--primary-color);
    color: white;
    border: none;
    margin-bottom: 1rem;
}

.btn-login:hover, .btn-signup:hover {
    background-color: var(--primary-dark);
    transform: translateY(-2px);
}

.btn-google {
    background-color: white;
    border: 1.5px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    color: var(--text-main);
}

.btn-google img {
    width: 20px;
}

.btn-google:hover {
    background-color: #f8fafc;
}

/* --- Footer Link --- */
.footer-link, .signup-text {
    text-align: center;
    margin-top: 1.5rem;
    font-size: 0.9rem;
    color: var(--text-muted);
}

.footer-link a, .signup-text a {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
}

/* --- Image Sections --- */
.card-image, .login-image {
    flex: 1;
    background: url('https://images.unsplash.com/photo-1516715667182-c515c1e973e5?q=80&w=1974&auto=format&fit=crop') center/cover;
    /* Anda bisa mengganti URL di atas dengan gambar sensor atau air milik sendiri */
    background-color: #0369a1; 
}

/* --- Responsive (Mobile Friendly) --- */
@media (max-width: 850px) {
    .card-image, .login-image {
        display: none;
    }
    
    .card, .login-card {
        max-width: 450px;
    }

    .card-content, .login-form {
        padding: 2rem;
    }
}
    </style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kolaborasa - Sign Up</title>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
          <a href="1. Landing Page.html" class="logo-text">SmartFlood Sensor</a>
        </div>
        <div class="nav-links">
            <a href="2. Login Page.html">Login</a>
            <a href="3.Signup Page.html">Sign Up</a>
        </div>
    </nav>

    <main class="container">
        <div class="card">
            <div class="card-content">
                <h1 class="title">Get Started</h1>
                <form id="signupForm" action="proses_signup.php" method="POST">
                    <div class="input-field">
                        <label>Nama</label>
                        <input type="text" name="nama" placeholder="Enter your name" required>
                    </div>
                    <div class="input-field">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Enter your Email" required>
                    </div>
                    <div class="input-field">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter Password" required>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" id="terms" required>
                        <label for="terms">I agree to the terms & policy</label>
                    </div>
                    <button type="submit" class="btn-signup">Sign Up</button>
                </form>
                <p class="footer-link">Have an Account? <a href="login.php">Sign In</a></p>
            </div>
            
            <div class="card-image"></div>
        </div>
    </main>
