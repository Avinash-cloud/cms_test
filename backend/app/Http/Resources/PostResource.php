<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
   public function toArray($request)
{
    return [
        'id'               => $this->id,
        'title'            => $this->title,
        'slug'             => $this->slug,
        'excerpt'          => $this->excerpt,
        'content'          => $this->content,
        'featured_image'   => $this->featured_image,
        'category_id'      => $this->category_id,

        // NEW META FIELDS
        'meta_title'        => $this->meta_title,
        'meta_description'  => $this->meta_description,
        'meta_image'        => $this->meta_image,

        'is_published'     => $this->is_published,
        'published_at'     => $this->published_at,
        'created_at'       => $this->created_at,
        'updated_at'       => $this->updated_at,
        // 'user'             => new UserResource($this->whenLoaded('user')),
        // 'category'         => new CategoryResource($this->whenLoaded('category')),
    ];
}

}
