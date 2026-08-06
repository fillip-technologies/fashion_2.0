@extends('layouts.app')

@section('title', 'Orders')

@section('content')
    <x-account.orders :orders="$orders" :latestOrder="$latestOrder ?? null" />
@endsection
