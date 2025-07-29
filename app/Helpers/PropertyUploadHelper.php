<?php

namespace App\Helpers;

class PropertyUploadHelper
{
    public static function mapHeadersToDatabaseKeys(array $row): array
    {
        $mapping = config('property_upload_mapping');
        $mapped = [];

        foreach ($row as $header => $value) {
            $trimmedHeader = trim($header);

            // Skip if header is null or empty
            if ($trimmedHeader === '' || $trimmedHeader === null) {
                continue;
            }

            $key = $mapping[$trimmedHeader] ?? $trimmedHeader;
            $mapped[$key] = $value;
        }

        return $mapped;
    }
    
}
