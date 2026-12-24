@extends('layouts.report')
@section('title', 'Expiry Medicines Report')

@section('report')
    <p>Expired, or expiring in the next {{ App\Models\Medicine::EXPIRING_WITHIN_DAYS }} days.</p>
    @include('reports.medicine_rows', ['empty' => 'Nothing is expired or expiring soon.'])
@endsection
