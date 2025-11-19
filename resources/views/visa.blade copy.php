@extends("frontendlayout.master")
@section("title", "Visa Application")

@section("content")
<div class="visa-application-container">
    <header class="visa-header">
        <div class="header-content">
            <h1>Travel Visa Assistance Program</h1>
            <p class="subtitle">Travelbeta visa team is made up of specialized and seasoned experts in visa processing. Our process includes profiling, helping you complete your visa application forms, vetting documents, getting appointment dates, and conducting pre-interview sessions where applicable.</p>
        </div>
    </header>
    
    <div class="content-section">
        <div class="info-section">
            <h2>Why Travelbeta?</h2>
            <p>Passengers details must be entered as it appears on the passport or ID.</p>
            
            <div class="contact-info">
                <h3>Contact Our Visa Consultants</h3>
                <p>For all your Travel visa related questions</p>
                <div class="contact-details">
                    <div class="contact-item">
                        <i>✉</i> <span>visa@travelbeta.com</span>
                    </div>
                    <div class="contact-item">
                        <i>📞</i> <span>08179704269</span>
                    </div>
                </div>
            </div>
            
            <p class="disclaimer">We do not encourage immigration defaults and kindly note that issuance of visas is at the discretion of the embassy.</p>
        </div>
        
        <div class="form-section">
            <h2>Get Visa Assistance Now</h2>
            <p class="comfort-text">We're bringing you a new level of comfort.</p>
            
            <form id="visaForm" class="visa-form">
                <div class="form-group">
                    <label for="firstName">FIRST NAME *</label>
                    <input type="text" id="firstName" name="firstName" required>
                </div>
                
                <div class="form-group">
                    <label for="lastName">LAST NAME *</label>
                    <input type="text" id="lastName" name="lastName" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">EMAIL *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">PHONE *</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="departureDate">DEPARTURE DATE *</label>
                        <input type="date" id="departureDate" name="departureDate" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="returnDate">RETURN DATE *</label>
                        <input type="date" id="returnDate" name="returnDate" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="destinationCountry">DESTINATION COUNTRY *</label>
                        <select id="destinationCountry" name="destinationCountry" required>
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
                    
                    <div class="form-group">
                        <label for="passportCountry">PASSPORT COUNTRY *</label>
                        <select id="passportCountry" name="passportCountry" required>
                            <option value="">Select Country</option>
                            <option value="nigeria">Nigeria</option>
                            <option value="ghana">Ghana</option>
                            <option value="south-africa">South Africa</option>
                            <option value="kenya">Kenya</option>
                            <option value="egypt">Egypt</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="passportNumber">PASSPORT NUMBER *</label>
                    <input type="text" id="passportNumber" name="passportNumber" required>
                </div>
                
                <div class="form-group">
                    <label>UPLOAD PASSPORT *</label>
                    <div class="file-upload">
                        <button type="button" class="file-upload-btn">Choose File</button>
                        <input type="file" id="passportUpload" name="passportUpload" required>
                    </div>
                    <small>Accepted formats: PDF, JPG, PNG (Max size: 5MB)</small>
                </div>
                
                <div class="form-group">
                    <label for="message">MESSAGE</label>
                    <textarea id="message" name="message" rows="4" placeholder="Any additional information..."></textarea>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">By proceeding, I acknowledge that I have read and agreed to Travelbeta's Flight booking terms & conditions</label>
                </div>
                
                <button type="submit" class="submit-btn">Submit Application</button>
            </form>
        </div>
    </div>
</div>

<style>
    .visa-application-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .visa-header {
        background: linear-gradient(135deg, #1a6fc4, #0d4d8b);
        color: white;
        padding: 30px 0;
        border-radius: 8px 8px 0 0;
        margin-bottom: 20px;
    }
    
    .header-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .visa-header h1 {
        font-size: 2.2rem;
        margin-bottom: 15px;
    }
    
    .subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        max-width: 800px;
    }
    
    .content-section {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        margin-bottom: 40px;
    }
    
    .info-section {
        flex: 1;
        min-width: 300px;
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    
    .form-section {
        flex: 2;
        min-width: 300px;
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    
    .form-section h2 {
        color: #1a6fc4;
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    .comfort-text {
        margin-bottom: 20px;
        color: #666;
    }
    
    .info-section h2 {
        color: #1a6fc4;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #444;
    }
    
    input[type="text"],
    input[type="email"],
    input[type="tel"],
    input[type="date"],
    select,
    textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 1rem;
        transition: border 0.3s;
    }
    
    input:focus,
    select:focus,
    textarea:focus {
        border-color: #1a6fc4;
        outline: none;
    }
    
    .form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .form-row .form-group {
        flex: 1;
        min-width: 200px;
    }
    
    .file-upload {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }
    
    .file-upload-btn {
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
    
    .file-upload-btn:hover {
        background: #e9ecef;
    }
    
    .file-upload input[type="file"] {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }
    
    .checkbox-group {
        display: flex;
        align-items: flex-start;
        margin: 25px 0;
    }
    
    .checkbox-group input {
        margin-right: 10px;
        margin-top: 3px;
    }
    
    .checkbox-group label {
        font-weight: normal;
        margin-bottom: 0;
    }
    
    .submit-btn {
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
    
    .submit-btn:hover {
        background: #0d4d8b;
    }
    
    .contact-info {
        background: #e8f4ff;
        padding: 20px;
        border-radius: 8px;
        margin-top: 30px;
    }
    
    .contact-info h3 {
        color: #1a6fc4;
        margin-bottom: 15px;
    }
    
    .contact-details {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .contact-item {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }
    
    .contact-item i {
        margin-right: 10px;
        color: #1a6fc4;
    }
    
    .disclaimer {
        font-size: 0.9rem;
        color: #666;
        margin-top: 20px;
        font-style: italic;
    }
    
    @media (max-width: 768px) {
        .content-section {
            flex-direction: column;
        }
        
        .form-row {
            flex-direction: column;
            gap: 0;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const visaForm = document.getElementById('visaForm');
        
        if (visaForm) {
            visaForm.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Your visa application has been submitted successfully! Our team will contact you shortly.');
                // In a real application, you would submit the form data to the server here
            });
            
            // Set today's date as the minimum for date inputs
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('departureDate').min = today;
            document.getElementById('returnDate').min = today;
            
            // Update file upload button text when a file is selected
            document.getElementById('passportUpload').addEventListener('change', function() {
                const fileName = this.files[0] ? this.files[0].name : 'Choose File';
                document.querySelector('.file-upload-btn').textContent = fileName;
            });
        }
    });
</script>
@endsection