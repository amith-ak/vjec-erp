let borderColor, bodyBg, headingColor;

if (isDarkStyle) {
  borderColor = config.colors_dark.borderColor;
  bodyBg = config.colors_dark.bodyBg;
  headingColor = config.colors_dark.headingColor;
} else {
  borderColor = config.colors.borderColor;
  bodyBg = config.colors.bodyBg;
  headingColor = config.colors.headingColor;
}

// Variable declaration for table
var dt_customer_table = $('.datatables-employeetypes'),
  select2 = $('.select2'),
  customerView = 'app-ecommerce-customer-details-overview.html';
if (select2.length) {
  var $this = select2;
  $this.wrap('<div class="position-relative"></div>').select2({
    placeholder: ' ',
    dropdownParent: $this.parent()
  });
}

$(document).ready(function() {
  function fetchData(callback) {
    $.ajax({
      url: '/api/employeetypes',
      method: 'GET',
      success: function(response) {
       
        callback(response);
      },
      error: function(error) {
        console.error("Error fetching data:", error);
      }
    });
  }

  fetchData(function(data) {
    $('#employeeTypesTable').DataTable({
      data: data,
      columns: [
        { 
          data: null, 
          defaultContent: '', 
          orderable: false,
          className: 'dt-checkboxes', // Enabling checkboxes
        },
       
        { data: 'id', title: 'ID' },
        { data: 'title', title: 'Type' },
        { data: 'status', title: 'Status' },
        { 
          data: null,
          title: 'Actions',
          orderable: false,
          searchable: false,
          render: function(data, type, row) {
                        // Apply different classes based on the status value
                        const btnClass = row.status === 1 ? 'btn-danger' : 'btn-success';
                        const btnText = row.status === 1 ? 'Deactivate' : 'Activate';
            return `
              <button id="view-btn-${row.id}" class="btn btn-info" data-id="${row.id}">View</button>
              <button id="edit-btn-${row.id}" class="btn btn-primary" data-id="${row.id}">Edit</button>
              <button class="btn ${btnClass} toggle-status-btn" data-id="${row.id}" data-status="${row.status}">
                ${btnText}
              </button>
            `;
          }
        }
      ],
      columnDefs: [
        {
          targets: 0, // Checkbox column
          checkboxes: {
            selectRow: true // Allows row selection
          },
          render: function() {
            return '<input type="checkbox" class="dt-checkboxes form-check-input">';
          }
        },
        {
          targets: 1, // ID column
          render: function(data) {
            return '<span class="h6 mb-0">' + data + '</span>';
          }
        },
        {
          targets: 2, // School Type column
          render: function(data) {
            return '<span class="h6 mb-0">' + data + '</span>';
          }
        },
        {
          // Status
          targets: -2,
          render: function (data, type, full, meta) {
            var $status = full['status'];
            var statusObj = {
              1: { title: 'Active', class: 'bg-label-success ' },
              0: { title: 'InActive', class: 'bg-label-warning' }
            }

            return (
              '<span class="badge ' +
              statusObj[$status].class +
              '" text-capitalized>' +
              statusObj[$status].title +
              '</span>'
            );
          }
        },
        // {
        //   targets: 3, // Status column
        //   render: function(data) {
        //     return data === 1 ? 'Active' : 'Inactive';
        //   }
        // }
      ],
          order: [[2, 'asc']],
          dom: '<"card-header d-flex flex-wrap pb-md-2"' +
               '<"d-flex align-items-center me-5"f>' +
               '<"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-md-end gap-3 gap-sm-0 flex-wrap flex-sm-nowrap"lB>' +
               '>t' +
               '<"row mx-2"' +
               '<"col-sm-12 col-md-6"i>' +
               '<"col-sm-12 col-md-6"p>' +
               '>',
          language: {
              sLengthMenu: '_MENU_',
              search: '',
              searchPlaceholder: 'Search Order'
          },
          buttons: [
              {
                  extend: 'collection',
                  className: 'btn btn-label-secondary dropdown-toggle me-3 waves-effect waves-light',
                  text: '<i class="ti ti-download me-1"></i>Export',
                  buttons: [
                      {
                          extend: 'print',
                          text: '<i class="ti ti-printer me-2"></i>Print',
                          className: 'dropdown-item',
                          exportOptions: { columns: [1, 2, 3] },
                          customize: function (win) {
                              $(win.document.body).css('color', headingColor).css('border-color', borderColor).css('background-color', bodyBg);
                              $(win.document.body).find('table').addClass('compact').css('color', 'inherit').css('border-color', 'inherit').css('background-color', 'inherit');
                          }
                      },
                      { extend: 'csv', text: '<i class="ti ti-file me-2" ></i>Csv', className: 'dropdown-item' },
                      { extend: 'excel', text: '<i class="ti ti-file-export me-2"></i>Excel', className: 'dropdown-item' },
                      { extend: 'pdf', text: '<i class="ti ti-file-text me-2"></i>Pdf', className: 'dropdown-item' },
                      { extend: 'copy', text: '<i class="ti ti-copy me-2" ></i>Copy', className: 'dropdown-item' }
                  ]
              },
              {
                  text: '<i class="ti ti-plus me-0 me-sm-1 mb-1 ti-xs"></i><a.href = "http://example.com" ><span class="d-none d-sm-inline-block">Add New</a></span>',
                  className: 'add-new btn btn-primary py-2 waves-effect waves-light',
                  attr: {
                      'data-bs-toggle': 'offcanvas',
                      'data-bs-target': '#offcanvasEcommerceCustomerAdd'
                  }
              }
          ],
          responsive: {
              details: {
                  display: $.fn.dataTable.Responsive.display.modal({
                      header: function (row) {
                          var data = row.data();
                          return 'Details of ' + data['customer'];
                      }
                  }),
                  type: 'column',
                  renderer: function (api, rowIdx, columns) {
                      var data = $.map(columns, function (col) {
                          return col.title !== '' 
                              ? '<tr data-dt-row="' + col.rowIndex + '" data-dt-column="' + col.columnIndex + '">' +
                                '<td>' + col.title + ':</td> ' +
                                '<td>' + col.data + '</td>' +
                                '</tr>'
                              : '';
                      }).join('');
                      return data ? $('<table class="table"/><tbody />').append(data) : false;
                  }
              }
          }
      });
  });
});



// Handle button clicks
$(document).on('click', '[id^=view-btn-]', function () {
  var id = $(this).data('id');
  // Handle the view action using the id
  console.log("View button clicked for ID:", id);
  // Redirect to the view page for this ID
  window.location.href = `/schooltypes/view/${id}`;
});

$(document).on('click', '[id^=edit-btn-]', function () {
  var id = $(this).data('id');
  // Handle the edit action using the id
  console.log("Edit button clicked for ID:", id);
  // Redirect to the edit page for this ID
  window.location.href = `/schooltypes/edit/${id}`;
});

$(document).on('click', '[id^=delete-btn-]', function () {
  var id = $(this).data('id');
  // Handle the delete action using the id
  console.log("Delete button clicked for ID:", id);
  const itemId = $(this).data('id');
  Swal.fire({
      title: 'Are you sure?',
      text: 'This action cannot be undone!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
  }).then((result) => {
      if (result.isConfirmed) {
          deleteItem(itemId);
      }
  });

});

function deleteItem(itemId) {
  // fetch(`/api/schooltypes/${itemId}`, {
  //     method: 'DELETE',
  //     headers: {
  //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
  //         'Content-Type': 'application/json'
  //     }
  // })
  // .then(response => response.json())
  // .then(data => {
  //     if (data.message) {
  //         alert('Item deleted successfully.');
  //         // Optionally, refresh the table or remove the item from the DOM
  //         $('#schoolTypesTable').DataTable().ajax.reload();
  //     } else {
  //         alert('Error deleting item: ' + (data.error || 'Unknown error'));
  //     }
  // })
  // .catch(error => {
  //     console.error('Error:', error);
  //     alert('An error occurred. Please try again.');
  // });


  alert('Item deleted successfully.');
}


// Define actions for the buttons
function viewSchoolType(id) {
  // Add logic to view the school type details
  alert(`View school type with ID: ${id}`);
}

function editSchoolType(id) {
  // Add logic to edit the school type
  alert(`Edit school type with ID: ${id}`);
}

function deleteSchoolType(id) {
  // Add logic to delete the school type
  if (confirm('Are you sure you want to delete this school type?')) {
      alert(`Delete school type with ID: ${id}`);
      // Here you can add AJAX logic to delete the item from the database and then refresh the table
  }
}


$(document).on('click', '.toggle-status-btn', function() {
  const id = $(this).data('id');
  const currentStatus = $(this).data('status');
  const newStatus = currentStatus === 1 ? 0 : 1; // Toggle status between 1 and 0

  // Make the AJAX call to update the status on the server
  $.ajax({
      url: `/api/schooltypes/${id}/status`, // Adjust the endpoint as needed
      method: 'PATCH', // Assuming you have a PATCH method set up for status updates
      data: { status: newStatus },
      success: function(response) {
          // Update the button's data-status and text based on the new status
          $(`.toggle-status-btn[data-id="${id}"]`).data('status', newStatus);
          $(`.toggle-status-btn[data-id="${id}"]`).text(newStatus === 1 ? 'Deactivate' : 'Activate');
          // Optionally show a success message
          Swal.fire('Success', 'Status updated successfully', 'success');
      },
      error: function(error) {
          console.error("Error updating status:", error);
          Swal.fire('Error', 'Failed to update status', 'error');
      }
  });
});


