New enquiry for {{ config('site.name') }}

Name: {{ $submission->full_name ?: '(not given)' }}
Email: {{ $submission->email }}
Phone: {{ $submission->phone }}
Company: {{ $submission->company_name ?: '(not given)' }}
Service: {{ $submission->service }}
Heard about us: {{ $submission->referral_source ?: '(not given)' }}

Project details:
{{ $submission->project_details }}
