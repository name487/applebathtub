<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EnquiryController extends Controller
{
    /**
     * Save a contact, customisation or product enquiry so it shows in the admin panel.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:contact,customize,product'],
            'fields' => ['required', 'array', 'max:30'],
            'fields.*' => ['nullable', 'string', 'max:2000'],
        ]);

        $fields = collect($validated['fields'])
            ->mapWithKeys(fn (?string $value, string $key) => [Str::limit($key, 60, '') => trim((string) $value)])
            ->filter()
            ->all();

        $find = fn (string $name, int $limit): ?string => Str::limit(
            (string) collect($fields)->first(fn (string $value, string $key) => Str::lower($key) === $name), $limit, ''
        ) ?: null;

        Enquiry::create([
            'type' => $validated['type'],
            'name' => $find('name', 255),
            'email' => $find('email', 255),
            'phone' => $find('phone', 20),
            'fields' => $fields,
        ]);

        return response()->json(['saved' => true], 201);
    }
}
