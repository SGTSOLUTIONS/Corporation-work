<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Application;
use App\Models\ApplicationStatus;
use App\Models\PropertiesMaster;
use App\Models\User;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        return view('bc.applications.index');
    }

    // AJAX endpoint for loading applications
    public function ajaxApplications(Request $request)
    {
        try {
            $user = Auth::user();

            // Build the query with role-based access
            $applications = Application::with(['property', 'citizen', 'documents', 'applicationStatuses.user']);

            // Check if user is admin
            if ($user->role === 'admin') {
                // Admin can see all applications
                // No zone filter needed
            } else {
                // Non-admin users can only see applications from their zone
                $applications->whereHas('property', function ($query) use ($user) {
                    $query->where('zone', $user->zone);
                });
            }

            // Apply filters
            if ($request->filled('status')) {
                $applications->where('status', $request->status);
            }

            if ($request->filled('application_type')) {
                $applications->where('type', $request->application_type);
            }

            if ($request->filled('zone') && $user->role === 'admin') {
                // Zone filter only for admin
                $applications->whereHas('property', function ($query) use ($request) {
                    $query->where('zone', $request->zone);
                });
            }

            if ($request->filled('from_date')) {
                $applications->whereDate('submitted_at', '>=', $request->from_date);
            }

            if ($request->filled('to_date')) {
                $applications->whereDate('submitted_at', '<=', $request->to_date);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $applications->where(function ($query) use ($search) {
                    $query->where('application_no', 'like', "%{$search}%")
                        ->orWhere('current_owner_name', 'like', "%{$search}%")
                        ->orWhere('new_owner_name', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhereHas('property', function ($q) use ($search) {
                            $q->where('assessment', 'like', "%{$search}%");
                        });
                });
            }

            // Get counts for statistics
            $statsQuery = clone $applications;
            $stats = [
                'total' => $statsQuery->count(),
                'pending' => (clone $statsQuery)->where('status', 'pending')->count(),
                'submitted' => (clone $statsQuery)->where('status', 'submitted')->count(),
                'under_review' => (clone $statsQuery)->where('status', 'under_review')->count(),
                'approved' => (clone $statsQuery)->where('status', 'approved')->count(),
                'rejected' => (clone $statsQuery)->where('status', 'rejected')->count(),
            ];

            // Sorting
            $sortField = $request->get('sort_field', 'created_at');
            $sortDirection = $request->get('sort_direction', 'desc');
            $allowedSortFields = ['application_no', 'status', 'submitted_at', 'created_at'];

            if (in_array($sortField, $allowedSortFields)) {
                $applications->orderBy($sortField, $sortDirection);
            } else {
                $applications->orderBy('created_at', 'desc');
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $applications = $applications->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $applications->items(),
                'total' => $applications->total(),
                'from' => $applications->firstItem(),
                'to' => $applications->lastItem(),
                'current_page' => $applications->currentPage(),
                'last_page' => $applications->lastPage(),
                'per_page' => $perPage,
                'stats' => $stats,
                'user_role' => $user->role,
                'user_zone' => $user->zone
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Get application details for modal
    public function getDetails($id)
    {
        try {
            $user = Auth::user();

            // Build query with role-based access
            $application = Application::with(['property', 'citizen', 'documents', 'applicationStatuses.user']);

            if ($user->role !== 'admin') {
                // Non-admin users can only view applications from their zone
                $application->whereHas('property', function ($query) use ($user) {
                    $query->where('zone', $user->zone);
                });
            }

            $application = $application->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $application
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Application not found'
            ], 404);
        }
    }

    // Get status history for an application
    public function getStatusHistory($id)
    {
        try {
            $user = Auth::user();
            $application = Application::findOrFail($id);

            // Check permission based on role
            if ($user->role !== 'admin') {
                if ($application->property && $application->property->zone !== $user->zone) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized access'
                    ], 403);
                }
            }

            $statusHistory = ApplicationStatus::where('application_id', $id)
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $statusHistory
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load status history'
            ], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();

        try {
            $request->validate([
                'status' => 'required|in:pending,submitted,under_review,approved,rejected',
                'remarks' => 'nullable|string|max:500'
            ]);

            // Build query with role-based access
            $applicationQuery = Application::query();

            if ($user->role !== 'admin') {
                // Non-admin users can only update applications from their zone
                $applicationQuery->whereHas('property', function ($query) use ($user) {
                    $query->where('zone', $user->zone);
                });
            }

            $application = $applicationQuery->findOrFail($id);

            // Update application main status
            $updateData = [
                'status' => $request->status
            ];

            if ($request->status == 'approved') {
                $updateData['approved_at'] = now();
            }

            $application->update($updateData);

            // Create new status record
            $applicationStatus = ApplicationStatus::create([
                'application_id' => $id,
                'user_id' => $user->id,
                'role' => $user->role,
                'status' => $request->status,
                'remarks' => $request->remarks
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Application status updated successfully',
                'data' => $applicationStatus->load('user')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status: ' . $e->getMessage()
            ], 500);
        }
    }

    // Export to Excel/CSV
    public function exportExcel(Request $request)
    {
        $user = Auth::user();

        // Build query with role-based access
        $applications = Application::with(['property', 'citizen']);

        if ($user->role !== 'admin') {
            // Non-admin users can only export applications from their zone
            $applications->whereHas('property', function ($query) use ($user) {
                $query->where('zone', $user->zone);
            });
        }

        // Apply same filters
        if ($request->filled('status')) {
            $applications->where('status', $request->status);
        }

        if ($request->filled('application_type')) {
            $applications->where('type', $request->application_type);
        }

        if ($request->filled('zone') && $user->role === 'admin') {
            // Zone filter only for admin
            $applications->whereHas('property', function ($query) use ($request) {
                $query->where('zone', $request->zone);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $applications->where(function ($query) use ($search) {
                $query->where('application_no', 'like', "%{$search}%")
                    ->orWhere('current_owner_name', 'like', "%{$search}%")
                    ->orWhere('new_owner_name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        if ($request->filled('from_date')) {
            $applications->whereDate('submitted_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $applications->whereDate('submitted_at', '<=', $request->to_date);
        }

        $applications = $applications->get();

        $filename = 'applications_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($applications) {
            $file = fopen('php://output', 'w');

            // Add UTF-8 BOM for Excel compatibility
            fputs($file, "\xEF\xBB\xBF");

            // Headers
            fputcsv($file, [
                'App No', 'Property ID', 'Zone', 'Current Owner', 'New Owner',
                'Applicant Name', 'Mobile', 'Type', 'Status', 'Submitted Date',
                'Approved Date', 'Last Updated'
            ]);

            foreach ($applications as $app) {
                fputcsv($file, [
                    $app->application_no,
                    $app->property->assessment ?? 'N/A',
                    $app->property->zone ?? 'N/A',
                    $app->current_owner_name,
                    $app->new_owner_name,
                    $app->citizen->name ?? 'N/A',
                    $app->mobile ?? 'N/A',
                    ucfirst(str_replace('_', ' ', $app->type ?? 'N/A')),
                    ucfirst(str_replace('_', ' ', $app->status ?? 'N/A')),
                    $app->submitted_at ? date('Y-m-d H:i', strtotime($app->submitted_at)) : 'N/A',
                    $app->approved_at ? date('Y-m-d H:i', strtotime($app->approved_at)) : 'N/A',
                    $app->updated_at ? date('Y-m-d H:i', strtotime($app->updated_at)) : 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
