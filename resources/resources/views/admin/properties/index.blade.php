@extends('layouts.admin')

@section('title', 'Property Management')

@section('styles')
<style>
    .filter-section, .crud-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        transition: transform 0.3s;
        cursor: pointer;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .property-table {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .property-table th {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
        padding: 15px;
        font-weight: 600;
    }

    .property-table td {
        padding: 12px 15px;
        vertical-align: middle;
    }

    .property-table tr:hover {
        background: #f8fafc;
    }

    .btn-filter, .btn-add {
        background: #3b82f6;
        color: white;
        padding: 8px 20px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
    }

    .btn-filter:hover, .btn-add:hover {
        background: #2563eb;
        color: white;
    }

    .btn-reset {
        background: #ef4444;
        color: white;
        padding: 8px 20px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
    }

    .btn-reset:hover {
        background: #dc2626;
        color: white;
    }

    .table-actions i {
        font-size: 18px;
        margin: 0 5px;
        cursor: pointer;
        transition: color 0.3s;
    }

    .table-actions i:hover {
        color: #3b82f6;
    }

    .modal-lg-custom {
        max-width: 800px;
    }

    .loading {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }

    .loading.active {
        display: flex;
    }

    .spinner-border {
        width: 3rem;
        height: 3rem;
    }

    .filter-badge {
        background: #e2e8f0;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        margin-right: 5px;
        display: inline-block;
    }

    .pagination {
        justify-content: center;
        margin-top: 20px;
    }

    .view-mode .form-control,
    .view-mode .form-select {
        background-color: #f8f9fa;
        pointer-events: none;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Loading Spinner -->
    <div class="loading" id="loading">
        <div class="spinner-border text-light" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4" id="statistics">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Total Properties</h6>
                        <h3 class="mb-0" id="totalProperties">0</h3>
                    </div>
                    <i class="fas fa-building" style="font-size: 32px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #f97316);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Total Plot Area</h6>
                        <h3 class="mb-0" id="totalPlotArea">0 sq ft</h3>
                    </div>
                    <i class="fas fa-vector-square" style="font-size: 32px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Total Tax</h6>
                        <h3 class="mb-0" id="totalTax">₹ 0</h3>
                    </div>
                    <i class="fas fa-rupee-sign" style="font-size: 32px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Total Balance</h6>
                        <h3 class="mb-0" id="totalBalance">₹ 0</h3>
                    </div>
                    <i class="fas fa-chart-line" style="font-size: 32px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Property Button -->
    <div class="mb-3">
        <button class="btn btn-primary" onclick="openModal('add')">
            <i class="fas fa-plus"></i> Add New Property
        </button>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <h5 class="mb-3"><i class="fas fa-filter"></i> Advanced Filters</h5>

        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Assessment Number</label>
                <input type="text" id="filter_assessment" class="form-control" placeholder="Enter assessment number">
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Zone</label>
                <select id="filter_zone" class="form-control">
                    <option value="">All Zones</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Ward Number</label>
                <input type="text" id="filter_ward_no" class="form-control" placeholder="Enter ward number">
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Owner Name</label>
                <input type="text" id="filter_owner_name" class="form-control" placeholder="Enter owner name">
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Corporation</label>
                <select id="filter_corporation" class="form-control">
                    <option value="">All Corporations</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Plot Area (Min)</label>
                <input type="number" id="filter_plot_area_min" class="form-control" placeholder="Min sq ft">
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Plot Area (Max)</label>
                <input type="number" id="filter_plot_area_max" class="form-control" placeholder="Max sq ft">
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Per Page</label>
                <select id="per_page" class="form-control">
                    <option value="15">15</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>

            <div class="col-md-12">
                <div class="d-flex justify-content-end gap-2">
                    <button class="btn-filter" onclick="loadProperties()">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
                    <button class="btn-reset" onclick="resetFilters()">
                        <i class="fas fa-times"></i> Reset Filters
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Properties Table -->
    <div class="property-table">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th width="50">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th>ID</th>
                        <th>Assessment</th>
                        <th>Zone</th>
                        <th>Ward No</th>
                        <th>Owner Name</th>
                        <th>Plot Area</th>
                        <th>Half Year Tax</th>
                        <th>Balance</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="propertiesTableBody">
                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div id="pagination" class="d-flex justify-content-between align-items-center mt-3"></div>
</div>

<!-- Property Modal (Add/Edit/View) -->
<div class="modal fade" id="propertyModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg-custom modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Property</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="propertyForm">
                    @csrf
                    <input type="hidden" id="property_id" name="property_id">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Assessment Number *</label>
                            <input type="text" id="assessment" name="assessment" class="form-control" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Old Assessment</label>
                            <input type="text" id="old_assessment" name="old_assessment" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Zone *</label>
                            <input type="text" id="zone" name="zone" class="form-control" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ward Number *</label>
                            <input type="text" id="ward_no" name="ward_no" class="form-control" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Owner Name *</label>
                            <input type="text" id="owner_name" name="owner_name" class="form-control" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Road Name *</label>
                            <input type="text" id="road_name" name="road_name" class="form-control" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Old Door No</label>
                            <input type="text" id="old_door_no" name="old_door_no" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">New Door No *</label>
                            <input type="text" id="new_door_no" name="new_door_no" class="form-control" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" id="phone_number" name="phone_number" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Corporation *</label>
                            <input type="text" id="corporation" name="corporation" class="form-control" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Plot Area (sq ft)</label>
                            <input type="number" step="0.01" id="plot_area" name="plot_area" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Half Year Tax (₹)</label>
                            <input type="number" step="0.01" id="half_year_tax" name="half_year_tax" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Balance (₹)</label>
                            <input type="number" step="0.01" id="balance" name="balance" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveBtn">Save Property</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this property?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentPage = 1;
let currentMode = 'add'; // add, edit, view
let deleteId = null;
let selectedIds = [];

$(document).ready(function() {
    loadProperties();
    loadFilterOptions();

    // Select All
    $('#selectAll').change(function() {
        $('.property-checkbox').prop('checked', $(this).prop('checked'));
        updateBulkDeleteButton();
    });

    // Save Button Click
    $('#saveBtn').click(function() {
        if (currentMode === 'view') {
            $('#propertyModal').modal('hide');
        } else {
            saveProperty();
        }
    });

    // Confirm Delete
    $('#confirmDeleteBtn').click(function() {
        if (deleteId) {
            deleteProperty(deleteId);
        }
    });
});

function loadProperties() {
    $('#loading').addClass('active');

    let filters = {
        page: currentPage,
        assessment: $('#filter_assessment').val(),
        zone: $('#filter_zone').val(),
        ward_no: $('#filter_ward_no').val(),
        owner_name: $('#filter_owner_name').val(),
        corporation: $('#filter_corporation').val(),
        plot_area_min: $('#filter_plot_area_min').val(),
        plot_area_max: $('#filter_plot_area_max').val(),
        per_page: $('#per_page').val()
    };

    $.ajax({
        url: '{{ route("admin.properties.index") }}',
        type: 'GET',
        data: filters,
        success: function(response) {
            if (response.properties) {
                renderTable(response.properties.data);
                renderPagination(response.properties);
                updateStatistics(response.statistics);
            }
            $('#loading').removeClass('active');
        },
        error: function(xhr) {
            console.error('Error loading properties:', xhr);
            $('#loading').removeClass('active');
            showError('Failed to load properties');
        }
    });
}

function loadFilterOptions() {
    $.ajax({
        url: '{{ route("admin.properties.index") }}',
        type: 'GET',
        success: function(response) {
            if (response.zones) {
                let zoneSelect = $('#filter_zone');
                zoneSelect.empty().append('<option value="">All Zones</option>');
                response.zones.forEach(zone => {
                    zoneSelect.append(`<option value="${zone}">${zone}</option>`);
                });
            }

            if (response.corporations) {
                let corpSelect = $('#filter_corporation');
                corpSelect.empty().append('<option value="">All Corporations</option>');
                response.corporations.forEach(corp => {
                    corpSelect.append(`<option value="${corp}">${corp}</option>`);
                });
            }
        }
    });
}

function renderTable(properties) {
    let tbody = $('#propertiesTableBody');
    tbody.empty();

    if (!properties || properties.length === 0) {
        tbody.html('<tr><td colspan="10" class="text-center py-5">No properties found</td></tr>');
        return;
    }

    properties.forEach(property => {
        let balanceClass = property.balance > 0 ? 'text-danger' : 'text-success';
        let row = `
            <tr>
                <td><input type="checkbox" class="property-checkbox" value="${property.id}"></td>
                <td>${property.id}</td>
                <td>${property.assessment}</td>
                <td>${property.zone}</td>
                <td>${property.ward_no}</td>
                <td>${property.owner_name}</td>
                <td>${parseFloat(property.plot_area).toFixed(2)} sq ft</td>
                <td>₹ ${parseFloat(property.half_year_tax).toFixed(2)}</td>
                <td class="${balanceClass}">₹ ${parseFloat(property.balance).toFixed(2)}</td>
                <td class="table-actions">
                    <i class="fas fa-eye text-primary" onclick="viewProperty(${property.id})" title="View"></i>
                    <i class="fas fa-edit text-warning" onclick="editProperty(${property.id})" title="Edit"></i>
                    <i class="fas fa-trash text-danger" onclick="confirmDelete(${property.id})" title="Delete"></i>
                </td>
            </tr>
        `;
        tbody.append(row);
    });

    // Bind checkbox events
    $('.property-checkbox').change(function() {
        updateBulkDeleteButton();
    });
}

function renderPagination(pagination) {
    let paginationDiv = $('#pagination');
    paginationDiv.empty();

    if (pagination.last_page <= 1) return;

    let paginationHtml = '<div><span>Showing ' + pagination.from + ' to ' + pagination.to + ' of ' + pagination.total + ' entries</span></div>';
    paginationHtml += '<div><ul class="pagination">';

    // Previous button
    if (pagination.current_page > 1) {
        paginationHtml += `<li class="page-item"><a class="page-link" href="#" onclick="changePage(${pagination.current_page - 1})">Previous</a></li>`;
    }

    // Page numbers
    for (let i = 1; i <= pagination.last_page; i++) {
        if (i >= pagination.current_page - 2 && i <= pagination.current_page + 2) {
            let active = i === pagination.current_page ? 'active' : '';
            paginationHtml += `<li class="page-item ${active}"><a class="page-link" href="#" onclick="changePage(${i})">${i}</a></li>`;
        }
    }

    // Next button
    if (pagination.current_page < pagination.last_page) {
        paginationHtml += `<li class="page-item"><a class="page-link" href="#" onclick="changePage(${pagination.current_page + 1})">Next</a></li>`;
    }

    paginationHtml += '</ul></div>';
    paginationDiv.append(paginationHtml);
}

function changePage(page) {
    currentPage = page;
    loadProperties();
}

function updateStatistics(statistics) {
    $('#totalProperties').text(statistics.total);
    $('#totalPlotArea').text(parseFloat(statistics.total_plot_area).toFixed(2) + ' sq ft');
    $('#totalTax').text('₹ ' + parseFloat(statistics.total_tax).toFixed(2));
    $('#totalBalance').text('₹ ' + parseFloat(statistics.total_balance).toFixed(2));
}

function resetFilters() {
    $('#filter_assessment').val('');
    $('#filter_zone').val('');
    $('#filter_ward_no').val('');
    $('#filter_owner_name').val('');
    $('#filter_corporation').val('');
    $('#filter_plot_area_min').val('');
    $('#filter_plot_area_max').val('');
    $('#per_page').val('15');
    currentPage = 1;
    loadProperties();
}

function openModal(mode, id = null) {
    currentMode = mode;
    resetForm();
    removeValidationErrors();

    if (mode === 'add') {
        $('#modalTitle').text('Add Property');
        $('#saveBtn').show().text('Save Property');
        $('#propertyForm :input').prop('disabled', false);
        $('#propertyModal').modal('show');
    } else if (mode === 'view' && id) {
        $('#modalTitle').text('View Property');
        $('#saveBtn').show().text('Close');
        $('#propertyForm :input').prop('disabled', true);
        loadPropertyData(id, mode);
    } else if (mode === 'edit' && id) {
        $('#modalTitle').text('Edit Property');
        $('#saveBtn').show().text('Update Property');
        $('#propertyForm :input').prop('disabled', false);
        loadPropertyData(id, mode);
    }
}

function loadPropertyData(id, mode) {
    $('#loading').addClass('active');

    $.ajax({
        url: `/admin/properties/${id}`,
        type: 'GET',
        success: function(response) {
            if (response.success) {
                let data = response.data;
                $('#property_id').val(data.id);
                $('#assessment').val(data.assessment);
                $('#old_assessment').val(data.old_assessment);
                $('#zone').val(data.zone);
                $('#ward_no').val(data.ward_no);
                $('#owner_name').val(data.owner_name);
                $('#road_name').val(data.road_name);
                $('#old_door_no').val(data.old_door_no);
                $('#new_door_no').val(data.new_door_no);
                $('#phone_number').val(data.phone_number);
                $('#corporation').val(data.corporation);
                $('#plot_area').val(data.plot_area);
                $('#half_year_tax').val(data.half_year_tax);
                $('#balance').val(data.balance);

                $('#propertyModal').modal('show');
            }
            $('#loading').removeClass('active');
        },
        error: function(xhr) {
            $('#loading').removeClass('active');
            showError('Failed to load property data');
        }
    });
}

function saveProperty() {
    let id = $('#property_id').val();
    let url = id ? `/admin/properties/${id}` : '{{ route("admin.properties.store") }}';
    let method = id ? 'PUT' : 'POST';

    let formData = {
        assessment: $('#assessment').val(),
        old_assessment: $('#old_assessment').val(),
        zone: $('#zone').val(),
        ward_no: $('#ward_no').val(),
        owner_name: $('#owner_name').val(),
        road_name: $('#road_name').val(),
        old_door_no: $('#old_door_no').val(),
        new_door_no: $('#new_door_no').val(),
        phone_number: $('#phone_number').val(),
        corporation: $('#corporation').val(),
        plot_area: $('#plot_area').val(),
        half_year_tax: $('#half_year_tax').val(),
        balance: $('#balance').val(),
        _token: '{{ csrf_token() }}'
    };

    if (method === 'PUT') {
        formData._method = 'PUT';
    }

    $('#loading').addClass('active');

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        success: function(response) {
            $('#loading').removeClass('active');
            if (response.success) {
                $('#propertyModal').modal('hide');
                loadProperties();
                showSuccess(response.message);
            }
        },
        error: function(xhr) {
            $('#loading').removeClass('active');
            if (xhr.status === 422) {
                showValidationErrors(xhr.responseJSON.errors);
            } else {
                showError(xhr.responseJSON.message || 'An error occurred');
            }
        }
    });
}

function viewProperty(id) {
    openModal('view', id);
}

function editProperty(id) {
    openModal('edit', id);
}

function confirmDelete(id) {
    deleteId = id;
    $('#deleteModal').modal('show');
}

function deleteProperty(id) {
    $('#loading').addClass('active');

    $.ajax({
        url: `/admin/properties/${id}`,
        type: 'DELETE',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            $('#loading').removeClass('active');
            if (response.success) {
                $('#deleteModal').modal('hide');
                loadProperties();
                showSuccess(response.message);
            }
        },
        error: function(xhr) {
            $('#loading').removeClass('active');
            showError(xhr.responseJSON.message || 'Failed to delete property');
        }
    });
}

function bulkDelete() {
    let selectedIds = [];
    $('.property-checkbox:checked').each(function() {
        selectedIds.push($(this).val());
    });

    if (selectedIds.length === 0) {
        showError('Please select properties to delete');
        return;
    }

    if (confirm(`Are you sure you want to delete ${selectedIds.length} properties?`)) {
        $('#loading').addClass('active');

        $.ajax({
            url: '{{ route("admin.properties.bulk-delete") }}',
            type: 'POST',
            data: {
                ids: selectedIds,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#loading').removeClass('active');
                if (response.success) {
                    loadProperties();
                    showSuccess(response.message);
                }
            },
            error: function(xhr) {
                $('#loading').removeClass('active');
                showError(xhr.responseJSON.message || 'Failed to delete properties');
            }
        });
    }
}

function updateBulkDeleteButton() {
    let checked = $('.property-checkbox:checked').length;
    if (checked > 0) {
        if ($('#bulkDeleteBtn').length === 0) {
            $('#bulkActions').remove();
            $('.filter-section').after(`
                <div id="bulkActions" class="mb-3">
                    <button class="btn btn-danger" id="bulkDeleteBtn" onclick="bulkDelete()">
                        <i class="fas fa-trash"></i> Delete Selected (<span id="selectedCount">${checked}</span>)
                    </button>
                </div>
            `);
        } else {
            $('#selectedCount').text(checked);
            $('#bulkActions').show();
        }
    } else {
        $('#bulkActions').hide();
    }
}

function resetForm() {
    $('#propertyForm')[0].reset();
    $('#property_id').val('');
    removeValidationErrors();
}

function removeValidationErrors() {
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').empty();
}

function showValidationErrors(errors) {
    removeValidationErrors();
    for (let field in errors) {
        let input = $(`#${field}`);
        input.addClass('is-invalid');
        input.siblings('.invalid-feedback').text(errors[field][0]);
    }
}

function showSuccess(message) {
    // You can implement a toast notification here
    alert(message);
}

function showError(message) {
    // You can implement a toast notification here
    alert('Error: ' + message);
}
</script>
@endsection
