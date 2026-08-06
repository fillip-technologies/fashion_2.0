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

    <div class="user-management-container w-full">

        <!-- Recent Registered Users Section -->
        <div class="mb-6 bg-white rounded-2xl shadow-card border border-slate-100 p-6">
            <div class="flex justify-between items-center mb-5 pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-user-clock text-primary"></i> Recent Sign-ups
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">Latest customer sign-ups on your fashion store</p>
                </div>
                <span class="text-xs font-semibold px-3 py-1 bg-primary/10 text-primary rounded-full">
                    {{ count($recentUsers ?? []) }} Recent
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @forelse ($recentUsers ?? [] as $recent)
                    <div class="bg-slate-50/70 hover:bg-white border border-slate-100 hover:border-primary/20 rounded-xl p-4 flex flex-col items-center text-center transition-all duration-300 hover:shadow-md group">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-primary to-primaryDark text-white flex items-center justify-center font-bold text-base mb-2 shadow-sm group-hover:scale-105 transition-transform">
                            {{ strtoupper(substr($recent->firstname ?? 'U', 0, 1)) }}{{ strtoupper(substr($recent->lastname ?? '', 0, 1)) }}
                        </div>
                        <h4 class="font-semibold text-slate-800 text-sm truncate w-full group-hover:text-primary transition-colors">
                            {{ $recent->firstname }} {{ $recent->lastname }}
                        </h4>
                        <p class="text-xs text-slate-400 truncate w-full mt-0.5">{{ $recent->email }}</p>
                        <span class="mt-2 text-xs px-2.5 py-0.5 bg-emerald-50 text-emerald-600 rounded-full font-medium border border-emerald-100">
                            {{ $recent->created_at ? $recent->created_at->diffForHumans() : 'Recently' }}
                        </span>
                    </div>
                @empty
                    <div class="col-span-full text-center py-4 text-slate-400 text-sm">
                        <i class="fas fa-user-slash text-2xl mb-1 block opacity-40"></i>
                        No recent sign-ups found.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- All Users DataTable Section -->
        <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-6">
            <div class="flex justify-between items-center mb-5 flex-wrap gap-4 pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-list-alt text-primary"></i> All Registered Accounts
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">Filter, search, and manage registered store accounts</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold px-3 py-1.5 bg-slate-100 text-slate-600 rounded-lg">
                        Total Users: {{ count($users ?? []) }}
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="data-table w-full text-sm text-left text-slate-600" id="usersDataTable">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-slate-700 uppercase text-xs font-semibold tracking-wider">
                            <th class="px-4 py-3.5" width="50">#</th>
                            <th class="px-4 py-3.5">User</th>
                            <th class="px-4 py-3.5">Email</th>
                            <th class="px-4 py-3.5">Title</th>
                            <th class="px-4 py-3.5">Phone</th>
                            <th class="px-4 py-3.5">Role</th>
                            <th class="px-4 py-3.5">Location</th>
                            <th class="px-4 py-3.5">Company</th>
                            <th class="px-4 py-3.5">Joined Date</th>
                            <th class="px-4 py-3.5 text-center" width="100">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users ?? [] as $user)
                            <tr class="hover:bg-slate-50/70 transition-colors duration-150 group">
                                <td class="px-4 py-3.5 font-medium text-slate-500 text-sm">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold text-xs flex items-center justify-center shadow-xs shrink-0">
                                            {{ strtoupper(substr($user->firstname ?? 'U', 0, 1)) }}
                                        </div>
                                        <span class="font-semibold text-slate-800 group-hover:text-primary transition-colors text-sm">
                                            {{ $user->firstname ?? '' }} {{ $user->lastname ?? '' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-slate-600 font-medium text-sm">{{ $user->email ?? '' }}</td>
                                <td class="px-4 py-3.5 text-slate-500 text-sm">{{ $user->title ?? 'N/A' }}</td>
                                <td class="px-4 py-3.5 text-slate-500 text-sm">{{ $user->phone ?? 'N/A' }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-600 border border-indigo-100 capitalize">
                                        {{ $user->role ?? 'user' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-500 text-sm">{{ $user->location ?? ($user->city ? $user->city . ', ' . $user->state : 'N/A') }}</td>
                                <td class="px-4 py-3.5 text-slate-500 text-sm">{{ $user->company ?? 'N/A' }}</td>
                                <td class="px-4 py-3.5 text-slate-500 font-medium text-sm">{{ $user->created_at ? $user->created_at->format('d M Y') : 'N/A' }}</td>
                                <td class="px-4 py-3.5 text-center">
                                    <form action="{{ url('admin/users/delete/' . $user->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-semibold transition-all inline-flex items-center gap-1.5 border border-rose-100 shadow-xs hover:shadow-sm">
                                            <i class="fas fa-trash-alt text-xs"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            /* DataTables Sizing - Matched to Product List Page */
            .dataTables_wrapper {
                padding-top: 10px;
            }
            .dataTables_length {
                margin-bottom: 14px;
                color: #475569;
                font-size: 14px;
                font-weight: 500;
            }
            .dataTables_length select {
                padding: 6px 12px;
                border-radius: 10px;
                border: 1.5px solid #cbd5e1;
                outline: none;
                margin-right: 8px;
                margin-left: 8px;
                font-size: 14px;
                background-color: #f8fafc;
                transition: all 0.2s;
            }
            .dataTables_length select:focus {
                border-color: #e73c7e;
                background-color: white;
            }
            .dataTables_filter {
                margin-bottom: 14px;
                color: #475569;
                font-size: 14px;
                font-weight: 500;
            }
            .dataTables_filter input {
                padding: 6px 14px;
                border-radius: 10px;
                border: 1.5px solid #cbd5e1;
                outline: none;
                margin-left: 8px;
                font-size: 14px;
                background-color: #f8fafc;
                transition: all 0.2s;
                min-width: 220px;
            }
            .dataTables_filter input:focus {
                border-color: #e73c7e;
                background-color: white;
                box-shadow: 0 0 0 3px rgba(231, 60, 126, 0.12);
            }
            .dataTables_info {
                font-size: 13px;
                color: #64748b;
                font-weight: 500;
                padding-top: 14px !important;
            }
            .dataTables_paginate {
                padding-top: 14px !important;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button {
                padding: 5px 12px !important;
                border-radius: 8px !important;
                border: 1px solid #e2e8f0 !important;
                font-size: 13px !important;
                font-weight: 600 !important;
                color: #475569 !important;
                background: white !important;
                margin-left: 4px !important;
                transition: all 0.2s ease !important;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
                background: #f1f5f9 !important;
                color: #0f172a !important;
                border-color: #cbd5e1 !important;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button.current,
            .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
                background: #f1f5f9 !important;
                color: #0f172a !important;
                border-color: #cbd5e1 !important;
                font-weight: 700 !important;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.06) !important;
            }
        </style>
    @endpush
@endsection
