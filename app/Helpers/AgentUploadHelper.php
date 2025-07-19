<?php

namespace App\Helpers;

class AgentUploadHelper
{
    public static function mapHeadersToDatabaseKeys($row)
    {
        $map = config('agent_upload_mapping', []);
        $mapped = [];

        foreach ($row as $key => $value) {
            $cleanedKey = trim($key);
            if (isset($map[$cleanedKey])) {
                $mapped[$map[$cleanedKey]] = $value;
            } else {
                $mapped[$cleanedKey] = $value;
            }
        }

        return $mapped;
    }
}
