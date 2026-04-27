<?php
// app/Http/Controllers/Admin/AdminController.php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{


    public function dashboard()
    {
        // Application counts
        $totalApplications = \App\Models\Application::count();
        $pendingApplications = \App\Models\Application::where('status', 'pending')->count();
        $approvedApplications = \App\Models\Application::where('status', 'approved')->count();
        $rejectedApplications = \App\Models\Application::where('status', 'rejected')->count();
        $underReviewApplications = \App\Models\Application::where('status', 'under_review')->count();

        // Properties and users counts
        $propertiesCount = \App\Models\PropertiesMaster::count();
        $totalUsers = \App\Models\Citizen::count();

        // Status distribution
        $statusDistribution = [
            'pending' => $pendingApplications,
            'review' => $underReviewApplications,
            'approved' => $approvedApplications,
            'rejected' => $rejectedApplications
        ];

        // Calculate growth percentages (example - you can implement actual logic)
        $applicationGrowth = 12.5;
        $pendingChange = -5.2;
        $approvalRate = $totalApplications > 0 ? round(($approvedApplications / $totalApplications) * 100, 1) : 0;
        $userGrowth = 8;

        // Get applications for chart (last 30 days)
        $chartData = $this->getApplicationChartData(30);

        // Recent activities
        $recentActivities = $this->getRecentActivities();

        // Top officers (example data - replace with actual)
        $topOfficers = [
            [
                'name' => 'Dr. Rajesh Kumar',
                'role' => 'Senior Officer',
                'processed' => 145,
                'avatar' => null
            ],
            [
                'name' => 'Priya Sharma',
                'role' => 'Review Officer',
                'processed' => 128,
                'avatar' => null
            ],
            [
                'name' => 'Amit Patel',
                'role' => 'Verification Officer',
                'processed' => 112,
                'avatar' => null
            ],
        ];

        $data = compact(
            'totalApplications',
            'pendingApplications',
            'approvedApplications',
            'rejectedApplications',
            'underReviewApplications',
            'propertiesCount',
            'totalUsers',
            'statusDistribution',
            'applicationGrowth',
            'pendingChange',
            'approvalRate',
            'userGrowth',
            'chartData',
            'recentActivities',
            'topOfficers'
        );

        return view('admin.dashboard', compact('data'));
    }

    private function getApplicationChartData($days = 30)
    {
        $dates = [];
        $counts = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dates[] = $date->format('M d');
            $counts[] = \App\Models\Application::whereDate('created_at', $date)->count();
        }

        return [
            'dates' => $dates,
            'counts' => $counts
        ];
    }

    private function getRecentActivities()
    {
        $activities = [];

        // Get recent applications
        $recentApplications = \App\Models\Application::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentApplications as $app) {
            $activities[] = [
                'title' => 'New Application Submitted',
                'description' => "Application #{$app->application_no} for {$app->type} by {$app->user->name}",
                'time' => $app->created_at->diffForHumans(),
                'icon' => 'fa-file-alt',
                'color' => '#3b82f6'
            ];
        }

        // Get recent approved applications
        $recentApproved = \App\Models\Application::where('status', 'approved')
            ->orderBy('updated_at', 'desc')
            ->limit(3)
            ->get();

        foreach ($recentApproved as $app) {
            $activities[] = [
                'title' => 'Application Approved',
                'description' => "Application #{$app->application_no} has been approved",
                'time' => $app->updated_at->diffForHumans(),
                'icon' => 'fa-check-circle',
                'color' => '#10b981'
            ];
        }

        // Sort activities by time
        usort($activities, function ($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        return array_slice($activities, 0, 10);
    }

    public function applications()
    {
        return view('admin.pages.applications');
    }

    public function properties()
    {
        return view('admin.pages.properties');
    }

    public function addProperty()
    {
        return view('admin.pages.add-property');
    }

    public function importProperties()
    {
        return view('admin.pages.import-properties');
    }

    public function users()
    {
        return view('admin.pages.users');
    }

    public function officers()
    {
        return view('admin.pages.officers');
    }

    public function workflowSteps()
    {
        return view('admin.pages.workflow-steps');
    }

    public function workflowAssignments()
    {
        return view('admin.pages.workflow-assignments');
    }

    public function reports()
    {
        return view('admin.pages.reports');
    }

    public function generalSettings()
    {
        return view('admin.pages.settings-general');
    }

    public function zoneSettings()
    {
        return view('admin.pages.settings-zones');
    }

    public function taxSettings()
    {
        return view('admin.pages.settings-tax');
    }

    public function profile()
    {
        return view('admin.pages.profile');
    }

    public function settings()
    {
        return view('admin.pages.settings');
    }

    // AJAX Methods for your layout
    public function fetchNotifications()
    {
        return response()->json([
            'count' => 0,
            'notifications' => []
        ]);
    }

    public function getPendingCount()
    {
        return response()->json(['count' => 0]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        return view('admin.pages.search-results', compact('query'));
    }
}
