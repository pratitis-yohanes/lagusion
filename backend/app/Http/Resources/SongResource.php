<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SongResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'number' => $this->number,
            'title' => $this->title,
            'category' => [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ],
        ];

        // Include full details when showing single resource
        if (!$request->is('*/search') && !$request->is('*/songs') || $request->route('number')) {
            $data['lyrics'] = $this->lyrics;
            $data['author'] = $this->author;
            $data['bible_reference'] = $this->bible_reference;
            $data['key_signature'] = $this->key_signature;
            $data['verse_count'] = $this->verse_count;
            $data['audio_url'] = $this->audio_url ? url('storage/audio/' . $this->audio_url) : null;

            // Navigation: prev/next
            $prev = \App\Models\Song::where('number', '<', $this->number)->orderBy('number', 'desc')->first();
            $next = \App\Models\Song::where('number', '>', $this->number)->orderBy('number', 'asc')->first();

            $data['navigation'] = [
                'previous' => $prev ? ['number' => $prev->number, 'title' => $prev->title] : null,
                'next' => $next ? ['number' => $next->number, 'title' => $next->title] : null,
            ];
        }

        return $data;
    }
}
