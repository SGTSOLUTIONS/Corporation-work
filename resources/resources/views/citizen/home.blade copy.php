@extends('layouts.citizen')

@section('title', 'Home')

@section('content')
    <!-- Welcome Card -->
    <div class="card-custom">
        <h5 class="card-title">Welcome to Citizen Portal</h5>
        <p class="text-muted small">Access municipal services online. Apply for name transfer, usage change, track
            applications, and calculate taxes.</p>
    </div>

    <!-- Quick Actions -->
    <div class="row g-3 mb-4">
        <div class="col-6">
            <div class="card-custom text-center" style="cursor: pointer;" data-bs-toggle="modal"
                data-bs-target="#nameTransferModal">
                <i class="fas fa-user-edit" style="font-size: 35px; color: #3498db;"></i>
                <h6 class="mt-2 mb-0">Name Transfer</h6>
                <small class="text-muted">Transfer property ownership</small>
            </div>
        </div>
        <div class="col-6">
            <div class="card-custom text-center" style="cursor: pointer;" data-bs-toggle="modal"
                data-bs-target="#usageChangeModal">
                <i class="fas fa-exchange-alt" style="font-size: 35px; color: #2ecc71;"></i>
                <h6 class="mt-2 mb-0">Usage Change</h6>
                <small class="text-muted">Change property usage</small>
            </div>
        </div>
        <div class="col-6">
            <div class="card-custom text-center" style="cursor: pointer;" data-bs-toggle="modal"
                data-bs-target="#trackStatusModal">
                <i class="fas fa-chart-line" style="font-size: 35px; color: #e74c3c;"></i>
                <h6 class="mt-2 mb-0">Track Status</h6>
                <small class="text-muted">Check application status</small>
            </div>
        </div>
        <div class="col-6">
            <div class="card-custom text-center" style="cursor: pointer;" data-bs-toggle="modal"
                data-bs-target="#taxCalculatorModal">
                <i class="fas fa-calculator" style="font-size: 35px; color: #f39c12;"></i>
                <h6 class="mt-2 mb-0">Tax Calculator</h6>
                <small class="text-muted">Calculate property tax</small>
            </div>
        </div>
    </div>

    <!-- Recent Applications -->
    <div class="card-custom">
        <h5 class="card-title">Recent Applications</h5>
        <div id="recentApplications">
            <div class="text-center py-3">
                <i class="fas fa-inbox" style="font-size: 40px; color: #ddd;"></i>
                <p class="text-muted small mt-2">No applications yet</p>
                <a href="{{ url('/name-transfer') }}" class="btn btn-primary-custom mt-2">Apply Now</a>
            </div>
        </div>
    </div>

    <!-- Name Transfer Modal -->
    <div class="modal fade" id="nameTransferModal" tabindex="-1" aria-labelledby="nameTransferModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="nameTransferModalLabel">
                        <i class="fas fa-user-edit" style="color: #3498db;"></i> Name Transfer Application
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="nameTransferForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Property ID/Number</label>
                            <input type="text" class="form-control" name="property_id" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current Owner Name</label>
                            <input type="text" class="form-control" name="current_owner" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Owner Name</label>
                            <input type="text" class="form-control" name="new_owner" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Relationship with Current Owner</label>
                            <select class="form-select" name="relationship" required>
                                <option value="">Select relationship</option>
                                <option value="spouse">Spouse</option>
                                <option value="child">Child</option>
                                <option value="parent">Parent</option>
                                <option value="sibling">Sibling</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <!-- THREE SEPARATE FILE INPUT FIELDS -->
                        <div class="mb-3">
                            <label class="form-label">Document 1 (Required)</label>
                            <input type="file" class="form-control file-input-field" name="document1"
                                accept=".pdf,.jpg,.png" required>
                            <small class="text-muted">Sale deed / Ownership proof</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Document 2</label>
                            <input type="file" class="form-control file-input-field" name="document2"
                                accept=".pdf,.jpg,.png">
                            <small class="text-muted">ID proof / Address proof</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Document 3</label>
                            <input type="file" class="form-control file-input-field" name="document3"
                                accept=".pdf,.jpg,.png">
                            <small class="text-muted">Additional supporting document</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Additional Remarks</label>
                            <textarea class="form-control" name="remarks" rows="3"></textarea>
                        </div>
                    </form>

                </div>
                <div class="mobile-otp" id="mobile-otp">
                    <div class="mb-3">
                        <label class="form-label">Enter OTP sent to your registered mobile number</label>
                        <input type="text" class="form-control" id="otpInput" placeholder="Enter OTP">
                    </div>
                    <button type="button" class="btn btn-link p-0" onclick="resendOTP()">Resend OTP</button>
                </div>
                <div class="modal-footer mobile-otp-footer d-none" id="mobile-otp-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="submitNameTransfer()">Submit
                        Application</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Usage Change Modal -->
    <div class="modal fade" id="usageChangeModal" tabindex="-1" aria-labelledby="usageChangeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="usageChangeModalLabel">
                        <i class="fas fa-exchange-alt" style="color: #2ecc71;"></i> Property Usage Change
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="usageChangeForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Property ID/Number</label>
                            <input type="text" class="form-control" name="property_id" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current Usage Type</label>
                            <select class="form-select" name="current_usage" required>
                                <option value="">Select current usage</option>
                                <option value="residential">Residential</option>
                                <option value="commercial">Commercial</option>
                                <option value="industrial">Industrial</option>
                                <option value="agricultural">Agricultural</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Requested Usage Type</label>
                            <select class="form-select" name="requested_usage" required>
                                <option value="">Select requested usage</option>
                                <option value="residential">Residential</option>
                                <option value="commercial">Commercial</option>
                                <option value="industrial">Industrial</option>
                                <option value="agricultural">Agricultural</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Reason for Change</label>
                            <textarea class="form-control" name="reason" rows="3" required></textarea>
                        </div>

                        <!-- THREE SEPARATE FILE INPUT FIELDS -->
                        <div class="mb-3">
                            <label class="form-label">Document 1 (Required)</label>
                            <input type="file" class="form-control file-input-field" name="document1"
                                accept=".pdf,.jpg,.png" required>
                            <small class="text-muted">Current usage proof</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Document 2</label>
                            <input type="file" class="form-control file-input-field" name="document2"
                                accept=".pdf,.jpg,.png">
                            <small class="text-muted">Proposed usage plan</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Document 3</label>
                            <input type="file" class="form-control file-input-field" name="document3"
                                accept=".pdf,.jpg,.png">
                            <small class="text-muted">NOC / Additional documents</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="submitUsageChange()">Submit
                        Application</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Track Status Modal -->
    <div class="modal fade" id="trackStatusModal" tabindex="-1" aria-labelledby="trackStatusModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="trackStatusModalLabel">
                        <i class="fas fa-chart-line" style="color: #e74c3c;"></i> Track Application Status
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="trackStatusForm">
                        <div class="mb-3">
                            <label class="form-label">Application Number</label>
                            <input type="text" class="form-control" id="trackApplicationNumber"
                                placeholder="Enter application number">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mobile Number (Registered)</label>
                            <input type="tel" class="form-control" id="trackMobileNumber"
                                placeholder="Enter registered mobile number">
                        </div>
                        <button type="button" class="btn btn-primary w-100" onclick="trackApplication()">Track
                            Status</button>
                    </div>
                    <div id="trackStatusResult" style="display: none;">
                        <div class="alert alert-info">
                            <h6>Application Status</h6>
                            <div id="statusDetails"></div>
                        </div>
                        <button type="button" class="btn btn-secondary w-100 mt-2" onclick="resetTrackForm()">Check
                            Another</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tax Calculator Modal -->
    <div class="modal fade" id="taxCalculatorModal" tabindex="-1" aria-labelledby="taxCalculatorModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="taxCalculatorModalLabel">
                        <i class="fas fa-calculator" style="color: #f39c12;"></i> Property Tax Calculator
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="taxCalculatorForm">
                        <div class="mb-3">
                            <label class="form-label">Property Area (sq. ft.)</label>
                            <input type="number" class="form-control" id="propertyArea" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Property Type</label>
                            <select class="form-select" id="propertyType" required>
                                <option value="residential">Residential</option>
                                <option value="commercial">Commercial</option>
                                <option value="industrial">Industrial</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Zone</label>
                            <select class="form-select" id="zone" required>
                                <option value="a">Zone A (Prime Area)</option>
                                <option value="b">Zone B (Urban Area)</option>
                                <option value="c">Zone C (Suburban Area)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Construction Year</label>
                            <input type="number" class="form-control" id="constructionYear" required>
                        </div>
                        <button type="button" class="btn btn-primary w-100" onclick="calculateTax()">Calculate
                            Tax</button>
                    </form>
                    <div id="taxResult" class="mt-3" style="display: none;">
                        <div class="alert alert-success">
                            <h6>Calculated Tax Amount:</h6>
                            <h4 id="taxAmount" class="mb-0">₹0</h4>
                            <small id="taxBreakdown" class="text-muted"></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            loadRecentApplications();

            // File input styling
            $('.file-input-field').on('change', function() {
                if (this.files.length > 0) {
                    $(this).next('small').text(this.files[0].name);
                }
            });
        });

        function loadRecentApplications() {
            $.ajax({
                url: '/api/recent-applications',
                type: 'GET',
                success: function(response) {
                    if (response.applications && response.applications.length > 0) {
                        let html = '';
                        response.applications.forEach(app => {
                            html += `
                        <div class="border-bottom pb-2 mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">${app.application_number}</small>
                                    <div class="fw-bold">${app.change_type}</div>
                                </div>
                                <span class="badge bg-${app.status === 'pending' ? 'warning' : 'success'}">${app.status}</span>
                            </div>
                        </div>
                    `;
                        });
                        $('#recentApplications').html(html);
                    }
                },
                error: function() {
                    console.log('Failed to load recent applications');
                }
            });
        }

        function resendOTP() {
            // Implement OTP resend logic here
            showNotification('OTP resent to your registered mobile number.', 'success');
        }

        // Name Transfer Submit - 3 separate file fields
        function submitNameTransfer() {
            const formData = new FormData($('#nameTransferForm')[0]);

            // Check if at least document1 is uploaded (required)
            const doc1 = $('#nameTransferForm input[name="document1"]')[0];
            if (!doc1.files.length) {
                showNotification('Document 1 is required.', 'error');
                return;
            }

            $.ajax({
                url: '/api/name-transfer/submit',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#nameTransferModal').modal('hide');
                    showNotification('Application submitted successfully! Application Number: ' + response
                        .application_number, 'success');
                    $('#nameTransferForm')[0].reset();
                    $('.file-input-field').next('small').text(''); // Reset file name display
                    loadRecentApplications();
                },
                error: function(error) {
                    showNotification('Error submitting application. Please try again.', 'error');
                }
            });
        }

        // Usage Change Submit - 3 separate file fields
        function submitUsageChange() {
            const formData = new FormData($('#usageChangeForm')[0]);

            // Check if at least document1 is uploaded (required)
            const doc1 = $('#usageChangeForm input[name="document1"]')[0];
            if (!doc1.files.length) {
                showNotification('Document 1 is required.', 'error');
                return;
            }

            $.ajax({
                url: '/api/usage-change/submit',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#usageChangeModal').modal('hide');
                    showNotification('Usage change application submitted successfully!', 'success');
                    $('#usageChangeForm')[0].reset();
                    $('.file-input-field').next('small').text(''); // Reset file name display
                    loadRecentApplications();
                },
                error: function(error) {
                    showNotification('Error submitting application. Please try again.', 'error');
                }
            });
        }

        // Track Application
        function trackApplication() {
            const applicationNumber = $('#trackApplicationNumber').val();
            const mobileNumber = $('#trackMobileNumber').val();

            if (!applicationNumber || !mobileNumber) {
                showNotification('Please enter both application number and mobile number', 'error');
                return;
            }

            $.ajax({
                url: '/api/track-application',
                type: 'POST',
                data: {
                    application_number: applicationNumber,
                    mobile_number: mobileNumber,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $('#trackStatusForm').hide();
                    let statusHtml = `
                <p><strong>Application Number:</strong> ${response.application_number}</p>
                <p><strong>Type:</strong> ${response.change_type}</p>
                <p><strong>Status:</strong> <span class="badge bg-${response.status === 'pending' ? 'warning' : 'success'}">${response.status}</span></p>
                <p><strong>Submitted Date:</strong> ${response.submitted_date}</p>
                <p><strong>Current Stage:</strong> ${response.current_stage}</p>
            `;
                    if (response.remarks) {
                        statusHtml += `<p><strong>Remarks:</strong> ${response.remarks}</p>`;
                    }
                    $('#statusDetails').html(statusHtml);
                    $('#trackStatusResult').show();
                },
                error: function(error) {
                    showNotification('Application not found. Please check your details.', 'error');
                }
            });
        }

        // Reset Track Form
        function resetTrackForm() {
            $('#trackStatusResult').hide();
            $('#trackStatusForm').show();
            $('#trackApplicationNumber').val('');
            $('#trackMobileNumber').val('');
        }

        // Tax Calculator
        function calculateTax() {
            const area = parseFloat($('#propertyArea').val());
            const propertyType = $('#propertyType').val();
            const zone = $('#zone').val();
            const constructionYear = parseInt($('#constructionYear').val());
            const currentYear = new Date().getFullYear();
            const age = currentYear - constructionYear;

            if (!area || !propertyType || !zone || !constructionYear || age < 0) {
                showNotification('Please fill all fields correctly', 'error');
                return;
            }

            // Tax calculation rates
            let baseRate = 0;
            if (propertyType === 'residential') baseRate = 2;
            else if (propertyType === 'commercial') baseRate = 5;
            else if (propertyType === 'industrial') baseRate = 4;

            // Zone multiplier
            let zoneMultiplier = 1;
            if (zone === 'a') zoneMultiplier = 1.5;
            else if (zone === 'b') zoneMultiplier = 1.2;
            else if (zone === 'c') zoneMultiplier = 1;

            // Age depreciation
            let depreciation = 1;
            if (age > 20) depreciation = 0.7;
            else if (age > 10) depreciation = 0.85;
            else if (age > 5) depreciation = 0.95;

            const taxAmount = area * baseRate * zoneMultiplier * depreciation;

            $('#taxAmount').text('₹' + taxAmount.toLocaleString('en-IN', {
                maximumFractionDigits: 2
            }));
            $('#taxBreakdown').html(`Rate: ₹${baseRate}/sq.ft × Zone: ${zoneMultiplier}x × Age Factor: ${depreciation}x`);
            $('#taxResult').show();
        }

        // Notification function
        function showNotification(message, type) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const notification = $(`
        <div class="alert ${alertClass} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3"
             role="alert" style="z-index: 9999; min-width: 300px; max-width: 400px;">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);
            $('body').append(notification);
            setTimeout(() => {
                notification.alert('close');
            }, 5000);
        }
    </script>
@endsection
