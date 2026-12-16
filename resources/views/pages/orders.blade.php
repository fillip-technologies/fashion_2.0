@extends('layouts.app')

@section('title', 'Orders')

@section('content')
    <x-account.orderss :orders="$orders" :latestOrder="$latestOrder ?? null" />
@endsection
