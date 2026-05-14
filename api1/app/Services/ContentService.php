<?php

namespace App\Services;

use App\Models\Content;

class ContentService
{
    public function create(array $data): array
    {
        $exists = Content::query()
            ->where('domain_id', $data['domain_id'])
            ->where('user_id', $data['user_id'])
            ->exists(); 

        if ($exists) {
            return [
                'success' => false,
                'message' => 'Content already exists for this user.'
            ];
        }

        $content = Content::create($data);

        return [
            'success' => true,
            'data' => $content
        ];
    }
}