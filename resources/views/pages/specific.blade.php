@extends('layouts.app')

@section('title', 'Specific')

@section('content')

    <x-category.specific :product="$products" :subName="$subName ?? 'Shawls'" :totalCount="$totalCount ?? 14" />
@endsection
