<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Support & Services';
include __DIR__ . '/includes/header.php';

// Check which tab is active
$activeTab = $_GET['tab'] ?? 'faq';
$validTabs = ['faq', 'tracking', 'policies', 'contact'];
if (!in_array($activeTab, $validTabs)) {
    $activeTab = 'faq';
}
?>

<div class="page-header">
    <div class="container">
        <h1 class="animate-on-scroll">Support & <em>Services</em></h1>
        <div class="breadcrumb animate-on-scroll">
            <a href="<?= BASE_URL ?>/">Home</a>
            <span>/</span>
            <span>Support</span>
        </div>
    </div>
</div>

<div class="container" style="padding-bottom: 100px;">
    <div class="support-layout">
        <!-- Support Navigation -->
        <aside class="support-sidebar animate-on-scroll animate-left">
            <div class="support-nav-card">
                <a href="?tab=faq" class="support-nav-item <?= $activeTab === 'faq' ? 'active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <span>Help Center & FAQ</span>
                </a>
                <a href="?tab=tracking" class="support-nav-item <?= $activeTab === 'tracking' ? 'active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y='3' width='15' height='13' rx='2' ry='2'/><polygon points='16 8 20 8 23 11 23 16 16 16 16 8'/><circle cx='5.5' cy='18.5' r='2.5'/><circle cx='18.5' cy='18.5' r='2.5'/></svg>
                    <span>Order Tracking</span>
                </a>
                <a href="?tab=policies" class="support-nav-item <?= $activeTab === 'policies' ? 'active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    <span>Shipping & Returns</span>
                </a>
                <a href="?tab=contact" class="support-nav-item <?= $activeTab === 'contact' ? 'active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <span>Contact Customer Care</span>
                </a>
            </div>

            <!-- Quick Contacts Card -->
            <div class="quick-contact-card">
                <h4>Direct Contact</h4>
                <p>Have questions? Reach out directly via phone or email.</p>
                <div class="direct-links">
                    <a href="mailto:muhammadabdullaha182@gmail.com">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <span>muhammadabdullaha182@gmail.com</span>
                    </a>
                    <a href="tel:+92 321 8476182">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span>+92 300 1234567</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Support Content Panels -->
        <main class="support-main animate-on-scroll">
            
            <!-- Tab FAQ -->
            <?php if ($activeTab === 'faq'): ?>
            <div class="support-panel">
                <h2>Help Center & <em>FAQ</em></h2>
                <p class="panel-desc">Search or browse frequently asked questions to find quick answers about payments, orders, and products.</p>
                
                <div class="faq-search">
                    <input type="text" id="faqSearchInput" placeholder="Type keywords to search FAQs..." oninput="filterFAQs()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>

                <div class="faq-accordion-group">
                    <div class="faq-item">
                        <button class="faq-trigger" onclick="toggleFAQ(this)">
                            <span>How long does shipping take?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-content">
                            <p>Standard delivery typically takes 3 to 5 business days, depending on your region. Express shipping options are available at checkout, delivering within 1 to 2 business days.</p>
                        </div>
                    </div>
                    
                    <div class="faq-item">
                        <button class="faq-trigger" onclick="toggleFAQ(this)">
                            <span>What is your return policy?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-content">
                            <p>We offer a 30-day hassle-free return policy. If you're not completely satisfied with your purchase, you can return items in their original condition and packaging for a full refund or exchange.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-trigger" onclick="toggleFAQ(this)">
                            <span>Are payments secure on LuxeCart?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-content">
                            <p>Absolutely. We encrypt all payment details using industry-standard SSL (Secure Sockets Layer) technology. We never store credit card details on our local servers.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-trigger" onclick="toggleFAQ(this)">
                            <span>Can I change or cancel my order?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-content">
                            <p>Orders can be cancelled or modified within 1 hour of placing them. Please head over to the Contact page or send us an email immediately at muhammadabdullaha182@gmail.com with your Order ID.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <button class="faq-trigger" onclick="toggleFAQ(this)">
                            <span>Do you offer warranty on electronics?</span>
                            <span class="faq-icon">+</span>
                        </button>
                        <div class="faq-content">
                            <p>Yes, all electronics sold on LuxeCart come with a 1-year manufacturer warranty. The warranty details are automatically sent to your email along with the digital invoice upon successful purchase.</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Tab Order Tracking -->
            <?php if ($activeTab === 'tracking'): ?>
            <div class="support-panel">
                <h2>Track Your <em>Order</em></h2>
                <p class="panel-desc">Enter your Order reference code and billing email address to check the live transit status of your shipment.</p>
                
                <form class="tracking-form" onsubmit="handleTrackOrder(event)">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="trackOrderId">Order Reference (e.g. #LC-7392)</label>
                            <input type="text" id="trackOrderId" placeholder="e.g. #LC-7392" required>
                        </div>
                        <div class="form-group">
                            <label for="trackEmail">Billing Email</label>
                            <input type="email" id="trackEmail" placeholder="Enter your email" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Track Order</button>
                </form>

                <!-- Tracking Visual Result -->
                <div id="trackingResult" class="tracking-result-box" style="display: none;">
                    <div class="tracking-summary-header">
                        <div>
                            <span class="order-ref" id="resultOrderId">Order #LC-7392</span>
                            <p class="courier">Shipped via LuxeLogistics — Tracking ID: LL-582910</p>
                        </div>
                        <span class="badge badge-featured" id="resultStatus">In Transit</span>
                    </div>

                    <div class="tracking-stepper">
                        <div class="step-point completed">
                            <div class="point-dot"></div>
                            <div class="point-label">
                                <strong>Order Placed</strong>
                                <span>June 20, 2026 - 10:42 AM</span>
                            </div>
                        </div>
                        <div class="step-point completed">
                            <div class="point-dot"></div>
                            <div class="point-label">
                                <strong>Payment Verified & Packed</strong>
                                <span>June 20, 2026 - 02:15 PM</span>
                            </div>
                        </div>
                        <div class="step-point active">
                            <div class="point-dot"></div>
                            <div class="point-label">
                                <strong>Shipped & In Transit</strong>
                                <span>June 21, 2026 - 09:00 AM</span>
                            </div>
                        </div>
                        <div class="step-point">
                            <div class="point-dot"></div>
                            <div class="point-label">
                                <strong>Out for Delivery</strong>
                                <span>Scheduled Today</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Tab Policies -->
            <?php if ($activeTab === 'policies'): ?>
            <div class="support-panel">
                <h2>Shipping & <em>Returns</em> Policy</h2>
                
                <div class="policy-section">
                    <h3>1. Shipping Coverage & Rates</h3>
                    <p>We deliver worldwide using premium air couriers. Standard delivery is complimentary on all orders exceeding $150. For orders under $150, a flat shipping fee is calculated dynamically at the checkout panel.</p>
                    <table>
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th>Delivery Duration</th>
                                <th>Cost</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Standard Courier</td>
                                <td>3 - 5 business days</td>
                                <td>Free (over $150) / $9.99</td>
                            </tr>
                            <tr>
                                <td>Express Priority</td>
                                <td>1 - 2 business days</td>
                                <td>$19.99 flat rate</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="policy-section" style="margin-top: 40px;">
                    <h3>2. Exchange and Return Policy</h3>
                    <p>We want you to love your purchase. If you need to make a return, we accept items back within 30 days of shipment delivery. All returned merchandise must be unworn, undamaged, and complete with all original labels and tags attached.</p>
                    <p>To initiate a return request, please go to the Contact section, state your order number, or send an email directly to muhammadabdullaha182@gmail.com. We will email a prepaid shipment return label back to you within 24 hours.</p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Tab Contact -->
            <?php if ($activeTab === 'contact'): ?>
            <div class="support-panel">
                <h2>Contact <em>Customer Care</em></h2>
                <p class="panel-desc">Have a specific question or order request? Fill in the details below and our team will get back to you within 12 hours.</p>
                
                <form class="support-contact-form" onsubmit="handleContactSubmit(event)">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contactName">Full Name</label>
                            <input type="text" id="contactName" placeholder="Your name" required>
                        </div>
                        <div class="form-group">
                            <label for="contactEmail">Email Address</label>
                            <input type="email" id="contactEmail" placeholder="yourname@example.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="contactSubject">Subject / Query Topic</label>
                        <select id="contactSubject" required>
                            <option value="" disabled selected>Select an option</option>
                            <option value="order">Order Inquiry / Tracking</option>
                            <option value="return">Returns & Refunds</option>
                            <option value="product">Product Details & Sizing</option>
                            <option value="partnership">Business Collaborations</option>
                            <option value="other">Other Issues</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="contactMessage">Your Message</label>
                        <textarea id="contactMessage" rows="6" placeholder="Describe your request in detail..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
            <?php endif; ?>

        </main>
    </div>
</div>

<script>
/**
 * Interactive Accordion Toggle
 */
function toggleFAQ(button) {
    const parent = button.parentElement;
    const content = parent.querySelector('.faq-content');
    const icon = button.querySelector('.faq-icon');
    
    // Check if open
    const isOpen = parent.classList.contains('active');
    
    // Close all FAQs first for clean accordion action
    document.querySelectorAll('.faq-item').forEach(item => {
        item.classList.remove('active');
        item.querySelector('.faq-content').style.maxHeight = null;
        item.querySelector('.faq-icon').textContent = '+';
    });
    
    if (!isOpen) {
        parent.classList.add('active');
        content.style.maxHeight = content.scrollHeight + 'px';
        icon.textContent = '−';
    }
}

/**
 * Filter FAQs based on Search input
 */
function filterFAQs() {
    const query = document.getElementById('faqSearchInput').value.toLowerCase();
    document.querySelectorAll('.faq-item').forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(query)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}

/**
 * Handle Order Tracking simulation
 */
function handleTrackOrder(e) {
    e.preventDefault();
    const orderId = document.getElementById('trackOrderId').value.trim();
    const email = document.getElementById('trackEmail').value.trim();
    
    if (orderId && email) {
        document.getElementById('resultOrderId').textContent = 'Order ' + orderId;
        const resultBox = document.getElementById('trackingResult');
        resultBox.style.display = 'block';
        
        // Scroll target result into view smoothly
        resultBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        showToast('Tracking details loaded!');
    }
}

/**
 * Handle Contact Submit simulation
 */
function handleContactSubmit(e) {
    e.preventDefault();
    showToast('Message sent successfully! Thank you.');
    e.target.reset();
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
