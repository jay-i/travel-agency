@extends("frontendlayout.master")
@section("title", "Visa Application")

@section("content")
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
            {{-- <header class="tb-visa-header">
                <div class="tb-header-content">
                    <h1 class="tb-visa-title">Travel Visa Assistance Program</h1>
                    <p class="tb-visa-subtitle">Travelbeta visa team is made up of specialized and seasoned experts in visa processing. Our process includes profiling, helping you complete your visa application forms, vetting documents, getting appointment dates, and conducting pre-interview sessions where applicable.</p>
                </div>
            </header> --}}
            
            <div class="tb-content-section">
                <div class="tb-info-section">
                    <h2 class="tb-section-title">Why Kinqins?</h2>
                    <p class="tb-info-text">Passengers details must be entered as it appears on the passport or ID.</p>
                    
                    <div class="tb-contact-info">
                        <h3 class="tb-contact-title">Contact Our Visa Consultants</h3>
                        <p class="tb-contact-subtitle">For all your Travel visa related questions</p>
                        <div class="tb-contact-details">
                            <div class="tb-contact-item">
                                <span class="tb-contact-icon">✉</span> <span>visa@kinqins.com</span>
                            </div>
                            <div class="tb-contact-item">
                                <span class="tb-contact-icon">📞</span> <span>08179704269</span>
                            </div>
                        </div>
                    </div>
                    
                    <p class="tb-disclaimer">We do not encourage immigration defaults and kindly note that issuance of visas is at the discretion of the embassy.</p>
                </div>
                
                <div class="tb-form-section">
                    <h2 class="tb-section-title">Get Visa Assistance Now</h2>
                    <p class="tb-comfort-text">We're bringing you a new level of comfort.</p>
                    
                    <form id="tb-visaForm" class="tb-visa-form">
                        <div class="tb-form-group">
                            <label for="tb-firstName" class="tb-form-label">FIRST NAME *</label>
                            <input type="text" id="tb-firstName" name="firstName" class="tb-form-input" required>
                        </div>
                        
                        <div class="tb-form-group">
                            <label for="tb-lastName" class="tb-form-label">LAST NAME *</label>
                            <input type="text" id="tb-lastName" name="lastName" class="tb-form-input" required>
                        </div>
                        
                        <div class="tb-form-row">
                            <div class="tb-form-group">
                                <label for="tb-email" class="tb-form-label">EMAIL *</label>
                                <input type="email" id="tb-email" name="email" class="tb-form-input" required>
                            </div>
                            
                            <div class="tb-form-group">
                                <label for="tb-phone" class="tb-form-label">PHONE *</label>
                                <input type="tel" id="tb-phone" name="phone" class="tb-form-input" required>
                            </div>
                        </div>
                        
                        <div class="tb-form-row">
                            <div class="tb-form-group">
                                <label for="tb-departureDate" class="tb-form-label">DEPARTURE DATE *</label>
                                <input type="date" id="tb-departureDate" name="departureDate" class="tb-form-input" required>
                            </div>
                            
                            <div class="tb-form-group">
                                <label for="tb-returnDate" class="tb-form-label">RETURN DATE *</label>
                                <input type="date" id="tb-returnDate" name="returnDate" class="tb-form-input" required>
                            </div>
                        </div>
                        
                        <div class="tb-form-row">
                            <div class="tb-form-group">
                                <label for="tb-destinationCountry" class="tb-form-label">DESTINATION COUNTRY *</label>
                                <select id="tb-destinationCountry" name="destinationCountry" class="tb-form-select" required>
                                    <option value="">Select Country</option>
                                    <option value="usa">United States</option>
                                    <option value="uk">United Kingdom</option>
                                    <option value="canada">Canada</option>
                                    <option value="australia">Australia</option>
                                    <option value="germany">Germany</option>
                                    <option value="france">France</option>
                                    <option value="italy">Italy</option>
                                    <option value="spain">Spain</option>
                                    <option value="china">China</option>
                                    <option value="japan">Japan</option>
                                </select>
                            </div>
                            
                            <div class="tb-form-group">
                                <label for="tb-passportCountry" class="tb-form-label">PASSPORT COUNTRY *</label>
                                <select id="tb-passportCountry" name="passportCountry" class="tb-form-select" required>
                                    <option value="">Select Country</option>
                                    <option value="nigeria">Nigeria</option>
                                    <option value="ghana">Ghana</option>
                                    <option value="south-africa">South Africa</option>
                                    <option value="kenya">Kenya</option>
                                    <option value="egypt">Egypt</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="tb-form-group">
                            <label for="tb-passportNumber" class="tb-form-label">PASSPORT NUMBER *</label>
                            <input type="text" id="tb-passportNumber" name="passportNumber" class="tb-form-input" required>
                        </div>
                        
                        <div class="tb-form-group">
                            <label class="tb-form-label">UPLOAD PASSPORT *</label>
                            <div class="tb-file-upload">
                                <button type="button" class="tb-file-upload-btn">Choose File</button>
                                <input type="file" id="tb-passportUpload" name="passportUpload" class="tb-file-input" required>
                            </div>
                            <small class="tb-file-hint">Accepted formats: PDF, JPG, PNG (Max size: 5MB)</small>
                        </div>
                        
                        <div class="tb-form-group">
                            <label for="tb-message" class="tb-form-label">MESSAGE</label>
                            <textarea id="tb-message" name="message" rows="4" class="tb-form-textarea" placeholder="Any additional information..."></textarea>
                        </div>
                        
                        <div class="tb-checkbox-group">
                            <input type="checkbox" id="tb-terms" name="terms" class="tb-checkbox-input" required>
                            <label for="tb-terms" class="tb-checkbox-label">By proceeding, I acknowledge that I have read and agreed to Travelbeta's Flight booking terms & conditions</label>
                        </div>
                        
                        <button type="submit" class="tb-submit-btn">Submit Application</button>
                    </form>
                </div>
            </div>
        </div>

<style>
    .tb-visa-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .tb-visa-header {
        background: linear-gradient(135deg, #1a6fc4, #0d4d8b);
        color: white;
        padding: 30px 0;
        border-radius: 8px 8px 0 0;
        margin-bottom: 20px;
    }
    
    .tb-header-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .tb-visa-title {
        font-size: 2.2rem;
        margin-bottom: 15px;
        font-weight: 700;
    }
    
    .tb-visa-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        max-width: 800px;
        line-height: 1.6;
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
        
        .tb-visa-title {
            font-size: 1.8rem;
        }
        
        .tb-visa-subtitle {
            font-size: 1rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const visaForm = document.getElementById('tb-visaForm');
        
        if (visaForm) {
            visaForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Your visa application has been submitted successfully! Our team will contact you shortly.');
                // In a real application, you would submit the form data to the server here
            });
            
            // Set today's date as the minimum for date inputs
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tb-departureDate').min = today;
            document.getElementById('tb-returnDate').min = today;
            
            // Update file upload button text when a file is selected
            document.getElementById('tb-passportUpload').addEventListener('change', function() {
                const fileName = this.files[0] ? this.files[0].name : 'Choose File';
                document.querySelector('.tb-file-upload-btn').textContent = fileName;
            });
        }
    });
</script>
@endsection