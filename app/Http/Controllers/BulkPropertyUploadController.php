<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkPropertyUploadRequest;
use App\Http\Requests\BulkPropertyFileUploadRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Ad;
use App\City;
use App\State;
use App\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str as SupportStr;
use Illuminate\Support\Facades\Storage;
use App\Helpers\PropertyUploadHelper;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class BulkPropertyUploadController extends Controller
{
    public function showUploadForm()
    {
        $allowedEmails = ['admin.lenoxproperty@yopmail.com', 'admin.lenox@yopmail.com', 'owner0099@email.com'];
        if (!in_array(auth()->user()->email, $allowedEmails)) {
            abort(403, 'Unauthorized access');
        }
        return view('properties.bulk-upload');
    }

    public function handleUpload(BulkPropertyFileUploadRequest $request)
    {

        Log::info('Bulk upload started.');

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

        foreach ($rows as $index => $row) {
            $originalCity = $row['City'] ?? null;
            $originalState = $row['State'] ?? null;

            // Map header names to DB keys
            $row = PropertyUploadHelper::mapHeadersToDatabaseKeys($row);

            if (!empty($row['_user_email'])) {
                $user = \App\User::where('email', $row['_user_email'])->first();
                if (!$user) {
                    $errors[$index + 1][] = "User not found for email: {$row['_user_email']}";
                    continue;
                }
                $row['user_id'] = $user->id;
                unset($row['_user_email']);
            } else {
                $errors[$index + 1][] = "The email field is required.";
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

            if($row['category'] == 'residential_rental'){
                $row['sale_type'] = 'Rental';
            }

            if($row['category'] == 'residential_rental'){
                $row['sale_type'] = 'Rental';
            }

            if($row['category'] == 'commercial_sale'){
                $row['sale_type'] = 'Commercial_Sale';
            }

            if($row['category'] == 'commercial_rental'){
                $row['sale_type'] = 'Commercial_Rental';
            }

            if($row['category'] == 'land_sale'){
                $row['sale_type'] = 'land_sale';
            }

            // Slug,status and Dates
            $row['slug'] = \Str::slug($row['title'] ?? uniqid());
            $row['start_date'] = now();
            $row['status'] = 0;
            $row['end_date'] = now()->addDays(30);

            // Validate
            $rules = (new BulkPropertyUploadRequest())->rules($row['category'] ?? null);
            $validator = \Validator::make($row, $rules);

            if ($validator->fails()) {
                $errors[$index + 1] = $validator->errors()->all();
            } else {
                $validRows[] = $row;
            }
        }

        // Insert valid rows
        if (!empty($validRows)) {
            DB::transaction(function () use (&$errors, $validRows) {
                foreach ($validRows as $index => $row) {
                    try {
                        Ad::create($row);
                        Log::info("Ad created", ['title' => $row['title']]);
                    } catch (\Exception $e) {
                        Log::error("Failed to create Ad", ['error' => $e->getMessage(), 'row' => $row]);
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