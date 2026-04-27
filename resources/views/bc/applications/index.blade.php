@extends('layouts.admin')

@section('title', 'Applications Management')

@section('styles')
<style>
    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }

    .bg-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .bg-warning { background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); }
    .bg-info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .bg-success { background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); }
    .bg-danger { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        display: inline-block;
    }

    .status-pending { background: #fef3c7; color: #92400e; }
    .status-submitted { background: #dbeafe; color: #1e40af; }
    .status-under_review { background: #e0e7ff; color: #3730a3; }
    .status-approved { background: #d1fae5; color: #065f46; }
    .status-rejected { background: #fee2e2; color: #991b1b; }

    .table-actions .btn {
        padding: 4px 8px;
        font-size: 12px;
        margin: 0 2px;
    }

    .search-box {
        position: relative;
    }

    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }

    .search-box input {
        padding-left: 35px;
    }

    .pagination-container {
        margin-top: 20px;
    }

    .loading-overlay {
        position: relative;
        min-height: 200px;
    }

    .loading-overlay::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255,255,255,0.8);
        z-index: 1000;
    }

    .loading-spinner {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1001;
    }

    .sortable {
        cursor: pointer;
        user-select: none;
    }

    .sortable:hover {
        background-color: #f3f4f6;
    }

    .sort-icon {
        margin-left: 5px;
        font-size: 12px;
    }

    .detail-card {
        background: #f8fafc;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .detail-label {
        font-weight: 600;
        color: #4b5563;
        margin-bottom: 5px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        color: #1f2937;
        font-size: 14px;
    }

    .document-link {
        display: inline-block;
        margin: 5px;
        padding: 8px 12px;
        background: #e5e7eb;
        border-radius: 6px;
        text-decoration: none;
        color: #374151;
        transition: all 0.3s;
    }

    .document-link:hover {
        background: #d1d5db;
        transform: translateY(-2px);
    }

    /* Timeline styles */
    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline:before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e5e7eb;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 25px;
    }

    .timeline-icon {
        position: absolute;
        left: -30px;
        top: 0;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border: 2px solid;
    }

    .timeline-icon.status-pending { border-color: #f59e0b; color: #f59e0b; background: #fef3c7; }
    .timeline-icon.status-submitted { border-color: #3b82f6; color: #3b82f6; background: #dbeafe; }
    .timeline-icon.status-under_review { border-color: #6366f1; color: #6366f1; background: #e0e7ff; }
    .timeline-icon.status-approved { border-color: #10b981; color: #10b981; background: #d1fae5; }
    .timeline-icon.status-rejected { border-color: #ef4444; color: #ef4444; background: #fee2e2; }

    .timeline-content {
        background: #f9fafb;
        padding: 12px 15px;
        border-radius: 8px;
        margin-left: 10px;
    }

    .nav-tabs .nav-link {
        color: #4b5563;
        border: none;
        padding: 10px 20px;
    }

    .nav-tabs .nav-link.active {
        color: #3b82f6;
        border-bottom: 2px solid #3b82f6;
        background: transparent;
    }

    .nav-tabs .nav-link:hover {
        border-color: transparent;
        color: #2563eb;
    }

    .table-responsive {
        overflow-x: auto;
    }

    @media (max-width: 768px) {
        .stat-card {
            margin-bottom: 15px;
        }

        .table-actions .btn {
            padding: 2px 6px;
            font-size: 10px;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h4 class="mb-1">Applications Management</h4>
            <p class="text-muted mb-0">Manage and track all name transfer applications for your zone</p>
        </div>
        <div class="mt-2 mt-sm-0">
            <button class="btn btn-outline-primary" onclick="exportToExcel()">
                <i class="fas fa-file-excel"></i> Export Excel
            </button>
            <button class="btn btn-outline-success" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4" id="statsContainer">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Applications</p>
                        <h3 class="mb-0 stat-total" id="statTotal">0</h3>
                    </div>
                    <div class="stat-icon bg-primary">
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Pending</p>
                        <h3 class="mb-0 stat-pending" id="statPending">0</h3>
                    </div>
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Under Review</p>
                        <h3 class="mb-0 stat-under-review" id="statUnderReview">0</h3>
                    </div>
                    <div class="stat-icon bg-info">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Approved</p>
                        <h3 class="mb-0 stat-approved" id="statApproved">0</h3>
                    </div>
                    <div class="stat-icon bg-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-card">
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Search</label>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" id="searchInput"
                           placeholder="App No, Owner Name, Property ID...">
                </div>
            </div>

            <div class="col-md-2 mb-3">
                <label class="form-label">Status</label>
                <select class="form-select" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="submitted">Submitted</option>
                    <option value="under_review">Under Review</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>

            <div class="col-md-2 mb-3">
                <label class="form-label">Application Type</label>
                <select class="form-select" id="typeFilter">
                    <option value="">All Types</option>
                    <option value="name_transfer">Name Transfer</option>
                    <option value="usage_change">Usage Change</option>
                </select>
            </div>

            <div class="col-md-2 mb-3">
                <label class="form-label">From Date</label>
                <input type="date" class="form-control" id="fromDate">
            </div>

            <div class="col-md-2 mb-3">
                <label class="form-label">To Date</label>
                <input type="date" class="form-control" id="toDate">
            </div>

            <div class="col-md-1 mb-3 d-flex align-items-end">
                <div class="d-grid gap-2 w-100">
                    <button class="btn btn-primary" id="applyFiltersBtn">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-12">
                <button class="btn btn-sm btn-secondary" id="resetFiltersBtn">
                    <i class="fas fa-redo"></i> Reset Filters
                </button>
                <span class="ms-2 text-muted" id="filterInfo"></span>
            </div>
        </div>
    </div>

    <!-- Applications Table -->
    <div class="stat-card" id="tableContainer">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="sortable" onclick="sortTable('application_no')">
                            App No <i class="fas fa-sort sort-icon text-muted"></i>
                        </th>
                        <th>Property ID</th>
                        <th>Zone</th>
                        <th>Current Owner</th>
                        <th>New Owner</th>
                        <th>Applicant</th>
                        <th>Type</th>
                        <th class="sortable" onclick="sortTable('status')">
                            Status <i class="fas fa-sort sort-icon text-muted"></i>
                        </th>
                        <th class="sortable" onclick="sortTable('submitted_at')">
                            Submitted Date <i class="fas fa-sort sort-icon text-muted"></i>
                        </th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="applicationsTableBody">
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
        <div id="paginationContainer" class="pagination-container"></div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Application Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="application_id">
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="statusSelect" required>
                        <option value="pending">Pending</option>
                        <option value="submitted">Submitted</option>
                        <option value="under_review">Under Review</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Remarks (Optional)</label>
                    <textarea class="form-control" rows="3" id="remarksText" placeholder="Enter any remarks or comments..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="updateStatusBtn">Update Status</button>
            </div>
        </div>
    </div>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Application Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewModalBody">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentPage = 1;
let currentSortField = 'created_at';
let currentSortDirection = 'desc';
let isLoading = false;

// Initialize on page load
$(document).ready(function() {
    loadApplications();

    // Event listeners
    $('#applyFiltersBtn').on('click', function() {
        currentPage = 1;
        loadApplications();
    });

    $('#resetFiltersBtn').on('click', function() {
        resetFilters();
        currentPage = 1;
        loadApplications();
    });

    $('#searchInput').on('keyup', debounce(function() {
        currentPage = 1;
        loadApplications();
    }, 500));

    $('#statusFilter, #typeFilter, #fromDate, #toDate').on('change', function() {
        currentPage = 1;
        loadApplications();
    });

    $('#updateStatusBtn').on('click', function() {
        updateApplicationStatus();
    });
});

// Load applications with AJAX
function loadApplications() {
    if (isLoading) return;
    isLoading = true;

    showLoading();

    let params = {
        page: currentPage,
        search: $('#searchInput').val(),
        status: $('#statusFilter').val(),
        application_type: $('#typeFilter').val(),
        from_date: $('#fromDate').val(),
        to_date: $('#toDate').val(),
        sort_field: currentSortField,
        sort_direction: currentSortDirection
    };

    $.ajax({
        url: '{{ route("applications.ajax") }}',
        method: 'GET',
        data: params,
        success: function(response) {
            if (response.success) {
                renderTable(response.data);
                renderPagination(response);
                updateStats(response.stats);
                updateFilterInfo(response);
                updateURL(params);
            } else {
                showToast(response.message || 'Error loading applications', 'error');
            }
        },
        error: function(xhr) {
            console.error(xhr);
            showToast('Error loading applications', 'error');
        },
        complete: function() {
            hideLoading();
            isLoading = false;
        }
    });
}

// Render table data
function renderTable(applications) {
    let tbody = $('#applicationsTableBody');
    tbody.empty();

    if (!applications || applications.length === 0) {
        tbody.html(`
            <tr>
                <td colspan="10" class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No applications found</p>
                </td>
            </tr>
        `);
        return;
    }

    $.each(applications, function(index, app) {
        let row = `
            <tr>
                <td><strong>${escapeHtml(app.application_no)}</strong></td>
                <td>${escapeHtml(app.property?.assessment || 'N/A')}</td>
                <td><span class="badge bg-secondary">${escapeHtml(app.property?.zone || 'N/A')}</span></td>
                <td>${escapeHtml(app.current_owner_name)}</td>
                <td>${escapeHtml(app.new_owner_name)}</td>
                <td>
                    <small>
                        ${escapeHtml(app.citizen?.name || 'N/A')}<br>
                        <span class="text-muted">${escapeHtml(app.mobile || '')}</span>
                    </small>
                </td>
                <td><span class="badge bg-info">${escapeHtml(app.type?.replace('_', ' ') || 'N/A')}</span></td>
                <td><span class="status-badge status-${app.status}">${escapeHtml(app.status?.replace('_', ' ') || 'N/A')}</span></td>
                <td>
                    <small>
                        ${app.submitted_at ? new Date(app.submitted_at).toLocaleDateString() : 'N/A'}
                    </small>
                </td>
                <td class="table-actions">
                    <button class="btn btn-sm btn-info" onclick="viewApplication(${app.id})" title="View Details">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-primary" onclick="openStatusModal(${app.id}, '${app.status}')" title="Update Status">
                        <i class="fas fa-edit"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
}

// Render pagination
function renderPagination(response) {
    let container = $('#paginationContainer');
    container.empty();

    if (response.last_page <= 1) return;

    let paginationHtml = '<nav><ul class="pagination justify-content-center">';

    // Previous button
    if (response.current_page > 1) {
        paginationHtml += `<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="changePage(${response.current_page - 1})"><i class="fas fa-chevron-left"></i></a></li>`;
    } else {
        paginationHtml += `<li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-left"></i></span></li>`;
    }

    // Page numbers
    let start = Math.max(1, response.current_page - 2);
    let end = Math.min(response.last_page, response.current_page + 2);

    if (start > 1) {
        paginationHtml += `<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="changePage(1)">1</a></li>`;
        if (start > 2) paginationHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
    }

    for (let i = start; i <= end; i++) {
        if (i === response.current_page) {
            paginationHtml += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
        } else {
            paginationHtml += `<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="changePage(${i})">${i}</a></li>`;
        }
    }

    if (end < response.last_page) {
        if (end < response.last_page - 1) paginationHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        paginationHtml += `<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="changePage(${response.last_page})">${response.last_page}</a></li>`;
    }

    // Next button
    if (response.current_page < response.last_page) {
        paginationHtml += `<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="changePage(${response.current_page + 1})"><i class="fas fa-chevron-right"></i></a></li>`;
    } else {
        paginationHtml += `<li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-right"></i></span></li>`;
    }

    paginationHtml += '</ul></nav>';
    container.html(paginationHtml);
}

// Update statistics
function updateStats(stats) {
    if (stats) {
        $('#statTotal').text(stats.total || 0);
        $('#statPending').text(stats.pending || 0);
        $('#statUnderReview').text(stats.under_review || 0);
        $('#statApproved').text(stats.approved || 0);
    }
}

// Update filter info
function updateFilterInfo(response) {
    let from = response.from || 0;
    let to = response.to || 0;
    let total = response.total || 0;
    $('#filterInfo').text(`Showing ${from} to ${to} of ${total} entries`);
}

// View application details
function viewApplication(id) {
    $('#viewModal').modal('show');
    $('#viewModalBody').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `);

    $.ajax({
        url: `/applications/${id}/details`,
        method: 'GET',
        success: function(response) {
            if (response.success) {
                renderDetails(response.data);
            } else {
                $('#viewModalBody').html(`<div class="alert alert-danger">${escapeHtml(response.message)}</div>`);
            }
        },
        error: function() {
            $('#viewModalBody').html(`<div class="alert alert-danger">Error loading application details</div>`);
        }
    });
}

// Render details in modal
function renderDetails(application) {
    let documentsHtml = '';
    if (application.documents && application.documents.length > 0) {
        $.each(application.documents, function(i, doc) {
            documentsHtml += `
                <a href="/${doc.file_path}" class="document-link" target="_blank">
                    <i class="fas fa-file"></i> ${escapeHtml(doc.original_name || doc.document_type)}
                </a>
            `;
        });
    } else {
        documentsHtml = '<p class="text-muted">No documents uploaded</p>';
    }

    // Build status history HTML
    let statusHistoryHtml = '<div class="timeline">';
    if (application.application_statuses && application.application_statuses.length > 0) {
        $.each(application.application_statuses, function(index, status) {
            let statusClass = `status-${status.status}`;
            let icon = getStatusIcon(status.status);
            let date = new Date(status.created_at).toLocaleString();

            statusHistoryHtml += `
                <div class="timeline-item">
                    <div class="timeline-icon ${statusClass}">
                        <i class="fas ${icon}"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="d-flex justify-content-between flex-wrap">
                            <strong>${escapeHtml(status.status?.replace('_', ' ').toUpperCase())}</strong>
                            <small class="text-muted">${date}</small>
                        </div>
                        <div class="mt-1">By: ${escapeHtml(status.user?.name || 'System')} (${escapeHtml(status.role)})</div>
                        ${status.remarks ? `<div class="mt-1"><small class="text-muted">Remarks: ${escapeHtml(status.remarks)}</small></div>` : ''}
                    </div>
                </div>
            `;
        });
    } else {
        statusHistoryHtml += '<p class="text-muted">No status updates yet</p>';
    }
    statusHistoryHtml += '</div>';

    let html = `
        <ul class="nav nav-tabs" id="appDetailTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic" type="button" role="tab">
                    <i class="fas fa-info-circle"></i> Basic Information
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">
                    <i class="fas fa-history"></i> Status History (${application.application_statuses?.length || 0})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab">
                    <i class="fas fa-paperclip"></i> Documents
                </button>
            </li>
        </ul>

        <div class="tab-content mt-3" id="appDetailTabContent">
            <div class="tab-pane fade show active" id="basic" role="tabpanel">
                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-card">
                            <div class="detail-label">Application Number</div>
                            <div class="detail-value"><strong>${escapeHtml(application.application_no)}</strong></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card">
                            <div class="detail-label">Current Status</div>
                            <div class="detail-value"><span class="status-badge status-${application.status}">${escapeHtml(application.status?.replace('_', ' '))}</span></div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-card">
                            <div class="detail-label">Property ID</div>
                            <div class="detail-value">${escapeHtml(application.property?.assessment || 'N/A')}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card">
                            <div class="detail-label">Zone</div>
                            <div class="detail-value">${escapeHtml(application.property?.zone || 'N/A')}</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-card">
                            <div class="detail-label">Current Owner</div>
                            <div class="detail-value">${escapeHtml(application.current_owner_name)}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card">
                            <div class="detail-label">New Owner</div>
                            <div class="detail-value">${escapeHtml(application.new_owner_name)}</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-card">
                            <div class="detail-label">Applicant Name</div>
                            <div class="detail-value">${escapeHtml(application.citizen?.name || 'N/A')}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card">
                            <div class="detail-label">Mobile Number</div>
                            <div class="detail-value">${escapeHtml(application.mobile || application.citizen?.phone || 'N/A')}</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-card">
                            <div class="detail-label">Application Type</div>
                            <div class="detail-value">${escapeHtml(application.type?.replace('_', ' ').toUpperCase() || 'N/A')}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-card">
                            <div class="detail-label">Submitted Date</div>
                            <div class="detail-value">${application.submitted_at ? new Date(application.submitted_at).toLocaleString() : 'N/A'}</div>
                        </div>
                    </div>
                </div>

                ${application.approved_at ? `
                <div class="row">
                    <div class="col-12">
                        <div class="detail-card">
                            <div class="detail-label">Approved Date</div>
                            <div class="detail-value">${new Date(application.approved_at).toLocaleString()}</div>
                        </div>
                    </div>
                </div>
                ` : ''}
            </div>

            <div class="tab-pane fade" id="history" role="tabpanel">
                ${statusHistoryHtml}
            </div>

            <div class="tab-pane fade" id="documents" role="tabpanel">
                <div class="detail-card">
                    <div class="detail-label">Uploaded Documents</div>
                    <div class="detail-value">${documentsHtml}</div>
                </div>
            </div>
        </div>
    `;

    $('#viewModalBody').html(html);
}

// Helper function to get status icon
function getStatusIcon(status) {
    const icons = {
        'pending': 'fa-clock',
        'submitted': 'fa-paper-plane',
        'under_review': 'fa-search',
        'approved': 'fa-check-circle',
        'rejected': 'fa-times-circle'
    };
    return icons[status] || 'fa-info-circle';
}

// Helper function to escape HTML
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Open status update modal
function openStatusModal(id, currentStatus) {
    $('#application_id').val(id);
    $('#statusSelect').val(currentStatus);
    $('#remarksText').val('');
    $('#statusModal').modal('show');
}

// Update application status
function updateApplicationStatus() {
    let id = $('#application_id').val();
    let status = $('#statusSelect').val();
    let remarks = $('#remarksText').val();

    $.ajax({
        url: `/applications/${id}/update-status`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            status: status,
            remarks: remarks
        },
        success: function(response) {
            if (response.success) {
                showToast(response.message, 'success');
                $('#statusModal').modal('hide');
                loadApplications();
            } else {
                showToast(response.message || 'Something went wrong', 'error');
            }
        },
        error: function(xhr) {
            let message = 'Error updating status';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
            showToast(message, 'error');
        }
    });
}

// Sort table
function sortTable(field) {
    if (currentSortField === field) {
        currentSortDirection = currentSortDirection === 'asc' ? 'desc' : 'asc';
    } else {
        currentSortField = field;
        currentSortDirection = 'asc';
    }

    currentPage = 1;
    loadApplications();
}

// Change page
function changePage(page) {
    if (page === currentPage) return;
    currentPage = page;
    loadApplications();
}

// Reset all filters
function resetFilters() {
    $('#searchInput').val('');
    $('#statusFilter').val('');
    $('#typeFilter').val('');
    $('#fromDate').val('');
    $('#toDate').val('');
    currentSortField = 'created_at';
    currentSortDirection = 'desc';
}

// Update URL with current filters
function updateURL(params) {
    let urlParams = new URLSearchParams();
    for (let key in params) {
        if (params[key] && params[key] !== '' && key !== 'sort_field' && key !== 'sort_direction') {
            urlParams.set(key, params[key]);
        }
    }

    if (params.sort_field && params.sort_field !== 'created_at') {
        urlParams.set('sort_field', params.sort_field);
    }
    if (params.sort_direction && params.sort_direction !== 'desc') {
        urlParams.set('sort_direction', params.sort_direction);
    }

    let newUrl = window.location.pathname;
    if (urlParams.toString()) {
        newUrl += '?' + urlParams.toString();
    }

    window.history.pushState({}, '', newUrl);
}

// Export to Excel
function exportToExcel() {
    let params = {
        search: $('#searchInput').val(),
        status: $('#statusFilter').val(),
        application_type: $('#typeFilter').val(),
        from_date: $('#fromDate').val(),
        to_date: $('#toDate').val()
    };

    window.location.href = '{{ route("applications.export") }}?' + $.param(params);
}

// Utility Functions
function showLoading() {
    $('#tableContainer').addClass('loading-overlay');
    if ($('.loading-spinner').length === 0) {
        $('#tableContainer').append('<div class="loading-spinner"><i class="fas fa-spinner fa-pulse fa-2x text-primary"></i></div>');
    }
}

function hideLoading() {
    $('#tableContainer').removeClass('loading-overlay');
    $('.loading-spinner').remove();
}

function showToast(message, type = 'success') {
    if (typeof toastr !== 'undefined') {
        toastr[type](message);
    } else {
        alert(message);
    }
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Handle browser back/forward buttons
window.addEventListener('popstate', function() {
    loadApplications();
});
</script>
@endsection
