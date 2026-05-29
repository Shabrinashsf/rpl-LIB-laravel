<?php

namespace App\Actions\Tag;

use App\Exceptions\DomainError;
use App\Http\Resources\TagResource;
use App\Models\Tag;

class UpdateTagAction
{
    public function execute(string $tagId, string $name): TagResource
    {
        $tag = Tag::find($tagId);

        if (!$tag) {
            throw DomainError::tagNotFound();
        }

        $trimmedName = trim($name);

        if ($trimmedName === '' || $trimmedName === $tag->name) {
            throw DomainError::noChangesTag();
        }

        if (Tag::whereRaw('LOWER(name) = ?', [strtolower($trimmedName)])->where('id', '!=', $tagId)->exists()) {
            throw DomainError::tagAlreadyExists();
        }

        $tag->update(['name' => $trimmedName]);

        return new TagResource($tag);
    }
}