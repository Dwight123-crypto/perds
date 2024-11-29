const token = $('meta[name="csrf-token"]').attr("content");
const baseUrl = window.location.origin;
let pond;

$(() => {
    // Sales Report

    // Activity Logs
    if (window.location.href === route("admin.activity_logs.index")) {
        const columns = [
            {
                data: 'id',
                render(data, type, row) {
                    // console.log(row.DT_RowIndex);
                    return row.id;
                },
            },
            { data: 'description' },
            {
                data: 'created_at',
                render(data) {
                    return formatDate(data, 'datetime');
                },
            },
            { data: 'properties.ip' },
        ];
        c_index(
            $(".activitylog_dt"),
            route("admin.activity_logs.index"),
            columns
        );
    }

    //Category;
    if (window.location.href === route("admin.categories.index")) {
        const columns = [
            {
                data: "id",
                render(data, type, row) {
                    return row.DT_RowIndex;
                },
            },
            { data: "name" },
            { data: "actions", orderable: false, searchable: false },
        ];
        c_index($(".category_dt"), route("admin.categories.index"), columns);
    }

    // Customer
    if (window.location.href === route("admin.customers.index")) {
        const columns = [
            {
                data: "id",
                render(data, type, row, meta) {
                    return row.DT_RowIndex;
                },
            },
            {
                data: "first_name",
                render(data) {
                    return `<span class='text-capitalize'>${data}</span>`;
                },
            },

            {
                data: "middle_name",
                render(data) {
                    return `<span class='text-capitalize'>${data}</span>`;
                },
            },
            {
                data: "last_name",
                render(data) {
                    return `<span class='text-capitalize'>${data}</span>`;
                },
            },
            {
                data: "sex",
                render(data) {
                    return `<span class='text-capitalize'>${data}</span>`;
                },
            },
            {
                data: "created_at",
                render(data) {
                    return formatDate(data, "full");
                },
            },

            { data: "actions", orderable: false, searchable: false },
        ];
        c_index($(".customer_dt"), route("admin.customers.index"), columns);
    }

    // Barber
    if (window.location.href === route("admin.barbers.index")) {
        const columns = [
            {
                data: "id",
                render(data, type, row, meta) {
                    return row.DT_RowIndex;
                },
            },
            {
                data: "first_name",
                render(data) {
                    return `<span class='text-capitalize'>${data}</span>`;
                },
            },

            {
                data: "middle_name",
                render(data) {
                    return `<span class='text-capitalize'>${data}</span>`;
                },
            },
            {
                data: "last_name",
                render(data) {
                    return `<span class='text-capitalize'>${data}</span>`;
                },
            },
            {
                data: "sex",
                render(data) {
                    return `<span class='text-capitalize'>${data}</span>`;
                },
            },
            {
                data: "bio",
                render(data) {
                    return `<span class='text-capitalize'>${data}</span>`;
                },
            },
            {
                data: "created_at",
                render(data) {
                    return formatDate(data, "full");
                },
            },

            { data: "actions", orderable: false, searchable: false },
        ];
        c_index($(".barber_dt"), route("admin.barbers.index"), columns);
    }

    // Manage Services
    if (window.location.href === route("admin.services.index")) {
        const columns = [
            {
                data: "featured_photo",
                render(data) {
                    return handleNullImage(data, "", 150);
                },
            },
            { data: "name" },
            { data: "description" },
            {
                data: "fee",
            },

            { data: "actions", orderable: false, searchable: false },
        ];
        c_index($(".services_dt"), route("admin.services.index"), columns);
    }

    // Manage Schedule
    if (window.location.href === route("admin.schedules.index")) {
        const columns = [
            {
                data: "date_time_start",
                render(data) {
                    return formatDate(data, "datetime");
                },
            },
            {
                data: "date_time_end",
                render(data) {
                    return formatDate(data, "datetime");
                },
            },
            {
                data: "day_type",
            },
            {
                data: "created_at",
                render(data) {
                    return formatDate(data, "full");
                },
            },
            { data: "actions", orderable: false, searchable: false },
        ];
        c_index($(".schedule_dt"), route("admin.schedules.index"), columns);
    }

    //User;
    if (window.location.href === route("admin.users.index")) {
        const columns = [
            { data: "id" },
            {
                data: "avatar",
                render(data) {
                    return handleNullAvatar(data);
                },
            },
            { data: "name" },
            {
                data: "email_verified_at",
                render(data) {
                    return isVerified(data);
                },
            },
            {
                data: "role",
                render(data) {
                    return `<span class='badge badge-primary'>${data}</span>`;
                },
            },
            {
                data: "is_activated",
                render(data) {
                    return isActivated(data);
                },
            },
            {
                data: "created_at",
                render(data) {
                    return formatDate(data.date, "full");
                },
            },
            { data: "actions", orderable: false, searchable: false },
        ];
        c_index($(".user_dt"), route("admin.users.index"), columns);
    }

    // Manage Payment Methods
    if (window.location.href === route("admin.payment_methods.index")) {
        const columns = [
            { data: "type" },
            { data: "account_name" },
            { data: "account_no" },
            {
                data: "is_online",
                render(data) {
                    return isActivated(data);
                },
            },
            { data: "actions", orderable: false, searchable: false },
        ];
        c_index(
            $(".payment_method_dt"),
            route("admin.payment_methods.index"),
            columns
        );
    }

    //Bookings;
    if (window.location.href === route("admin.bookings.index")) {
        const booking_data = [
            {
                data: "id",
                render(data, type, row, meta) {
                    return row.DT_RowIndex;
                },
            },
            {
                data: "customer",
            },
            { data: "service" },
            { data: "schedule" },
            { data: "barber" },
            {
                data: "created_at",
                render(data) {
                    return formatDate(data, "full");
                },
            },
            {
                data: "status",
                render(data) {
                    return handleBookingStatus(data);
                },
            },
            { data: "actions", orderable: false, searchable: false },
        ];
        c_index($(".booking_dt"), route("admin.bookings.index"), booking_data);
    }
});

//=========================================================
// Custom Functions()

document.addEventListener("DOMContentLoaded", function (event) {
    // initiate global glightbox

    setTimeout(() => {
        GLightbox({
            selector: ".glightbox",
        });
    }, 1000);
});
