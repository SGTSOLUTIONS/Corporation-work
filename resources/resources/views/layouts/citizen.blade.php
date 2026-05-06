<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Citizen Dashboard') | GovConnect</title>

    <!-- Bootstrap 5 + Icons + Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-dark: #0a2b4e;
            --primary: #1e4a76;
            --primary-light: #2c6e9e;
            --accent: #3b82f6;
            --accent-glow: #60a5fa;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --gray-bg: #f8fafc;
            --card-white: #ffffff;
            --text-dark: #0f172a;
            --text-muted: #475569;
            --border-light: #e2e8f0;
            --shadow-sm: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
            --shadow-md: 0 20px 25px -12px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 25px 35px -12px rgba(0, 0, 0, 0.15);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f4f8 0%, #e8edf3 100%);
            color: var(--text-dark);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* mobile-first navbar */
        .navbar {
            background: rgba(10, 43, 78, 0.96);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            padding: 0.7rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: -0.3px;
            background: linear-gradient(135deg, #ffffff, #cbd5e6);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-brand i {
            background: none;
            -webkit-background-clip: unset;
            color: #facc15;
            font-size: 1.3rem;
        }

        /* main container - mobile breathing */
        .page-content {
            padding: 1rem 1rem 1.5rem;
            max-width: 1280px;
            margin: 0 auto;
            width: 100%;
        }

        /* welcome card - fully responsive with glass morphism */
        .welcome-card {
            background: linear-gradient(115deg, var(--primary-dark) 0%, var(--primary) 100%);
            border-radius: 32px;
            padding: 1.2rem 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome-text h3 {
            font-weight: 700;
            font-size: 1.35rem;
            letter-spacing: -0.3px;
            color: white;
            margin-bottom: 0.2rem;
            line-height: 1.3;
        }

        .welcome-text small {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.75rem;
            font-weight: 400;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .user-avatar {
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(6px);
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(250, 204, 21, 0.5);
            transition: transform 0.3s ease;
        }

        .user-avatar:hover {
            transform: scale(1.05);
        }

        .user-avatar i {
            font-size: 2rem;
            color: #facc15;
        }

        /* ========== PREMIUM ACTION CARDS STYLE ========== */
        .action-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.25rem;
            margin: 1.5rem 0 1.5rem;
        }

        .action-card {
            background: var(--card-white);
            border-radius: 28px;
            padding: 1.3rem 0.8rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            border: 1px solid rgba(59, 130, 246, 0.15);
            backdrop-filter: blur(2px);
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06), 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        /* Animated gradient border effect on hover */
        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.08), transparent);
            transition: left 0.6s ease;
            pointer-events: none;
        }

        .action-card:hover::before {
            left: 100%;
        }

        .action-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.2), 0 4px 12px rgba(0, 0, 0, 0.05);
            border-color: var(--accent);
        }

        .action-card:active {
            transform: translateY(-2px) scale(0.98);
        }

        /* Individual icon wrapper with unique gradient per card */
        .icon-wrapper {
            width: 65px;
            height: 65px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.9rem;
            transition: all 0.3s ease;
            position: relative;
        }

        /* Colorful backgrounds for each icon */
        .action-card:nth-child(1) .icon-wrapper {
            background: linear-gradient(145deg, #eef2ff, #e0e7ff);
            box-shadow: 0 8px 14px -6px rgba(59, 130, 246, 0.25);
        }
        .action-card:nth-child(2) .icon-wrapper {
            background: linear-gradient(145deg, #ecfdf5, #d1fae5);
            box-shadow: 0 8px 14px -6px rgba(16, 185, 129, 0.2);
        }
        .action-card:nth-child(3) .icon-wrapper {
            background: linear-gradient(145deg, #fef2f2, #fee2e2);
            box-shadow: 0 8px 14px -6px rgba(239, 68, 68, 0.2);
        }
        .action-card:nth-child(4) .icon-wrapper {
            background: linear-gradient(145deg, #fffbeb, #fef3c7);
            box-shadow: 0 8px 14px -6px rgba(245, 158, 11, 0.25);
        }

        .action-card:hover .icon-wrapper {
            transform: scale(1.05) rotate(2deg);
        }

        .action-card i {
            font-size: 1.9rem;
        }

        .action-card:nth-child(1) i { color: #2563eb; }
        .action-card:nth-child(2) i { color: #059669; }
        .action-card:nth-child(3) i { color: #dc2626; }
        .action-card:nth-child(4) i { color: #d97706; }

        .action-card h6 {
            font-weight: 700;
            font-size: 1rem;
            margin: 0.6rem 0 0.25rem;
            color: var(--primary-dark);
            letter-spacing: -0.2px;
        }

        .action-card small {
            font-size: 0.7rem;
            color: var(--text-muted);
            font-weight: 500;
            display: block;
            line-height: 1.35;
        }

        /* modal touch friendly premium style */
        .modal-content {
            border-radius: 36px;
            border: none;
            margin: 1rem;
            overflow: hidden;
            box-shadow: 0 30px 50px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid var(--border-light);
            background: linear-gradient(135deg, #ffffff, #fafcff);
        }

        .modal-title {
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: -0.3px;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.4rem;
            color: var(--primary);
        }

        .form-control,
        .form-select {
            border-radius: 20px;
            border: 1.5px solid var(--border-light);
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            background: #fff;
            transition: all 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
            outline: none;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none;
            border-radius: 40px;
            padding: 0.8rem 1.2rem;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.25s;
            color: white;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 74, 118, 0.3);
            background: linear-gradient(135deg, var(--primary-light), var(--primary-dark));
        }

        .btn-primary-custom:active {
            transform: translateY(1px);
        }

        /* track & tax results with glass style */
        .track-result,
        .tax-result {
            background: linear-gradient(145deg, #f8fafc, #f1f5f9);
            border-radius: 28px;
            padding: 1.2rem;
            margin-top: 1rem;
            word-break: break-word;
            border: 1px solid rgba(59, 130, 246, 0.1);
        }

        .badge-status {
            padding: 0.35rem 1rem;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
        }

        /* desktop improvements */
        @media (min-width: 640px) {
            .action-grid {
                gap: 1.8rem;
            }
            .action-card {
                padding: 1.8rem 1rem;
            }
            .icon-wrapper {
                width: 80px;
                height: 80px;
            }
            .action-card i {
                font-size: 2.3rem;
            }
            .action-card h6 {
                font-size: 1.15rem;
            }
            .welcome-text h3 {
                font-size: 1.7rem;
            }
            .page-content {
                padding: 1.8rem 2rem;
            }
        }

        @media (max-width: 480px) {
            .action-card small {
                font-size: 0.62rem;
            }
            .action-card h6 {
                font-size: 0.85rem;
            }
            .icon-wrapper {
                width: 52px;
                height: 52px;
            }
            .action-card i {
                font-size: 1.5rem;
            }
            .action-card {
                padding: 1rem 0.5rem;
            }
            .welcome-card {
                padding: 1rem 1.2rem;
            }
        }

        /* touch optimizations */
        button,
        .action-card,
        .btn-close {
            cursor: pointer;
            touch-action: manipulation;
        }

        footer small {
            font-size: 0.7rem;
            color: #64748b;
        }

        ::-webkit-scrollbar {
            width: 5px;
        }
        ::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }
    </style>

    @yield('styles')
</head>

<body>

    <!-- Sticky navbar -->
    <nav class="navbar">
        <div class="container-fluid px-2">
            <span class="navbar-brand">
                <i class="fas fa-landmark"></i> GovConnect
            </span>
            <div class="d-flex align-items-center">
                <span class="text-white-50" style="font-size: 0.7rem;">
                    <i class="fas fa-user-check"></i> <span class="d-none d-sm-inline">Citizen</span>
                </span>
            </div>
        </div>
    </nav>

    <!-- Dynamic content -->
    <div class="page-content">
        @yield('content')
    </div>

    <footer class="text-center pb-3">
        <small class="text-muted">© 2025 GovConnect — Mobile Ready Portal</small>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('script')

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        window.trackApplication = function() {
            const ref = $('#track_ref').val();
            if (!ref || ref.trim() === '') {
                $('#trackResult').html(
                    '<div class="alert alert-warning small mb-0">🔍 Please enter application reference number.</div>'
                );
                return;
            }
            $('#trackResult').html(`
                <div class="track-result">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span><strong>📄 Ref:</strong> ${ref}</span>
                        <span class="badge-status bg-warning text-dark">⏳ In Progress</span>
                    </div>
                    <hr class="my-2">
                    <small class="d-block"><i class="far fa-clock me-1"></i> Last updated: ${new Date().toLocaleString()}</small>
                    <small>✅ Expected completion: 3-5 working days</small>
                </div>
            `);
        };

        window.calculateTax = function() {
            let propertyValue = parseFloat($('#property_value').val());
            const zone = $('#tax_zone').val();
            if (isNaN(propertyValue) || propertyValue <= 0) {
                $('#taxResult').html('<div class="alert alert-danger small">⚠️ Enter valid property value (₹).</div>');
                return;
            }
            let rate = 0.006;
            let zoneName = "Semi-Urban";
            if (zone === 'urban') {
                rate = 0.012;
                zoneName = "Urban";
            } else if (zone === 'rural') {
                rate = 0.003;
                zoneName = "Rural";
            }
            const tax = (propertyValue * rate).toFixed(2);
            $('#taxResult').html(`
                <div class="tax-result text-start">
                    <i class="fas fa-calculator me-1 text-primary"></i> <strong>Estimated Annual Tax</strong><br>
                    <span class="fs-4 fw-bold text-dark">₹ ${parseInt(tax).toLocaleString()}</span>
                    <div class="small text-muted mt-2">@ ${(rate*100).toFixed(1)}% (${zoneName} zone)</div>
                </div>
            `);
        };

        // reset modals on close
        $(document).ready(function() {
            $('#trackStatusModal').on('hidden.bs.modal', function() {
                $('#trackResult').empty();
                $('#track_ref').val('');
            });
            $('#taxCalculatorModal').on('hidden.bs.modal', function() {
                $('#taxResult').empty();
                $('#property_value').val('');
            });
            $('#nameTransferModal, #usageChangeModal').on('hidden.bs.modal', function() {
                $(this).find('form')[0]?.reset();
                $(this).find('.alert').remove();
            });
        });
    </script>
</body>

</html>
