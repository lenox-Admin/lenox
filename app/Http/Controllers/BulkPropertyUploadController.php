<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkPropertyUploadRequest;
use App\Http\Requests\BulkPropertyFileUploadRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Ad;
use Auth;
use App\City;
use App\State;
use App\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str as SupportStr;
use Illuminate\Support\Facades\Storage;
use App\Helpers\PropertyUploadHelper;
// use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class BulkPropertyUploadController extends Controller
{
    public function showUploadForm()
    {
        $userData = Auth::user();
        if (! $userData) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }
        $allowedEmails = ['admin.lenoxproperty@yopmail.com', 'admin.lenox@yopmail.com', 'owner0099@email.com'];
        if (!in_array(auth()->user()->email, $allowedEmails)) {
            abort(403, 'Unauthorized access');
        }
        return view('properties.bulk-upload');
    }

    public function handleUpload(BulkPropertyFileUploadRequest $request)
    {

        // Log::info('Bulk upload started.');

        $request->validate([
            'file' => 'required|mimes:csv,txt,xlsx|max:10240',
        ]);

        $path = $request->file('file')->store('tmp');
        $extension = $request->file('file')->getClientOriginalExtension();

        $rows = [];

        if (in_array($extension, ['csv', 'txt'])) {
            $rows = $this->parseCsv(storage_path('app/' . $path));
        } elseif ($extension === 'xlsx') {
            $rows = $this->parseExcel(storage_path('app/' . $path));
        }

        $errors = [];
        $validRows = [];

        // Get mapping and reverse mapping for field <-> label
        $headerToDbField = config('property_upload_mapping');
        $dbFieldToHeader = array_flip($headerToDbField);

        foreach ($rows as $index => $row) {
            //Skip rows where all fields are empty
            if (empty(trim(implode('', array_map('trim', $row))))) {
                continue;
            }
            // Log::info('Mapped Row', $row);

            $originalCity = $row['City'] ?? null;
            $originalState = $row['State'] ?? null;

            // Map header names to DB keys
            $row = PropertyUploadHelper::mapHeadersToDatabaseKeys($row);

            // Resolve user_id from email
            if (!empty($row['_user_email'])) {
                $user = \App\User::where('email', $row['_user_email'])->first();
                if (!$user) {
                    $errors[$index + 1][] = "User not found for email: {$row['_user_email']}";
                    continue;
                }
                $row['user_id'] = $user->id;
                unset($row['_user_email']);
            } else {
                $errors[$index + 1][] = "The Email field is required.";
                continue;
            }

            // Add city_id from city
            if (!empty($originalCity)) {
                $cityId = \App\City::where('city_name', 'like', $originalCity)->value('id');
                $row['city_id'] = $cityId ?: null;
            }

            // Add state_id from state
            if (!empty($originalState)) {
                $stateId = \App\State::where('state_name', 'like', $originalState)->value('id');
                $row['state_id'] = $stateId ?: null;
            }

            //Set sale_type based on category
            $saleTypeMap = [
                'residential_rental' => 'Rental',
                'commercial_sale'    => 'Commercial_Sale',
                'commercial_rental'  => 'Commercial_Rental',
                'land_sale'          => 'land_sale',
            ];
            if (!empty($row['category']) && isset($saleTypeMap[$row['category']])) {
                $row['sale_type'] = $saleTypeMap[$row['category']];
            }

            // Add slug, start_date, status, end_date
            $row['slug'] = 'lenox-property-' . \Str::random(10);
            $row['start_date'] = now();
            $row['status'] = 0;

            $categoryDurations = [
                'residential_sale'   => 100,
                'residential_rental' => 45,
                'commercial_sale'    => 180,
                'commercial_rental'  => 45,
                'land_sale'          => 30,
            ];
            $duration = $categoryDurations[$row['category']] ?? 30;
            $row['end_date'] = now()->addDays($duration);

            $trimmedRow = collect($row)->map(function ($value) {
                return is_string($value) ? trim($value) : $value;
            })->toArray();

            // Validation rules
            $rules = (new BulkPropertyUploadRequest())->rules($row['category'] ?? null);

            // Build custom attribute names from config
            $customAttributes = [];
            foreach ($rules as $field => $rule) {
                if (isset($dbFieldToHeader[$field])) {
                    $customAttributes[$field] = $dbFieldToHeader[$field];
                }
            }

            $validator = \Validator::make($trimmedRow, $rules, [], $customAttributes);

            if ($validator->fails()) {
                $errors[$index + 1] = $validator->errors()->all();
            } else {
                $validRows[] = $trimmedRow;
            }
        }

        // Insert valid rows
        if (!empty($validRows)) {
            DB::transaction(function () use (&$errors, $validRows) {
                foreach ($validRows as $index => $row) {
                    try {
                        Ad::create($row);
                    } catch (\Exception $e) {
                        $errors[$index + 1][] = "DB insert error: " . $e->getMessage();
                    }
                }
            });
        }

        return response()->json([
            'success' => count($validRows),
            'errors' => $errors,
        ]);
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
        $raw = \Maatwebsite\Excel\Facades\Excel::toArray([], $filepath)[0];

        if (count($raw) < 2) {
            return []; // no data
        }

        $header = array_map('trim', $raw[0]);

        $data = [];
        foreach (array_slice($raw, 1) as $row) {
            if (count($row) === count($header)) {
                $data[] = array_combine($header, $row);
            }
        }
        return $data;
    }

}