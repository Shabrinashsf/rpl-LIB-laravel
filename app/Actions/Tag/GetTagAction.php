<?php

namespace App\Actions\Tag;

use App\Exceptions\DomainError;
use App\Http\Resources\TagResource;
use App\Models\Tag;

class GetTagAction
{
    public function execute(string $tagId): TagResource
    {
        $tag = Tag::find($tagId);

        if (!$tag) {
            throw DomainError::tagNotFound();
        }

        return new TagResource($tag);
    }
}