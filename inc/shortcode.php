<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
} ?>
<div class="abet_doc_panel" data-tabs="#abet_shortcode">
    <div class="abet_doc_page_head">
        <h2>🔗 Shortcodes</h2>
        <p class="abet_doc_lede">
            ABP Event Ticket provides shortcodes that let you display event listings, booking interfaces, and image
            galleries anywhere on your website — pages, posts, widgets, or other supported WordPress areas.
        </p>
    </div>

    <h3>🔄 Overview</h3>
    <p class="abet_doc_section_intro">
        Each shortcode supports a set of parameters for controlling layout, filtering, item count, and frontend
        display. Parameters can be combined to build customised event listing and booking pages.
    </p>

    <div class="abet_doc_callout abet_doc_callout_note">
        <strong>ℹ️ Parameter usage</strong>
        Use only the parameters supported by each shortcode. Invalid or unsupported parameters are ignored and do not
        affect the output.
    </div>

    <h3>🎟️ Booking Shortcode</h3>
    <p class="abet_doc_section_intro">
        The <code>[abpet-booking]</code> shortcode displays the booking interface. Without <code>post_id</code> it shows
        the booking search form, the taxonomy filter bar and the event cards, so customers can browse and book from one
        page. With <code>post_id</code> it renders only the booking card for that one event, which makes it safe to place
        on any page, post or page-builder layout that already has its own hero and content.
    </p>
    <table>
        <thead>
            <tr>
                <th>Parameter</th>
                <th>Description</th>
                <th>Default</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><code>post_id</code></td>
                <td>Render only the booking card for one event: event title, date and time selector, ticket types or seat plan, attendee form, price total and add-to-cart. The hero, description, FAQ, terms and related events are not printed. Other listing attributes are ignored. Example: <code>[abpet-booking post_id="123"]</code></td>
                <td>—</td>
            </tr>
            <tr>
                <td><code>cat_id</code></td>
                <td>Filter events by category ID. Example: <code>[abpet-booking cat_id="5"]</code></td>
                <td>—</td>
            </tr>
            <tr>
                <td><code>loc_id</code></td>
                <td>Filter events by location ID. Example: <code>[abpet-booking loc_id="2"]</code></td>
                <td>—</td>
            </tr>
            <tr>
                <td><code>organizer_id</code></td>
                <td>Filter events by organizer ID. Example: <code>[abpet-booking organizer_id="3"]</code></td>
                <td>—</td>
            </tr>
            <tr>
                <td><code>brand_id</code></td>
                <td>Filter events by brand ID. Example: <code>[abpet-booking brand_id="4"]</code></td>
                <td>—</td>
            </tr>
            <tr>
                <td><code>speaker_id</code></td>
                <td>Filter events by speaker ID. Example: <code>[abpet-booking speaker_id="7"]</code></td>
                <td>—</td>
            </tr>
            <tr>
                <td><code>filter</code></td>
                <td>Choose which taxonomy dropdowns the event list filter bar shows. Use <code>all</code> (default), <code>none</code> to hide the bar, a list such as <code>category,location</code>, or an exclusion list such as <code>-speaker</code>. Example: <code>[abpet-post filter="category,brand"]</code>. A taxonomy switched OFF in Global Configuration → Feature ON/OFF never appears.</td>
                <td>all</td>
            </tr>
            <tr>
                <td><code>style</code></td>
                <td>Layout style. Options: <code>grid</code>, <code>list</code>, <code>missionary</code>, <code>minimal</code>.</td>
                <td>grid</td>
            </tr>
            <tr>
                <td><code>column</code></td>
                <td>Number of columns for grid layouts (1–10). Example: <code>[abpet-booking column="3"]</code></td>
                <td>3</td>
            </tr>
            <tr>
                <td><code>show</code></td>
                <td>Number of events to display (0–100). With <code>0</code> the list shows three items per column, so the default three-column grid shows nine events.</td>
                <td>0</td>
            </tr>
            <tr>
                <td><code>sort</code></td>
                <td>Event date sort direction: <code>ASC</code> for oldest first, <code>DESC</code> for newest first.</td>
                <td>ASC</td>
            </tr>
            <tr>
                <td><code>pagination</code></td>
                <td>Enable or disable pagination. Options: <code>yes</code>, <code>no</code>.</td>
                <td>yes</td>
            </tr>
            <tr>
                <td><code>pagination-style</code></td>
                <td>Pagination style. Options: <code>live</code>, <code>number</code>.</td>
                <td>live</td>
            </tr>
        </tbody>
    </table>

    <p class="abet_doc_section_intro">
        Without <code>post_id</code>, <code>[abpet-booking]</code> renders the full booking page: the Buy Ticket search
        form, the taxonomy filter bar, the event cards, and pagination. Example: <code>[abpet-booking column="3"]</code>.
    </p>
    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>8.0-frontend-booking-list-shortcode-grid-view.png"><img class="abet_doc_screen_img" src="#" alt="Frontend booking list (grid)"></div>

    <p class="abet_doc_section_intro">
        With <code>post_id</code>, the same shortcode prints only the booking card for that event. Example:
        <code>[abpet-booking post_id="123"]</code>. The two screenshots below show a seat-plan event and a ticket-type event.
    </p>
    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>8.3-frontend-booking-list-shortcode-single-event-with-seatplan.png"><img class="abet_doc_screen_img" src="#" alt="Event booking card with seat plan"></div>
    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>8.4-frontend-booking-list-shortcode-single-event-with-ticket-type.png"><img class="abet_doc_screen_img" src="#" alt="Event booking card with ticket types"></div>

    <h3>📄 Post List Shortcode</h3>
    <p class="abet_doc_section_intro">
        The <code>[abpet-post]</code> shortcode displays events without the booking search form. Without
        <code>post_id</code> it shows the taxonomy filter bar and the event cards, and each card links to the event
        details page. With <code>post_id</code> it renders the full details page for that one event, using the template
        saved on the event (Default, Light or Modern): hero image, title, date and schedule, location, description,
        booking form, timeline, speakers, FAQ, terms, map, slider and related events. Other listing attributes are
        ignored.
    </p>

    <p class="abet_doc_section_intro"><strong>Example (Grid layout):</strong> <code>[abpet-post style="grid"]</code> — shows events in a grid.</p>
    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>9.0-frontend-event-list-shortcode-grid-view.png"><img class="abet_doc_screen_img" src="#" alt="Frontend event list (grid)"></div>

    <p class="abet_doc_section_intro"><strong>Example (Masonry layout):</strong> <code>[abpet-post style="missionary"]</code> — shows events in a masonry layout.</p>
    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>9.2-frontend-event-list-shortcode-massonry-view.png"><img class="abet_doc_screen_img" src="#" alt="Frontend event list (masonry)"></div>

    <p class="abet_doc_section_intro"><strong>Example (List layout):</strong> <code>[abpet-post style="list"]</code> — shows events in a list view.</p>
    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>9.1-frontend-event-list-shortcode-list-view.png"><img class="abet_doc_screen_img" src="#" alt="Frontend event list (list)"></div>

    <div class="abet_doc_callout abet_doc_callout_note">
        <strong>ℹ️ The two shortcodes are not interchangeable with post_id</strong>
        <code>[abpet-post post_id="123"]</code> prints the full details page for event 123, in whatever template that
        event uses. <code>[abpet-booking post_id="123"]</code> prints only the booking card for event 123: title, date
        and time, tickets or seat plan, attendee form and add-to-cart. Use <code>abpet-booking</code> when your page
        already provides the hero and copy, and <code>abpet-post</code> when you want the plugin to render everything.
    </div>

    <p class="abet_doc_section_intro"><strong>Example (Full details page by <code>post_id</code>):</strong> <code>[abpet-post post_id="123"]</code> — renders the event details template selected on that event. Other filters and list options are ignored.</p>
    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>10.1-frontend-event-details-page-default-template-witn-ticket-type.png"><img class="abet_doc_screen_img" src="#" alt="Frontend event details (default template)"></div>

    <p class="abet_doc_section_intro"><strong>Another details template example:</strong> the same <code>[abpet-post post_id]</code> shortcode for an event that uses the Modern template. The layout changes, the content comes from the event.</p>
    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>10.2-frontend-event-details-page-modern-template-witn-ticket-type.png"><img class="abet_doc_screen_img" src="#" alt="Frontend event details (modern template)"></div>

    <h3>🖼️ Gallery Shortcode</h3>
    <p class="abet_doc_section_intro">
        The <code>[abpet-gallery]</code> shortcode displays the images saved in the event Slider/Gallery field.
        With <code>post_id</code> it shows that event's gallery; without it, the images of all events matched by the
        filter parameters are combined. <code>slider_style</code> switches between a <code>gallery</code> grid and a
        <code>slider</code> carousel, and <code>column</code> / <code>show</code> control the layout and item count.
    </p>
    <table>
        <thead>
            <tr>
                <th>Parameter</th>
                <th>Description</th>
                <th>Default</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><code>post_id</code></td>
                <td>Show the gallery of one event. Example: <code>[abpet-gallery post_id="123"]</code></td>
                <td>-</td>
            </tr>
            <tr>
                <td><code>slider_style</code></td>
                <td>Gallery layout. Options: <code>gallery</code>, <code>slider</code>.</td>
                <td>gallery</td>
            </tr>
            <tr>
                <td><code>column</code></td>
                <td>Images per row (1-10). Also sets the number of visible slider items.</td>
                <td>3</td>
            </tr>
            <tr>
                <td><code>show</code></td>
                <td>Maximum slider items to show. <code>0</code> means the column value times three.</td>
                <td>0</td>
            </tr>
        </tbody>
    </table>

    <h3>🎟️ PRO Ticket Lookup Shortcode <span class="abet_doc_badge abet_doc_badge_pro">PRO</span></h3>
    <p class="abet_doc_section_intro">
        The <code>[abpet-ticket]</code> shortcode creates a ticket lookup page where a customer or authorized staff
        member can view a booking, download its ticket PDF, and use the check-in action when permitted.
    </p>
    <ol class="abet_doc_steps">
        <li>Create a WordPress page and add <code>[abpet-ticket]</code> to its content, then publish it.</li>
        <li>Sign in to the site before using the page. Signed-out visitors are asked to log in.</li>
        <li>Enter the ticket PIN in <em>Order ID / Ticket ID</em>, then choose <em>View Ticket</em>. The PIN format is <code>ORDER_ID-BOOKING_ID</code>, for example <code>123-5</code>.</li>
        <li>Review the booking details. PDF download requires ABP PDF Tools. Check-in is available to logged-in users who are authorized for that booking.</li>
    </ol>
    <div class="abet_doc_callout abet_doc_callout_warn">
        <strong>⚠️ Keep ticket PINs private</strong>
        The PIN identifies a booking. Share it only with the customer or authorized event staff. The lookup page enforces login and booking ownership/role checks.
    </div>

    <div class="abet_doc_callout abet_doc_callout_tip">
        <strong>💡 Tip</strong>
        Combine filters to build focused pages, for example a category-only listing or a single event's booking page.
    </div>
</div>
