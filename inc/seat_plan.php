<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
} ?>
<div class="abet_doc_panel" data-tabs="#abet_seat_plan_manager">
    <div class="abet_doc_page_head">
        <h2>🪑 Ticket/Seat Plan</h2>
        <p class="abet_doc_lede">
            The <strong>Ticket/Seat Plan</strong> screen is the global library for ticket types, decoration items and
            reusable seat plans. Configure a ticket type or design a seating layout once here, then attach it to any
            number of events. This page covers the global library; the event side is explained in
            <em>Ticket &amp; Price</em>.
        </p>
    </div>

    <h3>📚 Three sections on one screen</h3>
    <table>
        <thead>
            <tr>
                <th>Section</th>
                <th>Purpose</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Ticket Type List</strong></td>
                <td>Reusable ticket or seat types with a name, colour, prefix and optional image, icon or emoji. Use
                    <em>Add New Ticket Type</em> to open the editor.</td>
            </tr>
            <tr>
                <td><strong>Others/Decor Item List</strong></td>
                <td>Reusable non-seat elements for the seating canvas, such as doors, stairs, aisles, windows or
                    luggage racks.</td>
            </tr>
            <tr>
                <td><strong>Seat Plan</strong></td>
                <td>The list of saved seating layouts and the builder used to create or edit them.</td>
            </tr>
        </tbody>
    </table>
    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>4.0-admin-global-reuseable-ticket-type-and-seatplan-configuration.png"><img class="abet_doc_screen_img" src="#" alt="Ticket types / seat plan global"></div>

    <h3>⚙️ Prerequisites</h3>
    <p class="abet_doc_section_intro">
        The seat plan tools are switched on globally before anything else:
    </p>
    <ol class="abet_doc_steps">
        <li><strong>Seat Plan</strong> — go to <em>Global Configuration → Feature ON/OFF</em> and make sure the
            <em>Seat Plan</em> switch is ON. When it is OFF, the plan builder and the <em>Seat Plan</em> option on
            events are hidden, and every event sells tickets by quantity.</li>
        <li><strong>Multiple Ticket Type</strong> — keep this ON if one event should sell more than one seat type
            (for example VIP, Special and Economy). When it is OFF, only the first ticket type in the global list is
            used.</li>
        <li><strong>Save</strong> — click <em>Save Feature ON/OFF Global Configuration</em> after changing a switch.</li>
    </ol>
    <div class="abet_doc_callout abet_doc_callout_note">
        <strong>ℹ️ Per-event choice</strong>
        The global <em>Seat Plan</em> switch enables the feature. Each event still chooses between <em>Seat Plan</em> and
        <em>Ticket</em> on its <em>Ticket &amp; Price</em> tab, so a single site can mix reserved seating and general
        admission events.
    </div>

    <h3>🎟️ Ticket types</h3>
    <p class="abet_doc_section_intro">
        A ticket type stores an image/icon, a ticket name, a colour and a prefix. Seats inherit the colour, icon and
        prefix from their assigned ticket type, and the type is used throughout the booking process for consistent
        identification.
    </p>
    <ul>
        <li><strong>Add New Ticket Type</strong> opens a popup table. Add a row per type, then click
            <em>Save Ticket Types</em>.</li>
        <li>Inside the popup, use <em>Add New Ticket Type Item</em> for another row. The drag handle on each row
            reorders the list.</li>
        <li>The prefix seeds the automatic seat labels: a prefix of <code>VIP-</code> produces labels such as
            <code>VIP-1</code>, <code>VIP-2</code>. You can override the prefix for a single plan inside the builder.</li>
        <li>The global list shows only the first type while <em>Multiple Ticket Type</em> is OFF.</li>
    </ul>
    <div class="abet_doc_callout abet_doc_callout_warn">
        <strong>⚠️ Do not delete types that are in use</strong>
        Removing a ticket type that is already assigned inside a saved seat plan leaves those cells without a type
        mapping, so their colour, icon and price can disappear. Remove the type from the plan first.
    </div>

    <h3>🧱 Decor items</h3>
    <p class="abet_doc_section_intro">
        Decor items use the same structure — image/icon, decor name and colour — and are placed on a seat plan canvas
        to mark non-seatable areas. Click <em>Add New Decor Item</em>, edit the rows, then save.
    </p>
    <ul>
        <li>Decor cells are never bookable, priced, or counted in the total seats.</li>
        <li>Typical items are stage, entrance, door, stairs, aisle, window, toilet, engine, luggage rack and emergency
            exit.</li>
    </ul>

    <h3>📋 Seat plan list</h3>
    <p class="abet_doc_section_intro">
        Each saved layout is one row, with a live seat count and the layout dimensions:
    </p>
    <table>
        <thead>
            <tr>
                <th>Column</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>ID</strong></td>
                <td>The plan ID used by the plugin when an event is attached.</td>
            </tr>
            <tr>
                <td><strong>Background</strong></td>
                <td>The background image, when one is set.</td>
            </tr>
            <tr>
                <td><strong>Seat Plan Name</strong></td>
                <td>The name shown in the event's plan selector. Rename the default <code>sp_…</code> value before you
                    save.</td>
            </tr>
            <tr>
                <td><strong>Seat Information</strong></td>
                <td>Ticket-type breakdown of the plan, with the seat count for each type.</td>
            </tr>
            <tr>
                <td><strong>Total Seats</strong></td>
                <td>The total number of bookable seats in the plan.</td>
            </tr>
            <tr>
                <td><strong>Dimension (R x C)</strong></td>
                <td>Rows × columns of the seating grid.</td>
            </tr>
            <tr>
                <td><strong>Cell Dimension</strong></td>
                <td>Cell width × height × gap in pixels.</td>
            </tr>
            <tr>
                <td><strong>Actions</strong></td>
                <td><em>View</em> (preview), <em>Clone</em> (copy the plan), <em>Edit</em> and
                    <em>Permanent Remove</em>.</td>
            </tr>
        </tbody>
    </table>
    <p class="abet_doc_section_intro">
        Above the list, the colour legend shows how seats are drawn on the frontend: <em>Available</em>,
        <em>Sold</em>, <em>Booked</em> and <em>Selected</em>. Use <em>Edit/Modify</em> to change those four colours.
    </p>
    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>4.2-admin-global-reuseable-seatplan-view-mode.png"><img class="abet_doc_screen_img" src="#" alt="Seat plan view mode"></div>

    <h3>🛠️ Building a seat plan</h3>
    <ol class="abet_doc_steps">
        <li><strong>Add New Seat Plan</strong> — click the button above the list to open the builder.</li>
        <li><strong>Name the plan</strong> — replace the default value in <em>Plan Name</em> with a descriptive name.</li>
        <li><strong>Set the background</strong> — optionally choose a background image and background colour.</li>
        <li><strong>Set the dimension</strong> — enter the number of rows and columns. Use <em>Remove Last Row</em> and
            <em>Remove Last Col</em> to trim the grid.</li>
        <li><strong>Adjust the cells</strong> — set cell width, height, gap and radius, then click <em>Apply</em>.</li>
        <li><strong>Design cells</strong> — double-click a cell to target it, then set column and row spanning, custom
            text and font size in <em>Cell Control</em> and click <em>Apply</em>.</li>
        <li><strong>Place seats</strong> — open the <em>Seats</em> tab, select a ticket type, then click the cells that
            belong to that type. The seat label is generated from the prefix plus the next free number.</li>
        <li><strong>Copy a seat</strong> — drag a placed seat onto another cell to copy it. <em>Ctrl + Click</em>
            paints one cell with the active item and <em>Shift + Click</em> paints a range.</li>
        <li><strong>Place decor</strong> — open <em>Others / Decor</em> and click the cells that should show the stage,
            aisle, entrance or other non-seat elements.</li>
        <li><strong>Save</strong> — click <em>Save Seat Plan</em>. The plan is now available to attach to events.</li>
    </ol>
    <div class="abet_doc_screen" data-abet-doc-img="<?php echo esc_url(ABPET_IMG_DIR) ?>4.1-admin-global-reuseable-seatplan-design.png"><img class="abet_doc_screen_img" src="#" alt="Seat plan design"></div>

    <h3>🖱️ Builder controls</h3>
    <ul>
        <li><strong>Seats / Others / Decor tabs</strong> — each tab lists its items with a live count. Select one item
            to make it the active brush.</li>
        <li><strong>Per-type prefix field</strong> — the input beside each seat type overrides the global prefix for
            this plan only.</li>
        <li><strong>Drag</strong> — copy a placed cell onto another cell.</li>
        <li><strong>Double-click</strong> — edit spanning, custom text and font size in the left panel.</li>
        <li><strong>Ctrl + Click</strong> — paint a single cell with the active item.</li>
        <li><strong>Shift + Click</strong> — paint a range of cells in one stroke.</li>
        <li><strong>Rotate icon</strong> — cycles a cell label between 0, 90, 180 and 270 degrees for vertical areas such as an aisle.</li>
        <li><strong>Clear Layout</strong> — empty the canvas and start again. Save first if you may need the old
            layout.</li>
    </ul>

    <h3>💾 Saving, previewing and reusing</h3>
    <p class="abet_doc_section_intro">
        The row actions in the seat plan list cover the full lifecycle:
    </p>
    <ul>
        <li><strong>View</strong> — opens the read-only preview with the plan summary, total seats and type breakdown.</li>
        <li><strong>Clone</strong> — copies the layout into a new unsaved plan. Use it for variants such as a weekday
            layout or a different deck.</li>
        <li><strong>Edit</strong> — reopens the builder with the saved layout.</li>
        <li><strong>Permanent Remove</strong> — deletes the plan from the library. Events that use it lose their seat
            map.</li>
    </ul>
    <div class="abet_doc_callout abet_doc_callout_warn">
        <strong>⚠️ Plans are shared, not copied</strong>
        An event stores the plan ID, not a snapshot. Editing a plan changes every event that uses it, and deleting a
        plan leaves those events without a seat map. To change one event only, clone the plan first and attach the
        clone.
    </div>
    <div class="abet_doc_callout abet_doc_callout_warn">
        <strong>⚠️ Changing sold seats</strong>
        Sold seats are matched by seat label for each date and session. Renaming or removing a seat that already has
        bookings can make the new label look available and lead to a double booking. Add a cloned plan for structural
        changes instead of editing a plan mid-sale.
    </div>

    <h3>🔗 Assigning a plan to an event</h3>
    <ol class="abet_doc_steps">
        <li>Edit the event and open the <em>Ticket &amp; Price</em> tab.</li>
        <li>Set <em>Ticket Type</em> to <em>Seat Plan</em>.</li>
        <li>Click <em>Add New Seat Label</em>, then select the saved plan in <em>Seat Plan Name</em>.</li>
        <li>Enter a <em>Frontend Name</em>. Customers see this label, and it becomes the <em>Seat Label</em> selector
            when the event has more than one plan.</li>
        <li>Set a price for every detected ticket type in the price table.</li>
        <li>Update the event. The seat map appears in the event's booking form.</li>
    </ol>
    <div class="abet_doc_callout abet_doc_callout_tip">
        <strong>💡 Reuse layouts</strong>
        Design a handful of reusable plans (for example a hall, a theatre or a bus) and clone them for similar events
        to save time. Keep plan names and frontend labels descriptive so editors can pick the right one.
    </div>
</div>
