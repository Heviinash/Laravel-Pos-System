@extends('layouts.merchant.merchant')

@section('content')
<h1>Edit Supplier</h1>
<form method="POST" action="{{ route('suppliers.update', $supplier->id) }}">
    @csrf
    @method('PUT')

    <label for="supp_code">Ext Supplier Code:</label>
    <input type="text" name="supp_code" value="{{ old('supp_code', $supplier->supp_code) }}" required>
    @error('supp_code')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <label for="supp_name">Supplier Name:</label>
    <input type="text" name="supp_name" value="{{ old('supp_name', $supplier->supp_name) }}" required>

    <label for="supp_address">Supplier Address:</label>
    <input type="text" name="supp_address" value="{{ old('supp_address', $supplier->supp_address) }}" required>

    <label for="supp_contactperson1">Contact Person 1:</label>
    <input type="text" name="supp_contactperson1" value="{{ old('supp_contactperson1', $supplier->supp_contactperson1) }}" required>

    <label for="supp_tel1">Telephone 1:</label>
    <input type="text" name="supp_tel1" value="{{ old('supp_tel1', $supplier->supp_tel1) }}" required>

    <label for="supp_fax1">Fax 1:</label>
    <input type="text" name="supp_fax1" value="{{ old('supp_fax1', $supplier->supp_fax1) }}">

    <label for="supp_hp1">Mobile Phone 1:</label>
    <input type="text" name="supp_hp1" value="{{ old('supp_hp1', $supplier->supp_hp1) }}">

    <label for="supp_email1">Email 1:</label>
    <input type="email" name="supp_email1" value="{{ old('supp_email1', $supplier->supp_email1) }}">

    <label for="supp_contactperson2">Contact Person 2:</label>
    <input type="text" name="supp_contactperson2" value="{{ old('supp_contactperson2', $supplier->supp_contactperson2) }}">

    <label for="supp_tel2">Telephone 2:</label>
    <input type="text" name="supp_tel2" value="{{ old('supp_tel2', $supplier->supp_tel2) }}">

    <label for="supp_fax2">Fax 2:</label>
    <input type="text" name="supp_fax2" value="{{ old('supp_fax2', $supplier->supp_fax2) }}">

    <label for="supp_hp2">Mobile Phone 2:</label>
    <input type="text" name="supp_hp2" value="{{ old('supp_hp2', $supplier->supp_hp2) }}">

    <label for="supp_email2">Email 2:</label>
    <input type="email" name="supp_email2" value="{{ old('supp_email2', $supplier->supp_email2) }}">

    <label for="supp_remarks">Remarks:</label>
    <textarea name="supp_remarks">{{ old('supp_remarks', $supplier->supp_remarks) }}</textarea>

    <button type="submit">Update</button>
</form>
@endsection
