<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // adjust fields as needed
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->whenLoaded('email', $this->email),
            'avatar'     => $this->when(isset($this->avatar), $this->avatar),
            'created_at' => $this->created_at,
        ];
    }
}
