# Vulnerable Web Application - Educational Project

**NUIT D'INFO 2025**

## ⚠️ DISCLAIMER - EDUCATIONAL USE ONLY

This project is designed **EXCLUSIVELY FOR EDUCATIONAL PURPOSES** to demonstrate web application security vulnerabilities and teach secure coding practices.

**WARNING:**
- **DO NOT deploy this application on any public-facing server**
- **DO NOT use these techniques on systems you don't own**
- **Unauthorized hacking is illegal and punishable by law**
- This is a teaching tool for security awareness and ethical hacking education

---

## Overview

This project demonstrates **SQL Injection (SQLi)**, one of the OWASP Top 10 vulnerabilities (A03:2021 - Injection).

### What's Included:

1. **Vulnerable Web Application**
   - HTML/CSS/JavaScript frontend (`index.html`, `style.css`, `script.js`)
   - PHP backend with SQL injection vulnerability (`login.php`)
   - MySQL database with sample users and sensitive data
   - Shows executed queries for learning purposes

2. **Exploitation Guide** (`EXPLOITATION_GUIDE.md`)
   - Detailed explanation of SQL injection
   - Step-by-step exploitation techniques
   - Multiple attack vectors and payloads
   - Prevention methods and secure coding practices

3. **Database Setup Files**
   - SQL script for manual setup (`setup_database.sql`)
   - PHP automated setup script (`setup_db.php`)

---

## Requirements

- **XAMPP** (Apache + MySQL + PHP)
  - Download from: https://www.apachefriends.org/
  - Includes Apache web server, MySQL database, and PHP
- Modern web browser (Chrome, Firefox, Safari, Edge)

---

## Setup Instructions

### Step 1: Install XAMPP

1. Download and install XAMPP from https://www.apachefriends.org/
2. Run XAMPP Control Panel
3. Start **Apache** and **MySQL** services

### Step 2: Copy Project Files

Copy the `ProjetExploit` folder to your XAMPP htdocs directory:

**Windows:**
```
C:\xampp\htdocs\ProjetExploit
```

**Mac:**
```
/Applications/XAMPP/htdocs/ProjetExploit
```

**Linux:**
```
/opt/lampp/htdocs/ProjetExploit
```

### Step 3: Set Up Database

**Option A: Automated Setup (Recommended)**

1. Open your browser
2. Navigate to: `http://localhost/ProjetExploit/setup_db.php`
3. The script will automatically create the database and tables
4. You'll see a confirmation page with all created data

**Option B: Manual Setup**

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click "Import" tab
3. Choose file: `setup_database.sql`
4. Click "Go"

### Step 4: Access the Application

Open your browser and navigate to:
```
http://localhost/ProjetExploit/index.html
```

---

## Quick Start Guide

### Normal Login (Sample Users)

The application has these pre-configured users:

| Username | Password | Role |
|----------|----------|------|
| admin | super_secret_password_123 | admin |
| john | password123 | user |
| alice | alice2023 | user |
| bob | bobsecure | user |
| sarah | sarah456 | moderator |

### Your First SQL Injection Attack

Try this simple authentication bypass:

1. Go to http://localhost/ProjetExploit/index.html
2. **Username:** `admin' --`
3. **Password:** (leave empty or type anything)
4. Click "Login"
5. **Result:** You're logged in as admin without knowing the password!

**What happened?** See `EXPLOITATION_GUIDE.md` for a detailed explanation.

---

## Learning Path

### Step 1: Understand the Vulnerability
- Read the vulnerable code in `app.py` (lines 77-78)
- Understand why direct string concatenation is dangerous

### Step 2: Try Basic Exploits
- Authentication bypass with `' --`
- Boolean-based attacks with `' OR 1=1 --`

### Step 3: Advanced Techniques
- UNION-based data extraction
- Information disclosure
- Complete database enumeration

### Step 4: Learn Prevention
- Study the secure coding examples in the exploitation guide
- Implement parameterized queries
- Understand defense-in-depth strategies

---

## File Structure

```
ProjetExploit/
├── index.html                # Main login page (HTML)
├── style.css                 # Styling for the application
├── script.js                 # Frontend JavaScript logic
├── login.php                 # Vulnerable PHP login handler
├── config.php                # Database configuration
├── setup_db.php             # Automated database setup script
├── setup_database.sql       # SQL file for manual database setup
├── EXPLOITATION_GUIDE.md    # Comprehensive exploitation tutorial
└── README.md                # This file
```

---

## Key Learning Objectives

After working with this project, you should understand:

1. ✅ How SQL injection vulnerabilities occur
2. ✅ Why user input validation is critical
3. ✅ Different types of SQL injection attacks
4. ✅ How to exploit SQL injection (ethically)
5. ✅ How to prevent SQL injection in your code
6. ✅ The importance of parameterized queries
7. ✅ Defense-in-depth security strategies

---

## Security Best Practices (What NOT to Do)

This application violates several security principles **on purpose**:

❌ Direct string concatenation in SQL queries  
❌ No input validation or sanitization  
❌ Storing passwords in plain text  
❌ Exposing SQL queries in error messages  
❌ No rate limiting on login attempts  
❌ Exposing database errors to users  

**Learn from these mistakes!** See `EXPLOITATION_GUIDE.md` for proper implementations.

---

## Testing Tools

You can test the vulnerabilities using:

1. **Manual Testing** (Browser)
   - Best for learning fundamentals
   - See the queries being executed
   - Access at: http://localhost/ProjetExploit/index.html

2. **curl** (Command Line)
   ```bash
   curl -X POST http://localhost/ProjetExploit/login.php \
     -d "username=admin' --&password=x"
   ```

3. **Burp Suite** (Professional Tool)
   - Intercept and modify requests
   - Automated scanning
   - Configure proxy to point to localhost

4. **SQLMap** (Automated Tool)
   ```bash
   sqlmap -u "http://localhost/ProjetExploit/login.php" \
     --data="username=test&password=test" \
     --batch --dbs
   ```

---

## Cleanup

To reset the database and start fresh:

**Option 1: Via Browser**
- Navigate to http://localhost/ProjetExploit/setup_db.php
- This will drop and recreate all tables

**Option 2: Via phpMyAdmin**
- Go to http://localhost/phpmyadmin
- Select `vulnerable_db` database
- Drop the database
- Re-import `setup_database.sql`

**Option 3: Stop XAMPP**
- Open XAMPP Control Panel
- Stop Apache and MySQL services

---

## Legal Notice

### What You Can Do:
✅ Use this on your own computer for learning  
✅ Practice in authorized lab environments  
✅ Study for security certifications  
✅ Learn to protect your own applications  
✅ Use in educational settings with permission  

### What You Cannot Do:
❌ Deploy on public servers  
❌ Test on systems you don't own  
❌ Use for malicious purposes  
❌ Attack real websites or applications  
❌ Share exploits for harmful purposes  

**Unauthorized access to computer systems is illegal under:**
- Computer Fraud and Abuse Act (USA)
- Computer Misuse Act (UK)
- Similar laws in virtually all countries

---

## Educational Resources

To learn more about web security:

- **OWASP Top 10:** https://owasp.org/www-project-top-ten/
- **PortSwigger Web Security Academy:** https://portswigger.net/web-security
- **OWASP WebGoat:** https://owasp.org/www-project-webgoat/
- **HackTheBox:** https://www.hackthebox.com/ (authorized practice environment)
- **TryHackMe:** https://tryhackme.com/ (learning platform)

---

## Responsible Disclosure

If you find vulnerabilities in real applications:

1. **DO NOT exploit them beyond verification**
2. Document the vulnerability professionally
3. Contact the organization privately
4. Allow time for them to fix it
5. Follow responsible disclosure guidelines

---

## Contributing

This is an educational project. If you have ideas for:
- Additional vulnerability demonstrations
- Improved explanations
- More attack vectors
- Better documentation

Feel free to expand upon this foundation for educational purposes.

---

## License

This project is provided for educational purposes only. Use responsibly and ethically.

---

## Questions?

Review the `EXPLOITATION_GUIDE.md` for comprehensive information about:
- SQL injection fundamentals
- Attack techniques and payloads
- Prevention methods using PHP prepared statements
- Secure coding practices
- Legal and ethical considerations

**Troubleshooting:**
- **Can't access the site?** Make sure Apache is running in XAMPP
- **Database errors?** Run `setup_db.php` to initialize the database
- **404 errors?** Check that files are in the correct htdocs folder

---

**Remember:** The goal is to learn how to BUILD SECURE applications, not to break into systems you don't own!

**Stay Curious. Stay Ethical. Stay Legal.** 🔐
