<?php
/**
 * Template Name: Contact Us Page
 * Clean pure-white header matching all other pages, monochrome site-matched icons & white newsletter strip.
 */
defined('ABSPATH') || exit;
get_header();
?>

<?php
dd_render_page_hero([
    'crumb'    => 'Contact',
    'word1'    => 'Contact',
    'word2'    => 'Us',
    'subtitle' => 'We’d love to hear from you — reach out for gifting inquiries, fresh cheesecake orders, or studio support.',
    'icon'     => 'contact',
]);
?>

<div class="dd-container dd-cu-wrap">
    <div class="dd-cu-grid">
        <!-- Left Info Card: Clean Site-Matched Icons + Socials + Embedded Google Map -->
        <aside class="dd-cu-card dd-cu-info-card">
            <ul class="dd-cu-list">
                <li>
                    <span class="dd-cu-ico dd-cu-ico-dark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2z"/></svg>
                    </span>
                    <div>
                        <strong>Phone</strong>
                        <a href="tel:+919876543210">+91 98765 43210</a>
                    </div>
                </li>
                <li>
                    <span class="dd-cu-ico dd-cu-ico-dark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                    </span>
                    <div>
                        <strong>Email</strong>
                        <a href="mailto:hello@darkdivine.in">hello@darkdivine.in</a>
                    </div>
                </li>
                <li>
                    <span class="dd-cu-ico dd-cu-ico-dark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                    </span>
                    <div>
                        <strong>Studio</strong>
                        <span>123 Chocolate Lane, Nungambakkam,<br>Chennai, India – 600001</span>
                    </div>
                </li>
                <li>
                    <span class="dd-cu-ico dd-cu-ico-dark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 10.4 3.4 2-.8 1.3-4.1-2.4V7H13v5.4z"/></svg>
                    </span>
                    <div>
                        <strong>Hours</strong>
                        <span>Mon – Sat : 10:00 AM – 7:00 PM IST</span>
                    </div>
                </li>
            </ul>

            <div class="dd-cu-socials dd-cu-socials-mono" aria-label="Social Media">
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                </a>
                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 8h2V5h-2.5C11 5 10 6.7 10 8.8V11H8v3h2v6h3v-6h2.5l.5-3H13V9c0-.6.4-1 1-1z"/></svg>
                </a>
                <a href="https://wa.me/919876543210" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.2 14c-.2.6-1.2 1.2-1.7 1.2-.5 0-1 .1-3-.8a11 11 0 0 1-4.3-3.8c-.7-.9-1.2-2-1.2-2.8s.5-1.4.8-1.6c.3-.2.6-.3.8-.3h.6c.2 0 .4 0 .6.5l.8 1.9c.1.2.1.4 0 .6l-.5.6c-.2.2-.3.4-.1.7a7.8 7.8 0 0 0 3.3 2.7c.3.1.5.1.7-.1l.7-.8c.2-.2.4-.2.6-.1l1.8.8c.2.1.4.2.5.4a1.9 1.9 0 0 1-.1 1z"/></svg>
                </a>
                <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4a2.5 2.5 0 0 0-1.8 1.8A26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8c1.6.4 7.8.4 7.8.4s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5 3-5 3z"/></svg>
                </a>
            </div>

            <div class="dd-cu-map-box">
                <iframe
                    title="Dark Divine Studio, Nungambakkam, Chennai"
                    src="https://maps.google.com/maps?q=Nungambakkam,+Chennai,+Tamil+Nadu,+India&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
                    width="100%"
                    height="195"
                    style="border:0; display:block;"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen></iframe>
                <a href="https://maps.google.com/?q=Nungambakkam,+Chennai,+Tamil+Nadu,+India" target="_blank" rel="noopener noreferrer" class="dd-cu-map-pill dd-cu-map-pill-dark">Open in Maps &nearr;</a>
            </div>
        </aside>

        <!-- Right Card: Send Us a Message with Icon-Prefixed Inputs, Loading Overlay & Popup Success -->
        <section class="dd-cu-card dd-cu-form-card" id="dd-cu-form-card">
            <span class="dd-cu-accent-bar dd-cu-accent-dark"></span>
            <h2>Send Us a Message</h2>
            <p class="dd-cu-form-sub">Have a question, suggestion, or special request? We’re here to help!</p>

            <!-- Loading Spinner Overlay while sending enquiry -->
            <div class="dd-cu-loading" id="dd-cu-loading" hidden aria-live="polite">
                <div class="dd-ring-spinner"></div>
                <strong>Sending your enquiry&hellip;</strong>
                <span>Please wait a moment</span>
            </div>

            <!-- Centered Success Popup Card right over the Contact Form area -->
            <div class="dd-cu-success-popup" id="dd-cu-success-popup" hidden role="dialog" aria-modal="false" aria-labelledby="dd-cu-sp-title">
                <div class="dd-cu-sp-card">
                    <div class="dd-cu-sp-check">&#10003;</div>
                    <h3 id="dd-cu-sp-title">Enquiry Sent Successfully!</h3>
                    <p>Thank you for reaching out to Dark Divine. Our team has received your message and will respond shortly.</p>
                    <button type="button" class="dd-btn dd-btn-black" id="dd-cu-sp-close">Close</button>
                </div>
            </div>

            <form id="dd-contact-v2-form" class="dd-cu-form" novalidate>
                <div class="dd-cu-row-2">
                    <div class="dd-cu-field">
                        <div class="dd-cu-input-wrap">
                            <span class="dd-cu-field-ico" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <input type="text" id="dd-cu-name" name="name" placeholder="Your Name">
                        </div>
                    </div>
                    <div class="dd-cu-field">
                        <div class="dd-cu-input-wrap">
                            <span class="dd-cu-field-ico" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </span>
                            <input type="email" id="dd-cu-email" name="email" placeholder="Your Email Address">
                        </div>
                    </div>
                </div>

                <div class="dd-cu-field">
                    <div class="dd-cu-input-wrap">
                        <span class="dd-cu-field-ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </span>
                        <input type="tel" id="dd-cu-phone" name="phone" placeholder="Your Phone Number">
                    </div>
                </div>

                <div class="dd-cu-field">
                    <div class="dd-cu-input-wrap">
                        <span class="dd-cu-field-ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="8" x2="21" y1="6" y2="6"/><line x1="8" x2="21" y1="12" y2="12"/><line x1="8" x2="21" y1="18" y2="18"/><line x1="3" x2="3.01" y1="6" y2="6"/><line x1="3" x2="3.01" y1="12" y2="12"/><line x1="3" x2="3.01" y1="18" y2="18"/></svg>
                        </span>
                        <select id="dd-cu-subject" name="subject">
                            <option value="">Select a Subject</option>
                            <option value="Custom Gifting & Corporate Bulk Order">Custom Gifting &amp; Corporate Bulk Order</option>
                            <option value="Cheesecake Fresh Delivery Query">Cheesecake Fresh Delivery Query</option>
                            <option value="Order Status / Tracking">Order Status / Tracking</option>
                            <option value="General Studio Question">General Studio Question</option>
                        </select>
                    </div>
                </div>

                <div class="dd-cu-field">
                    <div class="dd-cu-input-wrap dd-cu-textarea-wrap">
                        <span class="dd-cu-field-ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        </span>
                        <textarea id="dd-cu-message" name="message" rows="4" placeholder="Your Message..."></textarea>
                    </div>
                </div>

                <button type="submit" class="dd-cu-submit-btn dd-cu-submit-dark">
                    <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16" aria-hidden="true"><path d="M2.01 21 23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                    <span>Send Message</span>
                </button>
                <div class="aura-form-feedback dd-cu-err-only" aria-live="polite"></div>
            </form>
        </section>
    </div>

    <!-- Clean White Newsletter Strip (Site-Matched) -->
    <section class="dd-cu-newsletter dd-cu-newsletter-white">
        <div class="dd-cu-news-left">
            <span class="dd-cu-news-ico dd-cu-news-ico-dark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </span>
            <div>
                <strong>Subscribe to our Newsletter</strong>
                <span>Get updates on new chocolate harvests, seasonal cheesecakes, and 15% off your first box.</span>
            </div>
        </div>
        <form id="aura-newsletter-form" class="dd-cu-news-form" novalidate>
            <input type="email" name="email" placeholder="Your email address">
            <button type="submit" class="dd-cu-news-btn dd-cu-news-btn-dark">Subscribe</button>
            <div class="aura-form-feedback" aria-live="polite"></div>
        </form>
    </section>
</div>

<?php get_footer(); ?>
