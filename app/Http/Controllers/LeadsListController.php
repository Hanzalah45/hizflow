<?php

namespace App\Http\Controllers;

use App\Http\Requests\Leads\LeadFilterRequest;
use App\Models\CustomField;
use App\Models\LeadSource;
use App\Models\Owner;
use App\Models\SavedView;
use App\Models\Tag;
use App\Queries\LeadListQuery;
use App\Support\RecordVisibility;
use Illuminate\View\View;

/**
 * Every lead, searchable and filterable. Same query, same visibility rules and same filters as the classic leads page; a new screen on top.
 */
class LeadsListController extends Controller
{
    public function __invoke(LeadFilterRequest $request, LeadListQuery $list): View
    {
        $counts = $list->statusCounts();

        return view('leads-list', [
            'leads' => $list->page($request->validated()),
            'counts' => $counts,
            'total' => $counts->sum(),
            'accessRestricted' => app(RecordVisibility::class)->restricted(),
            'unlinked' => app(RecordVisibility::class)->restricted() && ! app(RecordVisibility::class)->ownerId(),
            'attention' => $list->attention($counts),
            'sources' => LeadSource::orderBy('name')->get(),
            'owners' => Owner::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->pluck('name'),
            'customFields' => CustomField::orderBy('position')->orderBy('id')->get(),
            'views' => SavedView::orderBy('name')->get(),
            'canAct' => $request->user()->canAct(),
            'canExport' => $request->user()->can('export'),
            'canReassign' => app(RecordVisibility::class)->canReassign($request->user()) && $request->user()->canAct(),
        ]);
    }
}
