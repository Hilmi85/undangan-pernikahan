<?php

namespace App\Http\Requests;

use App\Models\Invitation;
use App\Support\InvitationThemeRegistry;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveInvitationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        $invitation = $this->route('invitation');
        $uniqueSlug = Rule::unique('invitations', 'slug');

        if ($invitation instanceof Invitation) {
            $uniqueSlug->ignore($invitation);
        }

        return [
            'client_name' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash', $uniqueSlug],
            'bride_name' => ['required', 'string', 'max:255'],
            'groom_name' => ['required', 'string', 'max:255'],
            'bride_father_name' => ['nullable', 'string', 'max:255'],
            'bride_mother_name' => ['nullable', 'string', 'max:255'],
            'groom_father_name' => ['nullable', 'string', 'max:255'],
            'groom_mother_name' => ['nullable', 'string', 'max:255'],
            'welcome_message' => ['nullable', 'string', 'max:10000'],
            'wedding_date' => ['nullable', 'date'],
            'theme_key' => ['required', Rule::in(array_keys(app(InvitationThemeRegistry::class)->implemented()))],
            'sections' => ['sometimes', 'array'],
            'sections.*' => ['string', Rule::in(Invitation::ALLOWED_SECTIONS)],
            'closing_message' => ['nullable', 'string', 'max:10000'],
            'thank_you_message' => ['nullable', 'string', 'max:10000'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:1000'],
            'events' => ['sometimes', 'array:akad,resepsi'],
            'events.akad' => ['sometimes', 'array:title,starts_at,ends_at,venue_name,address,google_maps_url,navigation_url'],
            'events.resepsi' => ['sometimes', 'array:title,starts_at,ends_at,venue_name,address,google_maps_url,navigation_url'],
            'events.*.title' => ['nullable', 'string', 'max:255'],
            'events.*.starts_at' => ['nullable', 'date'],
            'events.*.ends_at' => ['nullable', 'date'],
            'events.*.venue_name' => ['nullable', 'string', 'max:255'],
            'events.*.address' => ['nullable', 'string', 'max:5000'],
            'events.*.google_maps_url' => ['nullable', 'url', 'max:2048'],
            'events.*.navigation_url' => ['nullable', 'url', 'max:2048'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'slug.unique' => 'Slug ini sudah digunakan oleh undangan lain.',
            'events.*.google_maps_url.url' => 'Tautan Google Maps harus berupa URL yang valid.',
            'events.*.navigation_url.url' => 'Tautan navigasi harus berupa URL yang valid.',
        ];
    }
}
