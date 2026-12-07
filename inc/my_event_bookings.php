<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
} ?>
<div class="abet_doc_panel" data-tabs="#abet_my_booking">
    <div class="abet_doc_page_head">
        <h2>📒 My Event Bookings (My Account)</h2>
        <p class="abet_doc_lede">
            After a customer places an order, they can manage their event bookings from the <strong>WooCommerce My Account</strong>
            area. This page shows the booking history linked to their account and the actions available for each order.
        </p>
    </div>

    <h3>✅ What customers can do</h3>
    <p class="abet_doc_section_intro">
        Once logged in, customers can open the <strong>Bookings</strong> (or related event bookings section) in My Account to view all
        orders they have placed for events.
    </p>
    <ul>
        <li><strong>View order history</strong> — see past and recent event orders with booking details (event, date/session, tickets/seats, status, and totals) in one place.</li>
        <li><strong>Download PDF</strong> — when ticket/booking PDF is available (and required tools are active), customers can download their booking/ticket PDF from the order details.</li>
        <li><strong>Partial payment (if enabled)</strong> — if partial payment is enabled for an order, customers can pay the remaining due amount from My Account when that option is available.</li>
        <li><strong>Request order cancellation</strong> — if cancellation requests are allowed by store settings, customers can submit a cancellation request for eligible orders directly from My Account.</li>
    </ul>

    <div class="abet_doc_callout abet_doc_callout_note">
        <strong>ℹ️ Availability</strong>
        Available actions depend on your plugin and PRO settings (for example PDF download, partial payment, and cancellation requests). Some options appear only when enabled for the event/order.
    </div>

    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>13.0-front-end-my-event-booking.png">
        <img class="abet_doc_screen_img" src="#" alt="My Account event bookings">
    </div>

    <div class="abet_doc_callout abet_doc_callout_tip">
        <strong>💡 Tip</strong>
        Make sure customers have an account (or can log in) to access their booking history. Use the <code>[abpet-booking]</code> shortcode on a page to let them find and book events; after checkout they will see orders in My Account.
    </div>
</div>