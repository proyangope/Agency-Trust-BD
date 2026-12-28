@extends('layouts.app')

@section('title', 'My Profile â€” AgencyTrust BD')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <x-avatar :src="$user->avatar_url" :name="$user->full_name" size="xl" :tone="$user->isWorker() ? 'sky' : 'emerald'" />
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">
                        @if($user->isStudent())
                            Student Study Abroad Profile
                        @elseif($user->isTourist())
                            Tourist &amp; Visit Visa Profile
                        @else
                            Migrant Worker 5-Field Profile
                        @endif
                    </h1>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">
                        Text &amp; numeric details onlyâ€”no passport, transcript, or NID file uploads are required on your profile.
                    </p>
                </div>
            </div>

            <div class="w-full sm:w-56">
                <div class="flex justify-between text-xs font-bold mb-1">
                    <span class="text-slate-600 dark:text-slate-400">Completion</span>
                    <span class="text-emerald-700 dark:text-emerald-400">{{ $completion }}%</span>
                </div>
                <div class="w-full h-2.5 bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-emerald-600 rounded-full" style="width: {{ $completion }}%"></div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('client.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Account Contact Info -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 border-b border-slate-100 dark:border-slate-800 pb-2">Contact Information &amp; Profile Photo</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Full Name *</label>
                        <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required
                            class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Phone Number (for Direct Contact) *</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                            class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2 flex flex-col sm:flex-row sm:items-center gap-4 pt-2 border-t border-slate-100 dark:border-slate-800">
                        <div id="client-avatar-preview-slot" class="shrink-0">
                            <x-avatar :src="$user->avatar_url" :name="$user->full_name" size="lg" :tone="$user->isWorker() ? 'sky' : 'emerald'" />
                        </div>
                        <div class="flex-1">
                            <label for="avatar" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                Profile Photo (Optional â€” JPG/PNG/WEBP, max 2MB)
                            </label>
                            <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp"
                                data-file-preview data-preview-slot="#client-avatar-preview-slot" data-preview-size="h-12 w-12" data-preview-shape="circle"
                                class="w-full text-sm text-slate-600 dark:text-slate-300 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 dark:file:bg-slate-800 dark:file:text-slate-200 file:font-semibold">
                        </div>
                    </div>
                </div>
            </div>

            @if($user->isStudent())
                <!-- 1. Destination Preferences -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 border-b border-slate-100 dark:border-slate-800 pb-2">1. Destination Preferences</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Target Country *</label>
                            <select name="target_country" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country }}" @selected(old('target_country', $studentProfile->target_country) === $country)>{{ $country }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Expected Intake *</label>
                            <input type="text" name="expected_intake" value="{{ old('expected_intake', $studentProfile->expected_intake) }}" required placeholder="e.g., Fall 2026"
                                class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Estimated Budget (BDT) *</label>
                            <input type="number" name="budget" value="{{ old('budget', $studentProfile->budget) }}" required min="100000" placeholder="e.g., 2500000"
                                class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Intended Major / Subject *</label>
                            <input type="text" name="intended_major" value="{{ old('intended_major', $studentProfile->intended_major) }}" required placeholder="e.g., CSE, BBA, Nursing"
                                class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Funding / Scholarship Interest *</label>
                            <select name="funding_interest" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Funding Type</option>
                                @foreach($fundingOptions as $option)
                                    <option value="{{ $option }}" @selected(old('funding_interest', $studentProfile->funding_interest) === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 2. Academic Background -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 border-b border-slate-100 dark:border-slate-800 pb-2">2. Academic Background</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Latest Completed Degree *</label>
                            <select name="latest_degree" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Degree</option>
                                @foreach($degrees as $degree)
                                    <option value="{{ $degree }}" @selected(old('latest_degree', $studentProfile->latest_degree) === $degree)>{{ $degree }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="relative" id="institution-autocomplete">
                            <label for="institution_name_input" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Institution Name *</label>
                            <input type="text" id="institution_name_input" name="institution_name" value="{{ old('institution_name', $studentProfile->institution_name) }}" required
                                autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="institution_suggestions"
                                class="w-full rounded-xl border-slate-300 text-sm">
                            <ul id="institution_suggestions" role="listbox" hidden
                                class="absolute z-30 left-0 right-0 mt-1 max-h-60 overflow-y-auto rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-lg py-1 text-sm"></ul>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">SSC GPA (out of 5.00) *</label>
                            <input type="number" step="0.01" min="1" max="5" name="ssc_gpa" value="{{ old('ssc_gpa', $studentProfile->ssc_gpa) }}" required
                                class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">HSC GPA (out of 5.00) *</label>
                            <input type="number" step="0.01" min="1" max="5" name="hsc_gpa" value="{{ old('hsc_gpa', $studentProfile->hsc_gpa) }}" required
                                class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Honours / CGPA (if applicable)</label>
                            <input type="number" step="0.01" min="1" max="4" name="cgpa" value="{{ old('cgpa', $studentProfile->cgpa) }}"
                                class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Graduation Year</label>
                            <input type="number" min="2000" max="2035" name="graduation_year" value="{{ old('graduation_year', $studentProfile->graduation_year) }}"
                                class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                    </div>
                </div>

                <!-- 3. English Proficiency -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 border-b border-slate-100 dark:border-slate-800 pb-2">3. English Proficiency</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Test Type *</label>
                            <select name="english_test_type" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Test</option>
                                @foreach($englishTests as $test)
                                    <option value="{{ $test }}" @selected(old('english_test_type', $studentProfile->english_test_type) === $test)>{{ $test }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Overall Score</label>
                            <input type="number" step="0.5" min="0" max="120" name="ielts_score" value="{{ old('ielts_score', $studentProfile->ielts_score) }}" placeholder="e.g., 6.5"
                                class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">MOI Status *</label>
                            <select name="moi_status" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Status</option>
                                @foreach($moiStatuses as $moi)
                                    <option value="{{ $moi }}" @selected(old('moi_status', $studentProfile->moi_status) === $moi)>{{ $moi }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 4. General Details -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 border-b border-slate-100 dark:border-slate-800 pb-2">4. General Details</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Study Gap *</label>
                            <select name="study_gap" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Study Gap</option>
                                @foreach($studyGaps as $gap)
                                    <option value="{{ $gap }}" @selected(old('study_gap', $studentProfile->study_gap) === $gap)>{{ $gap }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Current Occupation *</label>
                            <select name="current_occupation" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Occupation</option>
                                @foreach($occupations as $occ)
                                    <option value="{{ $occ }}" @selected(old('current_occupation', $studentProfile->current_occupation) === $occ)>{{ $occ }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Passport Status *</label>
                            <select name="passport_status" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Passport Status</option>
                                @foreach($studentPassportStatuses as $pStatus)
                                    <option value="{{ $pStatus }}" @selected(old('passport_status', $studentProfile->passport_status) === $pStatus)>{{ $pStatus }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Current City / Address *</label>
                            <input type="text" name="current_city" value="{{ old('current_city', $studentProfile->current_city) }}" required placeholder="e.g., Banani, Dhaka"
                                class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Additional Notes</label>
                            <textarea name="additional_notes" rows="3" placeholder="Special preferences or scholarship queries..."
                                class="w-full rounded-xl border-slate-300 text-sm">{{ old('additional_notes', $studentProfile->additional_notes) }}</textarea>
                        </div>
                    </div>
                </div>
            @elseif($user->isTourist())
                <!-- Tourist & Visit Visa Profile -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 border-b border-slate-100 dark:border-slate-800 pb-2">Visit &amp; Travel Visa Details</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Preferred Destination Country *</label>
                            <select name="preferred_country" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country }}" @selected(old('preferred_country', $touristProfile->preferred_country) === $country)>{{ $country }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Planned Travel Month *</label>
                            <input type="text" name="travel_month" value="{{ old('travel_month', $touristProfile->travel_month) }}" required placeholder="e.g., December 2026"
                                class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Trip Purpose *</label>
                            <select name="trip_purpose" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Purpose</option>
                                @foreach($touristPurposes as $purpose)
                                    <option value="{{ $purpose }}" @selected(old('trip_purpose', $touristProfile->trip_purpose) === $purpose)>{{ $purpose }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Estimated Budget (BDT)</label>
                            <input type="number" name="budget" min="20000" max="50000000" value="{{ old('budget', $touristProfile->budget) }}" placeholder="e.g., 250000"
                                class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Passport Status *</label>
                            <select name="passport_status" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Passport Status</option>
                                @foreach($touristPassportStatuses as $pStatus)
                                    <option value="{{ $pStatus }}" @selected(old('passport_status', $touristProfile->passport_status) === $pStatus)>{{ $pStatus }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Additional Travel Notes</label>
                            <textarea name="additional_notes" rows="3" placeholder="Family members traveling, hotel preferences, prior visa history..."
                                class="w-full rounded-xl border-slate-300 text-sm">{{ old('additional_notes', $touristProfile->additional_notes) }}</textarea>
                        </div>
                    </div>
                </div>
            @else
                <!-- Streamlined 5-Field Worker Profile -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 border-b border-slate-100 dark:border-slate-800 pb-2">Overseas Job Seeker Details</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Preferred Country *</label>
                            <select name="preferred_country" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country }}" @selected(old('preferred_country', $workerProfile->preferred_country) === $country)>{{ $country }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Job Skill / Category *</label>
                            <select name="job_skill" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Skill</option>
                                @foreach($jobSkills as $skill)
                                    <option value="{{ $skill }}" @selected(old('job_skill', $workerProfile->job_skill) === $skill)>{{ $skill }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Experience *</label>
                            <select name="experience" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Experience</option>
                                @foreach($workerExperiences as $exp)
                                    <option value="{{ $exp }}" @selected(old('experience', $workerProfile->experience) === $exp)>{{ $exp }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Passport Status *</label>
                            <select name="passport_status" required class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Select Passport Status</option>
                                @foreach($workerPassportStatuses as $pStatus)
                                    <option value="{{ $pStatus }}" @selected(old('passport_status', $workerProfile->passport_status) === $pStatus)>{{ $pStatus }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex justify-end gap-3">
                <a href="{{ route('client.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-sm font-semibold hover:bg-slate-50 dark:hover:bg-slate-800">
                    Back to Dashboard
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow">
                    Save Profile
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var input = document.getElementById('institution_name_input');
    var list = document.getElementById('institution_suggestions');
    if (!input || !list) return;

    var UNIVERSITIES = [
        // Public universities
        'University of Dhaka (DU)', 'Bangladesh University of Engineering and Technology (BUET)', 'University of Rajshahi (RU)',
        'University of Chittagong (CU)', 'Jahangirnagar University (JU)', 'Islamic University, Kushtia (IU)', 'Khulna University (KU)',
        'Bangladesh Agricultural University (BAU)', 'Shahjalal University of Science and Technology (SUST)', 'Jagannath University (JnU)',
        'Jatiya Kabi Kazi Nazrul Islam University (JKKNIU)', 'Chittagong University of Engineering and Technology (CUET)',
        'Khulna University of Engineering and Technology (KUET)', 'Rajshahi University of Engineering and Technology (RUET)',
        'Dhaka University of Engineering and Technology (DUET)', 'Bangladesh University of Textiles (BUTEX)',
        'Bangabandhu Sheikh Mujib Medical University (BSMMU)', 'National University Bangladesh (NU)', 'Bangladesh Open University (BOU)',
        'Islamic University of Technology (IUT)', 'Bangladesh University of Professionals (BUP)',
        'Military Institute of Science and Technology (MIST)', 'Hajee Mohammad Danesh Science and Technology University (HSTU)',
        'Mawlana Bhashani Science and Technology University (MBSTU)', 'Patuakhali Science and Technology University (PSTU)',
        'Sher-e-Bangla Agricultural University (SAU)', 'Sylhet Agricultural University (SAU)', 'Khulna Agricultural University (KAU)',
        'Chittagong Veterinary and Animal Sciences University (CVASU)', 'Bangabandhu Sheikh Mujibur Rahman Agricultural University (BSMRAU)',
        'Jashore University of Science and Technology (JUST)', 'Pabna University of Science and Technology (PUST)',
        'Noakhali Science and Technology University (NSTU)', 'University of Barishal (BU)', 'Rangamati Science and Technology University (RMSTU)',
        'Comilla University (CoU)', 'Begum Rokeya University, Rangpur (BRUR)',
        'Bangabandhu Sheikh Mujibur Rahman Science and Technology University (BSMRSTU)',
        'Bangabandhu Sheikh Mujibur Rahman Maritime University (BSMRMU)',
        'Bangamata Sheikh Fojilatunnesa Mujib Science and Technology University (BSFMSTU)',
        'Rajshahi Science and Technology University (RSTU)', 'Bangladesh Army University of Engineering and Technology (BAUET)',
        'Bangladesh Army University of Science and Technology (BAUST)', 'Bangladesh Army International University of Science and Technology (BAIUST)',
        'Islamic Arabic University (IAU)', 'Aviation and Aerospace University, Bangladesh (BAAU)',
        // Private universities
        'North South University (NSU)', 'BRAC University (BRACU)', 'Independent University, Bangladesh (IUB)',
        'American International University-Bangladesh (AIUB)', 'East West University (EWU)', 'United International University (UIU)',
        'Ahsanullah University of Science and Technology (AUST)', 'Daffodil International University (DIU)', 'Stamford University Bangladesh (SUB)',
        'University of Liberal Arts Bangladesh (ULAB)', 'BGC Trust University Bangladesh (BGCTUB)', 'Southeast University (SEU)',
        'Northern University Bangladesh (NUB)', 'Eastern University (EU)', 'Dhaka International University (DIU)', 'Uttara University (UU)',
        'Green University of Bangladesh (GUB)', 'Bangladesh University (BU)', 'Prime University (PU)', 'Premier University, Chittagong (PUC)',
        'University of Asia Pacific (UAP)', 'Metropolitan University, Sylhet (MU)', 'Leading University (LU)', 'Sylhet International University (SIU)',
        'Presidency University (PU)', 'Atish Dipankar University of Science and Technology (ADUST)', 'Victoria University of Bangladesh (VUB)',
        'University of Development Alternative (UODA)', 'Primeasia University (PAU)', 'Southern University Bangladesh (SUB)',
        'International Islamic University Chittagong (IIUC)', 'Asian University of Bangladesh (AUB)', 'City University (CU)',
        'Canadian University of Bangladesh (CUB)', 'World University of Bangladesh (WUB)', 'Manarat International University (MIU)',
        'Bangladesh University of Business and Technology (BUBT)', 'Royal University of Dhaka (RUD)', 'Gono Bishwabidyalay (GB)',
        'Shanto-Mariam University of Creative Technology (SMUCT)', 'State University of Bangladesh (SUB)',
        'University of Information Technology and Sciences (UITS)', 'Central Women\'s University (CWU)', 'Sonargaon University (SU)',
        'Fareast International University (FIU)', 'European University of Bangladesh (EUB)', 'IBAIS University (IBAIS)',
        'Hamdard University Bangladesh (HUB)', 'Notre Dame University Bangladesh (NDUB)', 'North East University Bangladesh (NEUB)',
        'North Western University, Khulna (NWU)', 'Port City International University (PCIU)', 'Varendra University (VU)',
        'Pundra University of Science and Technology (PUST)', 'Z.H. Sikder University of Science and Technology (ZHSUST)',
        'Britannia University (BU)', 'University of South Asia (UNISA)', 'Ranada Prasad Shaha University (RPSU)',
        'Cox\'s Bazar International University (CBIU)', 'Chittagong Independent University (CIU)', 'East Delta University (EDU)',
        'Feni University (FU)', 'Khwaja Yunus Ali University (KYAU)', 'Anwer Khan Modern University (AKMU)', 'German University Bangladesh (GUB)',
        'Global University Bangladesh (GUB)', 'Time University, Bangladesh (TUB)', 'Southern University Bangladesh (SUB)',
        'Northern University of Business and Technology Khulna (NUBTK)', 'Exim Bank Agricultural University Bangladesh (EBAUB)',
        'First Capital University of Bangladesh (FCUB)', 'Sheikh Fazilatunnesa Mujib University (SFMU)', 'Rabindra Maitree University (RMU)',
        'Ishakha International University (IIU)', 'Bangladesh Islamic University (BIU)',
        'International University of Business Agriculture and Technology (IUBAT)'
    ];

    var MAX_RESULTS = 8;
    var active = -1;
    var current = [];

    function abbr(name) {
        var m = name.match(/\(([^)]+)\)\s*$/);
        return m ? m[1].toLowerCase() : '';
    }

    function score(name, q) {
        var n = name.toLowerCase();
        var a = abbr(name);
        if (a === q) return 0;
        if (a.indexOf(q) === 0) return 1;
        if (n.indexOf(q) === 0) return 2;
        if (n.indexOf(' ' + q) !== -1) return 3;
        if (n.indexOf(q) !== -1 || a.indexOf(q) !== -1) return 4;
        return -1;
    }

    function search(raw) {
        var q = raw.trim().toLowerCase();
        if (!q) return [];
        var seen = {};
        return UNIVERSITIES.map(function (name, i) { return { name: name, s: score(name, q), i: i }; })
            .filter(function (r) { if (r.s < 0 || seen[r.name]) return false; seen[r.name] = true; return true; })
            .sort(function (x, y) { return x.s - y.s || x.i - y.i; })
            .slice(0, MAX_RESULTS)
            .map(function (r) { return r.name; });
    }

    function close() {
        list.hidden = true;
        list.innerHTML = '';
        input.setAttribute('aria-expanded', 'false');
        input.removeAttribute('aria-activedescendant');
        active = -1;
        current = [];
    }

    function highlight() {
        Array.prototype.forEach.call(list.children, function (li, i) {
            var on = i === active;
            li.setAttribute('aria-selected', on ? 'true' : 'false');
            li.classList.toggle('bg-emerald-50', on);
            li.classList.toggle('dark:bg-emerald-900/30', on);
            if (on) {
                input.setAttribute('aria-activedescendant', li.id);
                li.scrollIntoView({ block: 'nearest' });
            }
        });
    }

    function choose(name) {
        input.value = name;
        close();
        input.focus();
    }

    function render() {
        current = search(input.value);
        list.innerHTML = '';
        active = -1;
        if (!current.length) { close(); return; }
        current.forEach(function (name, i) {
            var li = document.createElement('li');
            li.id = 'institution_option_' + i;
            li.setAttribute('role', 'option');
            li.setAttribute('aria-selected', 'false');
            li.className = 'px-3 py-2 cursor-pointer text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-emerald-900/30';
            li.textContent = name;
            li.addEventListener('mousedown', function (e) { e.preventDefault(); choose(name); });
            list.appendChild(li);
        });
        list.hidden = false;
        input.setAttribute('aria-expanded', 'true');
    }

    input.addEventListener('input', function (e) {
        render();
    });

    input.addEventListener('keydown', function (e) {
        if (list.hidden) {
            if (e.key === 'ArrowDown' && input.value.trim()) { render(); e.preventDefault(); }
            return;
        }
        if (e.key === 'ArrowDown') { active = (active + 1) % current.length; highlight(); e.preventDefault(); }
        else if (e.key === 'ArrowUp') { active = (active - 1 + current.length) % current.length; highlight(); e.preventDefault(); }
        else if (e.key === 'Enter') { if (active >= 0) { e.preventDefault(); choose(current[active]); } }
        else if (e.key === 'Escape') { close(); }
        else if (e.key === 'Tab') { close(); }
    });

    input.addEventListener('blur', function () { setTimeout(close, 100); });
    document.addEventListener('click', function (e) {
        if (!document.getElementById('institution-autocomplete').contains(e.target)) close();
    });
})();
</script>
@endpush
