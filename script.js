document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    const resultDiv = document.getElementById('result');
    const submitBtn = e.target.querySelector('button[type="submit"]');
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="loading"></span>Logging in...';
    
    resultDiv.classList.add('hidden');
    
    try {
        const formData = new FormData();
        formData.append('username', username);
        formData.append('password', password);
        
        const response = await fetch('login.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        resultDiv.classList.remove('hidden');
        
        if (data.success) {
            resultDiv.className = 'result success';
            resultDiv.innerHTML = `
                <h2>Login Successful!</h2>
                <p><strong>User ID:</strong> ${data.user.id}</p>
                <p><strong>Username:</strong> ${data.user.username}</p>
                <p><strong>Email:</strong> ${data.user.email}</p>
                <p><strong>Role:</strong> ${data.user.role}</p>
                ${data.query ? `
                <div class="query-display">
                    <strong>Query executed:</strong>
                    <code>${escapeHtml(data.query)}</code>
                </div>
                ` : ''}
            `;
        } else {
            resultDiv.className = 'result error';
            resultDiv.innerHTML = `
                <h2>Login Failed!</h2>
                <p>${data.message || 'Invalid username or password.'}</p>
                ${data.query ? `
                <div class="query-display">
                    <strong>Query executed:</strong>
                    <code>${escapeHtml(data.query)}</code>
                </div>
                ` : ''}
                ${data.error ? `
                <div class="query-display" style="border-left-color: #dc3545;">
                    <strong>Database Error:</strong>
                    <code>${escapeHtml(data.error)}</code>
                </div>
                ` : ''}
            `;
        }
    } catch (error) {
        resultDiv.classList.remove('hidden');
        resultDiv.className = 'result error';
        resultDiv.innerHTML = `
            <h2>Connection Error</h2>
            <p>Could not connect to the server. Make sure XAMPP is running and the database is configured.</p>
            <p><strong>Error:</strong> ${escapeHtml(error.message)}</p>
        `;
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Login';
    }
});

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

document.querySelectorAll('input').forEach(input => {
    input.addEventListener('input', function() {
        if (this.value.includes("'") || this.value.includes('--') || this.value.includes('OR')) {
            this.style.borderColor = '#ffc107';
            this.style.backgroundColor = '#fff3cd';
        } else {
            this.style.borderColor = '#ddd';
            this.style.backgroundColor = 'white';
        }
    });
});
