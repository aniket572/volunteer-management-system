<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class ExcelImportController extends Controller
{
    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('file');
            $data = Excel::toArray([], $file);

            $imported = 0;
            $errors = [];

            // Skip header row (index 0)
            for ($i = 1; $i < count($data[0]); $i++) {
                $row = $data[0][$i];
                
                try {
                    // Extract data with proper type conversion
                    $name = $row[0] ?? $row['name'] ?? $row['Name'] ?? null;
                    $email = $row[1] ?? $row['email'] ?? $row['Email'] ?? null;
                    $countryCode = $row[2] ?? $row['country_code'] ?? $row['Country Code'] ?? '+91';
                    $mobile = $row[3] ?? $row['mobile'] ?? $row['Mobile'] ?? null;
                    $status = $row[4] ?? $row['status'] ?? $row['Status'] ?? 'active';
                    
                    // Convert to strings and clean up
                    $name = trim((string) $name);
                    $email = trim((string) $email);
                    $countryCode = trim((string) $countryCode);
                    $mobile = trim((string) $mobile);
                    $status = strtolower(trim((string) $status));
                    
                    // Ensure country code starts with +
                    if (!empty($countryCode) && !str_starts_with($countryCode, '+')) {
                        $countryCode = '+' . ltrim($countryCode, '+');
                    }
                    
                    // Ensure mobile is numeric string (remove any non-numeric characters)
                    $mobile = preg_replace('/[^0-9]/', '', $mobile);
                    
                    $rowData = [
                        'name' => $name,
                        'email' => $email,
                        'country_code' => $countryCode ?: '+91',
                        'mobile' => $mobile,
                        'status' => $status ?: 'active',
                    ];

                    $validator = Validator::make($rowData, [
                        'name' => 'required|string|max:100|regex:/^[A-Za-z\s]+$/',
                        'email' => 'required|email|max:255|unique:volunteers,email',
                        'country_code' => 'required|string|max:10|regex:/^\+[1-9]\d{0,3}$/',
                        'mobile' => 'required|string|size:10|regex:/^[6-9]\d{9}$/',
                        'status' => 'nullable|in:active,inactive',
                    ], [
                        'name.regex' => 'Name should contain only alphabets and spaces',
                        'mobile.size' => 'Mobile number must be exactly 10 digits',
                        'mobile.regex' => 'Mobile number must start with 6, 7, 8, or 9',
                        'country_code.regex' => 'Country code must start with + followed by digits',
                    ]);

                    if ($validator->fails()) {
                        $errors[] = "Row " . ($i + 1) . ": " . implode(', ', $validator->errors()->all());
                        continue;
                    }

                    $rowData['status'] = $rowData['status'] === 'inactive' ? 'inactive' : 'active';
                    Volunteer::create($rowData);
                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Row " . ($i + 1) . ": " . $e->getMessage();
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Successfully imported {$imported} volunteers",
                'data' => [
                    'imported' => $imported,
                    'errors' => $errors,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to import file: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadTemplate()
    {
        try {
            $data = [
                ['Name', 'Email', 'Country Code', 'Mobile', 'Status'],
                ['John Doe', 'john@example.com', '+91', '9876543210', 'active'],
                ['Jane Smith', 'jane@example.com', '+91', '8765432109', 'inactive'],
            ];

            $fileName = 'volunteer_import_template_' . date('Y-m-d') . '.xlsx';
            
            $export = new class($data) implements \Maatwebsite\Excel\Concerns\FromArray {
                protected $data;
                
                public function __construct($data)
                {
                    $this->data = $data;
                }
                
                public function array(): array
                {
                    return $this->data;
                }
            };
            
            return Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate template: ' . $e->getMessage()
            ], 500);
        }
    }
}
