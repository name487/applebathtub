<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Company details and home page text shown on the website.
 */
class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', [
            'site' => config('shop.site'),
            'home' => config('shop.home'),
            'adminEmail' => config('shop.admin_email'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site.brand' => ['required', 'string', 'max:60'],
            'site.company' => ['required', 'string', 'max:120'],
            'site.email' => ['required', 'email', 'max:100'],
            'site.phone' => ['nullable', 'string', 'regex:/^\+?[0-9 \-]{8,20}$/'],
            'site.whatsapp' => ['nullable', 'regex:/^[0-9]{10,15}$/'],
            'site.salesOffice' => ['nullable', 'string', 'max:300'],
            'site.regdOffice' => ['nullable', 'string', 'max:300'],
            'site.social.facebook' => ['nullable', 'url:https', 'max:255'],
            'site.social.instagram' => ['nullable', 'url:https', 'max:255'],
            'site.social.youtube' => ['nullable', 'url:https', 'max:255'],
            'admin_email' => ['required', 'email', 'max:100'],
            'home.trust' => ['array', 'size:4'],
            'home.trust.*.value' => ['nullable', 'string', 'max:30'],
            'home.trust.*.label' => ['nullable', 'string', 'max:60'],
            'home.about_title' => ['required', 'string', 'max:120'],
            'home.about_text' => ['required', 'string', 'max:3000'],
            'home.categories_title' => ['required', 'string', 'max:80'],
            'home.featured_title' => ['required', 'string', 'max:80'],
            'home.featured_text' => ['nullable', 'string', 'max:300'],
            'home.cta_title' => ['required', 'string', 'max:120'],
            'home.cta_text' => ['nullable', 'string', 'max:300'],
            'home.features_title' => ['required', 'string', 'max:80'],
            'home.features' => ['array', 'size:4'],
            'home.features.*.title' => ['nullable', 'string', 'max:60'],
            'home.features.*.text' => ['nullable', 'string', 'max:300'],
            'home.bulk_title' => ['required', 'string', 'max:120'],
            'home.bulk_text' => ['nullable', 'string', 'max:500'],
        ], [
            'site.whatsapp.regex' => 'Enter the WhatsApp number with country code and digits only, e.g. 919876543210.',
            'site.phone.regex' => 'Enter a valid phone number.',
        ]);

        $site = $validated['site'];
        $home = $validated['home'];

        Setting::store([
            'admin_email' => $validated['admin_email'],
            'site.brand' => $site['brand'],
            'site.company' => $site['company'],
            'site.email' => $site['email'],
            'site.phone' => (string) ($site['phone'] ?? ''),
            'site.whatsapp' => (string) ($site['whatsapp'] ?? ''),
            'site.salesOffice' => (string) ($site['salesOffice'] ?? ''),
            'site.regdOffice' => (string) ($site['regdOffice'] ?? ''),
            'site.social' => [
                'facebook' => (string) ($site['social']['facebook'] ?? ''),
                'instagram' => (string) ($site['social']['instagram'] ?? ''),
                'youtube' => (string) ($site['social']['youtube'] ?? ''),
            ],
            'home.trust' => array_map(fn (array $item) => ['value' => (string) ($item['value'] ?? ''), 'label' => (string) ($item['label'] ?? '')], array_values($home['trust'] ?? [])),
            'home.about_title' => $home['about_title'],
            'home.about_text' => $home['about_text'],
            'home.categories_title' => $home['categories_title'],
            'home.featured_title' => $home['featured_title'],
            'home.featured_text' => (string) ($home['featured_text'] ?? ''),
            'home.cta_title' => $home['cta_title'],
            'home.cta_text' => (string) ($home['cta_text'] ?? ''),
            'home.features_title' => $home['features_title'],
            'home.features' => array_map(fn (array $item) => ['title' => (string) ($item['title'] ?? ''), 'text' => (string) ($item['text'] ?? '')], array_values($home['features'] ?? [])),
            'home.bulk_title' => $home['bulk_title'],
            'home.bulk_text' => (string) ($home['bulk_text'] ?? ''),
        ]);

        return back()->with('status', 'Settings saved. The website now shows the new details.');
    }
}
