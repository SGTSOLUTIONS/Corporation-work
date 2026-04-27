@extends('layouts.citizen')

@section('title', 'Home - Digital Property Services')

@section('styles')
    <style>
        /* additional micro-animations */
        .action-card {
            animation: fadeInUp 0.4s ease backwards;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .action-card:nth-child(1) {
            animation-delay: 0.05s;
        }

        .action-card:nth-child(2) {
            animation-delay: 0.1s;
        }

        .action-card:nth-child(3) {
            animation-delay: 0.15s;
        }

        .action-card:nth-child(4) {
            animation-delay: 0.2s;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Image upload preview styles */
        .image-preview {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .preview-item {
            position: relative;
            width: 80px;
            height: 80px;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid var(--border-light);
            background: #f8fafc;
        }

        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-item .remove-preview {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .preview-item .remove-preview:hover {
            transform: scale(1.1);
            background: #dc2626;
        }

        .upload-group {
            background: #f8fafc;
            border-radius: 20px;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid var(--border-light);
            transition: all 0.2s;
        }

        .upload-group:hover {
            border-color: var(--accent);
            background: #ffffff;
        }

        .upload-label {
            font-weight: 600;
            font-size: 0.8rem;
            color: var(--primary);
            margin-bottom: 8px;
            display: block;
        }

        .file-input-wrapper {
            position: relative;
        }

        .file-input-wrapper input[type="file"] {
            opacity: 0;
            position: absolute;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-input-custom {
            background: white;
            border: 1px dashed var(--border-light);
            border-radius: 16px;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .file-input-custom:hover {
            border-color: var(--accent);
            background: #eff6ff;
        }

        .file-name {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 5px;
            word-break: break-all;
        }

        /* Info Section Styles */
        .info-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 24px;
            padding: 2rem;
            margin: 2rem 0;
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .stat-card {
            text-align: center;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            backdrop-filter: blur(10px);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .service-description {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--accent);
        }

        .service-description h4 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .service-description p {
            color: var(--text-muted);
            line-height: 1.6;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin-top: 1rem;
        }

        .feature-list li {
            padding: 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .feature-list li i {
            color: var(--accent);
            width: 20px;
        }

        .guidelines {
            background: #f0fdf4;
            border-radius: 20px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            border: 1px solid #bbf7d0;
        }

        .guidelines h4 {
            color: #166534;
            margin-bottom: 1rem;
        }

        .step-timeline {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1rem;
        }

        .step {
            flex: 1;
            min-width: 150px;
            text-align: center;
            padding: 1rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .step-number {
            width: 30px;
            height: 30px;
            background: var(--accent);
            color: white;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .step-timeline {
                flex-direction: column;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <!-- Welcome Card - Premium -->
    <div class="welcome-card">
        <div class="welcome-text">
            <h3>
                👋 Namaste, {{ Auth::user()->name ?? 'Citizen' }}!
            </h3>
            <small><i class="fas fa-shield-alt"></i> Your trusted digital gateway for property services</small>
        </div>
        <div class="user-avatar">
            <i class="fas fa-user-astronaut"></i>
        </div>
    </div>

    <!-- Platform Overview Section -->
    <div class="info-section">
        <h2><i class="fas fa-digital-tiling"></i> Welcome to Digital Property Services Portal</h2>
        <p style="margin-top: 1rem; font-size: 1.1rem; opacity: 0.95;">
            A revolutionary initiative by the Government to digitize property-related services, making them
            accessible, transparent, and efficient for every citizen. Our platform leverages modern technology
            to streamline property transactions and reduce bureaucratic hurdles.
        </p>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">50K+</div>
                <div>Properties Registered</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">98%</div>
                <div>Citizen Satisfaction</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">24/7</div>
                <div>Online Support</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">&lt;7 Days</div>
                <div>Average Processing Time</div>
            </div>
        </div>
    </div>

    <!-- 2-Column Action Grid with premium card styling -->
    <h3 style="margin: 2rem 0 1rem 0; color: var(--primary);">
        <i class="fas fa-cogs"></i> Quick Services
    </h3>
    <div class="action-grid">
        <!-- Name Transfer -->
        <div class="action-card" data-bs-toggle="modal" data-bs-target="#nameTransferModal">
            <div class="icon-wrapper">
                <i class="fas fa-user-edit"></i>
            </div>
            <h6>Name Transfer</h6>
            <small>Transfer ownership instantly</small>
        </div>

        <!-- Usage Change -->
        <div class="action-card" data-bs-toggle="modal" data-bs-target="#usageChangeModal">
            <div class="icon-wrapper">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <h6>Usage Change</h6>
            <small>Modify land usage type</small>
        </div>

        <!-- Track Status -->
        <div class="action-card" data-bs-toggle="modal" data-bs-target="#trackStatusModal">
            <div class="icon-wrapper">
                <i class="fas fa-chart-line"></i>
            </div>
            <h6>Track Status</h6>
            <small>Real-time updates</small>
        </div>

        <!-- Tax Calculator -->
        <div class="action-card" data-bs-toggle="modal" data-bs-target="#taxCalculatorModal">
            <div class="icon-wrapper">
                <i class="fas fa-calculator"></i>
            </div>
            <h6>Tax Calculator</h6>
            <small>Estimate property tax</small>
        </div>
    </div>

    <!-- Name Transfer Service Details -->
    <div class="service-description">
        <h4><i class="fas fa-user-edit"></i> Name Transfer Service</h4>
        <p><strong>Purpose & Benefits:</strong> The Name Transfer service enables legal transfer of property ownership from
            one person to another. This is essential when selling property, gifting to family members, inheriting through
            succession, or as per court orders. Our digital process eliminates the need for physical paperwork and multiple
            office visits.</p>

        <ul class="feature-list">
            <li><i class="fas fa-check-circle"></i> 100% digital process with minimal paperwork</li>
            <li><i class="fas fa-check-circle"></i> Real-time verification of property records</li>
            <li><i class="fas fa-check-circle"></i> Secure OTP-based authentication</li>
            <li><i class="fas fa-check-circle"></i> Instant acknowledgment with unique reference ID</li>
            <li><i class="fas fa-check-circle"></i> Track application status anytime, anywhere</li>
            <li><i class="fas fa-check-circle"></i> Legally binding digital documentation</li>
        </ul>

        <p><strong>Required Documents:</strong> Sale Deed/Gift Deed, Identity Proof of new owner, Tax Receipt/Encumbrance
            Certificate.</p>
    </div>

    <!-- Usage Change Service Details -->
    <div class="service-description">
        <h4><i class="fas fa-exchange-alt"></i> Land Usage Change Service</h4>
        <p><strong>Purpose & Benefits:</strong> Property usage classification determines how land can be utilized -
            residential, commercial, industrial, agricultural, or mixed-use. Changing usage type is crucial when you want to
            repurpose your property for different activities. Our service simplifies this regulatory process.</p>

        <ul class="feature-list">
            <li><i class="fas fa-check-circle"></i> Legal compliance with zoning regulations</li>
            <li><i class="fas fa-check-circle"></i> Enhanced property value through optimal usage</li>
            <li><i class="fas fa-check-circle"></i> Business opportunities in commercial zones</li>
            <li><i class="fas fa-check-circle"></i> Transparent fee structure with no hidden charges</li>
            <li><i class="fas fa-check-circle"></i> Fast-track approvals for eligible cases</li>
            <li><i class="fas fa-check-circle"></i> Expert guidance throughout the process</li>
        </ul>

        <p><strong>Required Documents:</strong> Current Land Use Certificate, No Objection Certificate (NOC), Building
            Plan/Site Map.</p>
    </div>

    <!-- Track Status Service Details -->
    <div class="service-description">
        <h4><i class="fas fa-chart-line"></i> Application Tracking</h4>
        <p><strong>Purpose & Benefits:</strong> Stay informed about your property application status in real-time. Our
            tracking system provides complete transparency and eliminates uncertainty about processing timelines. You'll
            receive updates at every stage of the workflow.</p>

        <ul class="feature-list">
            <li><i class="fas fa-check-circle"></i> Real-time status updates via SMS and email</li>
            <li><i class="fas fa-check-circle"></i> Complete application history and timeline</li>
            <li><i class="fas fa-check-circle"></i> Direct communication with processing officers</li>
            <li><i class="fas fa-check-circle"></i> Estimated completion dates</li>
            <li><i class="fas fa-check-circle"></i> Document verification status</li>
            <li><i class="fas fa-check-circle"></i> Immediate notifications for required actions</li>
        </ul>

        <p><strong>Track Using:</strong> Application Reference ID provided at the time of submission.</p>
    </div>

    <!-- Tax Calculator Service Details -->
    <div class="service-description">
        <h4><i class="fas fa-calculator"></i> Property Tax Calculator</h4>
        <p><strong>Purpose & Benefits:</strong> Plan your finances better by estimating property tax liability before making
            transactions. Our calculator uses the latest government tax rates and considers multiple factors to provide
            accurate estimates for informed decision-making.</p>

        <ul class="feature-list">
            <li><i class="fas fa-check-circle"></i> Accurate tax estimates based on current rates</li>
            <li><i class="fas fa-check-circle"></i> Zone-wise tax calculation (Urban/Semi-Urban/Rural)</li>
            <li><i class="fas fa-check-circle"></i> Save tax estimates for future reference</li>
            <li><i class="fas fa-check-circle"></i> Compare tax liability for different scenarios</li>
            <li><i class="fas fa-check-circle"></i> Export calculations to PDF format</li>
            <li><i class="fas fa-check-circle"></i> Tax saving tips and exemptions information</li>
        </ul>

        <p><strong>Calculation Factors:</strong> Property value, zone category, property type, and applicable government
            rates.</p>
    </div>

    <!-- Process Guidelines -->
    <div class="guidelines">
        <h4><i class="fas fa-info-circle"></i> How to Use This Portal</h4>
        <div class="step-timeline">
            <div class="step">
                <div class="step-number">1</div>
                <strong>Select Service</strong>
                <small>Choose from 4 services</small>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <strong>Fill Details</strong>
                <small>Enter property information</small>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <strong>Upload Documents</strong>
                <small>Attach required images</small>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <strong>Verify OTP</strong>
                <small>Secure mobile verification</small>
            </div>
            <div class="step">
                <div class="step-number">5</div>
                <strong>Submit Application</strong>
                <small>Get reference ID instantly</small>
            </div>
            <div class="step">
                <div class="step-number">6</div>
                <strong>Track Status</strong>
                <small>Monitor processing online</small>
            </div>
        </div>
    </div>

    <!-- Important Information -->
    <div class="guidelines" style="background: #fef3c7; border-color: #fde68a;">
        <h4 style="color: #92400e;"><i class="fas fa-exclamation-triangle"></i> Important Guidelines</h4>
        <ul class="feature-list">
            <li><i class="fas fa-clock"></i> Processing time typically 5-7 working days</li>
            <li><i class="fas fa-file-alt"></i> All uploaded documents must be clear and legible</li>
            <li><i class="fas fa-mobile-alt"></i> Keep your registered mobile number active for OTP</li>
            <li><i class="fas fa-save"></i> Save your Application Reference ID for future tracking</li>
            <li><i class="fas fa-rupee-sign"></i> Applicable government fees will be communicated after submission</li>
            <li><i class="fas fa-shield-alt"></i> Your data is encrypted and secure with government servers</li>
        </ul>
    </div>

    <!-- Support Section -->
    <div class="info-section" style="background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); margin-bottom: 2rem;">
        <h3><i class="fas fa-headset"></i> Need Assistance?</h3>
        <p style="margin-top: 1rem;">Our dedicated support team is here to help you with any queries or technical issues.
        </p>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1rem;">
            <div><i class="fas fa-phone"></i> Toll Free: 1800-XXX-XXXX</div>
            <div><i class="fas fa-envelope"></i> support@propertyportal.gov.in</div>
            <div><i class="fas fa-comments"></i> Live Chat: 9 AM - 6 PM (Mon-Sat)</div>
        </div>
    </div>

    <!-- ========== MODALS ========== -->

    <!-- 1. Name Transfer Modal -->
    <div class="modal fade" id="nameTransferModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title"><i class="fas fa-file-signature me-2 text-primary"></i>Name Transfer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="nameTransferForm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Property ID / Survey No.</label>
                            <input type="text" class="form-control" name="property_id" id="prop_id"
                                placeholder="e.g., MH/01/1234">
                            <div id="propSuggestions" class="list-group position-absolute w-100 shadow-sm"
                                style="z-index: 999; display:none; max-height:200px; overflow-y:auto;">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current Owner Name</label>
                            <input type="text" class="form-control" name="current_owner" id="current_owner"
                                placeholder="As per record" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Owner Name *</label>
                            <input type="text" class="form-control" name="new_owner_name" id="new_owner"
                                placeholder="Full legal name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Transfer Reason</label>
                            <select class="form-select" name="transfer_reason" id="transfer_reason">
                                <option>Sale/Purchase</option>
                                <option>Gift</option>
                                <option>Inheritance</option>
                                <option>Court Decree</option>
                            </select>
                        </div>

                        <!-- 3 Image Upload Fields -->
                        <div class="mb-3">
                            <label class="form-label">Supporting Documents (Max 3 images)</label>

                            <div class="upload-group">
                                <label class="upload-label">📄 Document 1: Sale Deed / Gift Deed</label>
                                <div class="file-input-wrapper">
                                    <div class="file-input-custom" onclick="document.getElementById('file1').click()">
                                        <i class="fas fa-cloud-upload-alt"></i> Click to upload
                                    </div>
                                    <input type="file" name="document_1" id="file1" class="image-upload"
                                        accept="image/*" style="display: none;">
                                </div>
                                <div class="file-name" id="fileName1">No file chosen</div>
                                <div id="preview1" class="image-preview"></div>
                            </div>

                            <div class="upload-group">
                                <label class="upload-label">📄 Document 2: Identity Proof (New Owner)</label>
                                <div class="file-input-wrapper">
                                    <div class="file-input-custom" onclick="document.getElementById('file2').click()">
                                        <i class="fas fa-cloud-upload-alt"></i> Click to upload
                                    </div>
                                    <input type="file" name="document_2" id="file2" class="image-upload"
                                        accept="image/*" style="display: none;">
                                </div>
                                <div class="file-name" id="fileName2">No file chosen</div>
                                <div id="preview2" class="image-preview"></div>
                            </div>

                            <div class="upload-group">
                                <label class="upload-label">📄 Document 3: Tax Receipt / Encumbrance Certificate</label>
                                <div class="file-input-wrapper">
                                    <div class="file-input-custom" onclick="document.getElementById('file3').click()">
                                        <i class="fas fa-cloud-upload-alt"></i> Click to upload
                                    </div>
                                    <input type="file" name="document_3" id="file3" class="image-upload"
                                        accept="image/*" style="display: none;">
                                </div>
                                <div class="file-name" id="fileName3">No file chosen</div>
                                <div id="preview3" class="image-preview"></div>
                            </div>
                        </div>

                        <!-- OTP Section -->
                        <div class="mobile-verify">
                            <div class="mb-3">
                                <label class="form-label">Mobile Number</label>
                                <input type="text" class="form-control" name="mobile_number" id="mobile_number"
                                    placeholder="e.g., 9876543210">
                                <div class="mobile_number_error text-danger"></div>
                            </div>
                            <button type="button" class="btn btn-secondary w-100" id="sendOtpBtn">Send OTP</button>
                            <div class="mt-3" id="otpSection" style="display: none;">
                                <div class="mb-3">
                                    <label class="form-label">Enter OTP</label>
                                    <input type="text" class="form-control" name="otp" id="otp_input"
                                        placeholder="6-digit OTP">
                                </div>
                                <button type="button" class="btn btn-primary-custom w-100" id="verifyOtpBtn">Verify
                                    OTP</button>
                            </div>
                            <div id="transferMsg" class="mt-3 small"></div>
                            <button type="submit" class="btn btn-primary-custom w-100 mt-3" id="submitBtn"
                                disabled>Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Usage Change Modal -->
    <div class="modal fade" id="usageChangeModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title"><i class="fas fa-sync-alt me-2 text-success"></i>Change Usage</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="usageForm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Property ID / Khasra No.</label>
                            <input type="text" class="form-control" id="usage_prop_id"
                                placeholder="e.g., KH-2025/089" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current Usage</label>
                            <input type="text" class="form-control" id="current_usage" value="Residential" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Requested Usage</label>
                            <select class="form-select" id="new_usage">
                                <option>Commercial</option>
                                <option>Industrial</option>
                                <option>Agricultural</option>
                                <option>Mixed-use</option>
                                <option>Institutional</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Supporting Documents (Max 3 images)</label>

                            <div class="upload-group">
                                <label class="upload-label">📄 Document 1: Current Land Use Certificate</label>
                                <div class="file-input-wrapper">
                                    <div class="file-input-custom"
                                        onclick="document.getElementById('usageFile1').click()">
                                        <i class="fas fa-cloud-upload-alt"></i> Click to upload
                                    </div>
                                    <input type="file" id="usageFile1" class="image-upload-usage" accept="image/*"
                                        style="display: none;">
                                </div>
                                <div class="file-name" id="usageFileName1">No file chosen</div>
                                <div id="usagePreview1" class="image-preview"></div>
                            </div>

                            <div class="upload-group">
                                <label class="upload-label">📄 Document 2: No Objection Certificate (NOC)</label>
                                <div class="file-input-wrapper">
                                    <div class="file-input-custom"
                                        onclick="document.getElementById('usageFile2').click()">
                                        <i class="fas fa-cloud-upload-alt"></i> Click to upload
                                    </div>
                                    <input type="file" id="usageFile2" class="image-upload-usage" accept="image/*"
                                        style="display: none;">
                                </div>
                                <div class="file-name" id="usageFileName2">No file chosen</div>
                                <div id="usagePreview2" class="image-preview"></div>
                            </div>

                            <div class="upload-group">
                                <label class="upload-label">📄 Document 3: Building Plan / Site Map</label>
                                <div class="file-input-wrapper">
                                    <div class="file-input-custom"
                                        onclick="document.getElementById('usageFile3').click()">
                                        <i class="fas fa-cloud-upload-alt"></i> Click to upload
                                    </div>
                                    <input type="file" id="usageFile3" class="image-upload-usage" accept="image/*"
                                        style="display: none;">
                                </div>
                                <div class="file-name" id="usageFileName3">No file chosen</div>
                                <div id="usagePreview3" class="image-preview"></div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100">Apply for Change</button>
                    </form>
                    <div id="usageMsg" class="mt-3 small"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Track Status Modal -->
    <div class="modal fade" id="trackStatusModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title"><i class="fas fa-chart-line me-2 text-danger"></i>Track Application</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Application Reference ID</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="track_ref" placeholder="e.g., APP/GOV/2401XXXX">
                        <button class="btn btn-primary-custom" type="button" id="trackBtn">Track</button>
                    </div>
                    <div id="trackResult"></div>

                    <div class="text-muted small mt-2"><i class="fas fa-info-circle"></i> Enter reference from
                        acknowledgment</div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Tax Calculator Modal -->
    <div class="modal fade" id="taxCalculatorModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title"><i class="fas fa-coins me-2 text-warning"></i>Tax Estimator</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Property Value (₹)</label>
                        <input type="number" class="form-control" id="property_value" placeholder="e.g., 4500000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Zone Category</label>
                        <select class="form-select" id="tax_zone">
                            <option value="urban">Urban (1.2%)</option>
                            <option value="semi_urban">Semi-Urban (0.8%)</option>
                            <option value="rural">Rural (0.3%)</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-primary-custom w-100 mb-3"
                        onclick="window.calculateTax()">Calculate</button>
                    <div id="taxResult" class="mb-3"></div>

                    <div class="mt-2">
                        <label class="form-label">Upload Tax Documents (Optional)</label>

                        <div class="upload-group">
                            <label class="upload-label">📄 Document 1: Previous Tax Receipt</label>
                            <div class="file-input-wrapper">
                                <div class="file-input-custom" onclick="document.getElementById('taxFile1').click()">
                                    <i class="fas fa-cloud-upload-alt"></i> Click to upload
                                </div>
                                <input type="file" id="taxFile1" class="image-upload-tax" accept="image/*"
                                    style="display: none;">
                            </div>
                            <div class="file-name" id="taxFileName1">No file chosen</div>
                            <div id="taxPreview1" class="image-preview"></div>
                        </div>

                        <div class="upload-group">
                            <label class="upload-label">📄 Document 2: Property Valuation Report</label>
                            <div class="file-input-wrapper">
                                <div class="file-input-custom" onclick="document.getElementById('taxFile2').click()">
                                    <i class="fas fa-cloud-upload-alt"></i> Click to upload
                                </div>
                                <input type="file" id="taxFile2" class="image-upload-tax" accept="image/*"
                                    style="display: none;">
                            </div>
                            <div class="file-name" id="taxFileName2">No file chosen</div>
                            <div id="taxPreview2" class="image-preview"></div>
                        </div>

                        <div class="upload-group">
                            <label class="upload-label">📄 Document 3: Area Measurement Certificate</label>
                            <div class="file-input-wrapper">
                                <div class="file-input-custom" onclick="document.getElementById('taxFile3').click()">
                                    <i class="fas fa-cloud-upload-alt"></i> Click to upload
                                </div>
                                <input type="file" id="taxFile3" class="image-upload-tax" accept="image/*"
                                    style="display: none;">
                            </div>
                            <div class="file-name" id="taxFileName3">No file chosen</div>
                            <div id="taxPreview3" class="image-preview"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ✅ Success Receipt Modal -->
    <div class="modal fade" id="successModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-check-circle text-success"></i>
                        Application Submitted Successfully
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="receiptContent">
                    <!-- Dynamic content -->
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" onclick="window.printReceipt()">
                        <i class="fas fa-print"></i> Print
                    </button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Helper function to handle image preview for any input
        function setupImagePreview(fileInputId, previewId, fileNameId) {
            const fileInput = document.getElementById(fileInputId);
            if (!fileInput) return;

            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                const fileNameSpan = document.getElementById(fileNameId);
                const previewContainer = document.getElementById(previewId);

                if (file) {
                    fileNameSpan.textContent = file.name;

                    const reader = new FileReader();
                    reader.onload = function(event) {
                        previewContainer.innerHTML = '';
                        const previewDiv = document.createElement('div');
                        previewDiv.className = 'preview-item';
                        previewDiv.innerHTML = `
                        <img src="${event.target.result}" alt="Preview">
                        <div class="remove-preview" onclick="this.parentElement.remove()">×</div>
                    `;
                        previewContainer.appendChild(previewDiv);
                    };
                    reader.readAsDataURL(file);
                } else {
                    fileNameSpan.textContent = 'No file chosen';
                    previewContainer.innerHTML = '';
                }
            });
        }

        // Setup all image previews
        setupImagePreview('file1', 'preview1', 'fileName1');
        setupImagePreview('file2', 'preview2', 'fileName2');
        setupImagePreview('file3', 'preview3', 'fileName3');
        setupImagePreview('usageFile1', 'usagePreview1', 'usageFileName1');
        setupImagePreview('usageFile2', 'usagePreview2', 'usageFileName2');
        setupImagePreview('usageFile3', 'usagePreview3', 'usageFileName3');
        setupImagePreview('taxFile1', 'taxPreview1', 'taxFileName1');
        setupImagePreview('taxFile2', 'taxPreview2', 'taxFileName2');
        setupImagePreview('taxFile3', 'taxPreview3', 'taxFileName3');

        $(document).ready(function() {
            // Property search functionality
            let typingTimer;

            $("#prop_id").on("keyup", function() {
                clearTimeout(typingTimer);
                const query = $(this).val().trim();

                if (query.length < 3) {
                    $("#propSuggestions").hide();
                    return;
                }

                typingTimer = setTimeout(function() {
                    $.ajax({
                        url: "{{ route('citizen.searchProperty') }}",
                        method: "POST",
                        data: {
                            query: query
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(res) {
                            let list = "";
                            if (res.properties && res.properties.length > 0) {
                                res.properties.forEach(function(item) {
                                    list += `<a href="#" class="list-group-item list-group-item-action prop-item"
                                        data-id="${item.assessment}"
                                        data-owner="${item.owner_name}">
                                        <strong>${item.assessment}</strong><br>
                                        <small>${item.owner_name}</small>
                                    </a>`;
                                });
                                $("#propSuggestions").html(list).show();
                            } else {
                                $("#propSuggestions").html(
                                    '<div class="list-group-item text-muted">No results found</div>'
                                ).show();
                            }
                        }
                    });
                }, 400);
            });

            $(document).on("click", ".prop-item", function(e) {
                e.preventDefault();
                $("#prop_id").val($(this).data("id"));
                $("#current_owner").val($(this).data("owner"));
                $("#propSuggestions").hide();
            });

            $(document).click(function(e) {
                if (!$(e.target).closest("#prop_id").length) {
                    $("#propSuggestions").hide();
                }
            });

            // OTP Verification for Name Transfer
            let verifiedMobile = null;
            let isOtpVerified = false;

            $("#sendOtpBtn").click(function(e) {
                e.preventDefault();
                const mobile_number = $("#mobile_number").val().trim();

                if (!mobile_number || mobile_number.length !== 10) {
                    $(".mobile_number_error").text("Please enter a valid 10-digit mobile number");
                    return;
                }

                $.ajax({
                    url: "{{ route('citizen.sendOtp') }}",
                    method: "POST",
                    data: {
                        mobile_number: mobile_number
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $("#sendOtpBtn").text("Sending OTP...").prop("disabled", true);
                    },
                    success: function(response) {
                        $("#sendOtpBtn").text("Resend OTP").prop("disabled", false);
                        $("#otpSection").show();
                        alert("OTP sent to " + mobile_number);
                    },
                    error: function(xhr) {
                        $("#sendOtpBtn").text("Send OTP").prop("disabled", false);
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            $(".mobile_number_error").text(xhr.responseJSON.errors
                                .mobile_number[0]);
                        } else {
                            alert("Failed to send OTP. Please try again.");
                        }
                    }
                });
            });

            $("#verifyOtpBtn").click(function(e) {
                e.preventDefault();
                const mobile_number = $("#mobile_number").val().trim();
                const otp = $("#otp_input").val().trim();

                if (!otp) {
                    alert("Please enter OTP");
                    return;
                }

                $.ajax({
                    url: "{{ route('citizen.verifyOtp') }}",
                    method: "POST",
                    data: {
                        mobile_number: mobile_number,
                        otp: otp
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $("#verifyOtpBtn").text("Verifying...").prop("disabled", true);
                    },
                    success: function(response) {
                        $("#verifyOtpBtn").text("Verified ✓").prop("disabled", false);
                        $("#transferMsg").html(
                            '<div class="alert alert-success">✓ Mobile number verified successfully!</div>'
                        );
                        isOtpVerified = true;
                        verifiedMobile = mobile_number;

                        // Enable the submit button after OTP verification
                        $("#submitBtn").prop("disabled", false);

                        // Disable OTP related fields
                        $("#mobile_number").prop('disabled', true);
                        $("#sendOtpBtn").prop('disabled', true);
                        $("#otp_input").prop('disabled', true);
                        $("#verifyOtpBtn").prop('disabled', true);
                    },
                    error: function(xhr) {
                        $("#verifyOtpBtn").text("Verify OTP").prop("disabled", false);
                        $("#transferMsg").html(
                            '<div class="alert alert-danger">Invalid OTP. Please try again.</div>'
                        );
                    }
                });
            });

            // Name Transfer Form Submission
            $("#nameTransferForm").submit(function(e) {
                e.preventDefault();

                if (!isOtpVerified) {
                    $("#transferMsg").html(
                        '<div class="alert alert-warning">Please verify your mobile number first.</div>'
                    );
                    return;
                }

                // Validate required fields
                const propertyId = $("#prop_id").val().trim();
                const newOwnerName = $("#new_owner").val().trim();

                if (!propertyId) {
                    $("#transferMsg").html(
                        '<div class="alert alert-danger">Please select a property.</div>');
                    return;
                }

                if (!newOwnerName) {
                    $("#transferMsg").html(
                        '<div class="alert alert-danger">Please enter new owner name.</div>');
                    return;
                }

                // Create FormData object to include files
                const formData = new FormData(this);
                formData.append('mobile_number', verifiedMobile);
                formData.append('is_verified', true);

                // Log all form data for debugging
                console.log("=== Form Data Submission ===");
                for (let pair of formData.entries()) {
                    console.log(pair[0] + ': ' + pair[1]);
                }

                $.ajax({
                    url: "{{ route('citizen.nameTransfer.submit') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $("#submitBtn").text("Submitting...").prop("disabled", true);
                    },
                    success: function(response) {
                        console.log("Server Response:", response);

                        // Reset form
                        $("#nameTransferForm")[0].reset();
                        $("#nameTransferModal").modal('hide');
                        resetOtpState();

                        $('.image-preview').html('');
                        $('.file-name').text('No file chosen');

                        // ✅ SHOW POPUP RECEIPT
                        applicationReceipt(response.data);
                    },
                    error: function(xhr) {
                        $("#submitBtn").text("Submit Request").prop("disabled", false);
                        let errorMessage = 'An error occurred. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage = Object.values(xhr.responseJSON.errors).flat().join(
                                ', ');
                        }
                        $("#transferMsg").html('<div class="alert alert-danger">' +
                            errorMessage + '</div>');
                        console.error("Error Response:", xhr);
                    }
                });
            });

            // Global function to show application receipt
            window.applicationReceipt = function(data) {
                const receiptHtml = `
                    <div id="printArea" style="padding:10px;">
                        <h4 class="text-success mb-3">
                            <i class="fas fa-check-circle"></i>
                            Application ${data.application_status === 'tracking' ? 'Details' : 'Submitted Successfully'}
                        </h4>
                        <table class="table table-bordered">
                            <tr>
                                <th>Reference ID</th>
                                <td>${data.application_no || data.reference_id || 'N/A'}</td>
                            </tr>
                            <tr>
                                <th>Application ID</th>
                                <td>${data.application_id || 'N/A'}</td>
                            </tr>
                            <tr>
                                <th>Property ID</th>
                                <td>${data.submitted_data?.property_id || data.property_id || 'N/A'}</td>
                            </tr>
                            <tr>
                                <th>Applicant Name</th>
                                <td>${data.submitted_data?.new_owner_name || data.new_owner_name || data.applicant_name || 'N/A'}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><span class="badge ${data.application_status === 'Approved' ? 'bg-success' : (data.application_status === 'Rejected' ? 'bg-danger' : 'bg-warning')}">${data.application_status || data.status || 'N/A'}</span></td>
                            </tr>
                            <tr>
                                <th>Submitted At</th>
                                <td>${data.submitted_at ? new Date(data.submitted_at).toLocaleString() : (data.created_at ? new Date(data.created_at).toLocaleString() : 'N/A')}</td>
                            </tr>
                            ${data.expected_completion_date ? `
                                <tr>
                                    <th>Expected Completion</th>
                                    <td>${new Date(data.expected_completion_date).toLocaleDateString()}</td>
                                </tr>
                                ` : ''}
                            ${data.remarks ? `
                                <tr>
                                    <th>Remarks</th>
                                    <td>${data.remarks}</td>
                                </tr>
                                ` : ''}
                        </table>
                        ${data.uploaded_documents && Object.keys(data.uploaded_documents).length > 0 ? `
                            <div class="mt-3">
                                <strong>Uploaded Documents:</strong>
                                <ul>
                                    ${Object.entries(data.uploaded_documents).map(([key, doc], index) => `
                                <li><a href="${doc.path}" target="_blank">Document ${index + 1}</a></li>
                                `).join('')}
                                </ul>
                            </div>
                            ` : ''}
                        <div class="alert alert-info mt-3">
                            Please save your Reference ID for tracking.
                        </div>
                    </div>
                `;
                $("#receiptContent").html(receiptHtml);
                $("#successModal").modal('show');
            };

            // Global print function
            window.printReceipt = function() {
                const content = document.getElementById("printArea").innerHTML;
                const printWindow = window.open('', '', 'width=900,height=700');
                printWindow.document.write(`
                    <html>
                    <head>
                        <title>Application Receipt</title>
                        <style>
                            body { font-family: Arial, sans-serif; padding: 20px; }
                            table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                            th { background-color: #f2f2f2; }
                            .text-success { color: #28a745; }
                            .alert-info { background-color: #d1ecf1; border: 1px solid #bee5eb; border-radius: 4px; padding: 12px; }
                        </style>
                    </head>
                    <body>
                        ${content}
                    </body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.print();
            };

            function resetOtpState() {
                isOtpVerified = false;
                verifiedMobile = null;
                $("#mobile_number").prop('disabled', false).val('');
                $("#sendOtpBtn").prop('disabled', false).text("Send OTP");
                $("#otp_input").prop('disabled', false).val('');
                $("#verifyOtpBtn").prop('disabled', false).text("Verify OTP");
                $("#otpSection").hide();
                $("#submitBtn").prop('disabled', true);
                $("#transferMsg").html('');
                $(".mobile_number_error").text('');
            }

            $("#nameTransferModal").on('hidden.bs.modal', function() {
                resetOtpState();
            });

            // Track Application function - FIXED: Added click event listener for the Track button
            $("#trackBtn").click(function(e) {
                e.preventDefault();
                const refId = $("#track_ref").val().trim();

                if (!refId) {
                    alert("Please enter Application Reference ID");
                    return;
                }

                $("#trackResult").html('<div class="alert alert-info">Checking...</div>');

                $.ajax({
                    url: "{{ route('citizen.trackApplication') }}",
                    method: "POST",
                    data: {
                        application_no: refId
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $("#trackStatusModal").modal('hide');
                        // reuse the receipt popup for tracking results
                        window.applicationReceipt(response.data);
                    },
                    error: function(xhr) {
                        let msg = "Application not found";
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        $("#trackResult").html(`<div class="alert alert-danger">${msg}</div>`);
                    }
                });
            });

            // Also allow pressing Enter in the input field
            $("#track_ref").keypress(function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    $("#trackBtn").click();
                }
            });

            // Tax Calculator function
            window.calculateTax = function() {
                const propertyValue = parseFloat($("#property_value").val());
                const zone = $("#tax_zone").val();

                if (!propertyValue || propertyValue <= 0) {
                    alert("Please enter valid property value");
                    return;
                }

                let taxRate = 0;
                switch (zone) {
                    case 'urban':
                        taxRate = 0.012;
                        break;
                    case 'semi_urban':
                        taxRate = 0.008;
                        break;
                    case 'rural':
                        taxRate = 0.003;
                        break;
                }

                const taxAmount = propertyValue * taxRate;
                $("#taxResult").html(`
                    <div class="alert alert-success">
                        <strong>Estimated Tax:</strong> ₹${taxAmount.toFixed(2)}<br>
                        <small>Rate: ${(taxRate * 100)}% (${zone.replace('_', ' ').toUpperCase()})</small>
                    </div>
                `);
            };
        });
    </script>
@endsection
