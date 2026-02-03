@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Message -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg shadow-lg p-6">
        <h1 class="text-3xl font-bold mb-2">Welcome back, {{ ucfirst(session('admin_user', 'Admin')) }}! 👋</h1>
        <p class="text-blue-100">Here's what's happening with your application today.</p>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Total Users</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalUsers }}</p>
                </div>
                <div class="bg-blue-100 text-blue-600 p-3 rounded-full text-2xl">
                    👥
                </div>
            </div>
            <div class="mt-4 text-sm text-green-600 font-semibold">
                ↗ All registered users
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Active Users</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $activeUsers }}</p>
                </div>
                <div class="bg-green-100 text-green-600 p-3 rounded-full text-2xl">
                    ✓
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-600 font-semibold">
                Verified accounts
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">New Today</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Models\User::whereDate('created_at', today())->count() }}</p>
                </div>
                <div class="bg-purple-100 text-purple-600 p-3 rounded-full text-2xl">
                    🎉
                </div>
            </div>
            <div class="mt-4 text-sm text-purple-600 font-semibold">
                Registered today
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Growth Rate</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100, 1) : 0 }}%</p>
                </div>
                <div class="bg-orange-100 text-orange-600 p-3 rounded-full text-2xl">
                    📈
                </div>
            </div>
            <div class="mt-4 text-sm text-orange-600 font-semibold">
                Verification rate
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-900">Recent Users</h3>
            </div>
            <div class="p-6">
                @if($recentUsers->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentUsers as $user)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold mr-3">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <span class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No users yet</p>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-900">Quick Actions</h3>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    <button class="w-full flex items-center justify-between p-4 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition">
                        <span class="font-semibold">Add New User</span>
                        <span class="text-2xl">➕</span>
                    </button>
                    <button class="w-full flex items-center justify-between p-4 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition">
                        <span class="font-semibold">View All Users</span>
                        <span class="text-2xl">👥</span>
                    </button>
                    <button class="w-full flex items-center justify-between p-4 bg-purple-50 text-purple-700 rounded-lg hover:bg-purple-100 transition">
                        <span class="font-semibold">Generate Report</span>
                        <span class="text-2xl">📊</span>
                    </button>
                    <button class="w-full flex items-center justify-between p-4 bg-orange-50 text-orange-700 rounded-lg hover:bg-orange-100 transition">
                        <span class="font-semibold">System Settings</span>
                        <span class="text-2xl">⚙️</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">System Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500 font-semibold">Laravel Version</p>
                <p class="text-xl font-bold text-gray-900 mt-1">{{ app()->version() }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500 font-semibold">PHP Version</p>
                <p class="text-xl font-bold text-gray-900 mt-1">{{ PHP_VERSION }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500 font-semibold">Environment</p>
                <p class="text-xl font-bold text-gray-900 mt-1">{{ config('app.env') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
