@extends('layouts.admin-simple')

@section('page-title', 'Test Simple Layout')
@section('page-description', 'Testing simple layout admin')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-4">Test Simple Layout Admin</h1>
        <p class="text-gray-600 mb-4">This should have proper styling if simple layout admin is working correctly.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-indigo-100 p-4 rounded-lg">
                <h3 class="font-semibold text-indigo-900">Test Box 1</h3>
                <p class="text-indigo-700">This should have indigo background</p>
            </div>
            <div class="bg-green-100 p-4 rounded-lg">
                <h3 class="font-semibold text-green-900">Test Box 2</h3>
                <p class="text-green-700">This should have green background</p>
            </div>
        </div>
        
        <button class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-200">
            Test Button
        </button>
    </div>
</div>

<script>
console.log('Test simple layout page loaded');
console.log('Checking if Tailwind CSS is working...');

document.addEventListener('DOMContentLoaded', function() {
    // Check if Tailwind classes are applied
    const testBox = document.querySelector('.bg-indigo-100');
    if (testBox) {
        const computedStyle = window.getComputedStyle(testBox);
        console.log('Indigo box background color:', computedStyle.backgroundColor);
    }
    
    const testButton = document.querySelector('button');
    if (testButton) {
        const computedStyle = window.getComputedStyle(testButton);
        console.log('Button background color:', computedStyle.backgroundColor);
    }
});
</script>
@endsection
