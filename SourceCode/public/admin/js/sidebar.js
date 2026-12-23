/* Sidebar behaviour: expanded / rail / drawer states, current page, group accordion.
   Depends on jQuery + metisMenu (plugins/common/common-bs5.min.js).

   State lives as classes on #main-wrapper (styled in css/sidebar.css):
     .is-rail        icon rail  (desktop "collapsed", or small screen with the drawer closed)
     .sidebar-open   small screen with the full-menu drawer open
     .sidebar-ready  set after first paint so a remembered state doesn't animate on load
*/
(function ($) {
    "use strict";

    var $wrap = $("#main-wrapper");
    var $menu = $("#menu");
    if (!$wrap.length || !$menu.length) {
        return;
    }

    var $toggle = $("#admin-menu-toggle");
    var $backdrop = $(".sidebar-backdrop");
    var STORE_KEY = "admin.sidebar";
    var small = window.matchMedia("(max-width: 991.98px)");

    function readPref() {
        try {
            return window.localStorage.getItem(STORE_KEY);
        } catch (e) {
            return null;
        }
    }

    function savePref(value) {
        try {
            window.localStorage.setItem(STORE_KEY, value);
        } catch (e) { /* private mode / blocked storage: state just won't persist */ }
    }

    var state = {
        collapsed: readPref() === "collapsed", // desktop preference, remembered
        open: false                            // small-screen drawer, never remembered
    };

    function isSmall() {
        return small.matches;
    }

    function isRail() {
        return isSmall() ? !state.open : state.collapsed;
    }

    function render() {
        var rail = isRail();
        var drawer = isSmall() && state.open;
        var label;

        $wrap.toggleClass("is-rail", rail).toggleClass("sidebar-open", drawer);

        if (isSmall()) {
            label = rail ? "Open navigation menu" : "Close navigation menu";
        } else {
            label = rail ? "Expand navigation menu" : "Collapse navigation menu";
        }
        $toggle.attr({ "aria-expanded": String(!rail), "aria-label": label });
        $backdrop.attr("tabindex", drawer ? "0" : "-1");
    }

    function closeDrawer(returnFocus) {
        if (!(isSmall() && state.open)) {
            return;
        }
        state.open = false;
        render();
        if (returnFocus) {
            $toggle.trigger("focus");
        }
    }

    /* ---- Current page -------------------------------------------------- */
    function fileOf(href) {
        return (href || "").split("#")[0].split("?")[0].split("/").pop();
    }

    function markCurrentPage() {
        var current = "index.html";
        try {
            current = decodeURIComponent(window.location.pathname.split("/").pop()) || current;
        } catch (e) { /* malformed URI: fall back to index.html */ }

        var $match = $menu.find("a[href]").filter(function () {
            var href = $(this).attr("href");
            return href && href.charAt(0) !== "#" && fileOf(href) === current;
        }).first();

        // The markup already carries the state; this keeps it correct if the URL is "/" or the markup drifts.
        $menu.find("a").removeClass("active").removeAttr("aria-current");
        $menu.find("li").removeClass("active has-current");

        if (!$match.length) {
            return;
        }
        $match.addClass("active").attr("aria-current", "page");
        $match.closest("li.nav-item").addClass("active");
        $match.closest("li.nav-group").addClass("active has-current");
    }

    /* ---- Wiring -------------------------------------------------------- */
    markCurrentPage();
    $menu.metisMenu({ toggle: true });

    // In the rail the groups open as hover/focus flyouts, so the accordion must not toggle underneath them.
    $menu.find("a.has-arrow").on("click", function (event) {
        if (isRail()) {
            event.preventDefault();
            event.stopPropagation();
        }
    });

    // Park the flyout card next to the icon that triggered it, kept inside the viewport.
    $menu.children("li.nav-group").on("mouseenter focusin", function () {
        if (!isRail()) {
            return;
        }
        var list = this.querySelector(":scope > .nav-sub");
        if (!list) {
            return;
        }
        var wanted = this.getBoundingClientRect().top;
        var limit = window.innerHeight - list.offsetHeight - 12;
        this.style.setProperty("--flyout-top", Math.max(88, Math.min(wanted, limit)) + "px");
    });

    $toggle.on("click", function () {
        if (isSmall()) {
            state.open = !state.open;
        } else {
            state.collapsed = !state.collapsed;
            savePref(state.collapsed ? "collapsed" : "expanded");
        }
        render();
    });

    $backdrop.on("click", function () {
        closeDrawer(false);
    });

    $menu.on("click", "a:not(.has-arrow)", function () {
        closeDrawer(false);
    });

    $(document).on("keydown", function (event) {
        if (event.key === "Escape") {
            closeDrawer(true);
        }
    });

    function onBreakpointChange() {
        state.open = false; // never carry an open drawer across the breakpoint
        render();
    }
    if (small.addEventListener) {
        small.addEventListener("change", onBreakpointChange);
    } else if (small.addListener) {
        small.addListener(onBreakpointChange); // older Safari
    }

    render();
    window.requestAnimationFrame(function () {
        window.requestAnimationFrame(function () {
            $wrap.addClass("sidebar-ready");
        });
    });
})(jQuery);
