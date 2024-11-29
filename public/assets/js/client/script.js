const token = $('meta[name="csrf-token"]').attr("content");
const baseUrl = window.location.origin;
let pond;

$(() => {
    // Call the function to start monitoring the screen size
    removeGSideNavPinnedClassOnMobile();

    $('[data-toggle="tooltip"]').tooltip();

    // Profile
    if (window.location.href === route("profile.index")) {
        $("#profile_nav").addClass("active");
    }
});

function removeGSideNavPinnedClassOnMobile() {
    var body = document.querySelector("body");

    function checkScreenSize() {
        if (window.innerWidth <= 768) {
            // Adjust the breakpoint as needed
            body.classList.remove("g-sidenav-pinned");
        } else {
            body.classList.add("g-sidenav-pinned");
        }
    }

    // Check screen size on page load
    checkScreenSize();

    // Check screen size on window resize
    window.addEventListener("resize", checkScreenSize);

    $('[data-toggle="tooltip"]').tooltip();
}
