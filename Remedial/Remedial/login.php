<!DOCTYPE html>
<html lang="id">
    <style>
        /* Import Font */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: linear-gradient(135deg, #e0f2fe 0%, #7dd3fc 100%);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* --- Navbar --- */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 8%;
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.logo-text {
    font-size: 1.5rem;
    font-weight: 700;
    color: #0369a1;
    text-decoration: none;
}

.nav-links a {
    text-decoration: none;
    color: #334155;
    margin-left: 25px;
    font-weight: 500;
    transition: 0.3s;
}

.nav-links a:hover {
    color: #0369a1;
}

/* --- Container & Card --- */
.container {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
}

.login-card {
    background: #fff;
    width: 100%;
    max-width: 900px;
    display: flex;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
}

/* --- Form Section --- */
.login-form {
    flex: 1;
    padding: 50px;
}

.login-form h1 {
    font-size: 2rem;
    color: #1e293b;
    margin-bottom: 30px;
}

.input-group {
    margin-bottom: 20px;
}

.input-group label {
    display: block;
    margin-bottom: 8px;
    color: #64748b;
    font-size: 0.9rem;
}

.input-group input {
    width: 100%;
    padding: 12px 15px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    outline: none;
    transition: 0.3s;
}

.input-group input:focus {
    border-color: #0ea5e9;
    box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
}

.options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    font-size: 0.85rem;
    color: #64748b;
}

/* --- Buttons --- */
.btn-login {
    width: 100%;
    padding: 12px;
    background-color: #0ea5e9;
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    margin-bottom: 15px;
}

.btn-login:hover {
    background-color: #0284c7;
}

.btn-google {
    width: 100%;
    padding: 12px;
    background-color: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    cursor: pointer;
    transition: 0.3s;
    font-weight: 500;
}

.btn-google img {
    width: 20px;
}

.btn-google:hover {
    background-color: #f8fafc;
}

/* --- Footer Text --- */
.signup-text {
    text-align: center;
    margin-top: 25px;
    font-size: 0.9rem;
    color: #64748b;
}

.signup-text a {
    color: #0ea5e9;
    text-decoration: none;
    font-weight: 600;
}

/* --- Image Section (Right Side) --- */
.login-image {
    flex: 1;
    background: url('https://images.unsplash.com/photo-1547683326-0843d69f8884?auto=format&fit=crop&q=80&w=800') center/cover;
    /* Ganti URL di atas dengan gambar bertema teknologi air/sensor kamu */
    display: block;
}

/* --- Responsive --- */
@media (max-width: 768px) {
    .login-image {
        display: none;
    }
    .login-form {
        padding: 40px 30px;
    }
}
    </style>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Smartflood Sensor - Login</title>
    </head>
<body>
    <nav class="navbar">
        <div class="logo">
          <a href="login.php" class="logo-text">SmartFlood Sensor</a>
        </div>
        <div class="nav-links">
            <a href="login.php">Login</a>
            <a href="register.php">Sign Up</a>
        </div>
    </nav>

    <div class="container">
        <div class="login-card">
            <div class="login-form">
                <h1>Welcome Back!</h1>
                <form id="loginForm" action="proses_login.php" method="POST">
                    <div class="input-group">
                        <label>Nama</label>
                        <input type="text" name="nama" placeholder="Enter your name" required>
                    </div>
                    <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <div class="options">
                        <label><input type="checkbox"> Remember Me</label>
                    </div>
                    <button type="submit" class="btn-login">Login</button>
                    <button type="button" class="btn-google">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" alt="G">Sign in with Google
                    </button>
                </form>
                <p class="signup-text">Don't have an Account? <a href="register.php">Sign up</a></p>
            </div>
            
            <div class="login-image"></div>
        </div>
    </div>
