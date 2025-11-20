<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SSIPMT Faculty Research Activity System - Login</title>
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Modern Theme CSS -->
  <link rel="stylesheet" href="modern-theme.css">
  
  <!-- Custom Styles for Login Page -->
  <style>
    body {
      background: #f8fafc;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      font-family: 'Inter', sans-serif;
    }

    .main-container {
      display: flex;
      background: white;
      border-radius: 1.5rem;
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
      overflow: hidden;
      max-width: 1000px;
      width: 100%;
      min-height: 600px;
    }

    .left-section {
      flex: 1;
      background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 3rem;
      text-align: center;
      color: white;
    }

    .right-section {
      flex: 1;
      padding: 3rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .logo-circle {
      width: 200px;
      height: 200px;
      border-radius: 50%;
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 2rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .logo-circle img {
      width: 150px;
      height: 150px;
      object-fit: contain;
    }

    .main-heading {
      font-size: 1.6rem;
      font-weight: 700;
      color: #1f2937;
      margin-bottom: 0.5rem;
      text-align: center;
      line-height: 1.1;
      white-space: nowrap;
    }

    .sub-heading {
      font-size: 1.3rem;
      font-weight: 600;
      color: #f97316;
      margin-bottom: 1.5rem;
      text-align: center;
    }

    .institute-name {
      font-size: 1.2rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
      line-height: 1.4;
    }

    .institute-location {
      font-size: 1rem;
      opacity: 0.9;
      font-weight: 500;
    }

    .form-container {
      max-width: 400px;
      width: 100%;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-label {
      display: block;
      font-size: 0.875rem;
      font-weight: 600;
      color: #374151;
      margin-bottom: 0.5rem;
    }

    .form-input {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid #d1d5db;
      border-radius: 0.5rem;
      font-size: 1rem;
      transition: all 0.2s;
      background: #ffffff;
    }

    .form-input:focus {
      outline: none;
      border-color: #f97316;
      ring: 2px solid rgba(249, 115, 22, 0.2);
    }

    .btn-primary {
      width: 100%;
      background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
      color: white;
      padding: 0.875rem 1rem;
      border: none;
      border-radius: 0.5rem;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
      margin-bottom: 1rem;
    }

    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
    }

    .auth-link {
      text-align: center;
      font-size: 0.875rem;
      color: #6b7280;
    }

    .auth-link a {
      color: #f97316;
      text-decoration: none;
      font-weight: 600;
    }

    .auth-link a:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .main-container {
        flex-direction: column;
        max-width: 500px;
      }
      
      .left-section {
        padding: 2rem;
      }
      
      .logo-circle {
        width: 120px;
        height: 120px;
        margin-bottom: 1rem;
      }
      
      .logo-circle img {
        width: 90px;
        height: 90px;
      }
      
      .institute-name {
        font-size: 1rem;
      }
    }

    .auth-logo img {
      width: 40px;
      height: 40px;
      border-radius: var(--radius-lg);
    }

    .auth-logo-fallback {
      color: white;
      font-weight: var(--font-bold);
      font-size: var(--text-sm);
      display: none;
    }

    .auth-body {
      padding: var(--space-5) var(--space-6) var(--space-5);
      background: linear-gradient(180deg, rgba(255,255,255,1) 0%, rgba(248,250,252,0.5) 100%);
      border-radius: 0 0 2rem 2rem;
    }

    .auth-form {
      transition: var(--transition-slow);
    }

    .auth-form.hidden {
      display: none;
    }

    .form-group {
      margin-bottom: var(--space-3);
    }

    .form-label {
      display: block;
      font-size: var(--text-sm);
      font-weight: var(--font-medium);
      color: var(--gray-700);
      margin-bottom: var(--space-2);
    }

    .form-input, .form-select {
      width: 100%;
      padding: var(--space-4);
      font-size: var(--text-base);
      border: 2px solid var(--gray-200);
      border-radius: var(--radius-2xl);
      background-color: var(--gray-50);
      transition: var(--transition-base);
      position: relative;
    }

    .form-input:focus, .form-select:focus {
      outline: none;
      border-color: var(--primary-500);
      background-color: white;
      box-shadow: 0 0 0 4px var(--primary-100), 0 8px 25px -8px rgba(14, 165, 233, 0.25);
      transform: translateY(-2px);
    }

    .form-input:hover, .form-select:hover {
      border-color: var(--gray-300);
      background-color: white;
    }

    .auth-button {
      width: 100%;
      padding: var(--space-4);
      font-size: var(--text-base);
      font-weight: var(--font-semibold);
      background: linear-gradient(135deg, var(--primary-600) 0%, var(--secondary-600) 100%);
      color: white;
      border: none;
      border-radius: var(--radius-2xl);
      cursor: pointer;
      transition: var(--transition-base);
      position: relative;
      overflow: hidden;
      margin-bottom: var(--space-4);
    }

    .auth-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: var(--transition-slow);
    }

    .auth-button:hover::before {
      left: 100%;
    }

    .auth-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px -8px rgba(14, 165, 233, 0.4), var(--shadow-lg);
    }

    .auth-button:active {
      transform: translateY(0);
    }

    .auth-switch {
      text-align: center;
      padding-top: var(--space-3);
      border-top: 1px solid var(--gray-200);
    }

    .auth-switch-text {
      color: var(--gray-600);
      font-size: var(--text-sm);
      margin-bottom: var(--space-1);
    }

    .auth-switch-button {
      background: none;
      border: none;
      color: var(--primary-600);
      font-weight: var(--font-semibold);
      cursor: pointer;
      text-decoration: underline;
      font-size: var(--text-sm);
      transition: var(--transition-base);
      border-radius: var(--radius-md);
      padding: var(--space-1) var(--space-2);
    }

    .auth-switch-button:hover {
      color: var(--primary-700);
      background: var(--primary-50);
      text-decoration: none;
    }

    .department-grid {
      max-height: 160px;
      overflow-y: auto;
      border-radius: var(--radius);
      scrollbar-width: none; /* Firefox */
      -ms-overflow-style: none; /* IE and Edge */
    }

    .department-grid::-webkit-scrollbar {
      display: none; /* Chrome, Safari, Opera */
    }

    .loading-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(255, 255, 255, 0.9);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 10;
    }

    .loading-spinner {
      width: 32px;
      height: 32px;
      border: 3px solid var(--gray-200);
      border-top: 3px solid var(--primary-600);
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    .form-error {
      color: var(--error-600);
      font-size: var(--text-sm);
      margin-top: var(--space-1);
      display: none;
    }

    .form-input.error {
      border-color: var(--error-500);
      background-color: var(--error-50);
    }



    /* Animation for form switching */
    .form-slide-in {
      animation: slideInRight 0.3s ease-out;
    }

    .form-slide-out {
      animation: slideOutLeft 0.3s ease-out;
    }

    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(30px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideOutLeft {
      from {
        opacity: 1;
        transform: translateX(0);
      }
      to {
        opacity: 0;
        transform: translateX(-30px);
      }
    }

    @media (max-width: 480px) {
      body {
        padding: var(--space-2);
        align-items: flex-start;
        padding-top: var(--space-3);
      }

      .auth-container {
        margin: 0;
        border-radius: var(--radius-xl);
        max-width: 100%;
      }

      .auth-header {
        padding: var(--space-4) var(--space-4) var(--space-3);
      }

      .auth-body {
        padding: var(--space-4) var(--space-4) var(--space-3);
      }

      .auth-title {
        font-size: var(--text-xl);
        margin-bottom: var(--space-1);
      }

      .form-group {
        margin-bottom: var(--space-2);
      }
    }
  </style>
</head>
<body>
  <div class="main-container">
    <!-- Left Section - Logo and Institute Info -->
    <div class="left-section">
      <div class="logo-circle">
        <img src="ssipmt-logo.svg" alt="SSIPMT Logo" onerror="this.src='ssipmt-logo.jpg'">
      </div>
      <div class="institute-name">Shri Shankaracharya Institute of Professional Management & Technology</div>
      <div class="institute-location">Raipur</div>
    </div>

    <!-- Right Section - Login Form -->
    <div class="right-section">
      <div class="form-container">
        <h1 class="main-heading">SSIPMT Faculty Research Activity</h1>
        <h2 class="sub-heading">Faculty Login</h2>
        
        <!-- Login Form -->
        <form id="login-form" method="post" action="login.php">
          <div class="form-group">
            <label class="form-label" for="login-email">Email Address</label>
            <input 
              type="email" 
              id="login-email"
              name="email" 
              class="form-input"
              placeholder="Enter your email address" 
              required>
          </div>

          <div class="form-group">
            <label class="form-label" for="login-password">Password</label>
            <input 
              type="password" 
              id="login-password"
              name="password" 
              class="form-input"
              placeholder="Enter your password" 
              required>
          </div>

          <button type="submit" class="btn-primary">
            Sign In
          </button>

          <div class="auth-link">
            Don't have an account? <a href="register.php">Create Account</a>
          </div>
        </form>
      </div>
    </div>
  </div>

      <!-- Registration Form -->
      <form id="register-form" class="auth-form hidden" method="post" action="register.php">
        <div class="form-group">
          <label class="form-label" for="register-name">Full Name</label>
          <input 
            type="text" 
            id="register-name"
            name="name" 
            class="form-input"
            placeholder="Enter your full name" 
            required>
          <div class="form-error" id="register-name-error">Full name is required</div>
        </div>

        <div class="form-group">
          <label class="form-label" for="register-email">Email Address</label>
          <input 
            type="email" 
            id="register-email"
            name="email" 
            class="form-input"
            placeholder="username@ssipmt.com" 
            pattern="^[a-zA-Z0-9._%+-]+@ssipmt\.com$" 
            required 
            title="Only ssipmt.com email addresses are allowed">
          <div class="form-error" id="register-email-error">Only @ssipmt.com email addresses are allowed</div>
        </div>

        <div class="form-group">
          <label class="form-label" for="register-department">Department</label>
          <select name="department" id="register-department" class="form-select" required>
            <option value="">Select your department</option>
            <option value="Comp. Sci. & Engg.(AI)">Computer Science & Engineering (AI)</option>
            <option value="AIML">Artificial Intelligence & Machine Learning</option>
            <option value="Civil Engg.">Civil Engineering</option>
            <option value="Comp. Sci. & Engg.">Computer Science & Engineering</option>
            <option value="Comp. Sci. & Engg.(Data Science)">Computer Science & Engineering (Data Science)</option>
            <option value="ET&T">Electronics & Telecommunication</option>
            <option value="IT">Information Technology</option>
            <option value="Mech. Engg.">Mechanical Engineering</option>
            <option value="First Year">First Year</option>
            <option value="MBA">Master of Business Administration</option>
          </select>
          <div class="form-error" id="register-department-error">Please select your department</div>
        </div>

        <div class="form-group">
          <label class="form-label" for="register-password">Password</label>
          <input 
            type="password" 
            id="register-password"
            name="password" 
            class="form-input"
            placeholder="Create a strong password" 
            minlength="6"
            required>
          <div class="form-error" id="register-password-error">Password must be at least 6 characters</div>
        </div>

        <button type="submit" class="auth-button">
          Create Account
        </button>

        <div class="auth-switch">
          <p class="auth-switch-text">Already have an account?</p>
          <button type="button" class="auth-switch-button" onclick="toggleForm('login')">
            Sign In
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Enhanced form switching with animations
    function toggleForm(targetForm) {
      const loginForm = document.getElementById('login-form');
      const registerForm = document.getElementById('register-form');
      
      if (targetForm === 'register') {
        loginForm.classList.add('form-slide-out');
        setTimeout(() => {
          loginForm.classList.add('hidden');
          loginForm.classList.remove('form-slide-out');
          registerForm.classList.remove('hidden');
          registerForm.classList.add('form-slide-in');
          setTimeout(() => registerForm.classList.remove('form-slide-in'), 300);
        }, 300);
      } else {
        registerForm.classList.add('form-slide-out');
        setTimeout(() => {
          registerForm.classList.add('hidden');
          registerForm.classList.remove('form-slide-out');
          loginForm.classList.remove('hidden');
          loginForm.classList.add('form-slide-in');
          setTimeout(() => loginForm.classList.remove('form-slide-in'), 300);
        }, 300);
      }
    }

    // Enhanced form validation
    function validateForm(form) {
      let isValid = true;
      const inputs = form.querySelectorAll('input[required], select[required]');
      
      inputs.forEach(input => {
        const errorElement = document.getElementById(input.id + '-error');
        
        if (!input.value.trim()) {
          input.classList.add('error');
          if (errorElement) errorElement.style.display = 'block';
          isValid = false;
        } else {
          input.classList.remove('error');
          if (errorElement) errorElement.style.display = 'none';
          
          // Email validation for registration
          if (input.name === 'email' && form.id === 'register-form') {
            if (!input.value.endsWith('@ssipmt.com')) {
              input.classList.add('error');
              if (errorElement) errorElement.style.display = 'block';
              isValid = false;
            }
          }
        }
      });
      
      return isValid;
    }

    // Add form submission handlers
    document.getElementById('login-form').addEventListener('submit', function(e) {
      if (!validateForm(this)) {
        e.preventDefault();
        return;
      }
      
      // Show loading overlay
      document.getElementById('loading-overlay').style.display = 'flex';
    });

    document.getElementById('register-form').addEventListener('submit', function(e) {
      if (!validateForm(this)) {
        e.preventDefault();
        return;
      }
      
      const email = this.querySelector("input[name='email']").value.trim();
      if (!email.endsWith("@ssipmt.com")) {
        const emailInput = this.querySelector("input[name='email']");
        const errorElement = document.getElementById('register-email-error');
        emailInput.classList.add('error');
        if (errorElement) errorElement.style.display = 'block';
        e.preventDefault();
        return;
      }
      
      // Show loading overlay
      document.getElementById('loading-overlay').style.display = 'flex';
    });

    // Real-time validation
    document.querySelectorAll('input, select').forEach(input => {
      input.addEventListener('blur', function() {
        if (this.hasAttribute('required')) {
          const errorElement = document.getElementById(this.id + '-error');
          
          if (!this.value.trim()) {
            this.classList.add('error');
            if (errorElement) errorElement.style.display = 'block';
          } else {
            this.classList.remove('error');
            if (errorElement) errorElement.style.display = 'none';
          }
        }
      });

      input.addEventListener('input', function() {
        if (this.classList.contains('error') && this.value.trim()) {
          this.classList.remove('error');
          const errorElement = document.getElementById(this.id + '-error');
          if (errorElement) errorElement.style.display = 'none';
        }
      });
    });

    // Enhanced loading states
    window.addEventListener('beforeunload', function() {
      document.getElementById('loading-overlay').style.display = 'none';
    });
  </script>
</body>
</html>
