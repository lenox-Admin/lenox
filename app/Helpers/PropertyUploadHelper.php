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
            $key = $mapping[$trimmedHeader] ?? $trimmedHeader; // Fallback to original
            $mapped[$key] = $value;
        }

        return $mapped;
    }
    
}
