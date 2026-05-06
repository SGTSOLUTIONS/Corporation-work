<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Citizen;
use App\Models\PropertiesMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    public function index()
    {
        return view('citizen.home');
    }

    public function sendOTP(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile_number' => 'required|digits:10'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors() // ✅ actual validation errors
            ], 422);
        }

        $mobile = $request->mobile_number;
        $otp = rand(100000, 999999);

        $citizen = Citizen::updateOrCreate(
            ['mobile_number' => $mobile],
            ['otp' => $otp]
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully',
            'otp' => $otp
        ]);
    }

    public function verifyOTP(Request $request)
    {
        $mobile = $request->mobile_number;
        $otp = $request->otp;
        $citizen = Citizen::where('mobile_number', $mobile)->first();
        if ($citizen && $citizen->otp === $otp) {
            return response()->json([
                'success' => true,
                'message' => 'OTP verified successfully'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP'
            ], 401);
        }
    }

   public function nameTransferSubmit(Request $request)
{
    // Validate the request
    $validator = Validator::make($request->all(), [
        'mobile_number' => 'required|digits:10',
        'property_id' => 'required|string',
        'current_owner' => 'required|string',
        'new_owner_name' => 'required|string|max:255',
        'transfer_reason' => 'required|string',
        'document_1' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'document_2' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'document_3' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    // Find property by assessment number
    $property = PropertiesMaster::where('assessment', $request->property_id)->first();

    if (!$property) {
        return response()->json([
            'success' => false,
            'message' => 'Property not found',
        ], 404);
    }

    // CHECK FOR EXISTING PENDING/IN-PROGRESS APPLICATION
    // Using 'type' instead of 'application_type' to match your schema
    $existingApplication = Application::where('property_id', $property->id)
        ->where('type', 'name_transfer')
        ->whereIn('status', ['pending', 'submitted', 'under_review'])
        ->first();

    if ($existingApplication) {
        return response()->json([
            'success' => false,
            'message' => 'A name transfer application is already in progress for this property',
            'data' => [
                'application_no' => $existingApplication->application_no,
                'application_id' => $existingApplication->id,
                'status' => $existingApplication->status,
                'submitted_at' => $existingApplication->submitted_at,
                'current_status' => $this->getStatusMessage($existingApplication->status)
            ]
        ], 409);
    }

    // Get authenticated user ID
    $citizen = Citizen::where('mobile_number', $request->mobile_number)->first();

    if (!$citizen) {
        return response()->json([
            'success' => false,
            'message' => 'Citizen not found with the provided mobile number',
        ], 404);
    }

    $userId = $citizen->id;

    // Create application record - MATCHING YOUR SCHEMA
    $application = Application::create([
        'application_no' => 'APP-' . time() . '-' . rand(1000, 9999),
        'user_id' => $userId,
        'property_id' => $property->id,
        'type' => 'name_transfer', // Changed from 'application_type' to 'type'
        'current_owner_name' => $request->current_owner,
        'new_owner_name' => $request->new_owner_name,
        'mobile' => $request->mobile_number,
        'status' => 'submitted', // Changed from 'pending' to 'submitted' to match your enum
        'submitted_at' => now(),
        'current_step' => 1, // Added default value for current_step
        // 'transfer_reason' - Note: This field doesn't exist in your schema!
        // You may need to add this column to your applications table
    ]);

    // Handle document uploads
    $documents = [
        'document_1' => 'sale_deed',
        'document_2' => 'tax_receipt',
        'document_3' => 'id_proof'
    ];

    $uploadedDocuments = [];

    foreach ($documents as $fieldName => $documentType) {
        if ($request->hasFile($fieldName)) {
            $file = $request->file($fieldName);

            // Get file info BEFORE moving
            $originalName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
            $mimeType = $file->getMimeType();

            // Generate unique filename
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . $fieldName . '_' . uniqid() . '.' . $extension;

            // Create directory if not exists
            $uploadPath = public_path('documents/' . $application->application_no);
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $file->move($uploadPath, $filename);

            // Save relative path for database
            $relativePath = 'documents/name_transfer/' . $filename;

            // Create document record with stored info
            $document = ApplicationDocument::create([
                'application_id' => $application->id,
                'document_type' => $documentType,
                'file_path' => $relativePath,
                'original_name' => $originalName,
                'file_size' => $fileSize,
                'mime_type' => $mimeType,
            ]);

            $uploadedDocuments[$fieldName] = [
                'path' => $relativePath,
                'original_name' => $originalName,
                'document_id' => $document->id
            ];
        }
    }

    // Prepare response data
    $responseData = [
        'application_no' => $application->application_no,
        'application_id' => $application->id,
        'application_status' => $application->status,
        'submitted_data' => [
            'mobile_number' => $request->mobile_number,
            'property_id' => $request->property_id,
            'current_owner' => $request->current_owner,
            'new_owner_name' => $request->new_owner_name,
            'transfer_reason' => $request->transfer_reason,
        ],
        'uploaded_documents' => $uploadedDocuments,
        'submitted_at' => $application->submitted_at
    ];

    return response()->json([
        'success' => true,
        'message' => 'Name transfer request submitted successfully',
        'data' => $responseData
    ]);
}

// Helper method to get user-friendly status messages
private function getStatusMessage($status)
{
    $statusMessages = [
        'pending' => 'Your application is pending review',
        'submitted' => 'Your application has been submitted',
        'under_review' => 'Your application is under review by the authorities',
        'approved' => 'Your application has been approved',
        'rejected' => 'Your application has been rejected'
    ];

    return $statusMessages[$status] ?? 'Application in progress';
}
    public function trackApplication(Request $request)
    {
        $request->validate([
            'application_no' => 'required|string'
        ]);

        // Get application
        $application = Application::with('documents')
            ->where('application_no', $request->application_no)
            ->first();

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'Application not found'
            ], 404);
        }

        // Format documents
        $documents = [];
        foreach ($application->documents as $doc) {
            $documents[] = [
                'path' => asset($doc->file_path),
                'original_name' => $doc->original_name
            ];
        }

        // Response format SAME as submit (important for reuse)
        $responseData = [
            'application_no' => $application->application_no,
            'application_id' => $application->id,
            'application_status' => $application->status,
            'submitted_data' => [
                'property_id' => optional($application->property)->assessment ?? '',
                'new_owner_name' => $application->new_owner_name,
            ],
            'uploaded_documents' => $documents,
            'submitted_at' => $application->submitted_at,
            'expected_completion_date' => $application->submitted_at
                ? $application->submitted_at->addDays(7)
                : null
        ];

        return response()->json([
            'success' => true,
            'data' => $responseData
        ]);
    }
}
