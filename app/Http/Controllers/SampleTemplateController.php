<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Illuminate\Support\Facades\File;

class SampleTemplateController extends Controller
{
    public function download(Request $request)
    {
        $type = $request->query('type');
        $action = $request->query('action', 'download'); // 'view' or 'download'
        $templates = config('property_sample_templates');

        if (!isset($templates[$type])) {
            abort(404, 'Invalid property type');
        }

        $headers = $templates[$type];
        $row = [];

        foreach ($headers as $key => $header) {
            if (is_string($key)) {
                $row[$key] = $header;
            } else {
                $row[$header] = '';
            }
        }

        $filename = $type . '_sample_template.xlsx';

        $export = new class($row) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings {
            protected $row;

            public function __construct($row)
            {
                $this->row = $row;
            }

            public function collection()
            {
                return collect([$this->row]);
            }

            public function headings(): array
            {
                return array_keys($this->row);
            }
        };

        if ($action === 'view') {
            $path = 'sample_templates/' . $filename;

            // Save to storage/public/sample_templates
            Excel::store($export, $path, 'public');

            return redirect(Storage::disk('public')->url($path)); // opens in browser if possible
        }

        // Default: Download
        return Excel::download($export, $filename);
    }

}
