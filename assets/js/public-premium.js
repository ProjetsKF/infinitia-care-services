(function () {
    "use strict";

    document.addEventListener("DOMContentLoaded", function () {
        var sidenavElements;
        var modalElements;

        if (typeof M === "undefined") {
            return;
        }

        sidenavElements = document.querySelectorAll(".sidenav");
        if (M.Sidenav && sidenavElements.length > 0) {
            M.Sidenav.init(sidenavElements, {
                edge: "left",
                draggable: true,
                inDuration: 250,
                outDuration: 200
            });
        }

        modalElements = document.querySelectorAll(".modal");
        if (M.Modal && modalElements.length > 0) {
            M.Modal.init(modalElements);
        }
    });
}());
