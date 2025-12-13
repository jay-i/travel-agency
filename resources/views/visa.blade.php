@extends("frontendlayout.master")
@section("title", "Visa Application")

@section("content")
@php
    $countries = [
        'usa' => 'United States',
        'uk' => 'United Kingdom',
        'canada' => 'Canada',
        'australia' => 'Australia',
        'germany' => 'Germany',
        'france' => 'France',
        'italy' => 'Italy',
        'spain' => 'Spain',
        'china' => 'China',
        'japan' => 'Japan',
    ];

    $passportCountries = [
        'nigeria' => 'Nigeria',
        'ghana' => 'Ghana',
        'south-africa' => 'South Africa',
        'kenya' => 'Kenya',
        'egypt' => 'Egypt',
    ];
@endphp

<!-- ============================ About Title ================================== -->
<section class="bg-cover position-relative" style="background:url(frontend/assets/img/bg.jpg)no-repeat;" data-overlay="5">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-xl-7 col-lg-9 col-md-12">
                <div class="fpc-capstion text-center my-4">
                    <div class="fpc-captions">
                        <h1 class="xl-heading text-light">Travel Visa Assistance Program</h1>
                        <p class="text-light">
                            Kinqins visa team is made up of specialized and seasoned experts in visa processing. Our process includes profiling, helping you complete your visa application forms, 
                            vetting documents, getting appointment dates, and conducting pre-interview sessions where applicable.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="fpc-banner"></div>
</section>
<!-- ============================ About Title ================================== -->

<div class="tb-visa-container">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <div class="tb-content-section">
        <div class="tb-info-section">
            <h2 class="tb-section-title">Why Kinqins?</h2>
            <p class="tb-info-text">Passengers details must be entered as it appears on the passport or ID.</p>
            
            <div class="tb-contact-info">
                <h3 class="tb-contact-title">Contact Our Visa Consultants</h3>
                <p class="tb-contact-subtitle">For all your Travel visa related questions</p>
                <div class="tb-contact-details">
                    <div class="tb-contact-item">
                        <span class="tb-contact-icon">✉</span> <span>info@kinqins.com</span>
                    </div>
                    <div class="tb-contact-item">
                        <span class="tb-contact-icon">📞</span> <span>+234 915 5556 401</span>
                    </div>
                </div>
            </div>
            
            <p class="tb-disclaimer">We do not encourage immigration defaults and kindly note that issuance of visas is at the discretion of the embassy.</p>
        </div>
        
        <div class="tb-form-section">
            <h2 class="tb-section-title">Get Visa Assistance Now</h2>
            <p class="tb-comfort-text">We're bringing you a new level of comfort.</p>
            
            <form method="POST" action="{{ route('visa.store') }}" id="tb-visaForm" class="tb-visa-form" enctype="multipart/form-data">
                @csrf
                
                <div class="tb-form-group">
                    <label for="tb-firstName" class="tb-form-label">FIRST NAME *</label>
                    <input type="text" id="tb-firstName" name="first_name" class="tb-form-input" value="{{ old('first_name') }}" required>
                </div>
                
                <div class="tb-form-group">
                    <label for="tb-lastName" class="tb-form-label">LAST NAME *</label>
                    <input type="text" id="tb-lastName" name="last_name" class="tb-form-input" value="{{ old('last_name') }}" required>
                </div>
                
                <div class="tb-form-row">
                    <div class="tb-form-group">
                        <label for="tb-email" class="tb-form-label">EMAIL *</label>
                        <input type="email" id="tb-email" name="email" class="tb-form-input" value="{{ old('email') }}" required>
                    </div>
                    
                    <div class="tb-form-group">
                        <label for="tb-phone" class="tb-form-label">PHONE *</label>
                        <input type="tel" id="tb-phone" name="phone" class="tb-form-input" value="{{ old('phone') }}" required>
                    </div>
                </div>
                
                <div class="tb-form-row">
                    <div class="tb-form-group">
                        <label for="tb-departureDate" class="tb-form-label">DEPARTURE DATE *</label>
                        <input type="date" id="tb-departureDate" name="departure_date" class="tb-form-input" value="{{ old('departure_date') }}" required>
                    </div>
                    
                    <div class="tb-form-group">
                        <label for="tb-returnDate" class="tb-form-label">RETURN DATE *</label>
                        <input type="date" id="tb-returnDate" name="return_date" class="tb-form-input" value="{{ old('return_date') }}" required>
                    </div>
                </div>
                
                <div class="tb-form-row">
                    <div class="tb-form-group">
                        <label for="tb-destinationCountry" class="tb-form-label">DESTINATION COUNTRY *</label>
                        <select id="tb-destinationCountry" name="destination_country" class="tb-form-select" required>
                            <option value="">Select Country</option>
                            @foreach($countries as $key => $country)
                                <option value="{{ $key }}" {{ old('destination_country') == $key ? 'selected' : '' }}>{{ $country }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="tb-form-group">
                        <label for="tb-passportCountry" class="tb-form-label">PASSPORT COUNTRY *</label>
                        <select id="tb-passportCountry" name="passport_country" class="tb-form-select" required>
                            <option value="">Select Country</option>
                            @foreach($passportCountries as $key => $country)
                                <option value="{{ $key }}" {{ old('passport_country') == $key ? 'selected' : '' }}>{{ $country }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="tb-form-group">
                    <label for="tb-passportNumber" class="tb-form-label">PASSPORT NUMBER *</label>
                    <input type="text" id="tb-passportNumber" name="passport_number" class="tb-form-input" value="{{ old('passport_number') }}" required>
                </div>
                
                <div class="tb-form-group">
                    <label class="tb-form-label">UPLOAD PASSPORT *</label>
                    <div class="tb-file-upload">
                        <button type="button" class="tb-file-upload-btn">Choose File</button>
                        <input type="file" id="tb-passportUpload" name="passport_upload" class="tb-file-input" required accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <small class="tb-file-hint">Accepted formats: PDF, JPG, PNG (Max size: 5MB)</small>
                </div>
                
                <div class="tb-form-group">
                    <label for="tb-message" class="tb-form-label">MESSAGE</label>
                    <textarea id="tb-message" name="message" rows="4" class="tb-form-textarea" placeholder="Any additional information...">{{ old('message') }}</textarea>
                </div>
                
                <div class="tb-checkbox-group">
                    <input type="checkbox" id="tb-terms" name="terms" class="tb-checkbox-input" required {{ old('terms') ? 'checked' : '' }}>
                    <label for="tb-terms" class="tb-checkbox-label">By proceeding, I acknowledge that I have read and agreed to Kinqins' Flight booking terms & conditions</label>
                </div>
                
                <button type="submit" class="tb-submit-btn">Submit Application</button>
            </form>
        </div>
    </div>
</div>

<style>
    /* Your existing CSS styles */
    .tb-visa-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 4px;
        font-weight: 500;
    }
    
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .alert-danger ul {
        margin: 0;
        padding-left: 20px;
    }
    
    .tb-content-section {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        margin-bottom: 40px;
    }
    
    .tb-info-section {
        flex: 1;
        min-width: 300px;
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    
    .tb-form-section {
        flex: 2;
        min-width: 300px;
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    
    .tb-section-title {
        color: #1a6fc4;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
        font-size: 1.5rem;
        font-weight: 600;
    }
    
    .tb-comfort-text {
        margin-bottom: 20px;
        color: #666;
    }
    
    .tb-info-text {
        margin-bottom: 15px;
        color: #555;
    }
    
    .tb-form-group {
        margin-bottom: 20px;
    }
    
    .tb-form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #444;
        font-size: 0.9rem;
    }
    
    .tb-form-input,
    .tb-form-select,
    .tb-form-textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 1rem;
        transition: border 0.3s;
        background-color: #fff;
    }
    
    .tb-form-input:focus,
    .tb-form-select:focus,
    .tb-form-textarea:focus {
        border-color: #1a6fc4;
        outline: none;
        box-shadow: 0 0 0 2px rgba(26, 111, 196, 0.1);
    }
    
    .tb-form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .tb-form-row .tb-form-group {
        flex: 1;
        min-width: 200px;
    }
    
    .tb-file-upload {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }
    
    .tb-file-upload-btn {
        background: #f8f9fa;
        border: 1px dashed #ccc;
        color: #666;
        padding: 12px 20px;
        border-radius: 4px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        transition: all 0.3s;
    }
    
    .tb-file-upload-btn:hover {
        background: #e9ecef;
        border-color: #1a6fc4;
    }
    
    .tb-file-input {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }
    
    .tb-file-hint {
        color: #666;
        font-size: 0.85rem;
        margin-top: 5px;
        display: block;
    }
    
    .tb-checkbox-group {
        display: flex;
        align-items: flex-start;
        margin: 25px 0;
    }
    
    .tb-checkbox-input {
        margin-right: 10px;
        margin-top: 3px;
    }
    
    .tb-checkbox-label {
        font-weight: normal;
        margin-bottom: 0;
        color: #555;
        line-height: 1.4;
    }
    
    .tb-submit-btn {
        background: #1a6fc4;
        color: white;
        border: none;
        padding: 14px 30px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 4px;
        cursor: pointer;
        transition: background 0.3s;
        width: 100%;
    }
    
    .tb-submit-btn:hover {
        background: #0d4d8b;
    }
    
    .tb-contact-info {
        background: #e8f4ff;
        padding: 20px;
        border-radius: 8px;
        margin-top: 30px;
    }
    
    .tb-contact-title {
        color: #1a6fc4;
        margin-bottom: 15px;
        font-size: 1.2rem;
    }
    
    .tb-contact-subtitle {
        margin-bottom: 15px;
        color: #555;
    }
    
    .tb-contact-details {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .tb-contact-item {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }
    
    .tb-contact-icon {
        margin-right: 10px;
        color: #1a6fc4;
    }
    
    .tb-disclaimer {
        font-size: 0.9rem;
        color: #666;
        margin-top: 20px;
        font-style: italic;
        line-height: 1.4;
    }
    
    @media (max-width: 768px) {
        .tb-content-section {
            flex-direction: column;
        }
        
        .tb-form-row {
            flex-direction: column;
            gap: 0;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const visaForm = document.getElementById('tb-visaForm');
        
        if (visaForm) {
            // Set today's date as the minimum for date inputs
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tb-departureDate').min = today;
            document.getElementById('tb-returnDate').min = today;
            
            // Update file upload button text when a file is selected
            document.getElementById('tb-passportUpload').addEventListener('change', function() {
                const fileName = this.files[0] ? this.files[0].name : 'Choose File';
                document.querySelector('.tb-file-upload-btn').textContent = fileName;
            });
            
            // Validate return date is after departure date
            const departureDateInput = document.getElementById('tb-departureDate');
            const returnDateInput = document.getElementById('tb-returnDate');
            
            departureDateInput.addEventListener('change', function() {
                returnDateInput.min = this.value;
            });
        }
    });
</script>
@endsection