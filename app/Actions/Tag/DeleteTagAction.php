<?php

namespace App\Actions\Tag;

use App\Exceptions\DomainError;
use App\Models\BookTag;
use App\Models\Tag;
use DB;

class DeleteTagAction
{
    public function execute(string $tagId): array
    {
        $tag = Tag::find($tagId);

        if (!$tag) {
            throw DomainError::tagNotFound();
        }

        return DB::transaction(function () use ($tag) {
            BookTag::where('tag_id', $tag->id)->delete();

            $tag->delete();

            return ['message' => 'berhasil menghapus tag'];
        });
    }
}