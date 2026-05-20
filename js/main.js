// Cart functionality
function updateCartCount(count) {
    const cartCountElement = document.getElementById('cart-count');
    if (cartCountElement) {
        cartCountElement.textContent = count;
    }
}

function addToCart(productId) {
    const quantity = 1;
    
    fetch('php/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount(data.cart_count);
            showNotification('Товар додано в кошик!', 'success');
        } else {
            showNotification(data.message || 'Помилка при додаванні товару', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Помилка при додаванні товару', 'error');
    });
}

// Favorites functionality
function toggleFavorite(productId, buttonElement) {
    fetch('php/toggle_favorite.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.is_favorite) {
                buttonElement.classList.add('active');
                if (!buttonElement.querySelector('.heart-icon')) {
                    buttonElement.innerHTML = '<svg class="heart-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.75"><path d="M12 20.5l-1.45-1.32C5.4 14.36 2 11.28 2 7.5A4.5 4.5 0 0 1 6.5 3c2.09 0 3.09 1.24 3.5 2.09C10.41 4.24 11.41 3 13.5 3A4.5 4.5 0 0 1 18 7.5c0 3.78-3.4 6.86-8.55 11.68L12 20.5z"/></svg>';
                }
                showNotification('Додано в обране', 'success');
            } else {
                buttonElement.classList.remove('active');
                if (!buttonElement.querySelector('.heart-icon')) {
                    buttonElement.innerHTML = '<svg class="heart-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M12 20.5l-1.45-1.32C5.4 14.36 2 11.28 2 7.5A4.5 4.5 0 0 1 6.5 3c2.09 0 3.09 1.24 3.5 2.09C10.41 4.24 11.41 3 13.5 3A4.5 4.5 0 0 1 18 7.5c0 3.78-3.4 6.86-8.55 11.68L12 20.5z"/></svg>';
                }
                showNotification('Видалено з обраного', 'success');
            }
        } else {
            showNotification(data.message || 'Помилка', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Помилка', 'error');
    });
}

function showNotification(message, type = 'success') {
    // Remove existing notification if any
    const existingNotification = document.querySelector('.cart-notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `cart-notification cart-notification-${type}`;
    notification.textContent = message;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === 'success' ? '#28a745' : '#dc3545'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        animation: slideIn 0.3s ease;
        font-weight: 500;
    `;
    
    // Add animation keyframes if not exists
    if (!document.querySelector('#notification-styles')) {
        const style = document.createElement('style');
        style.id = 'notification-styles';
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    document.body.appendChild(notification);
    
    // Remove notification after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

function calculateTotal() {
    const quantityInputs = document.querySelectorAll('input[name="quantity[]"]');
    let total = 0;
    
    quantityInputs.forEach(input => {
        const quantity = parseInt(input.value) || 0;
        const price = parseFloat(input.dataset.price) || 0;
        total += quantity * price;
    });
    
    const totalPriceElement = document.getElementById('totalPrice');
    if (totalPriceElement) {
        totalPriceElement.textContent = total.toFixed(2) + ' грн';
    }
}

// Initialize cart count on page load
document.addEventListener('DOMContentLoaded', function() {
    // Get cart count from PHP session (passed in cart-count element)
    const cartCountElement = document.getElementById('cart-count');
    if (cartCountElement) {
        const initialCount = parseInt(cartCountElement.textContent) || 0;
        updateCartCount(initialCount);
    }
    
    // Initialize order form total calculation
    const orderForm = document.getElementById('orderForm');
    if (orderForm) {
        calculateTotal();
    }

    // Profile dropdown
    const closeAllDropdowns = () => {
        document.querySelectorAll('[data-dropdown].is-open').forEach((dropdown) => {
            dropdown.classList.remove('is-open');
            const t = dropdown.querySelector('.nav-dropdown__toggle');
            t?.classList.remove('is-active');
            t?.setAttribute('aria-expanded', 'false');
        });
    };

    document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
        const toggle = dropdown.querySelector('.nav-dropdown__toggle');
        const menu = dropdown.querySelector('.nav-dropdown__menu');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const isOpen = dropdown.classList.contains('is-open');
            closeAllDropdowns();
            if (!isOpen) {
                dropdown.classList.add('is-open');
                toggle.classList.add('is-active');
                toggle.setAttribute('aria-expanded', 'true');
            }
        });

        menu.querySelectorAll('a.nav-dropdown__item').forEach((link) => {
            link.addEventListener('click', () => {
                closeAllDropdowns();
            });
        });
    });

    document.addEventListener('click', (e) => {
        if (e.target.closest('.nav-dropdown__toggle')) return;
        if (e.target.closest('.nav-dropdown__menu')) return;
        closeAllDropdowns();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllDropdowns();
        }
    });
});

// Smooth scroll for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Mobile menu toggle (if needed in future)
function toggleMobileMenu() {
    const navMenu = document.querySelector('.nav-menu');
    if (navMenu) {
        navMenu.classList.toggle('active');
    }
}

// Form validation helpers
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^[\d\s\-\+\(\)]+$/;
    return re.test(phone);
}

// Add form validation to order form
const orderForm = document.getElementById('orderForm');
if (orderForm) {
    orderForm.addEventListener('submit', function(e) {
        const email = document.getElementById('customer_email').value;
        const phone = document.getElementById('customer_phone').value;
        
        if (!validateEmail(email)) {
            e.preventDefault();
            alert('Будь ласка, введіть коректний email');
            return;
        }
        
        if (!validatePhone(phone)) {
            e.preventDefault();
            alert('Будь ласка, введіть коректний номер телефону');
            return;
        }
    });
}

// Image preview for file uploads
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('imagePreview');
            if (preview) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Add image preview to admin forms
const imageInputs = document.querySelectorAll('input[type="file"][accept="image/*"]');
imageInputs.forEach(input => {
    input.addEventListener('change', function() {
        previewImage(this);
    });
});

// Confirm delete actions
document.querySelectorAll('.btn-danger').forEach(button => {
    if (button.textContent.includes('Видалити')) {
        button.addEventListener('click', function(e) {
            if (!confirm('Ви впевнені, що хочете видалити цей елемент?')) {
                e.preventDefault();
            }
        });
    }
});

// Lazy loading for images
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src || img.src;
                img.classList.add('loaded');
                observer.unobserve(img);
            }
        });
    });
    
    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

// Add loading animation
window.addEventListener('load', function() {
    document.body.classList.add('loaded');
});

// Product search/filter functionality
function filterProducts(category) {
    const products = document.querySelectorAll('.product-card');
    products.forEach(product => {
        const productCategory = product.querySelector('.product-category');
        if (category === '' || productCategory.textContent === category) {
            product.style.display = 'block';
        } else {
            product.style.display = 'none';
        }
    });
}

// Add to cart with AJAX (for future enhancement)
function addToCartAjax(productId, quantity = 1) {
    fetch('php/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount();
            alert('Товар додано в кошик!');
        } else {
            alert('Помилка при додаванні товару');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

// Quantity increment/decrement buttons
function setupQuantityButtons() {
    const quantityInputs = document.querySelectorAll('input[type="number"]');
    quantityInputs.forEach(input => {
        const wrapper = input.parentElement;
        
        // Create decrement button
        const decrementBtn = document.createElement('button');
        decrementBtn.textContent = '-';
        decrementBtn.type = 'button';
        decrementBtn.className = 'quantity-btn quantity-decrement';
        decrementBtn.addEventListener('click', () => {
            const currentValue = parseInt(input.value) || 0;
            const minValue = parseInt(input.min) || 0;
            if (currentValue > minValue) {
                input.value = currentValue - 1;
                input.dispatchEvent(new Event('change'));
            }
        });
        
        // Create increment button
        const incrementBtn = document.createElement('button');
        incrementBtn.textContent = '+';
        incrementBtn.type = 'button';
        incrementBtn.className = 'quantity-btn quantity-increment';
        incrementBtn.addEventListener('click', () => {
            const currentValue = parseInt(input.value) || 0;
            const maxValue = parseInt(input.max) || 999;
            if (currentValue < maxValue) {
                input.value = currentValue + 1;
                input.dispatchEvent(new Event('change'));
            }
        });
        
        wrapper.insertBefore(decrementBtn, input);
        wrapper.appendChild(incrementBtn);
    });
}

/** Поточний рік у футері (© …) */
function initSiteYear() {
    const year = new Date().getFullYear();
    document.querySelectorAll('[data-site-year]').forEach((el) => {
        el.textContent = year;
    });
}

initSiteYear();

document.addEventListener('DOMContentLoaded', () => {
    initSiteYear();
    setupQuantityButtons();
});
