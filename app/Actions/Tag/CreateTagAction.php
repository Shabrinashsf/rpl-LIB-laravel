<?php

namespace App\Actions\Tag;

use App\Exceptions\DomainError;
use App\Http\Resources\TagResource;
use App\Models\Tag;

class CreateTagAction
{
    public function execute(string $name): TagResource
    {
        $trimmedName = trim($name);

        if (Tag::whereRaw('LOWER(name) = ?', [strtolower($trimmedName)])->exists()) {
            throw DomainError::tagAlreadyExists();
        }

        $tag = Tag::create(['name' => $trimmedName]);

        return new TagResource($tag);
    }
}