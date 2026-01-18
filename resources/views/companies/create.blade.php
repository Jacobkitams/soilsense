@extends('layouts.app')

@section('title', 'Create Company')
@section('page-title', 'Create New Company')

@section('breadcrumb')
    <li><a href="{{ route('dashboard') }}" class="hover:text-gray-700">Dashboard</a></li>
    <li><span class="mx-2">/</span></li>
    <li><a href="{{ route('companies.index') }}" class="hover:text-gray-700">Companies</a></li>
    <li><span class="mx-2">/</span></li>
    <li class="text-gray-900">Create</li>
@endsection

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
            <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="space-y-6">
                    <!-- Company Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Company Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-soil-green-500 focus:border-transparent @error('name') border-red-500 @enderror"
                            placeholder="Enter company name">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Address
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-soil-green-500 focus:border-transparent @error('email') border-red-500 @enderror"
                            placeholder="company@example.com">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                            Phone Number
                        </label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-soil-green-500 focus:border-transparent @error('phone') border-red-500 @enderror"
                            placeholder="+1 (555) 000-0000">
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">
                            Address
                        </label>
                        <textarea name="address" id="address" rows="3"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-soil-green-500 focus:border-transparent @error('address') border-red-500 @enderror"
                            placeholder="Enter company address">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Logo Upload -->
                    <div>
                        <label for="logo" class="block text-sm font-semibold text-gray-700 mb-2">
                            Company Logo
                        </label>
                        <input type="file" name="logo" id="logo" accept="image/*"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-soil-green-500 focus:border-transparent @error('logo') border-red-500 @enderror">
                        <p class="mt-1 text-sm text-gray-500">PNG, JPG up to 2MB</p>
                        @error('logo')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('companies.index') }}"
                        class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-soil-green-600 to-soil-green-500 text-white rounded-lg font-medium hover:from-soil-green-700 hover:to-soil-green-600 transition-all shadow-md hover:shadow-lg">
                        Create Company
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection