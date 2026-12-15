<?php

namespace App\Queries;

use App\Models\Company;
use App\Models\Tag;
use App\Support\Like;
use App\Support\Paging;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CompanyList
{
    /** @param  array{q?:?string}  $filters */
    public function page(array $filters, ?int $perPage = null): LengthAwarePaginator
    {
        $query = Company::visible()->with('owner')->withCount(['contacts' => fn ($q) => $q->visible(), 'deals' => fn ($q) => $q->visible()])->orderByRaw('lower(name) asc');

        if ($term = trim((string) ($filters['q'] ?? ''))) {
            Like::any($query, ['name', 'domain', 'industry'], $term);
        }

        if ($tag = trim((string) ($filters['tag'] ?? ''))) {
            $query->whereHas('tags', fn ($t) => $t->where('tags.slug', Tag::slugOf($tag)));
        }

        return Paging::guard($query->paginate($perPage ?? Paging::size())->withQueryString());
    }
}
