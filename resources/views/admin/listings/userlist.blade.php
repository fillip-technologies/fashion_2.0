@extends('admin.include.layout')

@section('content')
    @if (session('success'))
        <script>
            toastr.success("{{ session('success') }}");
        </script>
    @endif

    @if (session('error'))
        <script>
            toastr.error("{{ session('error') }}");
        </script>
    @endif

    <!-- Recent Users Section -->
    <div class="mb-8 bg-white rounded-2xl shadow-card border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-lg font-semibold text-dark">Recent Registered Users</h2>
                <p class="text-xs text-gray-400 mt-0.5">Latest customer sign-ups</p>
            </div>
            <span class="text-xs font-medium px-3 py-1 bg-primary/10 text-primary rounded-full">
                {{ count($recentUsers ?? []) }} Recent Sign-ups
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            @forelse ($recentUsers ?? [] as $recent)
                <div class="bg-gray-50/80 border border-gray-100 rounded-xl p-4 flex flex-col items-center text-center hover:shadow-md transition-all">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-primary/20 to-primary/5 text-primary flex items-center justify-center font-bold text-base mb-2 shadow-sm">
                        {{ strtoupper(substr($recent->firstname ?? 'U', 0, 1)) }}{{ strtoupper(substr($recent->lastname ?? '', 0, 1)) }}
                    </div>
                    <h4 class="font-semibold text-gray-800 text-sm truncate w-full">{{ $recent->firstname }} {{ $recent->lastname }}</h4>
                    <p class="text-xs text-gray-500 truncate w-full mt-0.5">{{ $recent->email }}</p>
                    <span class="mt-2 text-[11px] px-2 py-0.5 bg-green-100 text-green-700 rounded-full font-medium">
                        {{ $recent->created_at ? $recent->created_at->diffForHumans() : 'Recently' }}
                    </span>
                </div>
            @empty
                <div class="col-span-full text-center py-4 text-gray-400 text-sm">
                    No recent users found.
                </div>
            @endforelse
        </div>
    </div>

    <!-- All Users Table -->
    <div class="card-body bg-white rounded-2xl shadow-card border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-lg font-semibold text-dark">All Registered Users</h2>
                <p class="text-xs text-gray-400 mt-0.5">Manage and view all registered accounts</p>
            </div>
        </div>

        <div class="table-container">
            <table class="category-table">
                <thead>
                    <tr>
                        <th width="80">#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Title</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Location</th>
                        <th>Company</th>
                        <th width="150">Created At</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users ?? [] as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge badge-primary">
                                    {{ $user->firstname ?? '' }} {{ $user->lastname ?? '' }}
                                </span>
                            </td>
                            <td>{{ $user->email ?? '' }}</td>
                            <td>{{ $user->title ?? 'N/A' }}</td>
                            <td>{{ $user->phone ?? 'N/A' }}</td>
                            <td>
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600 capitalize">
                                    {{ $user->role ?? 'user' }}
                                </span>
                            </td>
                            <td>{{ $user->location ?? ($user->city ? $user->city . ', ' . $user->state : 'N/A') }}</td>
                            <td>{{ $user->company ?? 'N/A' }}</td>
                            <td>{{ $user->created_at ? $user->created_at->format('d M Y') : 'N/A' }}</td>
                            <td>
                                <div class="action-buttons">
                                    <form action="{{ url('admin/users/delete/' . $user->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this user?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            <i class="fas fa-trash"></i>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="empty-state">
                                    <i class="fas fa-users"></i>
                                    <h3>No Users Found</h3>
                                    <p>Create your first user to get started.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .table-container {
            overflow-x: auto;
        }

        .category-table {
            width: 100%;
            border-collapse: collapse;
        }

        .category-table th,
        .category-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .category-table th {
            background-color: #f9fafb;
            font-weight: 600;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }

        .badge-primary {
            background-color: #e0e7ff;
            color: #3730a3;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-edit,
        .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 8px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            cursor: pointer;
            border: none;
        }

        .btn-edit {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .btn-delete {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
        }

        .empty-state i {
            font-size: 48px;
            color: #9ca3af;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #6b7280;
        }
    </style>
@endsection
