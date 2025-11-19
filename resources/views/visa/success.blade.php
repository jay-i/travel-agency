{{-- resources/views/visa/success.blade.php --}}
@extends("frontendlayout.master")
@section("title", "Application Submitted")

@section("content")
<div class="tb-visa-container">
    <div class="tb-success-section">
        <div class="tb-success-icon">✓</div>
        <h1 class="tb-success-title">Application Submitted Successfully!</h1>
        <p class="tb-success-message">
            Thank you for submitting your visa application. Our team will review your application and contact you shortly.
        </p>
        
        <div class="tb-application-details">
            <h3>Application Details</h3>
            <div class="tb-detail-row">
                <span class="tb-detail-label">Application Number:</span>
                <span class="tb-detail-value">{{ $application->application_number }}</span>
            </div>
            <div class="tb-detail-row">
                <span class="tb-detail-label">Name:</span>
                <span class="tb-detail-value">{{ $application->full_name }}</span>
            </div>
            <div class="tb-detail-row">
                <span class="tb-detail-label">Destination:</span>
                <span class="tb-detail-value">{{ $application->destination_country }}</span>
            </div>
            <div class="tb-detail-row">
                <span class="tb-detail-label">Departure Date:</span>
                <span class="tb-detail-value">{{ $application->departure_date->format('M d, Y') }}</span>
            </div>
        </div>
        
        <div class="tb-next-steps">
            <h3>What's Next?</h3>
            <ul>
                <li>Our visa team will review your application within 24-48 hours</li>
                <li>We'll contact you if we need any additional information</li>
                <li>You'll receive updates via email</li>
            </ul>
        </div>
        
        <div class="tb-action-buttons">
            <a href="{{ route('visa.application') }}" class="tb-btn tb-btn-primary">Submit Another Application</a>
            <a href="/" class="tb-btn tb-btn-secondary">Return to Homepage</a>
        </div>
    </div>
</div>

<style>
    .tb-success-section {
        text-align: center;
        background: white;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    
    .tb-success-icon {
        font-size: 4rem;
        color: #28a745;
        margin-bottom: 20px;
    }
    
    .tb-success-title {
        color: #1a6fc4;
        margin-bottom: 15px;
    }
    
    .tb-success-message {
        font-size: 1.1rem;
        color: #666;
        margin-bottom: 30px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .tb-application-details {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 8px;
        margin-bottom: 30px;
        text-align: left;
    }
    
    .tb-application-details h3 {
        color: #1a6fc4;
        margin-bottom: 20px;
        text-align: center;
    }
    
    .tb-detail-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #e9ecef;
    }
    
    .tb-detail-row:last-child {
        border-bottom: none;
    }
    
    .tb-detail-label {
        font-weight: 600;
        color: #555;
    }
    
    .tb-detail-value {
        color: #333;
    }
    
    .tb-next-steps {
        margin-bottom: 30px;
        text-align: left;
    }
    
    .tb-next-steps h3 {
        color: #1a6fc4;
        margin-bottom: 15px;
        text-align: center;
    }
    
    .tb-next-steps ul {
        list-style-type: none;
        padding: 0;
    }
    
    .tb-next-steps li {
        padding: 8px 0;
        padding-left: 25px;
        position: relative;
    }
    
    .tb-next-steps li:before {
        content: "✓";
        color: #28a745;
        position: absolute;
        left: 0;
    }
    
    .tb-action-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .tb-btn {
        padding: 12px 25px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .tb-btn-primary {
        background: #1a6fc4;
        color: white;
    }
    
    .tb-btn-primary:hover {
        background: #0d4d8b;
    }
    
    .tb-btn-secondary {
        background: #6c757d;
        color: white;
    }
    
    .tb-btn-secondary:hover {
        background: #545b62;
    }
    
    @media (max-width: 768px) {
        .tb-action-buttons {
            flex-direction: column;
        }
        
        .tb-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endsection