<?php

namespace App\Models;

use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Editable text of an information page (About, Warranty, Product Care, Privacy, Terms).
 */
#[Fillable(['slug', 'title', 'meta_title', 'meta_description', 'body'])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory;

    public const EDITABLE = ['about', 'warranty', 'product-care', 'privacy-policy', 'terms-and-conditions'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
