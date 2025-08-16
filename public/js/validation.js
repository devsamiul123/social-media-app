// Email validation
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Password validation (minimum 6 characters)
function validatePassword(password) {
    return password.length >= 6;
}

// Username validation (alphanumeric and underscore, 3-20 characters)
function validateUsername(username) {
    const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
    return usernameRegex.test(username);
}

// Full name validation (letters and spaces only)
function validateFullName(fullName) {
    const nameRegex = /^[a-zA-Z\s]{2,50}$/;
    return nameRegex.test(fullName);
}

// Post title validation
function validatePostTitle(title) {
    return title.trim().length >= 5 && title.trim().length <= 200;
}

// Post content validation
function validatePostContent(content) {
    return content.trim().length >= 10;
}

// Login form validation
function validateLoginForm() {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    let isValid = true;

    // Clear previous errors
    clearErrors();

    if (!validateEmail(email)) {
        showError('email', 'Please enter a valid email address');
        isValid = false;
    }

    if (!validatePassword(password)) {
        showError('password', 'Password must be at least 6 characters long');
        isValid = false;
    }

    return isValid;
}

// Registration form validation
function validateRegistrationForm() {
    const username = document.getElementById('username').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const fullName = document.getElementById('full_name').value;
    const interests = document.querySelectorAll('input[name="interests[]"]:checked');
    let isValid = true;

    // Clear previous errors
    clearErrors();

    if (!validateUsername(username)) {
        showError('username', 'Username must be 3-20 characters long and contain only letters, numbers, and underscores');
        isValid = false;
    }

    if (!validateEmail(email)) {
        showError('email', 'Please enter a valid email address');
        isValid = false;
    }

    if (!validatePassword(password)) {
        showError('password', 'Password must be at least 6 characters long');
        isValid = false;
    }

    if (!validateFullName(fullName)) {
        showError('full_name', 'Full name must be 2-50 characters long and contain only letters and spaces');
        isValid = false;
    }

    if (interests.length === 0) {
        showError('interests', 'Please select at least one interest');
        isValid = false;
    }

    return isValid;
}

// Post form validation
function validatePostForm() {
    const title = document.getElementById('title').value;
    const content = document.getElementById('content').value;
    const category = document.getElementById('category_id').value;
    let isValid = true;

    // Clear previous errors
    clearErrors();

    if (!validatePostTitle(title)) {
        showError('title', 'Title must be between 5 and 200 characters long');
        isValid = false;
    }

    if (!validatePostContent(content)) {
        showError('content', 'Content must be at least 10 characters long');
        isValid = false;
    }

    if (!category) {
        showError('category_id', 'Please select a category');
        isValid = false;
    }

    return isValid;
}

// Show error message
function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.color = 'red';
    errorDiv.style.fontSize = '12px';
    errorDiv.style.marginTop = '5px';
    errorDiv.textContent = message;
    
    field.parentNode.insertBefore(errorDiv, field.nextSibling);
    field.style.borderColor = 'red';
}

// Clear all error messages
function clearErrors() {
    const errorMessages = document.querySelectorAll('.error-message');
    errorMessages.forEach(error => error.remove());
    
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.style.borderColor = '';
    });
}

// Toggle like function
function toggleLike(postId) {
    fetch(`/posts/${postId}/toggle-like`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'ajax=1'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const likeBtn = document.getElementById(`like-btn-${postId}`);
            const likeCount = document.getElementById(`like-count-${postId}`);
            
            if (data.action === 'liked') {
                likeBtn.textContent = 'Unlike';
                likeBtn.style.color = 'blue';
            } else {
                likeBtn.textContent = 'Like';
                likeBtn.style.color = '';
            }
            
            // Update like count (you'd need to return this from the server)
            location.reload(); // Simple refresh for now
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}