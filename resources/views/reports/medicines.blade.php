@extends('layouts.report')
@section('title', 'Medicine List Report')

@section('report')
    @include('reports.medicine_rows', ['empty' => 'No medicines yet.'])
@endsection
