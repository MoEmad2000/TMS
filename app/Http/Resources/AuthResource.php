<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{
    public string $token;

    public function __construct($resource, string $token)
    {
        parent::__construct($resource);

        $this->token = $token;
    }

    public function toArray($request): array
    {
        return [
            'user' => new UserResource($this->resource),
            'token' => $this->token,
        ];
    }
}
