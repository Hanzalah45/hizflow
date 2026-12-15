<?php

namespace App\Http\Requests\Leads;

use App\Support\CurrentWorkspace;
use App\Support\RecordVisibility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignLeadRequest extends FormRequest
{
    /** Managers, admins and owners always may. A member may only when the workspace allows it. */
    public function authorize(): bool
    {
        return app(RecordVisibility::class)->canReassign($this->user());
    }

    public function rules(): array
    {
        // Only owners of this workspace are valid targets: another customer's owner id fails validation.
        return ['owner_id' => ['nullable', Rule::exists('owners', 'id')->where('workspace_id', app(CurrentWorkspace::class)->id())->where('active', true)], 'reason' => ['nullable', 'string', 'max:200']];
    }

    public function attributes(): array
    {
        return ['owner_id' => __('owner')];
    }
}
