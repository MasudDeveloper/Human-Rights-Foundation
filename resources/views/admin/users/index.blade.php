@extends('layouts.admin')

@section('title', 'নিবন্ধিত নাগরিকবৃন্দ - অ্যাডমিন')
@section('page_title', 'নিবন্ধিত নাগরিক ও ব্যবহারকারী তালিকা')

@section('content')
<div class="space-y-6">

    <!-- Search Form -->
    <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <h3 class="text-xs font-bold text-slate-800">মোট নিবন্ধিত নাগরিক: {{ $users->total() }} জন</h3>

        <form method="GET" action="{{ route('admin.users') }}" class="w-full sm:w-72 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="নাম, ফোন বা NID..."
                class="w-full px-3 py-2 sm:py-1.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-slate-900">
            <button type="submit" class="px-3.5 py-2 sm:py-1.5 rounded-lg bg-slate-900 text-amber-400 font-bold text-xs flex-shrink-0">
                খুঁজুন
            </button>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        @if($users->count() > 0)
            <!-- Mobile Card List -->
            <div class="md:hidden divide-y divide-slate-100">
                @foreach($users as $u)
                    <div class="p-4 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($u->profile_image)
                                    <img src="{{ asset($u->profile_image) }}" class="w-10 h-10 rounded-full object-cover border flex-shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-600 text-xs flex-shrink-0">
                                        {{ mb_substr($u->name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <span class="font-mono font-bold text-slate-500 text-[10px]">#{{ $u->id }}</span>
                                    <h4 class="font-bold text-slate-900 text-sm truncate">{{ $u->name }}</h4>
                                </div>
                            </div>
                            <span class="bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full font-bold text-[10px] flex-shrink-0">
                                {{ $u->complaints_count }} অভিযোগ
                            </span>
                        </div>
                        <div class="flex flex-wrap justify-between gap-2 bg-slate-50 p-2.5 rounded-xl border border-slate-100 text-[11px] font-mono">
                            <span><i class="fa-solid fa-phone mr-1 text-slate-400"></i>{{ $u->number }}</span>
                            <span>NID: {{ $u->nid_number ?: '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2 pt-1">
                            <a href="{{ route('admin.users.show', $u->id) }}" class="flex-1 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-amber-400 font-bold text-center transition">
                                <i class="fa-solid fa-id-card mr-1"></i>প্রোফাইল ও NID
                            </a>
                            <a href="{{ route('admin.users.edit', $u->id) }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition" title="এডিট">
                                <i class="fa-solid fa-user-pen"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 border-b border-slate-100">
                        <tr>
                            <th class="p-3.5 pl-5">আইডি</th>
                            <th class="p-3.5">ছবি</th>
                            <th class="p-3.5">নাগরিকের নাম</th>
                            <th class="p-3.5">মোবাইল</th>
                            <th class="p-3.5">NID নম্বর</th>
                            <th class="p-3.5">অভিযোগ সংখ্যা</th>
                            <th class="p-3.5">নিবন্ধন তারিখ</th>
                            <th class="p-3.5 text-right pr-5">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach($users as $u)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="p-3.5 pl-5 font-mono font-bold text-slate-900">#{{ $u->id }}</td>
                                <td class="p-3.5">
                                    @if($u->profile_image)
                                        <img src="{{ asset($u->profile_image) }}" class="w-8 h-8 rounded-full object-cover border">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-600 text-[10px]">
                                            {{ mb_substr($u->name, 0, 1) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="p-3.5 font-bold text-slate-900">{{ $u->name }}</td>
                                <td class="p-3.5 font-mono">{{ $u->number }}</td>
                                <td class="p-3.5 font-mono">{{ $u->nid_number }}</td>
                                <td class="p-3.5 font-mono">
                                    <span class="bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full font-bold text-[10px]">
                                        {{ $u->complaints_count }} টি
                                    </span>
                                </td>
                                <td class="p-3.5 text-slate-400 text-[11px]">{{ $u->created_at ? $u->created_at->format('d/m/Y') : '-' }}</td>
                                <td class="p-3.5 text-right pr-5">
                                    <a href="{{ route('admin.users.show', $u->id) }}" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 text-amber-400 font-bold text-[11px] transition">
                                        <i class="fa-solid fa-id-card mr-1"></i>প্রোফাইল ও NID
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @else
            <div class="p-12 text-center text-slate-400 text-xs">
                <i class="fa-solid fa-users text-4xl mb-2 text-slate-300"></i>
                <p>কোনো ব্যবহারকারী পাওয়া যায়নি।</p>
            </div>
        @endif
    </div>

</div>
@endsection
