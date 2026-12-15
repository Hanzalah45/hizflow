<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadParty;
use App\Support\Say;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * People on one job. A letting agent's enquiry usually involves three people: the tenant who reported it, the landlord who
 * approves the cost and the contractor who does the work. They are kept on the lead with their role, so whoever picks it up
 * can see who to call, and the property's address sits beside them.
 */
class LeadPartyController extends Controller
{
    private const BAG = 'party';

    public function store(Request $request, Lead $lead): RedirectResponse
    {
        if ($lead->erased_at !== null) {
            return back()->with('error', __('Personal data was erased for this person, so nobody can be added.'));
        }
        $data = $request->validateWithBag(self::BAG, [
            'role' => ['required', Rule::in(array_keys(LeadParty::ROLES))],
            'name' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[^<>{}\[\]\\\\]+$/u'],
            'email' => ['nullable', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^\+?[0-9 ()\-.]{6,40}$/', 'regex:/(\d.*){6,}/'],
            'note' => ['nullable', 'string', 'max:200'],
        ], [
            'role.required' => __('Choose who this person is.'),
            'role.in' => __('Choose who this person is.'),
            'name.required' => __('Enter their name.'),
            'name.min' => __('A name needs at least 2 characters.'),
            'name.max' => __('A name can be at most 120 characters.'),
            'name.regex' => __('A name cannot contain < > { } [ ] or \\.'),
            'email.email' => __('Enter a valid email address, like name@example.com.'),
            'email.max' => __('An email address can be at most 190 characters.'),
            'phone.regex' => __('Enter a phone number with at least 6 digits. Only digits, spaces, + ( ) - and . are allowed.'),
            'phone.max' => __('A phone number can be at most 40 characters.'),
            'note.max' => __('A note can be at most 200 characters.'),
        ]);
        if (blank($data['email'] ?? null) && blank($data['phone'] ?? null)) {
            return back()->withErrors(['phone' => __('Add a phone number or an email address, so they can be reached.')], self::BAG)->withInput();
        }
        if (LeadParty::where('lead_id', $lead->id)->count() >= LeadParty::MAX_PER_LEAD) {
            return back()->withErrors(['name' => __('A lead can hold at most :max people. Remove one first.', ['max' => LeadParty::MAX_PER_LEAD])], self::BAG)->withInput();
        }

        $party = LeadParty::create([
            'uuid' => (string) Str::uuid(), 'lead_id' => $lead->id, 'role' => $data['role'], 'name' => trim($data['name']),
            'email' => filled($data['email'] ?? null) ? mb_strtolower(trim($data['email'])) : null,
            'phone' => filled($data['phone'] ?? null) ? trim($data['phone']) : null,
            'note' => filled($data['note'] ?? null) ? trim($data['note']) : null,
            'added_by' => mb_substr($request->user()->name, 0, 100),
        ]);
        $lead->record('party_added', Say::t(':user added :name (:role).', ['user' => $request->user()->name, 'name' => $party->name, 'role' => mb_strtolower(LeadParty::ROLES[$party->role])]));

        return back()->with('status', __(':name added to this job.', ['name' => $party->name]));
    }

    public function destroy(Request $request, Lead $lead, LeadParty $party): RedirectResponse
    {
        abort_unless($party->lead_id === $lead->id, 404);
        $name = $party->name;
        $party->delete();
        $lead->record('party_removed', Say::t(':user removed :name from this job.', ['user' => $request->user()->name, 'name' => $name]));

        return back()->with('status', __(':name removed from this job.', ['name' => $name]));
    }

    /** The property the job is at, and who the person who enquired is (tenant, landlord ...). */
    public function property(Request $request, Lead $lead): RedirectResponse
    {
        if ($lead->erased_at !== null) {
            return back()->with('error', __('Personal data was erased for this person, so nothing can be changed.'));
        }
        $data = $request->validateWithBag('property', [
            'property_address' => ['nullable', 'string', 'max:200', 'regex:/^[^<>{}\[\]\\\\]*$/u'],
            'enquirer_role' => ['nullable', Rule::in(array_keys(LeadParty::ROLES))],
        ], [
            'property_address.max' => __('An address can be at most 200 characters.'),
            'property_address.regex' => __('An address cannot contain < > { } [ ] or \\.'),
            'enquirer_role.in' => __('Choose who this person is.'),
        ]);
        $address = filled($data['property_address'] ?? null) ? preg_replace('/\s+/u', ' ', trim($data['property_address'])) : null;
        $role = $data['enquirer_role'] ?? null ?: null;
        if ($address === $lead->property_address && $role === $lead->enquirer_role) {
            return back()->with('status', __('Nothing changed.'));
        }
        $lead->forceFill(['property_address' => $address, 'enquirer_role' => $role])->save();
        $lead->record('property_updated', Say::t(':user updated the property details.', ['user' => $request->user()->name]));

        return back()->with('status', __('Property details saved.'));
    }
}
