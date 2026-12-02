/* =========================================================
   GYAN KENDRA
   Global JavaScript
========================================================= */

document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.getElementById("sidebar");

    const sidebarToggle =
        document.getElementById("sidebarToggle");

    const sidebarOverlay =
        document.getElementById("sidebarOverlay");


    /*
    |--------------------------------------------------------------------------
    | Open Sidebar
    |--------------------------------------------------------------------------
    */

    function openSidebar() {

        if (!sidebar) {
            return;
        }

        sidebar.classList.add("show");

        if (sidebarOverlay) {
            sidebarOverlay.classList.add("show");
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Close Sidebar
    |--------------------------------------------------------------------------
    */

    function closeSidebar() {

        if (!sidebar) {
            return;
        }

        sidebar.classList.remove("show");

        if (sidebarOverlay) {
            sidebarOverlay.classList.remove("show");
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Sidebar Toggle
    |--------------------------------------------------------------------------
    */

    if (sidebarToggle) {

        sidebarToggle.addEventListener(
            "click",
            function () {

                if (
                    sidebar &&
                    sidebar.classList.contains("show")
                ) {

                    closeSidebar();

                } else {

                    openSidebar();
                }
            }
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Overlay Click
    |--------------------------------------------------------------------------
    */

    if (sidebarOverlay) {

        sidebarOverlay.addEventListener(
            "click",
            closeSidebar
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Close Mobile Sidebar After Navigation
    |--------------------------------------------------------------------------
    */

    const sidebarLinks =
        document.querySelectorAll(".sidebar-link");

    sidebarLinks.forEach(function (link) {

        link.addEventListener(
            "click",
            function () {

                if (window.innerWidth <= 991) {
                    closeSidebar();
                }
            }
        );
    });


    /*
    |--------------------------------------------------------------------------
    | Bootstrap Tooltips
    |--------------------------------------------------------------------------
    */

    const tooltipElements =
        document.querySelectorAll(
            '[data-bs-toggle="tooltip"]'
        );

    tooltipElements.forEach(function (element) {

        if (typeof bootstrap !== "undefined") {

            new bootstrap.Tooltip(element);
        }
    });

});


document.addEventListener(
    "DOMContentLoaded",
    function () {

        const menuButton =
            document.getElementById(
                "mobileMenuBtn"
            );

        const sidebar =
            document.querySelector(
                ".sidebar"
            );

        const overlay =
            document.getElementById(
                "sidebarOverlay"
            );


        if (
            !menuButton ||
            !sidebar ||
            !overlay
        ) {
            return;
        }


        function openSidebar() {

            sidebar.classList.add(
                "show"
            );

            overlay.classList.add(
                "show"
            );

            menuButton.setAttribute(
                "aria-expanded",
                "true"
            );
        }


        function closeSidebar() {

            sidebar.classList.remove(
                "show"
            );

            overlay.classList.remove(
                "show"
            );

            menuButton.setAttribute(
                "aria-expanded",
                "false"
            );
        }


        menuButton.addEventListener(
            "click",
            function () {

                if (
                    sidebar.classList.contains(
                        "show"
                    )
                ) {

                    closeSidebar();

                } else {

                    openSidebar();
                }
            }
        );


        overlay.addEventListener(
            "click",
            closeSidebar
        );


        /*
         * Close sidebar after selecting
         * a navigation link on mobile.
         */

        sidebar
            .querySelectorAll("a")
            .forEach(
                function (link) {

                    link.addEventListener(
                        "click",
                        function () {

                            if (
                                window.innerWidth
                                <= 767
                            ) {

                                closeSidebar();
                            }
                        }
                    );
                }
            );


        /*
         * Reset mobile sidebar when
         * returning to desktop.
         */

        window.addEventListener(
            "resize",
            function () {

                if (
                    window.innerWidth
                    > 767
                ) {

                    closeSidebar();
                }
            }
        );

    }
);