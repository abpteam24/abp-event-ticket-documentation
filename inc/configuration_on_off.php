<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
} ?>
<div class="abet_doc_panel" data-tabs="#abet_on_off">
    <div class="abet_doc_page_head">
        <h2>🔀 Feature ON/OFF</h2>
        <p class="abet_doc_lede">
            The <strong>Feature ON/OFF</strong> screen is the master control panel for the plugin. Every optional
            module can be switched on or off here; disabling a module removes its fields, tabs and configuration
            screens from the admin and hides its output on the frontend.
        </p>
    </div>

    <h3>⚙️ How it works</h3>
    <p class="abet_doc_section_intro">
        Toggle a feature on to reveal its related fields, tabs and settings. Toggle it off to hide them everywhere.
        Some Global Configuration tabs and event editor sections only exist while their toggle is on. When ABP Event
        Ticket PRO is active, its additional toggles appear in the same list with a <strong>PRO</strong> badge.
    </p>

    <h3>🔁 Available toggles</h3>
    <table>
        <thead>
            <tr>
                <th>Group</th>
                <th>Toggles</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Event fields</strong></td>
                <td>Post SKU, Event Icon, Event Sub Title, Event Description, Event Date and Time List.</td>
            </tr>
            <tr>
                <td><strong>Taxonomies &amp; relations</strong></td>
                <td>Organizer, Location, Category, Brand, Feature, Related Post.</td>
            </tr>
            <tr>
                <td><strong>Tickets &amp; seating</strong></td>
                <td>Multiple Ticket Type, Seat Plan, Min &amp; Max qty, Capacity / Available Qty.</td>
            </tr>
            <tr>
                <td><strong>Forms &amp; extras</strong></td>
                <td>Attendee Form (custom attendee form), Same Attendee, Attendee Form (global attendee form),
                    Additional services.</td>
            </tr>
            <tr>
                <td><strong>Event content</strong></td>
                <td>Event Timeline, Event Speaker, FAQ, Term &amp; Conditions.</td>
            </tr>
            <tr>
                <td><strong>Map</strong></td>
                <td>Google Location Map (also requires an API key on the first Global Configuration tab).</td>
            </tr>
            <tr>
                <td><strong>PRO features</strong> (with PRO active)</td>
                <td>Seasonal Discount, Global Seasonal Discount, Early Bird Discount, Global Early Bird Discount,
                    QR Code, Partial Payment, Customer Cancel Request.</td>
            </tr>
            <tr>
                <td><strong>System</strong></td>
                <td>Remove All Data on Uninstall.</td>
            </tr>
        </tbody>
    </table>

    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>7.1-admin-global-feature-on-off-configuration.png"><img class="abet_doc_screen_img" src="#" alt="Feature ON/OFF"></div>

    <h3>🎛️ Global switches and per-event overrides</h3>
    <p class="abet_doc_section_intro">
        A global switch is the master permission: when it is off, the feature is unavailable everywhere. When it is
        on, the matching tab inside the event editor keeps its own controls. <em>Active &lt;feature&gt;?</em> hides the
        feature for that single event, and <em>Use Global &lt;feature&gt;?</em> decides whether the event inherits the
        shared content or uses its own. The latter pair exists for Additional services, Attendee Form, FAQ and
        Term &amp; Conditions. Set <em>Use Global</em> off to write custom content for one event without affecting the
        rest of the site.
    </p>

    <div class="abet_doc_callout abet_doc_callout_note">
        <strong>ℹ️ Two switches share the Attendee Form label</strong>
        The first <em>Attendee Form</em> switch (listed before <em>Same Attendee</em>) controls the custom attendee form
        built on each event. The second one (listed after <em>Same Attendee</em>) controls the global
        <em>Attendee Form</em> library and its Global Configuration tab. Turn both off if you do not collect attendee
        details at all. Turning either off hides the matching fields without deleting the saved form.
    </div>

    <div class="abet_doc_callout abet_doc_callout_warn">
        <strong>⚠️ Remove All Data on Uninstall</strong>
        This toggle is off by default. When it is on, deleting the plugin removes its events, orders, seat plans and
        settings from the database. Leave it off if you may reinstall the plugin later.
    </div>

    <div class="abet_doc_callout abet_doc_callout_tip">
        <strong>💡 Keep it lean</strong>
        Turn off the modules you do not use. A shorter event editor is easier for your team and reduces configuration
        mistakes.
    </div>
</div>
