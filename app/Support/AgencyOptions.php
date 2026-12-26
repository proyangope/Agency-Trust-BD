<?php

namespace App\Support;

final class AgencyOptions
{
    /**
     * @return list<string>
     */
    public static function countries(): array
    {
        return [
            'UK',
            'Canada',
            'USA',
            'Australia',
            'Germany',
            'Malaysia',
            'Saudi Arabia',
            'UAE',
            'Qatar',
            'Romania',
            'Maldives',
            'Kuwait',
            'Oman',
            'Singapore',
            'Italy',
            'Japan',
        ];
    }

    /**
     * @return list<array{name: string, tag: string, subtitle: string}>
     */
    public static function topDestinations(): array
    {
        return [
            ['name' => 'UK', 'tag' => 'Study Abroad', 'subtitle' => 'Russell Group & Top Universities'],
            ['name' => 'Canada', 'tag' => 'Study & PR', 'subtitle' => 'Co-op Degrees & Diplomas'],
            ['name' => 'USA', 'tag' => 'Study Abroad', 'subtitle' => 'STEM & Scholarship Tracks'],
            ['name' => 'Australia', 'tag' => 'Study Abroad', 'subtitle' => 'Post-Study Work Pathways'],
            ['name' => 'Saudi Arabia', 'tag' => 'Work Permit', 'subtitle' => 'BMET Verified Skilled Jobs'],
            ['name' => 'UAE', 'tag' => 'Work & Visit', 'subtitle' => 'Hospitality, Driving & Tech'],
            ['name' => 'Qatar', 'tag' => 'Work Permit', 'subtitle' => 'Construction & Engineering'],
            ['name' => 'Romania', 'tag' => 'Work Permit', 'subtitle' => 'European Work Visas'],
        ];
    }

    /**
     * @return list<string>
     */
    public static function services(): array
    {
        return [
            'Study Abroad',
            'Work Permit',
            'Tourist Visa',
        ];
    }

    /**
     * @return list<string>
     */
    public static function cities(): array
    {
        return [
            'Dhaka',
            'Chattogram',
            'Sylhet',
            'Rajshahi',
            'Khulna',
            'Cumilla',
            'Barishal',
            'Rangpur',
            'Mymensingh',
        ];
    }

    /**
     * @return list<string>
     */
    public static function jobSkills(): array
    {
        return [
            'Driver',
            'Construction',
            'Electrician',
            'Chef/Hospitality',
            'Factory Worker',
            'General Worker',
        ];
    }

    /**
     * @return list<string>
     */
    public static function workerExperiences(): array
    {
        return [
            'Fresher',
            '1–2 Years',
            '3+ Years',
        ];
    }

    /**
     * @return list<string>
     */
    public static function workerPassportStatuses(): array
    {
        return [
            'Ready',
            'Applied',
            'No Passport',
        ];
    }

    /**
     * @return list<string>
     */
    public static function studentFundingOptions(): array
    {
        return [
            'Self-Funded',
            'Looking for Scholarship',
        ];
    }

    /**
     * @return list<string>
     */
    public static function studentDegrees(): array
    {
        return [
            'HSC',
            "Bachelor's",
            "Master's",
        ];
    }

    /**
     * @return list<string>
     */
    public static function englishTests(): array
    {
        return [
            'IELTS',
            'PTE',
            'TOEFL',
            'None',
        ];
    }

    /**
     * @return list<string>
     */
    public static function moiStatuses(): array
    {
        return [
            'Have MOI',
            'Planning to Take',
            'Not Applicable',
        ];
    }

    /**
     * @return list<string>
     */
    public static function studyGaps(): array
    {
        return [
            'No Gap',
            '1 Year',
            '2 Years',
            '3+ Years',
        ];
    }

    /**
     * @return list<string>
     */
    public static function occupations(): array
    {
        return [
            'Student',
            'Employed',
            'Unemployed',
        ];
    }

    /**
     * @return list<string>
     */
    public static function studentPassportStatuses(): array
    {
        return [
            'Have Passport',
            'Applied',
            'No Passport',
        ];
    }

    /**
     * @return list<string>
     */
    public static function touristPurposes(): array
    {
        return [
            'Tourism / Sightseeing',
            'Family / Friends Visit',
            'Medical Tourism',
            'Business / Conference',
        ];
    }

    /**
     * @return list<string>
     */
    public static function touristPassportStatuses(): array
    {
        return [
            'Ready',
            'Applied',
            'No Passport',
        ];
    }
}
