<?php

namespace App\Services;

use App\Models\{Archive, User};
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ArchiveSearch
{
    public function query(User $user, array $filters): Builder
    {
        $query = Archive::visibleTo($user);
        foreach (['classification_id', 'unit_id', 'confidentiality', 'status'] as $field) {
            if (isset($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }
        if (isset($filters['date_from'])) {
            $query->whereDate('archive_date', '>=', $filters['date_from']);
        }
        if (isset($filters['date_to'])) {
            $query->whereDate('archive_date', '<=', $filters['date_to']);
        }
        if (isset($filters['tag_id'])) {
            $query->whereHas('tags', fn (Builder $tag) => $tag->whereKey($filters['tag_id']));
        }
        if (isset($filters['q'])) {
            $query->where(fn (Builder $match) => $this->matchText($match, $filters['q']));
        }
        return $query;
    }

    private function matchText(Builder $match, string $text): void
    {
        $literal = strtr($text, ['!' => '!!', '%' => '!%', '_' => '!_']);
        $match->whereRaw("reference_number LIKE ? ESCAPE '!'", ['%'.$literal.'%']);
        if (DB::getDriverName() !== 'sqlite') {
            $match->orWhereFullText(['title', 'description'], $text);
            return;
        }
        preg_match_all('/[\p{L}\p{N}]+/u', $text, $words);
        if ($words[0]) {
            $terms = array_map(fn ($word) => '"'.$word.'"', $words[0]);
            $match->orWhereIn('archives.id', DB::table('archive_search')->select('rowid')
                ->whereRaw('archive_search MATCH ?', [implode(' OR ', $terms)]));
        }
    }
}
