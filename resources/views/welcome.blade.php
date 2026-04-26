@extends('layouts.app')

@section('title', 'Overview Dashboard')

@section('content')
<!-- Welcome Header -->
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Overview Dashboard</h1>
    <p class="text-gray-500 mt-1">Here is the latest status of your production planning.</p>
</div>

@if (Auth::user()->level->code === 'admin')
    <!-- Admin Dashboard -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-600">Total Users</h3>
                <span class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-gray-900">124</p>
            <p class="text-sm text-green-500 mt-2 font-medium">↑ 12% from last month</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-600">System Logs</h3>
                <span class="w-10 h-10 rounded-full bg-purple-50 flex items-center justify-center text-purple-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-gray-900">4,302</p>
            <p class="text-sm text-gray-500 mt-2 font-medium">No critical errors today</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-600">Master Data</h3>
                <span class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center text-green-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-gray-900">Updated</p>
            <p class="text-sm text-gray-500 mt-2 font-medium">Last sync 2 hours ago</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">Quick Admin Actions</h2>
            <button class="text-sm text-blue-600 hover:text-blue-800 font-medium">View All</button>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <button class="flex flex-col items-center justify-center p-4 rounded-xl border border-gray-200 hover:border-blue-500 hover:bg-blue-50 transition-all group">
                    <svg class="w-8 h-8 text-gray-400 group-hover:text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-blue-700">Add User</span>
                </button>
                <button class="flex flex-col items-center justify-center p-4 rounded-xl border border-gray-200 hover:border-blue-500 hover:bg-blue-50 transition-all group">
                    <svg class="w-8 h-8 text-gray-400 group-hover:text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-blue-700">Settings</span>
                </button>
            </div>
        </div>
    </div>

@elseif (Auth::user()->level->code === 'planner')
    <!-- Planner Dashboard -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Stat Cards -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Total Demand (Month)</h3>
            <p class="text-3xl font-bold text-gray-900">45,200 <span class="text-sm font-normal text-gray-500">kg</span></p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Live Chicken Intake</h3>
            <p class="text-3xl font-bold text-blue-600">50,000 <span class="text-sm font-normal text-gray-500">birds</span></p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Allocation Rate</h3>
            <div class="flex items-end gap-2">
                <p class="text-3xl font-bold text-green-600">92%</p>
                <p class="text-sm text-green-500 mb-1">↑ 2%</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Shortage Alerts</h3>
            <p class="text-3xl font-bold text-red-500">3</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="px-6 py-5 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800">MPS Progress Tracker</h2>
        </div>
        <div class="p-6">
            <div class="w-full bg-gray-200 rounded-full h-4 mb-4 dark:bg-gray-200">
                <div class="bg-blue-600 h-4 rounded-full" style="width: 45%"></div>
            </div>
            <p class="text-sm text-gray-600">Week 2 Production Plan is <span class="font-bold text-blue-600">45%</span> completed based on target.</p>
        </div>
    </div>

@elseif (Auth::user()->level->code === 'production')
    <!-- Production Dashboard -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Stat Cards -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Daily Target</h3>
            <p class="text-3xl font-bold text-gray-900">12,500 <span class="text-sm font-normal text-gray-500">kg</span></p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Produced Today</h3>
            <p class="text-3xl font-bold text-blue-600">8,200 <span class="text-sm font-normal text-gray-500">kg</span></p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Current Yield</h3>
            <p class="text-3xl font-bold text-green-600">76.4%</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Active Shifts</h3>
            <p class="text-3xl font-bold text-indigo-600">Morning</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">Daily Execution Log</h2>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Update Actuals
            </button>
        </div>
        <div class="p-6">
            <div class="flex items-center justify-center p-12 text-gray-400 border-2 border-dashed border-gray-200 rounded-xl">
                <p>No recent production logs found for today. Click "Update Actuals" to log new data.</p>
            </div>
        </div>
    </div>
@endif
@endsection