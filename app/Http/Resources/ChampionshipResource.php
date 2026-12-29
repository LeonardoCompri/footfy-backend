<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ChampionshipResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $backoffice = ! $request->routeIs('public.*');

        return [
            'id' => $this->id,
            'organization_id' => $this->when($backoffice, fn () => $this->organization_id),
            'organization' => $this->when($backoffice, fn () => $this->whenLoaded('organization', fn () => [
                'id' => $this->organization->id,
                'name' => $this->organization->name,
            ])),
            'name' => $this->name,
            'image' => $this->image ? Storage::disk('public')->url($this->image) : null,
            'leagues' => LeagueResource::collection($this->whenLoaded('leagues')),
            'leagues_count' => $this->whenCounted('leagues'),
        ];
    }
}
