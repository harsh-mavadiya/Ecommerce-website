/**
 * Main JavaScript file for ShopSphere E-Commerce Platform
 * Handles all client-side functionality including AJAX calls, UI interactions, and dynamic content
 */

// ====================== GLOBAL VARIABLES ======================
let currentRating = 0;          // For product review rating
let currentStep = 0;            // For checkout steps
let searchTimeout;              // For debouncing search suggestions

// ====================== DOCUMENT READY ======================
document.addEventListener('DOMContentLoaded', function () {
    // Initialize all components
    initMobileMenu();
    initBackToTop();
    initQuantityButtons();
    initProductTabs();
    initReviewStars();
    initCheckoutSteps();
    initPaymentMethods();
    initSearchInput();
    initLazyLoading();

    // Start countdown if exists
    if (document.getElementById('countdown')) {
        startCountdown(7, 12, 30, 45); // Example: 7 days, 12 hours, 30 minutes, 45 seconds
    }
});

// ====================== UTILITY FUNCTIONS ======================

/**
 * Show a toast notification
 * @param {string} message - Message to display
 * @param {string} type - 'success', 'error', or 'info'
 */
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
        <span>${message}</span>
    `;

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 3000);
}

/**
 * Update the cart count in the header
 * @param {number} count - New cart count
 */
function updateCartCount(count) {
    const cartCount = document.querySelector('.cart-count');
    if (cartCount) {
        if (count > 0) {
            cartCount.textContent = count;
            cartCount.style.display = 'inline';
        } else {
            cartCount.style.display = 'none';
        }
    }
}

/**
 * Debounce function to limit rapid function calls
 * @param {Function} func - Function to debounce
 * @param {number} wait - Milliseconds to wait
 * @returns {Function} Debounced function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// ====================== INITIALIZATION FUNCTIONS ======================

/**
 * Initialize mobile menu toggle
 */
function initMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('nav ul');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('show');
        });
    }
}

/**
 * Initialize back to top button
 */
function initBackToTop() {
    const backToTop = document.querySelector('.back-to-top');
    if (!backToTop) return;

    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTop.style.display = 'block';
        } else {
            backToTop.style.display = 'none';
        }
    });

    backToTop.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

/**
 * Initialize quantity increment/decrement buttons
 */
function initQuantityButtons() {
    document.querySelectorAll('.quantity-selector button').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const input = this.parentElement.querySelector('input[type="number"]');
            if (!input) return;

            if (this.textContent === '+') {
                if (parseInt(input.value) < parseInt(input.max)) {
                    input.value = parseInt(input.value) + 1;
                }
            } else if (this.textContent === '-') {
                if (parseInt(input.value) > parseInt(input.min)) {
                    input.value = parseInt(input.value) - 1;
                }
            }
        });
    });
}

/**
 * Initialize product tabs (Description, Specifications, Reviews)
 */
function initProductTabs() {
    const tabs = document.querySelectorAll('.tabs-header .tab-btn');
    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            const target = this.getAttribute('onclick')?.match(/'([^']+)'/)?.[1];
            if (target) {
                showTab(target);
            } else {
                // Alternative: use data attribute
                const tabId = this.dataset.tab;
                if (tabId) showTab(tabId);
            }
        });
    });
}

/**
 * Show a specific product tab
 * @param {string} tabName - Name of the tab to show
 */
function showTab(tabName) {
    // Hide all tab panes
    document.querySelectorAll('.tab-pane').forEach(pane => {
        pane.classList.remove('active');
    });

    // Remove active class from all tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });

    // Show selected tab
    const selectedPane = document.getElementById(tabName + '-tab');
    if (selectedPane) {
        selectedPane.classList.add('active');
    }

    // Activate the clicked button (find by onclick or data)
    const activeBtn = Array.from(document.querySelectorAll('.tab-btn')).find(btn =>
        btn.getAttribute('onclick')?.includes(tabName) || btn.dataset.tab === tabName
    );
    if (activeBtn) {
        activeBtn.classList.add('active');
    }
}

/**
 * Initialize star rating for review form
 */
function initReviewStars() {
    const stars = document.querySelectorAll('.stars i');
    stars.forEach((star, index) => {
        star.addEventListener('click', () => {
            setRating(index + 1);
        });
        star.addEventListener('mouseover', () => {
            highlightStars(index + 1);
        });
        star.addEventListener('mouseout', () => {
            highlightStars(currentRating);
        });
    });
}

/**
 * Set rating value and update star display
 * @param {number} rating - Rating value (1-5)
 */
function setRating(rating) {
    currentRating = rating;
    const ratingInput = document.getElementById('rating-value');
    if (ratingInput) {
        ratingInput.value = rating;
    }
    highlightStars(rating);
}

/**
 * Highlight stars up to given rating
 * @param {number} rating - Number of stars to highlight
 */
function highlightStars(rating) {
    const stars = document.querySelectorAll('.stars i');
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('far');
            star.classList.add('fas');
        } else {
            star.classList.remove('fas');
            star.classList.add('far');
        }
    });
}

/**
 * Initialize checkout steps navigation
 */
function initCheckoutSteps() {
    // No need for click handlers here; they are inline in HTML
    // But we can define the functions globally
}

/**
 * Navigate to next checkout step
 * @param {number} step - Step number to go to (1 or 2)
 */
function nextStep(step) {
    document.getElementById('address-section').style.display = 'none';
    document.getElementById('delivery-section').style.display = 'none';
    document.getElementById('payment-section').style.display = 'none';

    if (step === 1) {
        document.getElementById('delivery-section').style.display = 'block';
        updateStepIndicator(1);
    } else if (step === 2) {
        document.getElementById('payment-section').style.display = 'block';
        updateStepIndicator(2);
    }
}

/**
 * Navigate to previous checkout step
 * @param {number} step - Step number to go back from
 */
function prevStep(step) {
    document.getElementById('address-section').style.display = 'none';
    document.getElementById('delivery-section').style.display = 'none';
    document.getElementById('payment-section').style.display = 'none';

    if (step === 1) {
        document.getElementById('address-section').style.display = 'block';
        updateStepIndicator(0);
    } else if (step === 2) {
        document.getElementById('delivery-section').style.display = 'block';
        updateStepIndicator(1);
    }
}

/**
 * Update checkout step indicator
 * @param {number} step - Current step index (0,1,2)
 */
function updateStepIndicator(step) {
    const steps = document.querySelectorAll('.step');
    steps.forEach((s, index) => {
        if (index <= step) {
            s.classList.add('active');
        } else {
            s.classList.remove('active');
        }
    });
}

/**
 * Initialize payment method selection
 */
function initPaymentMethods() {
    document.querySelectorAll('.payment-option').forEach(opt => {
        opt.addEventListener('click', function () {
            const method = this.querySelector('span')?.textContent.toLowerCase() ||
                this.getAttribute('onclick')?.match(/'([^']+)'/)?.[1];
            if (method) {
                selectPayment(method);
            }
        });
    });
}

/**
 * Select payment method and show relevant details
 * @param {string} method - Payment method ('upi', 'card', 'cod')
 */
function selectPayment(method) {
    document.getElementById('payment_method').value = method;

    // Update UI
    document.querySelectorAll('.payment-option').forEach(opt => {
        opt.classList.remove('selected');
    });
    event.currentTarget.classList.add('selected');

    // Show/hide payment details
    document.getElementById('upi-section').style.display = 'none';
    document.getElementById('card-section').style.display = 'none';

    if (method === 'upi') {
        document.getElementById('upi-section').style.display = 'block';
    } else if (method === 'card') {
        document.getElementById('card-section').style.display = 'block';
    }
}

/**
 * Initialize search input with suggestions
 */
function initSearchInput() {
    const searchInput = document.querySelector('.search-bar input');
    if (!searchInput) return;

    searchInput.addEventListener('input', debounce(function (e) {
        const query = e.target.value.trim();
        if (query.length > 2) {
            fetchSearchSuggestions(query);
        } else {
            hideSuggestions();
        }
    }, 300));
}

/**
 * Fetch search suggestions from server
 * @param {string} query - Search query
 */
function fetchSearchSuggestions(query) {
    fetch(`ajax/search_suggestions.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            displaySuggestions(data);
        })
        .catch(error => console.error('Error fetching suggestions:', error));
}

/**
 * Display search suggestions dropdown
 * @param {Array} suggestions - Array of suggestion objects
 */
function displaySuggestions(suggestions) {
    // Implementation depends on UI design
    // For simplicity, we'll just log
    console.log('Suggestions:', suggestions);
}

/**
 * Hide suggestions dropdown
 */
function hideSuggestions() {
    // Hide suggestions dropdown
}

/**
 * Initialize lazy loading for images
 */
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    if (!images.length) return;

    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));
}

// ====================== PRODUCT FUNCTIONS ======================

/**
 * Add product to cart via AJAX
 * @param {number} productId - ID of product
 * @param {number} quantity - Quantity to add (default 1)
 */
function addToCart(productId, quantity = 1) {
    fetch('ajax/add_to_cart.php', {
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
                showToast('Product added to cart!', 'success');
                updateCartCount(data.cart_count);
            } else {
                showToast(data.message || 'Please login first', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred', 'error');
        });
}

/**
 * Add product to wishlist
 * @param {number} productId - ID of product
 */
function addToWishlist(productId) {
    fetch('ajax/add_to_wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ product_id: productId })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Added to wishlist!', 'success');
                // Optionally update UI
            } else {
                showToast(data.message || 'Please login first', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred', 'error');
        });
}

/**
 * Apply coupon code
 */
function applyCoupon() {
    const couponInput = document.getElementById('coupon-code');
    if (!couponInput) return;

    const coupon = couponInput.value.trim();
    if (!coupon) {
        showToast('Please enter a coupon code', 'error');
        return;
    }

    fetch('ajax/apply_coupon.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ coupon: coupon })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Coupon applied!', 'success');
                // Update cart total
                if (data.new_total) {
                    document.querySelector('.summary-row.total span:last-child').textContent = '₹' + data.new_total;
                }
            } else {
                showToast(data.message || 'Invalid coupon', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred', 'error');
        });
}

/**
 * Clear entire cart
 */
function clearCart() {
    if (confirm('Clear your entire cart?')) {
        window.location.href = 'cart.php?clear=all';
    }
}

/**
 * Quick view product
 * @param {number} productId - ID of product
 */
function quickView(productId) {
    fetch(`ajax/quick_view.php?id=${productId}`)
        .then(response => response.text())
        .then(html => {
            const modal = document.getElementById('quick-view-modal');
            modal.innerHTML = html;
            modal.style.display = 'block';
        })
        .catch(error => console.error('Error:', error));
}

/**
 * Close modal
 */
function closeModal() {
    document.querySelectorAll('.modal').forEach(modal => {
        modal.style.display = 'none';
    });
}

// ====================== FILTER FUNCTIONS ======================

/**
 * Filter products by type (for homepage tabs)
 * @param {string} type - 'bestsellers', 'deals', 'recommended'
 */
function filterProducts(type) {
    const grid = document.getElementById('product-grid');
    if (!grid) return;

    // Update active tab
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');

    // Show loading
    grid.innerHTML = '<div class="loading-spinner"></div>';

    fetch(`ajax/filter_products.php?type=${type}`)
        .then(response => response.text())
        .then(html => {
            grid.innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            grid.innerHTML = '<p class="error">Failed to load products.</p>';
        });
}

/**
 * Apply price filter on products page
 */
function applyPriceFilter() {
    const min = document.getElementById('min-price').value;
    const max = document.getElementById('max-price').value;
    const url = new URL(window.location.href);
    url.searchParams.set('min_price', min);
    url.searchParams.set('max_price', max);
    window.location.href = url.toString();
}

/**
 * Apply sort option
 */
function applySort() {
    const sort = document.getElementById('sort-by').value;
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sort);
    window.location.href = url.toString();
}

/**
 * Filter by rating
 * @param {number} rating - Minimum rating
 */
function filterByRating(rating) {
    const url = new URL(window.location.href);
    url.searchParams.set('rating', rating);
    window.location.href = url.toString();
}

/**
 * Clear all filters
 */
function clearFilters() {
    window.location.href = 'products.php';
}

/**
 * Change product view (grid/list)
 * @param {string} view - 'grid' or 'list'
 */
function changeView(view) {
    const grid = document.getElementById('products-grid');
    if (!grid) return;

    if (view === 'grid') {
        grid.classList.remove('list-view');
        document.querySelectorAll('.view-btn')[0].classList.add('active');
        document.querySelectorAll('.view-btn')[1].classList.remove('active');
    } else {
        grid.classList.add('list-view');
        document.querySelectorAll('.view-btn')[0].classList.remove('active');
        document.querySelectorAll('.view-btn')[1].classList.add('active');
    }
}

// ====================== IMAGE GALLERY ======================

/**
 * Change main product image
 * @param {string} src - Image source URL
 */
function changeImage(src) {
    const mainImage = document.getElementById('main-product-image');
    if (mainImage) {
        mainImage.src = src;
    }
}

// ====================== COUNTDOWN TIMER ======================

/**
 * Start a countdown timer
 * @param {number} days - Days
 * @param {number} hours - Hours
 * @param {number} minutes - Minutes
 * @param {number} seconds - Seconds
 */
function startCountdown(days, hours, minutes, seconds) {
    const countdownDate = new Date();
    countdownDate.setDate(countdownDate.getDate() + days);
    countdownDate.setHours(countdownDate.getHours() + hours);
    countdownDate.setMinutes(countdownDate.getMinutes() + minutes);
    countdownDate.setSeconds(countdownDate.getSeconds() + seconds);

    const x = setInterval(function () {
        const now = new Date().getTime();
        const distance = countdownDate - now;

        const d = Math.floor(distance / (1000 * 60 * 60 * 24));
        const h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const s = Math.floor((distance % (1000 * 60)) / 1000);

        document.querySelector('.countdown .days').textContent = d.toString().padStart(2, '0');
        document.querySelector('.countdown .hours').textContent = h.toString().padStart(2, '0');
        document.querySelector('.countdown .minutes').textContent = m.toString().padStart(2, '0');
        document.querySelector('.countdown .seconds').textContent = s.toString().padStart(2, '0');

        if (distance < 0) {
            clearInterval(x);
            document.querySelector('.countdown').innerHTML = "<span class='expired'>Offer Expired</span>";
        }
    }, 1000);
}

// ====================== NEWSLETTER ======================

/**
 * Subscribe to newsletter
 */
function subscribeNewsletter() {
    const email = document.getElementById('newsletter-email').value.trim();
    if (!email) {
        showToast('Please enter your email', 'error');
        return;
    }

    fetch('ajax/subscribe_newsletter.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ email: email })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Subscribed successfully!', 'success');
                document.getElementById('newsletter-email').value = '';
            } else {
                showToast(data.message || 'Subscription failed', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred', 'error');
        });
}

// ====================== REVIEW FORM ======================

/**
 * Show review form
 */
function showReviewForm() {
    document.getElementById('review-form').style.display = 'block';
}

// ====================== TRACK ORDER ======================

/**
 * Track an order
 * @param {string} orderId - Order number or ID
 */
function trackOrder(orderId) {
    fetch(`ajax/track_order.php?order_id=${orderId}`)
        .then(response => response.json())
        .then(data => {
            // Update tracking UI
            updateTrackingStatus(data);
        })
        .catch(error => console.error('Error:', error));
}

/**
 * Update tracking status display
 * @param {Object} data - Tracking data
 */
function updateTrackingStatus(data) {
    const steps = document.querySelectorAll('.tracking-step');
    data.steps.forEach((step, index) => {
        if (step.completed) {
            steps[index].classList.add('completed');
        }
    });
}

// ====================== UTILITY FOR CART PAGE ======================

/**
 * Increment quantity in cart (inline buttons)
 * @param {HTMLElement} btn - Button element
 */
function incrementQuantity(btn) {
    const input = btn.parentElement.querySelector('input[type=number]');
    if (input && parseInt(input.value) < parseInt(input.max)) {
        input.value = parseInt(input.value) + 1;
    }
}

/**
 * Decrement quantity in cart
 * @param {HTMLElement} btn - Button element
 */
function decrementQuantity(btn) {
    const input = btn.parentElement.querySelector('input[type=number]');
    if (input && input.value > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

// ====================== EXPOSE FUNCTIONS GLOBALLY ======================
// Make functions available to inline event handlers
window.addToCart = addToCart;
window.addToWishlist = addToWishlist;
window.applyCoupon = applyCoupon;
window.clearCart = clearCart;
window.quickView = quickView;
window.closeModal = closeModal;
window.filterProducts = filterProducts;
window.applyPriceFilter = applyPriceFilter;
window.applySort = applySort;
window.filterByRating = filterByRating;
window.clearFilters = clearFilters;
window.changeView = changeView;
window.changeImage = changeImage;
window.showTab = showTab;
window.setRating = setRating;
window.nextStep = nextStep;
window.prevStep = prevStep;
window.selectPayment = selectPayment;
window.subscribeNewsletter = subscribeNewsletter;
window.showReviewForm = showReviewForm;
window.incrementQuantity = incrementQuantity;
window.decrementQuantity = decrementQuantity;
window.showToast = showToast;

window.updateCartCount = updateCartCount;