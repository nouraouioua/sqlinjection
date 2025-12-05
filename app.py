from flask import Flask, request, render_template_string
import sqlite3
import os

app = Flask(__name__)

def init_db():
    conn = sqlite3.connect('users.db')
    cursor = conn.cursor()
    cursor.execute('''
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL,
            password TEXT NOT NULL,
            email TEXT,
            role TEXT DEFAULT 'user'
        )
    ''')
    
    cursor.execute("DELETE FROM users")
    cursor.execute("INSERT INTO users (username, password, email, role) VALUES ('admin', 'super_secret_password_123', 'admin@example.com', 'admin')")
    cursor.execute("INSERT INTO users (username, password, email, role) VALUES ('john', 'password123', 'john@example.com', 'user')")
    cursor.execute("INSERT INTO users (username, password, email, role) VALUES ('alice', 'alice2023', 'alice@example.com', 'user')")
    cursor.execute("INSERT INTO users (username, password, email, role) VALUES ('bob', 'bobsecure', 'bob@example.com', 'user')")
    
    conn.commit()
    conn.close()

HOME_TEMPLATE = '''
<!DOCTYPE html>
<html>
<head>
    <title>Vulnerable Login System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f0f0f0;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
        }
        .warning {
            background-color: #fff3cd;
            border: 2px solid #ffc107;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }
        .error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="warning">
            <strong>WARNING:</strong> This is a vulnerable application for educational purposes only!
        </div>
        
        <h1>User Login System</h1>
        
        <form method="POST" action="/login">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" placeholder="Enter username" required>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter password" required>
            
            <button type="submit">Login</button>
        </form>
        
        {% if message %}
        <div class="result {{ 'error' if error else '' }}">
            {{ message|safe }}
        </div>
        {% endif %}
    </div>
</body>
</html>
'''

@app.route('/')
def home():
    return render_template_string(HOME_TEMPLATE)

@app.route('/login', methods=['POST'])
def login():
    username = request.form.get('username', '')
    password = request.form.get('password', '')
    
    # VULNERABLE CODE - SQL Injection vulnerability
    # User input is directly concatenated into SQL query without sanitization
    query = f"SELECT * FROM users WHERE username = '{username}' AND password = '{password}'"
    
    try:
        conn = sqlite3.connect('users.db')
        cursor = conn.cursor()
        cursor.execute(query)  # DANGEROUS: Executing unsanitized query
        result = cursor.fetchone()
        conn.close()
        
        if result:
            message = f"""
            <h2>Login Successful!</h2>
            <p><strong>User ID:</strong> {result[0]}</p>
            <p><strong>Username:</strong> {result[1]}</p>
            <p><strong>Email:</strong> {result[3]}</p>
            <p><strong>Role:</strong> {result[4]}</p>
            <p style="font-size:12px; color:#666; margin-top:20px;">
                Query executed: <code>{query}</code>
            </p>
            """
            return render_template_string(HOME_TEMPLATE, message=message, error=False)
        else:
            message = f"""
            <h2>Login Failed!</h2>
            <p>Invalid username or password.</p>
            <p style="font-size:12px; color:#666; margin-top:20px;">
                Query executed: <code>{query}</code>
            </p>
            """
            return render_template_string(HOME_TEMPLATE, message=message, error=True)
    except Exception as e:
        message = f"""
        <h2>Database Error</h2>
        <p>{str(e)}</p>
        <p style="font-size:12px; color:#666; margin-top:20px;">
            Query executed: <code>{query}</code>
        </p>
        """
        return render_template_string(HOME_TEMPLATE, message=message, error=True)

if __name__ == '__main__':
    if os.path.exists('users.db'):
        os.remove('users.db')
    init_db()
    print("\n" + "="*50)
    print("VULNERABLE APPLICATION STARTING")
    print("="*50)
    print("This application contains SQL Injection vulnerabilities")
    print("For educational purposes only!")
    print("Access at: http://127.0.0.1:5000")
    print("="*50 + "\n")
    app.run(debug=True, port=5000)
