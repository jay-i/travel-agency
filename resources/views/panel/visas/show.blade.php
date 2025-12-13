@extends('panel.layouts.master')
@section('title')
    {{ $application->subject }}
@endsection


@section('content')

<div class="pagetitle contact-view d-flex justify-content-between align-items-center">
    <h1 class="m-0">{{ $application->subject }}</h1>
    <a href="{{ url('panel/visa-applications') }}" class="btn btn-primary btn-sm">
        <i class="fa fa-backward"></i> Back
    </a>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-10">
            @include('message')
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Visa Application Details</h5>
                    
                    <div class="row mb-3">
                        <label class="col-form-label">Name</label>
                        <div class="col-sm-12">
                            <div class="info-value">{{ $application->first_name }} {{ $application->last_name }}</div>
                        </div>
                    </div>   

                    <div class="row mb-3">
                        <label class="col-form-label">Email</label>
                        <div class="col-sm-12">
                            <div class="info-value">{{ $application->email }}</div>
                        </div>
                    </div>   

                    <div class="row mb-3">
                        <label class="col-form-label">Subject</label>
                        <div class="col-sm-12">
                            <div class="info-value">{{ $application->subject }}</div>
                        </div>
                    </div>   

                    <div class="row mb-3">
                        <label class="col-form-label">Phone Number</label>
                        <div class="col-sm-12">
                            <div class="info-value">{{ $application->subject ?? 'No Phone number'}}</div>
                        </div>
                    </div>   

                    <div class="row mb-3">
                        <label class="col-form-label">Message</label>
                        <div class="col-sm-12">
                            <div class="message-content">{{ $application->message }}</div>
                        </div>
                    </div>        
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

<style>
    .contact-view {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
    }
    
    .pagetitle h1 {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 1.5rem;
        font-size: 1.8rem;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 0.5rem;
    }
    
    .card {
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: none;
        overflow: hidden;
    }
    
    .card-body {
        padding: 2rem;
    }
    
    .card-title {
        color: #3498db;
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #eee;
    }
    
    .row.mb-3 {
        margin-bottom: 1.5rem !important;
    }
    
    .col-form-label {
        font-weight: 500;
        color: #555;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .info-value {
        background-color: #f9f9f9;
        padding: 0.75rem 1rem;
        border-radius: 6px;
        border-left: 4px solid #3498db;
        font-size: 1rem;
        color: #333;
    }
    
    .message-content {
        background-color: #f9f9f9;
        padding: 1.5rem;
        border-radius: 8px;
        border: 1px solid #eee;
        white-space: pre-wrap;
        line-height: 1.6;
        min-height: 150px;
    }
    
    .section {
        background-color: #f8f9fa;
        padding: 2rem;
        border-radius: 12px;
    }
    
    @media (max-width: 768px) {
        .card-body {
            padding: 1.5rem;
        }
    }
</style>