@extends('layouts.app')

@section('title', 'Company Details')
@section('page-title', $company->name)

@section('content')
    <div class="space-y-6">
        <!-- Company Header -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-4">
                    @if($company->logo)
                        <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}"
                            class="w-20 h-20 rounded-lg object-cover">
                    @else
                        <div
                            class="w-20 h-20 bg-gradient-to-br from-soil-accent to-soil-accent-deep rounded-lg flex items-center justify-center">
                            <span class="text-3xl font-bold text-soil-bg">{{ substr($company->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div>
                        <h2 class="text-2xl font-bold text-soil-ink">{{ $company->name }}</h2>
                        <span
                            class="inline-block px-3 py-1 mt-2 text-sm font-medium rounded-full {{ $company->status === 'active' ? 'bg-soil-accent/15 text-soil-accent-soft' : 'bg-soil-clay/15 text-soil-clay' }}">
                            {{ ucfirst($company->status) }}
                        </span>
                    </div>
                </div>
                <a href="{{ route('companies.edit', $company) }}"
                    class="px-4 py-2 bg-soil-accent text-soil-bg rounded-lg hover:bg-soil-accent-soft transition-colors">
                    Edit Company
                </a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-soil-card border border-soil-border rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-dim">Total Users</p>
                        <p class="text-3xl font-bold text-soil-ink mt-2">{{ $stats['total_users'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-soil-accent/15 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-soil-accent-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-soil-card border border-soil-border rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-dim">Soil Scans</p>
                        <p class="text-3xl font-bold text-soil-ink mt-2">{{ $stats['total_soil_scans'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-soil-accent-deep/15 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-soil-accent-deep" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-soil-card border border-soil-border rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-dim">Plant Scans</p>
                        <p class="text-3xl font-bold text-soil-ink mt-2">{{ $stats['total_plant_scans'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-soil-gold/15 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-soil-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Company Information -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <h3 class="text-lg font-semibold text-soil-ink mb-6">Company Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-soil-ink-dim mb-1">Email</label>
                    <p class="text-soil-ink">{{ $company->email ?? 'Not provided' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-soil-ink-dim mb-1">Phone</label>
                    <p class="text-soil-ink">{{ $company->phone ?? 'Not provided' }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-soil-ink-dim mb-1">Address</label>
                    <p class="text-soil-ink">{{ $company->address ?? 'Not provided' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-soil-ink-dim mb-1">Created</label>
                    <p class="text-soil-ink">{{ $company->created_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-soil-ink-dim mb-1">Last Updated</label>
                    <p class="text-soil-ink">{{ $company->updated_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between">
            <a href="{{ route('companies.index') }}"
                class="px-4 py-2 border border-soil-border text-soil-ink-soft rounded-lg hover:bg-white/5">
                Back to Companies
            </a>
            <form action="{{ route('companies.destroy', $company) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this company?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-500">
                    Delete Company
                </button>
            </form>
        </div>
    </div>
@endsection
