<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - GovConnect</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary-color: #1e3a8a;
            --primary-dark: #1e40af;
            --primary-light: #3b82f6;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #0ea5e9;
            --dark-color: #0f172a;
            --light-color: #f8fafc;
            --sidebar-width: 260px;
            --header-height: 70px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-header h3 {
            color: white;
            font-size: 20px;
            font-weight: 700;
            margin: 0;
        }

        .sidebar-header p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 12px;
            margin: 5px 0 0;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            position: relative;
        }

        .sidebar-menu li a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .sidebar-menu li.active a {
            background: linear-gradient(90deg, var(--primary-light), transparent);
            color: white;
            border-left: 3px solid var(--primary-light);
        }

        .sidebar-menu li a i {
            width: 24px;
            margin-right: 12px;
            font-size: 18px;
        }

        .sidebar-menu li a span {
            flex: 1;
        }

        .sidebar-menu li a .badge {
            background: var(--danger-color);
            color: white;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 10px;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
        }

        /* Header */
        .top-header {
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            height: var(--header-height);
            background: white;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 999;
        }

        .toggle-sidebar {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: var(--dark-color);
        }

        .search-bar {
            flex: 1;
            max-width: 400px;
            margin: 0 20px;
        }

        .search-bar input {
            width: 100%;
            padding: 8px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-btn {
            position: relative;
            cursor: pointer;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-dropdown {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-info h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }

        .user-info p {
            margin: 0;
            font-size: 11px;
            color: var(--secondary-color);
        }

        /* Page Content */
        .page-content {
            margin-top: var(--header-height);
            padding: 30px;
        }

        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 20px;
        }

        /* Toast Container */
        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
        }

        .toast {
            min-width: 300px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Progress Bar */
        .progress {
            height: 8px;
            border-radius: 10px;
        }

        .progress-bar {
            background: linear-gradient(90deg, #1e3a8a, #3b82f6);
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .top-header {
                left: 0;
            }

            .search-bar {
                display: none;
            }
        }
    </style>

    @yield('styles')
</head>

<body>
    <div id="loadingOverlay" class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-building me-2"></i>GovConnect</h3>
            <p>Government Portal Admin</p>
        </div>

        <ul class="sidebar-menu">
            @if (Auth()->user()->role == 'admin')
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>


                <li>
                     <a href="{{ route('applications.index') }}"
                        class="{{ request()->routeIs('applications.*') ? 'active' : '' }}">
                        <i class="fas fa-file-alt"></i>
                        <span>Applications</span>
                        <span class="badge" id="pendingAppsCount">{{ App\Models\Application::count() }}</span>
                    </a>
                </li>
                <li>
                    <a href="#" data-bs-toggle="collapse" data-bs-target="#propertiesMenu">
                        <i class="fas fa-building"></i>
                        <span>Properties</span>
                        <i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <ul class="collapse list-unstyled ms-4" id="propertiesMenu">
                        <li><a href="{{ route('admin.properties.index') }}">All Properties</a></li>

                        <li>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#importPropertiesModal">
                                <i class="fas fa-file-import"></i>
                                <span>Import Properties</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-user-tie"></i>
                        <span>Officers</span>
                    </a>
                </li>
                <li>
                    <a href="#" data-bs-toggle="collapse" data-bs-target="#workflowMenu">
                        <i class="fas fa-flowchart"></i>
                        <span>Workflow</span>
                        <i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <ul class="collapse list-unstyled ms-4" id="workflowMenu">
                        <li><a href="#">Workflow Steps</a></li>
                        <li><a href="#">Assignments</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-chart-line"></i>
                        <span>Reports</span>
                    </a>
                </li>
                <li>
                    <a href="#" data-bs-toggle="collapse" data-bs-target="#settingsMenu">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                        <i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <ul class="collapse list-unstyled ms-4" id="settingsMenu">
                        <li><a href="#">General</a></li>
                        <li><a href="#">Zones & Wards</a></li>
                        <li><a href="#">Tax Rates</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            @endif
            @if (Auth()->user()->role == 'bc')
                <li>
                    <a href="{{ route('bc.dashboard') }}"
                        class="{{ request()->routeIs('bc.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('applications.index') }}"
                        class="{{ request()->routeIs('applications.*') ? 'active' : '' }}">
                        <i class="fas fa-file-alt"></i>
                        <span>Applications</span>
                        <span class="badge" id="pendingAppsCount">{{ App\Models\Application::count() }}</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Header -->
        <div class="top-header">
            <button class="toggle-sidebar" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button>

            <div class="search-bar">
                <input type="text" class="form-control" placeholder="Search..." id="globalSearch">
            </div>

            <div class="header-actions">
                <div class="notification-btn" data-bs-toggle="dropdown">
                    <i class="fas fa-bell fa-lg"></i>
                    <span class="notification-badge" id="notificationCount">0</span>
                </div>
                <div class="dropdown-menu dropdown-menu-end" style="width: 300px;">
                    <div class="dropdown-header">
                        <h6 class="mb-0">Notifications</h6>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div id="notificationList">
                        <div class="dropdown-item text-center text-muted">No new notifications</div>
                    </div>
                </div>

                <div class="user-dropdown" data-bs-toggle="dropdown">
                    @if (Auth::user() && Auth::user()->profile)
                        <img src="{{ asset('storage/' . Auth::user()->profile) }}" class="user-avatar">
                    @else
                        <div
                            class="user-avatar bg-primary text-white d-flex align-items-center justify-content-center">
                            {{ Auth::user() ? substr(Auth::user()->name, 0, 1) : 'U' }}
                        </div>
                    @endif
                    <div class="user-info d-none d-md-block">
                        <h6>{{ Auth::user() ? Auth::user()->name : 'User' }}</h6>
                        <p>{{ Auth::user() ? ucfirst(Auth::user()->role) : 'Guest' }}</p>
                    </div>
                </div>
                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-user me-2"></i> My Profile
                    </a>
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-cog me-2"></i> Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Import Properties Modal - Simple Form -->
        <div class="modal fade" id="importPropertiesModal" tabindex="-1"
            aria-labelledby="importPropertiesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header"
                        style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white;">
                        <h5 class="modal-title" id="importPropertiesModalLabel">
                            <i class="fas fa-file-import me-2"></i>Import Properties
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="importPropertiesForm" enctype="multipart/form-data">
                            @csrf

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Instructions:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Download the template file to see the correct format</li>
                                    <li>File must be in CSV format (.csv)</li>
                                    <li>Maximum file size: 5MB</li>
                                    <li>Required columns: ward_no, assessment, road_name, owner_name, new_door_no,
                                        phone_number, plot_area, half_year_tax</li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Step 1: Download Template</label>
                                <div>
                                    <a href="#" class="btn btn-outline-primary" id="downloadTemplateBtn">
                                        <i class="fas fa-download me-2"></i> Download CSV Template
                                    </a>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Step 2: Select File to Import</label>
                                <input type="file" class="form-control" id="import_file" name="import_file"
                                    accept=".csv">
                                <small class="text-muted">Only CSV files are allowed</small>
                                <div class="invalid-feedback" id="import_file_error"></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Step 3: Import Options</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="skip_first_row"
                                        name="skip_first_row" value="1" checked>
                                    <label class="form-check-label" for="skip_first_row">
                                        Skip first row (header row)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="update_existing"
                                        name="update_existing" value="1">
                                    <label class="form-check-label" for="update_existing">
                                        Update existing properties (based on assessment number)
                                    </label>
                                </div>
                            </div>

                            <div class="progress mb-3" style="display: none; height: 10px;" id="importProgress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated"
                                    role="progressbar" style="width: 0%"></div>
                            </div>

                            <div id="fileInfo" style="display: none;" class="alert alert-success mt-2">
                                <i class="fas fa-check-circle me-2"></i>
                                <span id="fileName"></span>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Cancel
                        </button>
                        <button type="button" class="btn btn-primary" id="submitImportBtn">
                            <i class="fas fa-upload me-1"></i> Import Properties
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="page-content">
            @yield('content')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle Sidebar
        $('#toggleSidebar').click(function() {
            $('#sidebar').toggleClass('open');
        });

        // Global Loading Functions
        window.showLoading = function() {
            $('#loadingOverlay').fadeIn(200);
        };

        window.hideLoading = function() {
            $('#loadingOverlay').fadeOut(200);
        };

        // Global Search
        let searchTimeout;
        $('#globalSearch').on('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                let query = $(this).val();
                if (query.length > 2) {
                    console.log('Searching for:', query);
                }
            }, 500);
        });

        $(document).ready(function() {
            console.log('Admin dashboard ready');

            // Download Template Button
            $('#downloadTemplateBtn').click(function(e) {
                e.preventDefault();

                const headers = [
                    'ward_no',
                    'assessment',
                    'old_assessment',
                    'road_name',
                    'owner_name',
                    'old_door_no',
                    'new_door_no',
                    'phone_number',
                    'plot_area',
                    'half_year_tax',
                    'balance',
                    'zone',
                    'corporation',
                    'created_at',
                    'updated_at'
                ];

                const row1 = [
                    '1', // ward_no
                    'ASS-001', // assessment
                    'OLD-001', // old_assessment
                    'Main Road', // road_name
                    'John Doe', // owner_name
                    '123', // old_door_no
                    '456', // new_door_no
                    '1234567890', // phone_number
                    '100.00', // plot_area
                    '500.00', // half_year_tax
                    '0.00', // balance
                    'Zone A', // zone
                    'Municipal Corporation', // corporation
                    '2024-01-01 10:00:00', // created_at
                    '2024-01-01 10:00:00' // updated_at
                ];

                const row2 = [
                    '2', // ward_no
                    'ASS-002', // assessment
                    'OLD-002', // old_assessment
                    'Park Street', // road_name
                    'Jane Smith', // owner_name
                    '789', // old_door_no
                    '101', // new_door_no
                    '0987654321', // phone_number
                    '150.00', // plot_area
                    '750.00', // half_year_tax
                    '0.00', // balance
                    'Zone B', // zone
                    'Municipal Corporation', // corporation
                    '2024-01-01 10:00:00', // created_at
                    '2024-01-01 10:00:00' // updated_at
                ];

                const row3 = [
                    '3', // ward_no
                    'ASS-003', // assessment
                    '', // old_assessment (optional)
                    'Gandhi Road', // road_name
                    'Raj Kumar', // owner_name
                    '', // old_door_no (optional)
                    '202', // new_door_no
                    '9876543210', // phone_number
                    '200.00', // plot_area
                    '1000.00', // half_year_tax
                    '100.00', // balance (due amount)
                    'Zone C', // zone
                    'Municipal Corporation', // corporation
                    '2024-01-15 14:30:00', // created_at
                    '2024-01-15 14:30:00' // updated_at
                ];
                let csvContent = headers.join(',') + '\n';
                csvContent += row1.join(',') + '\n';
                csvContent += row2.join(',') + '\n';

                const blob = new Blob(["\uFEFF" + csvContent], {
                    type: 'text/csv;charset=utf-8;'
                });
                const link = document.createElement('a');
                const url = URL.createObjectURL(blob);
                link.href = url;
                link.setAttribute('download', 'properties_template.csv');
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);

                showToast('success', 'Template downloaded successfully!', 'Download');
            });

            // File input change handler - simple file selection
            $('#import_file').change(function(e) {
                const file = e.target.files[0];
                if (file) {
                    const validExtensions = ['csv'];
                    const fileExt = file.name.split('.').pop().toLowerCase();

                    if (!validExtensions.includes(fileExt)) {
                        showToast('error', 'Please select a valid CSV file', 'Invalid File');
                        $(this).val('');
                        $('#fileInfo').hide();
                        return;
                    }

                    if (file.size > 5 * 1024 * 1024) {
                        showToast('error', 'File size must be less than 5MB', 'File Too Large');
                        $(this).val('');
                        $('#fileInfo').hide();
                        return;
                    }

                    $('#fileName').text('Selected file: ' + file.name);
                    $('#fileInfo').fadeIn();
                } else {
                    $('#fileInfo').fadeOut();
                }
            });

            // Submit Import Button
            $('#submitImportBtn').click(function() {
                const file = $('#import_file')[0].files[0];

                if (!file) {
                    showToast('warning', 'Please select a file to import', 'No File Selected');
                    return;
                }

                const formData = new FormData();
                formData.append('import_file', file);
                formData.append('skip_first_row', $('#skip_first_row').is(':checked') ? 1 : 0);
                formData.append('update_existing', $('#update_existing').is(':checked') ? 1 : 0);
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

                const btn = $('#submitImportBtn');
                btn.prop('disabled', true);
                btn.html('<i class="fas fa-spinner fa-spin me-1"></i> Importing...');
                $('#importProgress').show();

                // Actual AJAX call to your route
                $.ajax({
                    url: "{{ route('admin.properties.import.post') }}", // Laravel route helper
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    xhr: function() {
                        const xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener('progress', function(e) {
                            if (e.lengthComputable) {
                                const percent = Math.round((e.loaded / e.total) * 100);
                                $('.progress-bar').css('width', percent + '%').text(
                                    percent + '%');
                            }
                        });
                        return xhr;
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            showToast('success', response.message, 'Import Successful');
                            setTimeout(() => {
                                $('#importPropertiesModal').modal('hide');
                                resetForm();
                                if (response.imported > 0) {
                                    location.reload(); // Reload to show new data
                                }
                            }, 1500);
                        } else {
                            showToast('error', response.message, 'Import Failed');
                            resetImportButton(btn);
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = 'Import failed. Please try again.';

                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            if (errors.import_file) {
                                errorMsg = errors.import_file[0];
                                $('#import_file_error').text(errorMsg);
                                $('#import_file_error').show();
                            } else if (xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }
                        } else if (xhr.status === 413) {
                            errorMsg = 'File too large. Maximum size is 5MB';
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }

                        showToast('error', errorMsg, 'Import Failed');
                        resetImportButton(btn);
                    }
                });

                function resetImportButton(btn) {
                    btn.prop('disabled', false);
                    btn.html('<i class="fas fa-upload me-1"></i> Import Properties');
                    $('#importProgress').hide();
                    $('.progress-bar').css('width', '0%').text('0%');
                }
            });

            // Reset form when modal closes
            $('#importPropertiesModal').on('hidden.bs.modal', function() {
                resetForm();
            });

            function resetForm() {
                $('#import_file').val('');
                $('#fileInfo').fadeOut();
                $('#skip_first_row').prop('checked', true);
                $('#update_existing').prop('checked', false);
                $('#importProgress').hide();
                $('.progress-bar').css('width', '0%');
                $('#submitImportBtn').prop('disabled', false);
                $('#submitImportBtn').html('<i class="fas fa-upload me-1"></i> Import Properties');
                $('#import_file_error').hide();
            }

            // Toast notification function
            window.showToast = function(type, message, title = '') {
                if ($('#toastContainer').length === 0) {
                    $('body').append('<div id="toastContainer" class="toast-container"></div>');
                }

                const icons = {
                    success: 'fa-check-circle',
                    error: 'fa-exclamation-circle',
                    warning: 'fa-exclamation-triangle',
                    info: 'fa-info-circle'
                };
                const colors = {
                    success: '#10b981',
                    error: '#ef4444',
                    warning: '#f59e0b',
                    info: '#3b82f6'
                };
                const toastId = 'toast-' + Date.now();

                const toastHtml = `
                    <div id="${toastId}" class="toast" role="alert" data-bs-autohide="true" data-bs-delay="5000">
                        <div class="toast-header" style="border-left: 4px solid ${colors[type]};">
                            <i class="fas ${icons[type]}" style="color: ${colors[type]};"></i>
                            <strong class="me-auto ms-2">${title || type.toUpperCase()}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                        </div>
                        <div class="toast-body">${message}</div>
                    </div>
                `;

                $('#toastContainer').append(toastHtml);
                const toast = new bootstrap.Toast($(`#${toastId}`));
                toast.show();
                $(`#${toastId}`).on('hidden.bs.toast', function() {
                    $(this).remove();
                });
            };
        });
    </script>

    @yield('scripts')
</body>

</html>
