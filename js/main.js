/**
 * Bookstore E-commerce Application
 * Main JavaScript file for DOM manipulation, form validation, and AJAX calls
 */

// ==================== Initialize on DOM Load ====================
document.addEventListener('DOMContentLoaded', function() {
    initializeTabs();
    initializeFormValidation();
    initializeSearchProducts();
    initializeEmailCheck();
    initializeCartFunctionality();
    initializeAuthForms();
});

// ==================== Tab Switching for Auth Page ====================
/**
 * Initialize tab switching between Login and Register forms
 */
function initializeTabs() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons and contents
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));

            // Add active class to clicked button and corresponding content
            this.classList.add('active');
            const tabId = this.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');

            // Clear form errors when switching tabs
            clearFormErrors();
        });
    });
}

// ==================== Form Validation ====================
/**
 * Validate email format using regex pattern
 */
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Validate password requirements
 * - Minimum 8 characters
 * - Must contain at least one number
 */
function validatePassword(password) {
    return password.length >= 8 && /[0-9]/.test(password);
}

/**
 * Show error message for a form field
 */
function showFieldError(fieldName, errorMessage) {
    const field = document.querySelector(`[name="${fieldName}"]`);
    if (!field) return;

    const formGroup = field.closest('.form-group');
    const errorElement = formGroup.querySelector('.error-message');

    field.classList.add('error');
    field.classList.remove('success');

    if (errorElement) {
        errorElement.textContent = errorMessage;
        errorElement.classList.add('show');
    }
}

/**
 * Clear error message for a form field
 */
function clearFieldError(fieldName) {
    const field = document.querySelector(`[name="${fieldName}"]`);
    if (!field) return;

    const formGroup = field.closest('.form-group');
    const errorElement = formGroup.querySelector('.error-message');

    field.classList.remove('error');
    field.classList.add('success');

    if (errorElement) {
        errorElement.classList.remove('show');
    }
}

/**
 * Clear all form errors
 */
function clearFormErrors() {
    const allFields = document.querySelectorAll('[name="name"], [name="email"], [name="password"], [name="confirmPassword"]');
    allFields.forEach(field => {
        field.classList.remove('error', 'success');
        const formGroup = field.closest('.form-group');
        if (formGroup) {
            const errorElement = formGroup.querySelector('.error-message');
            if (errorElement) {
                errorElement.classList.remove('show');
            }
        }
    });
}

/**
 * Initialize form validation for login and register forms
 */
function initializeFormValidation() {
    // Real-time validation on input
    const nameField = document.querySelector('[name="name"]');
    const emailField = document.querySelector('[name="email"]');
    const passwordField = document.querySelector('[name="password"]');
    const confirmPasswordField = document.querySelector('[name="confirmPassword"]');

    if (nameField) {
        nameField.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                showFieldError('name', 'Name is required');
            } else {
                clearFieldError('name');
            }
        });
    }

    if (emailField) {
        emailField.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                showFieldError('email', 'Email is required');
            } else if (!validateEmail(this.value.trim())) {
                showFieldError('email', 'Invalid email format');
            } else {
                clearFieldError('email');
            }
        });

        emailField.addEventListener('input', function() {
            if (this.value.trim() !== '' && validateEmail(this.value.trim())) {
                clearFieldError('email');
            }
        });
    }

    if (passwordField) {
        passwordField.addEventListener('blur', function() {
            if (this.value === '') {
                showFieldError('password', 'Password is required');
            } else if (!validatePassword(this.value)) {
                showFieldError('password', 'Password must be 8+ characters with a number');
            } else {
                clearFieldError('password');
            }
        });

        passwordField.addEventListener('input', function() {
            if (this.value !== '' && validatePassword(this.value)) {
                clearFieldError('password');
            }
        });
    }

    if (confirmPasswordField) {
        confirmPasswordField.addEventListener('blur', function() {
            const password = passwordField ? passwordField.value : '';
            if (this.value === '') {
                showFieldError('confirmPassword', 'Please confirm your password');
            } else if (this.value !== password) {
                showFieldError('confirmPassword', 'Passwords do not match');
            } else {
                clearFieldError('confirmPassword');
            }
        });

        confirmPasswordField.addEventListener('input', function() {
            const password = passwordField ? passwordField.value : '';
            if (this.value === password && this.value !== '') {
                clearFieldError('confirmPassword');
            }
        });
    }
}

// ==================== Email Availability Check (AJAX) ====================
/**
 * Check if email is available during registration
 * Triggered when email field loses focus
 */
function initializeEmailCheck() {
    const emailField = document.querySelector('[name="email"]');
    if (!emailField) return;

    emailField.addEventListener('blur', function() {
        const email = this.value.trim();

        // Only check if email is valid
        if (!email || !validateEmail(email)) {
            return;
        }

        // Fetch email availability
        fetch('../back/check_email.php?email=' + encodeURIComponent(email))
            .then(response => response.json())
            .then(data => {
                if (!data.available) {
                    showFieldError('email', data.message);
                } else {
                    clearFieldError('email');
                }
            })
            .catch(error => {
                console.error('Error checking email:', error);
            });
    });
}

// ==================== Live Product Search (AJAX) ====================
/**
 * Initialize live product search functionality
 * As user types, send query to backend and display results dynamically
 */
function initializeSearchProducts() {
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');

    if (!searchInput) return;

    let searchTimeout;

    searchInput.addEventListener('input', function() {
        const query = this.value.trim();

        // Clear previous timeout
        clearTimeout(searchTimeout);

        // Clear results if query is empty
        if (query === '') {
            if (searchResults) {
                searchResults.innerHTML = '';
            }
            return;
        }

        // Debounce search requests (wait 300ms after user stops typing)
        searchTimeout = setTimeout(() => {
            performSearch(query);
        }, 300);
    });

    /**
     * Perform the actual search request
     */
    function performSearch(query) {
        fetch('../back/search_products.php?query=' + encodeURIComponent(query))
            .then(response => response.json())
            .then(data => {
                if (data.success && data.products.length > 0) {
                    displaySearchResults(data.products);
                } else {
                    if (searchResults) {
                        searchResults.innerHTML = '<p class="text-center">No products found</p>';
                    }
                }
            })
            .catch(error => {
                console.error('Search error:', error);
                if (searchResults) {
                    searchResults.innerHTML = '<p class="text-center alert alert-error">Error searching products</p>';
                }
            });
    }

    /**
     * Display search results in the grid
     */
    function displaySearchResults(products) {
        const resultsContainer = document.getElementById('products-grid');
        if (!resultsContainer) return;

        resultsContainer.innerHTML = '';

        products.forEach(product => {
            const productCard = createProductCard(product);
            resultsContainer.appendChild(productCard);
        });

        if (searchResults) {
            searchResults.textContent = `Found ${products.length} product(s)`;
        }
    }
}

// ==================== Product Card Creation ====================
/**
 * Create a product card element
 */
function createProductCard(product) {
    const card = document.createElement('div');
    card.className = 'product-card';

    // Determine stock status
    let stockBadge = '';
    let stockClass = '';
    if (product.stock <= 0) {
        stockBadge = 'Out of Stock';
        stockClass = 'out-of-stock';
    } else if (product.stock < 10) {
        stockBadge = 'Low Stock';
        stockClass = 'low-stock';
    } else {
        stockBadge = 'In Stock';
        stockClass = 'in-stock';
    }

    card.innerHTML = `
        <img src="${product.image_url}" alt="${product.name}" class="product-image">
        <div class="product-info">
            <span class="product-category">${product.category}</span>
            <h3 class="product-name">${product.name}</h3>
            <p class="product-description">${product.description}</p>
            <div class="product-footer">
                <span class="product-price">$${parseFloat(product.price).toFixed(2)}</span>
                <span class="product-stock stock-badge ${stockClass}">${stockBadge}</span>
            </div>
        </div>
        <button class="btn btn-primary" onclick="addToCart(${product.id})" ${product.stock <= 0 ? 'disabled' : ''}>
            Add to Cart
        </button>
    `;

    return card;
}

// ==================== Cart Functionality ====================
/**
 * Initialize cart functionality
 */
function initializeCartFunctionality() {
    const cartTableBody = document.querySelector('.cart-table tbody');
    if (!cartTableBody) return;

    // Add event listeners to delete buttons
    document.querySelectorAll('.remove-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const cartId = this.getAttribute('data-cart-id');
            removeFromCart(cartId);
        });
    });

    // Add event listeners to quantity inputs
    document.querySelectorAll('.cart-quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const cartId = this.getAttribute('data-cart-id');
            const newQuantity = parseInt(this.value);
            if (newQuantity > 0) {
                updateCartQuantity(cartId, newQuantity);
            }
        });
    });
}

/**
 * Add product to cart via AJAX
 */
function addToCart(productId) {
    fetch('../back/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessMessage('Product added to cart!');
                // Optionally update cart count or redirect to cart
            } else {
                showErrorMessage(data.error || 'Failed to add to cart');
            }
        })
        .catch(error => {
            console.error('Add to cart error:', error);
            showErrorMessage('An error occurred while adding to cart');
        });
}

/**
 * Remove item from cart via AJAX
 */
function removeFromCart(cartId) {
    if (!confirm('Are you sure you want to remove this item?')) {
        return;
    }

    fetch('../back/update_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            cart_id: cartId,
            action: 'delete'
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the row from the table
                const row = document.querySelector(`[data-cart-id="${cartId}"]`).closest('tr');
                row.remove();
                updateCartSummary();
                showSuccessMessage('Item removed from cart');
            } else {
                showErrorMessage(data.error || 'Failed to remove item');
            }
        })
        .catch(error => {
            console.error('Remove from cart error:', error);
            showErrorMessage('An error occurred while removing item');
        });
}

/**
 * Update cart item quantity via AJAX
 */
function updateCartQuantity(cartId, newQuantity) {
    fetch('../back/update_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            cart_id: cartId,
            action: 'update',
            quantity: newQuantity
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartSummary();
            } else {
                showErrorMessage(data.error || 'Failed to update quantity');
                // Reload page on error to reset quantities
                location.reload();
            }
        })
        .catch(error => {
            console.error('Update quantity error:', error);
            showErrorMessage('An error occurred while updating quantity');
        });
}

/**
 * Update the cart summary totals
 */
function updateCartSummary() {
    // Get all cart rows and recalculate totals
    const rows = document.querySelectorAll('.cart-table tbody tr');
    let subtotal = 0;
    let itemCount = 0;

    rows.forEach(row => {
        const quantityInput = row.querySelector('.cart-quantity-input');
        // Unit price is the second column
        const priceCell = row.querySelector('td:nth-child(2)');

        if (quantityInput && priceCell) {
            const quantity = parseInt(quantityInput.value, 10);
            const price = parseFloat(priceCell.textContent.replace('$', ''));

            if (!Number.isFinite(quantity) || !Number.isFinite(price)) {
                return;
            }
            const rowTotal = quantity * price;

            // Update the row total
            const totalCell = row.querySelector('td:nth-child(4)');
            if (totalCell) {
                totalCell.textContent = '$' + rowTotal.toFixed(2);
            }

            subtotal += rowTotal;
            itemCount += quantity;
        }
    });

    // Update summary
    const subtotalElement = document.querySelector('[data-summary="subtotal"]');
    const taxElement = document.querySelector('[data-summary="tax"]');
    const totalElement = document.querySelector('[data-summary="total"]');
    const itemCountElement = document.querySelector('[data-summary="items"]');

    if (subtotalElement) {
        subtotalElement.textContent = '$' + subtotal.toFixed(2);
    }

    if (taxElement) {
        const tax = subtotal * 0.1; // 10% tax
        taxElement.textContent = '$' + tax.toFixed(2);
    }

    if (totalElement) {
        const total = subtotal * 1.1;
        totalElement.textContent = '$' + total.toFixed(2);
    }

    if (itemCountElement) {
        itemCountElement.textContent = itemCount;
    }
}

// ==================== Form Submission ====================
/**
 * Initialize form submission handlers
 */
function initializeAuthForms() {
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');

    if (loginForm) {
        loginForm.addEventListener('submit', handleLoginSubmit);
    }

    if (registerForm) {
        registerForm.addEventListener('submit', handleRegisterSubmit);
    }
}

/**
 * Handle login form submission
 */
function handleLoginSubmit(e) {
    e.preventDefault();

    // Validate before submission
    const emailField = document.querySelector('#login-form [name="email"]');
    const passwordField = document.querySelector('#login-form [name="password"]');
    let isValid = true;

    if (!emailField.value.trim()) {
        showFieldError('email', 'Email is required');
        isValid = false;
    }

    if (!passwordField.value) {
        showFieldError('password', 'Password is required');
        isValid = false;
    }

    if (!isValid) return;

    // Submit form via AJAX
    fetch('../back/login.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            email: emailField.value.trim(),
            password: passwordField.value
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessMessage('Login successful! Redirecting...');
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000);
            } else if (data.errors) {
                Object.keys(data.errors).forEach(field => {
                    showFieldError(field, data.errors[field]);
                });
            } else {
                showErrorMessage(data.error || 'Login failed');
            }
        })
        .catch(error => {
            console.error('Login error:', error);
            showErrorMessage('An error occurred during login');
        });
}

/**
 * Handle register form submission
 */
function handleRegisterSubmit(e) {
    e.preventDefault();

    // Get all form fields
    const nameField = document.querySelector('#register-form [name="name"]');
    const emailField = document.querySelector('#register-form [name="email"]');
    const passwordField = document.querySelector('#register-form [name="password"]');
    const confirmPasswordField = document.querySelector('#register-form [name="confirmPassword"]');

    // Client-side validation
    let isValid = true;

    // Validate name
    if (!nameField.value.trim()) {
        showFieldError('name', 'Name is required');
        isValid = false;
    }

    // Validate email
    if (!emailField.value.trim()) {
        showFieldError('email', 'Email is required');
        isValid = false;
    } else if (!validateEmail(emailField.value.trim())) {
        showFieldError('email', 'Invalid email format');
        isValid = false;
    }

    // Validate password
    if (!passwordField.value) {
        showFieldError('password', 'Password is required');
        isValid = false;
    } else if (!validatePassword(passwordField.value)) {
        showFieldError('password', 'Password must be 8+ characters with a number');
        isValid = false;
    }

    // Validate confirm password
    if (!confirmPasswordField.value) {
        showFieldError('confirmPassword', 'Please confirm your password');
        isValid = false;
    } else if (passwordField.value !== confirmPasswordField.value) {
        showFieldError('confirmPassword', 'Passwords do not match');
        isValid = false;
    }

    if (!isValid) return;

    // Submit form via AJAX
    fetch('../back/register.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            name: nameField.value.trim(),
            email: emailField.value.trim(),
            password: passwordField.value,
            confirmPassword: confirmPasswordField.value
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessMessage('Registration successful! Redirecting...');
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000);
            } else if (data.errors) {
                Object.keys(data.errors).forEach(field => {
                    showFieldError(field, data.errors[field]);
                });
            } else {
                showErrorMessage(data.error || 'Registration failed');
            }
        })
        .catch(error => {
            console.error('Registration error:', error);
            showErrorMessage('An error occurred during registration');
        });
}

// ==================== Utility Functions ====================
/**
 * Show success message to user
 */
function showSuccessMessage(message) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'alert alert-info';
    messageDiv.textContent = message;
    messageDiv.style.position = 'fixed';
    messageDiv.style.top = '80px';
    messageDiv.style.left = '50%';
    messageDiv.style.transform = 'translateX(-50%)';
    messageDiv.style.zIndex = '9999';
    messageDiv.style.minWidth = '300px';

    document.body.appendChild(messageDiv);

    setTimeout(() => {
        messageDiv.remove();
    }, 3000);
}

/**
 * Show error message to user
 */
function showErrorMessage(message) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'alert alert-error';
    messageDiv.textContent = message;
    messageDiv.style.position = 'fixed';
    messageDiv.style.top = '80px';
    messageDiv.style.left = '50%';
    messageDiv.style.transform = 'translateX(-50%)';
    messageDiv.style.zIndex = '9999';
    messageDiv.style.minWidth = '300px';

    document.body.appendChild(messageDiv);

    setTimeout(() => {
        messageDiv.remove();
    }, 4000);
}

/**
 * Log out the current user
 */
function logout() {
    if (confirm('Are you sure you want to logout?')) {
        fetch('../back/logout.php', { method: 'POST' })
            .then(() => {
                window.location.href = '../index.php';
            });
    }
}
