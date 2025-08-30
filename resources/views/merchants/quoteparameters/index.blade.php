@extends('layouts.merchant.merchant')

@section('title','Quotation Parameter')

@section('content')
<div class="container">
    <h1 class="text-xl font-bold mb-4">Quotation Parameters</h1>

    @if (session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('merchants.quoteparameters.save') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700">Quotation Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $parameter->title ?? '' }}" required>
        </div>

        <div class="mb-4">
            <label for="header_text" class="block text-sm font-medium text-gray-700">Quotation Header Text</label>
            <textarea name="header_text" id="header_text" class="form-control" rows="4" required>{{ $parameter->header_text ?? '' }}</textarea>
        </div>

        <div class="mb-4">
            <label for="footer_text" class="block text-sm font-medium text-gray-700">Quotation Footer Text</label>
            <textarea name="footer_text" id="footer_text" class="form-control" rows="4" required>{{ $parameter->footer_text ?? '' }}</textarea>
        </div>

        <div class="mb-4">
            <label for="validity_days" class="block text-sm font-medium text-gray-700">Validity Days</label>
            <input type="number" name="validity_days" id="validity_days" class="form-control" value="{{ $parameter->validity_days ?? '' }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
