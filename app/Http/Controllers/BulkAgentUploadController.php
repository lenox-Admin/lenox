<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkAgentFileUploadRequest;
use App\Http\Requests\BulkAgentUploadRequest;
use App\User;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Helpers\AgentUploadHelper;
use App\Jobs\SendAgentWelcomeMail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Excel as ExcelFormat;


class BulkAgentUploadController extends Controller
{

    public function upload(BulkAgentFileUploadRequest $request)
    {
        // Log::info('Bulk Agent Upload Started');

        try {
            $file = $request->file('file');
            $path = $file->store('tmp');
            $extension = $file->getClientOriginalExtension();

            // Validate file type
            if (!in_array($extension, ['csv', 'txt', 'xlsx'])) {
                return response()->json([
                    'success' => 0,
                    'errors' => [
                        'file' => ['Only CSV and Excel (xlsx) files are allowed.']
                    ],
                ], 422);
            }

            // Try parsing the file
            try {
                $rows = [];
                if (in_array($extension, ['csv', 'txt'])) {
                    $rows = $this->parseCsv(storage_path("app/{$path}"));
                } elseif ($extension === 'xlsx') {
                    $rows = $this->parseExcel(storage_path("app/{$path}"));
                }
            } catch (\Exception $e) {
                return response()->json([
                    'success' => 0,
                    'errors' => [
                        'file' => ['File parsing error: ' . $e->getMessage()]
                    ]
                ], 422);
            }

            $errors = [];
            $validRows = [];
            $successfulInsertCount = 0;

            $mapping = [
                'First Name' => 'first_name',
                'Last Name' => 'last_name',
                'Street Number' => 'street_num',
                'Street Name' => 'street_name',
                'Street Type' => 'street_type',
                'Zipcode' => 'zip',
                'Unit Number' => 'unit_no',
                'City' => 'city',
                'State' => 'state',
                'Office Number' => 'mobile',
                'Company Name' => 'company',
                'Email' => 'email',
            ];

            foreach ($rows as $index => $row) {
                $rowNumber = $index + 1;

                //Skip rows that are completely empty
                if (empty(trim(implode('', array_map('trim', $row))))) {
                    continue;
                }

                $mappedRow = [];
                foreach ($mapping as $header => $dbField) {
                    $mappedRow[$dbField] = trim($row[$header] ?? '');
                }

                // City & State name -> ID conversion
                $originalCity = $row['City'] ?? null;
                $originalState = $row['State'] ?? null;

                if (!empty($originalCity)) {
                    $mappedRow['city'] = \App\City::where('city_name', 'like', $originalCity)->value('city_name') ?: null;
                    if (!$mappedRow['city']) {
                        $errors[$rowNumber][] = "City '{$originalCity}' not found.";
                    }
                }

                if (!empty($originalState)) {
                    $mappedRow['state'] = \App\State::where('state_name', 'like', $originalState)->value('state_name') ?: null;
                    if (!$mappedRow['state']) {
                        $errors[$rowNumber][] = "State '{$originalState}' not found.";
                    }
                }

                // Check duplicate email
                if (User::where('email', $mappedRow['email'])->exists()) {
                    $errors[$rowNumber][] = "Agent with email {$mappedRow['email']} already exists.";
                    continue;
                }

                $randomPassword = \Str::random(8);
                $mappedRow['password'] = bcrypt($randomPassword);
                $mappedRow['user_type'] = 'agent';
                $mappedRow['is_email_verified'] = '1';
                $mappedRow['active_status'] = '1';
                $mappedRow['name'] = trim(($mappedRow['first_name'] ?? '') . ' ' . ($mappedRow['last_name'] ?? ''));


                $validator = \Validator::make($mappedRow, [
                    'first_name' => 'required|string|max:10',
                    'last_name' => 'required|string|max:10',
                    'email' => 'required|email|unique:users,email',
                    'mobile' => 'nullable|string|max:20',
                    'company' => 'nullable|string|max:30',
                    'street_num' => 'nullable',
                    'street_name' => 'nullable',
                    'street_type' => 'nullable',
                    'zip' => 'nullable|regex:/^\d+$/',
                    'unit_no' => 'nullable',
                    'city' => 'nullable|exists:cities,city_name',
                    'state' => 'nullable|exists:states,state_name',
                ]);

                if ($validator->fails()) {
                    $errors[$rowNumber] = array_merge($errors[$rowNumber] ?? [], $validator->errors()->all());
                } else {
                    $validRows[] = [
                        'row' => $mappedRow,
                        'raw_password' => $randomPassword,
                        'original_index' => $rowNumber
                    ];
                }
            }

            if (!empty($validRows)) {
                DB::transaction(function () use ($validRows, &$errors, &$successfulInsertCount) {
                    foreach ($validRows as $rowData) {
                        $row = $rowData['row'];
                        $rawPassword = $rowData['raw_password'];
                        $originalIndex = $rowData['original_index'];

                        try {
                            $user = User::create($row);
                            dispatch(new SendAgentWelcomeMail($user, $rawPassword));
                            $successfulInsertCount++;
                        } catch (\Exception $e) {
                            $errors[$originalIndex][] = "Insert error: " . $e->getMessage();
                        }
                    }
                });
            }

            return response()->json([
                'success' => $successfulInsertCount,
                'errors' => $errors,
            ]);

        } catch (\Exception $e) {
            // Log::error('Agent bulk upload failed: ' . $e->getMessage());

            return response()->json([
                'success' => 0,
                'errors' => [
                    'system' => ['Unexpected error occurred: ' . $e->getMessage()]
                ],
            ], 500);
        }
    }


    private function parseCsv($filepath)
    {
        $data = [];
        if (($handle = fopen($filepath, 'r')) !== false) {
            $header = fgetcsv($handle, 10000, ",");
            while (($row = fgetcsv($handle, 10000, ",")) !== false) {
                if (count($header) === count($row)) {
                    $data[] = array_combine($header, $row);
                }
            }
            fclose($handle);
        }
        return $data;
    }

    private function parseExcel($filepath)
    {
        $raw = Excel::toArray([], $filepath)[0] ?? [];

        if (count($raw) < 2) return [];

        $header = array_map('trim', $raw[0]);
        $data = [];

        foreach (array_slice($raw, 1) as $row) {
            if (count($row) === count($header)) {
                $data[] = array_combine($header, $row);
            }
        }

        return $data;
    }

    public function downloadSample()
    {
        $sampleData = config('agent-sample-template');

        $collection = collect($sampleData);

        return Excel::download(new class($collection) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings {
            private $collection;

            public function __construct($collection)
            {
                $this->collection = $collection;
            }

            public function collection()
            {
                return $this->collection;
            }

            public function headings(): array
            {
                return array_keys($this->collection->first());
            }
        }, 'agent-upload-sample.xlsx', ExcelFormat::XLSX);
    }

}
