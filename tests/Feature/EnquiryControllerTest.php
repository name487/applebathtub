<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnquiryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_is_saved_for_the_admin_panel(): void
    {
        $this->postJson('/enquiries', [
            'type' => 'contact',
            'fields' => ['Name' => 'Ravi', 'Phone' => '9876500000', 'Email' => 'ravi@example.com', 'Message' => 'Need a quote'],
        ])->assertCreated();

        $enquiry = Enquiry::sole();
        $this->assertSame('Ravi', $enquiry->name);
        $this->assertSame('9876500000', $enquiry->phone);
        $this->assertSame('Need a quote', $enquiry->fields['Message']);
        $this->assertSame('new', $enquiry->status);
    }

    public function test_rejects_an_unknown_enquiry_type_with_422(): void
    {
        $this->postJson('/enquiries', ['type' => 'spam', 'fields' => ['Name' => 'x']])->assertUnprocessable();

        $this->assertDatabaseCount('enquiries', 0);
    }
}
