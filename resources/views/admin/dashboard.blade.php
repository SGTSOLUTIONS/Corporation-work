{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('styles')
<style>
    .chart-container {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .recent-activity {
        max-height: 400px;
        overflow-y: auto;
    }

    .activity-item {
        padding: 12px;
        border-left: 3px solid;
        margin-bottom: 10px;
        background: #f8fafc;
        border-radius: 8px;
    }

    .quick-action-btn {
        padding: 15px;
        text-align: center;
        background: white;
        border-radius: 12px;
        transition: all 0.3s;
        cursor: pointer;
        border: 1px solid #e5e7eb;
    }

    .quick-action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-color: transparent;
    }

    .quick-action-btn i {
        font-size: 32px;
        margin-bottom: 10px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="stat-card" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-2">Welcome back, {{ Auth::user()->name }}!</h4>
                        <p class="mb-0 opacity-75">Here's what's happening with your government services today.</p>
                    </div>
                    <div class="text-center">
                        <div class="display-4">{{ date('d M Y') }}</div>
                        <small>{{ date('l') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-icon" style="background: #e0e7ff; color: #1e3a8a;">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-title">Total Applications</div>
                <div class="stat-value">{{ $data['totalApplications'] ?? 0 }}</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i> {{ $data['applicationGrowth'] ?? 0 }}% from last month
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-icon" style="background: #fef3c7; color: #d97706;">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-title">Pending Applications</div>
                <div class="stat-value">{{ $data['pendingApplications'] ?? 0 }}</div>
                <div class="stat-change {{ ($data['pendingChange'] ?? 0) > 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ ($data['pendingChange'] ?? 0) > 0 ? 'up' : 'down' }}"></i>
                    {{ abs($data['pendingChange'] ?? 0) }}% from last week
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-icon" style="background: #d1fae5; color: #059669;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-title">Approved</div>
                <div class="stat-value">{{ $data['approvedApplications'] ?? 0 }}</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i> {{ $data['approvalRate'] ?? 0 }}% approval rate
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-icon" style="background: #fee2e2; color: #dc2626;">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-title">Total Users</div>
                <div class="stat-value">{{ $data['totalUsers'] ?? 0 }}</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i> {{ $data['userGrowth'] ?? 0 }} new this month
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-lg-8">
            <div class="chart-container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Application Trends</h5>
                    <select class="form-select form-select-sm w-auto" id="chartPeriod">
                        <option value="7">Last 7 Days</option>
                        <option value="30" selected>Last 30 Days</option>
                        <option value="90">Last 90 Days</option>
                    </select>
                </div>
                <canvas id="applicationsChart" height="300"></canvas>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="chart-container">
                <h5 class="mb-3">Application Status Distribution</h5>
                <canvas id="statusChart" height="250"></canvas>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-warning"></i> Pending</span>
                        <span>{{ $data['statusDistribution']['pending'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-primary"></i> Under Review</span>
                        <span>{{ $data['statusDistribution']['review'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-circle text-success"></i> Approved</span>
                        <span>{{ $data['statusDistribution']['approved'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span><i class="fas fa-circle text-danger"></i> Rejected</span>
                        <span>{{ $data['statusDistribution']['rejected'] ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="chart-container">
                <h5 class="mb-3">Quick Actions</h5>
                <div class="row">
                    <div class="col-md-3 col-6 mb-3">
                        <div class="quick-action-btn" onclick="window.location.href='#'">
                            <i class="fas fa-file-alt text-primary"></i>
                            <div class="fw-bold">View All Apps</div>
                            <small class="text-muted">Manage applications</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="quick-action-btn" onclick="window.location.href='#'">
                            <i class="fas fa-users text-success"></i>
                            <div class="fw-bold">Manage Users</div>
                            <small class="text-muted">Add/Edit users</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="quick-action-btn" onclick="window.location.href='#'">
                            <i class="fas fa-chart-line text-warning"></i>
                            <div class="fw-bold">Generate Reports</div>
                            <small class="text-muted">Download reports</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="quick-action-btn" onclick="window.location.href='#'">
                            <i class="fas fa-building text-info"></i>
                            <div class="fw-bold">Add Property</div>
                            <small class="text-muted">Register new property</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities and Top Performers -->
    <div class="row">
        <div class="col-lg-7">
            <div class="chart-container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Recent Activities</h5>
                    <a href="#" class="text-primary">View All</a>
                </div>
                <div class="recent-activity">
                    @if(isset($data['recentActivities']) && count($data['recentActivities']) > 0)
                        @foreach($data['recentActivities'] as $activity)
                        <div class="activity-item" style="border-left-color: {{ $activity['color'] }}">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <i class="fas {{ $activity['icon'] }} me-2"></i>
                                    <strong>{{ $activity['title'] }}</strong>
                                </div>
                                <small class="text-muted">{{ $activity['time'] }}</small>
                            </div>
                            <div class="mt-1 text-muted small">{{ $activity['description'] }}</div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>No recent activities</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="chart-container">
                <h5 class="mb-3">Top Performing Officers</h5>
                @if(isset($data['topOfficers']) && count($data['topOfficers']) > 0)
                    @foreach($data['topOfficers'] as $officer)
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            @if(isset($officer['avatar']) && $officer['avatar'])
                                <img src="{{ $officer['avatar'] }}" class="rounded-circle" width="40" height="40">
                            @else
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    {{ substr($officer['name'], 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold">{{ $officer['name'] }}</div>
                            <div class="small text-muted">{{ $officer['role'] }}</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold">{{ $officer['processed'] }}</div>
                            <div class="small text-muted">Applications</div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-user-tie fa-3x mb-3"></i>
                        <p>No officer data available</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Applications Trend Chart
        let applicationsChart = null;
        let statusChart = null;



        // Initialize Status Distribution Chart
        function initStatusChart() {
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            statusChart = new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'Under Review', 'Approved', 'Rejected'],
                    datasets: [{
                        data: [
                            {{ $data['statusDistribution']['pending'] ?? 0 }},
                            {{ $data['statusDistribution']['review'] ?? 0 }},
                            {{ $data['statusDistribution']['approved'] ?? 0 }},
                            {{ $data['statusDistribution']['rejected'] ?? 0 }}
                        ],
                        backgroundColor: [
                            '#f59e0b',
                            '#3b82f6',
                            '#10b981',
                            '#ef4444'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Load initial chart data
        loadChartData(30);
        initStatusChart();

        // Handle period change
        $('#chartPeriod').on('change', function() {
            const days = $(this).val();
            loadChartData(days);
        });
    });
</script>
@endsection
