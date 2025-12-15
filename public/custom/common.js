
//alert("Satarted Commmon");

const checkUniqueUrl = "{{ route('check.unique') }}";

$(document).ready(function() {
    $('.select2').select2();
});




// $(document).on('change', '.status-toggle', function() {
//     const status = $(this).is(':checked') ? 1 : 0;
//     const id = $(this).data('id');
//     const model = $(this).data('model'); // Get the model dynamically

//     const url = `/admin/${model}/status/${id}`; // Dynamically construct URL

//     $.ajax({
//         url: url,
//         type: 'POST',
//         data: {
//             status: status,
//             _token: $('meta[name="csrf-token"]').attr('content') // Include CSRF token
//         },
//         success: function(response) {
//             // Update the text and color dynamically
//             const switchLabel = $(this).closest('.switch').find('.switch-label'); // Locate the label dynamically
            
//             // Set text and add/remove classes for color change
//             if (status === 1) {
//                 switchLabel.text('Active')
//                            .removeClass('text-danger')
//                            .addClass('text-success'); // Green text for Active
//                 $(this).closest('.switch').find('.switch-toggle-slider').addClass('bg-success').removeClass('bg-danger'); // Green background
//             } else {
//                 switchLabel.text('Inactive')
//                            .removeClass('text-success')
//                            .addClass('text-danger'); // Red text for Inactive
//                 $(this).closest('.switch').find('.switch-toggle-slider').addClass('bg-danger').removeClass('bg-success'); // Red background
//             }

//             // Optionally show an alert or notification
//             showAlert(
//                 'Status Updated!',
//                 `Status has been updated to ${status === 1 ? 'Active' : 'Inactive'}.`,
//                 'success'
//             );
//         }.bind(this), // bind "this" to ensure it refers to the correct element
//         error: function(xhr) {
//             showAlert('Error!', 'Failed to update status. Please try again.', 'error');
//         }
//     });
// });

$(document).on('change', '.status-toggle', function() {
    const status = $(this).is(':checked') ? 1 : 0;
    const id = $(this).data('id');
    const model = $(this).data('model'); // Get the model dynamically

    const url = `/admin/${model}/status/${id}`; // Dynamically construct URL

    $.ajax({
        url: url,
        type: 'POST',
        data: {
            status: status,
            _token: $('meta[name="csrf-token"]').attr('content') // Include CSRF token
        },
        success: function(response) {
            // Update the text and color dynamically
            const switchLabel = $(this).closest('.switch').find('.switch-label'); // Locate the label dynamically
            const slider = $(this).closest('.switch').find('.switch-toggle-slider'); // Locate the toggle slider
            
            // Set text and add/remove classes for color change
            if (status === 1) {
                switchLabel.text('Active')
                           .removeClass('text-danger')
                           .addClass('text-success'); // Green text for Active
                slider.removeClass('bg-danger inactive-circle') // Remove red background and white circle for inactive
                      .addClass('bg-success'); // Add green background for active
            } else {
                switchLabel.text('Inactive')
                           .removeClass('text-success')
                           .addClass('text-danger'); // Red text for Inactive
                slider.removeClass('bg-success') // Remove green background
                      .addClass('bg-danger inactive-circle'); // Add red background and white inner circle for inactive
            }

            // Optionally show an alert or notification
            showAlert(
                'Status Updated!',
                `Status has been updated to ${status === 1 ? 'Active' : 'Inactive'}.`,
                'success'
            );
        }.bind(this), // bind "this" to ensure it refers to the correct element
        error: function(xhr) {
            showAlert('Error!', 'Failed to update status. Please try again.', 'error');
        }
    });
});

function showAlert(title, text, icon) {
    Swal.fire({
        title: title,
        text: text,
        icon: icon,
        confirmButtonText: 'OK'
    });
}

// Function to initialize DataTable
function initializeDataTable(selector, ajaxUrl, columns, routeName, displayName, callback) {
    const createRoute = `/${routeName}/create`; // Dynamic route for adding new records
    //alert("Satarted initializeDataTable");
    $(selector).DataTable({
        processing: true,          // Show a processing indicator
        serverSide: true,         // Enable server-side processing
        ajax: ajaxUrl,            // URL to fetch data
        columns: columns,         // Define the columns for the table
        dom: '<"d-flex justify-content-between align-items-center"flB>rtip', // Custom layout for table controls
        buttons: [
            // Export button configuration
            {
                extend: 'excelHtml5',
                text: '<i class="fas fa-file-excel"></i> Export to Excel',
                className: 'btn btn-success'
            },
            // Add button configuration
            {
                text: `<i class="fas fa-plus"></i> Add ${displayName}`,
                className: 'btn btn-primary',
                action: function () {
                    window.location.href = createRoute;
                }
            }
        ],
        language: {
            lengthMenu: "Show _MENU_ entries",  // Custom language for length menu
            search: "_INPUT_",                  // Custom search input placeholder
            searchPlaceholder: "Search..."      // Custom search placeholder
        },
        initComplete: function() {
            if (typeof callback === 'function') {
                callback(this);  // Execute the callback function when DataTable is initialized
            }
        }
    });
}


function checkUnique(model, field, value, callback) {

    const checkUniqueUrl = `/check-unique`; // Build the URL dynamically
    
    $.ajax({
        url: checkUniqueUrl,
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            model: model,
            field: field,
            value: value
        },
        success: function(response) {
            if (typeof callback === "function") {
                callback(response);
            }
        },
        error: function(xhr) {
            console.error("An error occurred:", xhr);
        }
    });
}