<?php

namespace Database\Seeders;

use App\Models\ScholarshipApplication;
use Illuminate\Database\Seeder;

class ScholarshipApplicationSeeder extends Seeder
{
    /**
     * Seed the scholarship_applications table with 6 sample records.
     */
    public function run(): void
    {
        $applications = [
            [
                'applicant_name' => 'Maria Clara Santos',
                'scholarship_name' => 'CHED Tulong Dunong Program',
                'provider' => 'Commission on Higher Education (CHED)',
                'amount' => 15000.00,
                'deadline' => '2026-06-15',
                'status' => 'Approved',
                'notes' => 'Certificate of Registration, grades, and barangay indigency verified. Grant release scheduled for next semester.',
            ],
            [
                'applicant_name' => 'Juan Miguel Reyes',
                'scholarship_name' => 'DOST-SEI Undergraduate Scholarship',
                'provider' => 'Department of Science and Technology (DOST)',
                'amount' => 40000.00,
                'deadline' => '2026-07-30',
                'status' => 'Under Review',
                'notes' => 'Passed qualifying exam. Waiting for final document validation from the regional DOST office.',
            ],
            [
                'applicant_name' => 'Angela Mae Villanueva',
                'scholarship_name' => 'LGU Academic Merit Grant',
                'provider' => 'Municipality of Pinamalayan LGU',
                'amount' => 10000.00,
                'deadline' => '2026-08-10',
                'status' => 'Submitted',
                'notes' => 'Submitted transcript of records and recommendation letter from the BSIT department head.',
            ],
            [
                'applicant_name' => 'Mark Anthony Mendoza',
                'scholarship_name' => 'SM Foundation College Scholarship',
                'provider' => 'SM Foundation Inc.',
                'amount' => 50000.00,
                'deadline' => '2026-09-05',
                'status' => 'Draft',
                'notes' => 'Still gathering updated parents ITR and preparing the personal statement essay.',
            ],
            [
                'applicant_name' => 'Patricia Ann Bautista',
                'scholarship_name' => 'Metrobank Foundation Grant',
                'provider' => 'Metrobank Foundation',
                'amount' => 35000.00,
                'deadline' => '2026-05-20',
                'status' => 'Rejected',
                'notes' => 'Slot quota reached for the current academic year; eligible to reapply next semester.',
            ],
            [
                'applicant_name' => 'Joshua Karl Navarro',
                'scholarship_name' => 'Aboitiz Future Leaders Program',
                'provider' => 'Aboitiz Foundation',
                'amount' => 45000.00,
                'deadline' => '2026-10-01',
                'status' => 'Approved',
                'notes' => 'Completed panel interview. Full tuition coverage and monthly stipend confirmed.',
            ],
        ];

        foreach ($applications as $application) {
            ScholarshipApplication::create($application);
        }
    }
}
