
/* ========================================
   Account Dropdown Menu
======================================== */

document.addEventListener('DOMContentLoaded', function () {

    const accountDropdown = document.getElementById('accountDropdown');
    const accountToggle = document.getElementById('accountToggle');
    const accountMenu = document.getElementById('accountMenu');

    // Stop if the user is not logged in
    if (!accountDropdown || !accountToggle || !accountMenu) {
        return;
    }

    /* ========================================
       Open Dropdown Menu
    ======================================== */

    function openMenu() {
        accountMenu.hidden = false;

        accountToggle.setAttribute('aria-expanded', 'true');
    }

    /* ========================================
       Close Dropdown Menu
    ======================================== */

    function closeMenu() {
        accountMenu.hidden = true;

        accountToggle.setAttribute('aria-expanded', 'false');
    }

    /* ========================================
       Toggle Dropdown Menu
    ======================================== */

    function toggleMenu() {
        if (accountMenu.hidden) {
            openMenu();
        } else {
            closeMenu();
        }
    }

    /* ========================================
       Click Account Button
    ======================================== */

    accountToggle.addEventListener('click', function () {
        toggleMenu();
    });

    /* ========================================
       Close When Clicking Outside
    ======================================== */

    document.addEventListener('click', function (event) {

        if (!accountDropdown.contains(event.target)) {
            closeMenu();
        }

    });

    /* ========================================
       Close When Pressing Escape
    ======================================== */

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && !accountMenu.hidden) {
            closeMenu();

            accountToggle.focus();
        }

    });

    /* ========================================
       Close When Focus Leaves Dropdown
    ======================================== */

    accountDropdown.addEventListener('focusout', function (event) {

        if (!accountDropdown.contains(event.relatedTarget)) {
            closeMenu();
        }

    });

    /* ========================================
       Initialize Dropdown State
    ======================================== */

    closeMenu();

});
