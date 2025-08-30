@extends('layouts.merchant.merchant')
@section('title','Receipt Configuration')
@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h2 class="mb-4">Receipt Configuration</h2>

            <!-- Current Configuration Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <strong>Current Receipt Configuration</strong>
                </div>
                <div class="card-body">
                    <p><strong>Paper Size:</strong> {{ isset($config) ? $config->paper_size : 'Not Configured' }}</p>
                    <p><strong>Font Size:</strong> {{ isset($config) ? $config->font_size : 'Not Configured' }}</p>
                    <p><strong>Terms and Conditions:</strong></p>
                    <div class="border rounded p-3 bg-light">
                        {!! isset($config) ? nl2br(e($config->terms_conditions)) : 'Not Configured' !!}
                    </div>
                </div>
            </div>

            <!-- Configuration Form -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <strong>{{ isset($config) ? 'Update Receipt Configuration' : 'Create Receipt Configuration' }}</strong>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ isset($config) ? route('merchants.receipt-config.update') : route('merchants.receipt-config.store') }}">
                        @csrf

                        <!-- Paper Size Selection -->
                        <div class="form-group mb-3">
                            <label for="paper_size">Paper Size:</label>
                            <select name="paper_size" id="paper_size" class="form-control">
                                <option value="A4" {{ isset($config) && $config->paper_size == 'A4' ? 'selected' : '' }}>A4</option>
                                <option value="A5" {{ isset($config) && $config->paper_size == 'A5' ? 'selected' : '' }}>A5</option>
                                <option value="80mm" {{ isset($config) && $config->paper_size == '80mm' ? 'selected' : '' }}>80mm</option>
                            </select>
                        </div>

                        <!-- Font Size Selection -->
                        <div class="form-group mb-3">
                            <label for="font_size">Font Size:</label>
                            <select name="font_size" id="font_size" class="form-control">
                                @foreach([8, 9, 10, 11, 12, 14, 16, 18, 20] as $size)
                                    <option value="{{ $size }}" {{ isset($config) && $config->font_size == $size ? 'selected' : '' }}>
                                        {{ $size }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="form-group mb-3">
                            <label for="terms_conditions">Terms and Conditions:</label>
                            <textarea name="terms_conditions" id="terms_conditions" rows="5" class="form-control">{{ isset($config) ? $config->terms_conditions : '' }}</textarea>
                        </div>
                           
                        <div class="d-flex justify-content-center mt-3">
                            <button type="submit" class="btn btn-primary w-40">
                                {{ isset($config) ? 'Update Configuration' : 'Save Configuration' }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
