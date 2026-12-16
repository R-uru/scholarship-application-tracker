<?php

namespace Tests\Feature;

use App\Models\ScholarshipApplication;
use App\Models\User;
use Database\Seeders\ScholarshipApplicationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScholarshipApplicationCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_root_redirects_to_scholarships_index_and_displays_seeded_records(): void
    {
        $this->seed(ScholarshipApplicationSeeder::class);

        $this->get('/')
            ->assertRedirect(route('scholarships.index'));

        $response = $this->get(route('scholarships.index'));

        $response->assertStatus(200)
            ->assertSee('Scholarship Applications')
            ->assertSee('Maria Clara Santos')
            ->assertSee('CHED Tulong Dunong Program')
            ->assertSee('Aboitiz Future Leaders Program');

        $this->assertDatabaseCount('scholarship_applications', 6);
    }

    public function test_store_validates_invalid_input_and_persists_valid_record(): void
    {
        $this->get(route('scholarships.create'))
            ->assertStatus(200)
            ->assertSee('Add Scholarship Application');

        $invalidResponse = $this->from(route('scholarships.create'))
            ->post(route('scholarships.store'), [
                'applicant_name' => '',
                'scholarship_name' => '',
                'provider' => '',
                'amount' => -50,
                'deadline' => 'not-a-date',
                'status' => 'InvalidStatus',
            ]);

        $invalidResponse->assertRedirect(route('scholarships.create'))
            ->assertSessionHasErrors([
                'applicant_name',
                'scholarship_name',
                'provider',
                'amount',
                'deadline',
                'status',
            ]);

        $this->assertDatabaseCount('scholarship_applications', 0);

        $validPayload = [
            'applicant_name' => 'Carlo Miguel Torres',
            'scholarship_name' => 'Provincial Academic Excellence Grant',
            'provider' => 'Provincial Government of Oriental Mindoro',
            'amount' => 25000.50,
            'deadline' => '2026-11-15',
            'status' => 'Submitted',
            'notes' => 'Submitted complete grades and enrollment form.',
        ];

        $this->post(route('scholarships.store'), $validPayload)
            ->assertRedirect(route('scholarships.index'))
            ->assertSessionHas('success', 'Scholarship application added successfully.');

        $this->assertDatabaseHas('scholarship_applications', [
            'applicant_name' => 'Carlo Miguel Torres',
            'scholarship_name' => 'Provincial Academic Excellence Grant',
            'provider' => 'Provincial Government of Oriental Mindoro',
            'status' => 'Submitted',
        ]);
    }

    public function test_show_displays_individual_record_details(): void
    {
        $application = ScholarshipApplication::create([
            'applicant_name' => 'Elena Rose Cruz',
            'scholarship_name' => 'DOST Merit Scholarship',
            'provider' => 'DOST-SEI',
            'amount' => 42000.00,
            'deadline' => '2026-08-20',
            'status' => 'Under Review',
            'notes' => 'Interview scheduled next week.',
        ]);

        $this->get(route('scholarships.show', $application))
            ->assertStatus(200)
            ->assertSee('Elena Rose Cruz')
            ->assertSee('DOST Merit Scholarship')
            ->assertSee('DOST-SEI')
            ->assertSee('42,000.00')
            ->assertSee('August 20, 2026')
            ->assertSee('Interview scheduled next week.');
    }

    public function test_update_validates_bad_input_and_updates_record(): void
    {
        $application = ScholarshipApplication::create([
            'applicant_name' => 'Rafael Lim',
            'scholarship_name' => 'City Youth Scholarship',
            'provider' => 'Local Government Unit',
            'amount' => 12000.00,
            'deadline' => '2026-09-01',
            'status' => 'Draft',
            'notes' => 'Initial draft.',
        ]);

        $this->get(route('scholarships.edit', $application))
            ->assertStatus(200)
            ->assertSee('Edit Scholarship Application')
            ->assertSee('Rafael Lim');

        $this->from(route('scholarships.edit', $application))
            ->put(route('scholarships.update', $application), [
                'applicant_name' => '',
                'scholarship_name' => 'City Youth Scholarship',
                'provider' => 'Local Government Unit',
                'amount' => 'invalid',
                'deadline' => '2026-09-01',
                'status' => 'Unknown',
            ])
            ->assertRedirect(route('scholarships.edit', $application))
            ->assertSessionHasErrors(['applicant_name', 'amount', 'status']);

        $this->put(route('scholarships.update', $application), [
            'applicant_name' => 'Rafael Lim Jr.',
            'scholarship_name' => 'City Youth Scholarship',
            'provider' => 'Local Government Unit',
            'amount' => 18000.00,
            'deadline' => '2026-09-15',
            'status' => 'Approved',
            'notes' => 'Approved after committee review.',
        ])
            ->assertRedirect(route('scholarships.show', $application))
            ->assertSessionHas('success', 'Scholarship application updated successfully.');

        $this->assertDatabaseHas('scholarship_applications', [
            'id' => $application->id,
            'applicant_name' => 'Rafael Lim Jr.',
            'amount' => 18000.00,
            'status' => 'Approved',
        ]);
    }

    public function test_destroy_removes_record_from_database(): void
    {
        $application = ScholarshipApplication::create([
            'applicant_name' => 'Liza Soberano',
            'scholarship_name' => 'Private Tech Grant',
            'provider' => 'Tech Foundation PH',
            'amount' => 30000.00,
            'deadline' => '2026-10-20',
            'status' => 'Submitted',
            'notes' => null,
        ]);

        $this->delete(route('scholarships.destroy', $application))
            ->assertRedirect(route('scholarships.index'))
            ->assertSessionHas('success', 'Scholarship application deleted successfully.');

        $this->assertDatabaseMissing('scholarship_applications', [
            'id' => $application->id,
        ]);
    }

    public function test_quick_status_dropdown_validates_and_updates_status(): void
    {
        $application = ScholarshipApplication::create([
            'applicant_name' => 'Ana Sofia Gomez',
            'scholarship_name' => 'CHED Merit Scholarship',
            'provider' => 'CHED',
            'amount' => 20000.00,
            'deadline' => '2026-11-01',
            'status' => 'Draft',
            'notes' => null,
        ]);

        $this->from(route('scholarships.index'))
            ->patch(route('scholarships.update-status', $application), [
                'status' => 'NotAValidStatus',
            ])
            ->assertRedirect(route('scholarships.index'))
            ->assertSessionHasErrors(['status']);

        $this->from(route('scholarships.index'))
            ->patch(route('scholarships.update-status', $application), [
                'status' => 'Approved',
            ])
            ->assertRedirect(route('scholarships.index'))
            ->assertSessionHas('success', 'Status for Ana Sofia Gomez updated to Approved.');

        $this->assertDatabaseHas('scholarship_applications', [
            'id' => $application->id,
            'status' => 'Approved',
        ]);
    }
}
