@extends('layouts.report')
@section('title', 'Inventory Stock Report')

@section('report')
    @include('reports.inventory_rows', ['empty' => 'No items yet.'])
@endsection
