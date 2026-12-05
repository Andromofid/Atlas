@extends('layouts.admin')

@section('title', 'New excursion')

@section('content')
<a href="{{ route('admin.excursions.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-soft hover:text-terracotta">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 6l-6 6 6 6" />
    </svg>
    All excursions
</a>

<h1 class="mb-6 mt-4 text-3xl font-bold sm:text-4xl">New excursion</h1>

@include('admin.excursions._form', [
'action' => route('admin.excursions.store'),
'method' => 'POST',
'submit' => 'Create excursion',
])
@endsection