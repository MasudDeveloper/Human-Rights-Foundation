@extends('layouts.app')

@section('title', 'অভিনন্দন ও স্বাগতম কার্ড তৈরি করুন')

@section('styles')
<style>
    .theme-swatch {
        transition: all 0.2s ease;
    }
    .theme-swatch.active {
        transform: translateY(-2px);
        box-shadow: 0 0 0 3px #f59e0b, 0 8px 16px -4px rgba(15, 23, 42, 0.25);
    }
    .canvas-wrapper {
        background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
        background-size: 16px 16px;
    }
</style>
@endsection

@section('content')
<!-- Page Hero Header -->
<section class="bg-gradient-to-br from-[#06182c] via-[#0d2b45] to-[#081a2b] text-white py-10 sm:py-12 border-b border-amber-500/20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at 20% 50%, #f59e0b 0%, transparent 45%), radial-gradient(circle at 80% 30%, #38bdf8 0%, transparent 40%);"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="text-center md:text-left">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-400/15 text-amber-300 border border-amber-400/30 mb-3">
                <i class="fa-solid fa-award mr-1.5"></i>ডিজিটাল শুভেচ্ছা ও অভিনন্দন কার্ড মেকার
            </span>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-white">
                আপনার ছবি ও নাম দিয়ে <span class="text-amber-400">অভিনন্দন কার্ড</span> তৈরি করুন
            </h1>
            <p class="text-slate-300 text-sm sm:text-base mt-2 max-w-2xl">
                {{ $siteSettings['org_name_bn'] ?? 'আন্তর্জাতিক মানবাধিকার আইন সহায়তাকারী ফাউন্ডেশন' }}-কে শুভেচ্ছা, স্বাগতম ও অভিনন্দন জানিয়ে নিজের ছবি ও নামসহ হাই-কোয়ালিটি কার্ড তৈরি করে ডাউনলোড করুন।
            </p>
        </div>
        <div class="flex items-center gap-3 flex-shrink-0">
            <button type="button" id="copyShareLinkBtn" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 text-xs sm:text-sm font-semibold transition flex items-center gap-2">
                <i class="fa-solid fa-link text-amber-400"></i>
                <span>কার্ড মেকার লিংক কপি করুন</span>
            </button>
        </div>
    </div>
</section>

<!-- Main Card Builder Workspace -->
<section class="py-8 sm:py-12 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Left Column: Controls Form -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 sm:p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-lg bg-brand-900 text-amber-400 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                            </span>
                            কার্ডের তথ্য দিন
                        </h2>
                        <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                            লাইভ প্রিভিউ
                        </span>
                    </div>

                    <!-- 1. Photo Upload -->
                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-2">
                            ১. আপনার ছবি আপলোড করুন <span class="text-rose-500">*</span>
                        </label>
                        <label for="photoInput" id="dropZone" class="flex flex-col items-center justify-center w-full p-4 border-2 border-dashed border-slate-300 rounded-xl cursor-pointer bg-slate-50 hover:bg-brand-50/50 hover:border-brand-600 transition group">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center group-hover:scale-105 transition">
                                    <i class="fa-solid fa-camera text-lg"></i>
                                </div>
                                <div class="text-left">
                                    <p class="text-sm font-bold text-slate-800" id="photoFileName">ছবি নির্বাচন করুন অথবা এখানে ড্রপ করুন</p>
                                    <p class="text-xs text-slate-500">JPG, PNG বা WEBP ফরম্যাট (যেকোনো সাইজ)</p>
                                </div>
                            </div>
                            <input id="photoInput" type="file" accept="image/*" class="hidden">
                        </label>

                        <!-- Photo Zoom & Position Controls (shown once photo uploaded) -->
                        <div id="photoAdjustControls" class="hidden mt-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-700"><i class="fa-solid fa-crop-simple mr-1 text-brand-700"></i>ছবি অ্যাডজাস্ট করুন</span>
                                <button type="button" id="resetPhotoAdjBtn" class="text-[11px] font-semibold text-brand-700 hover:underline">রিসেট</button>
                            </div>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[11px] text-slate-600 mb-1">জুম</label>
                                    <input type="range" id="photoZoom" min="1" max="2.5" step="0.05" value="1" class="w-full accent-brand-700">
                                </div>
                                <div>
                                    <label class="block text-[11px] text-slate-600 mb-1">ডানে-বামে</label>
                                    <input type="range" id="photoPanX" min="-150" max="150" step="2" value="0" class="w-full accent-brand-700">
                                </div>
                                <div>
                                    <label class="block text-[11px] text-slate-600 mb-1">উপরে-নিচে</label>
                                    <input type="range" id="photoPanY" min="-150" max="150" step="2" value="0" class="w-full accent-brand-700">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Name & Designation -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="senderName" class="block text-sm font-bold text-slate-800 mb-1.5">
                                ২. আপনার নাম <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="senderName" maxlength="45" placeholder="যেমন: মোহাম্মদ সাইফুল চৌধুরী" value="মোহাম্মদ সাইফুল চৌধুরী"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 outline-none text-sm font-semibold text-slate-900">
                        </div>
                        <div>
                            <label for="senderRole" class="block text-sm font-bold text-slate-800 mb-1.5">
                                ৩. পদবি / এলাকা (ঐচ্ছিক)
                            </label>
                            <input type="text" id="senderRole" maxlength="55" placeholder="যেমন: শুভাকাঙ্ক্ষী, ঢাকা" value="সদস্য ও শুভাকাঙ্ক্ষী, ঢাকা"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 outline-none text-sm text-slate-800">
                        </div>
                    </div>

                    <!-- 3. Badge Title -->
                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1.5">৪. কার্ডের শিরোনাম (রিবন)</label>
                        <div class="grid grid-cols-2 gap-2" id="badgeOptions">
                            <button type="button" data-badge="শুভেচ্ছা ও অভিনন্দন" class="badge-btn px-3 py-2 rounded-xl text-xs font-bold border bg-brand-900 text-amber-300 border-brand-900 transition">শুভেচ্ছা ও অভিনন্দন</button>
                            <button type="button" data-badge="উষ্ণ স্বাগতম ও শুভেচ্ছা" class="badge-btn px-3 py-2 rounded-xl text-xs font-bold border bg-white text-slate-700 border-slate-200 hover:bg-slate-50 transition">উষ্ণ স্বাগতম ও শুভেচ্ছা</button>
                            <button type="button" data-badge="আন্তরিক অভিনন্দন" class="badge-btn px-3 py-2 rounded-xl text-xs font-bold border bg-white text-slate-700 border-slate-200 hover:bg-slate-50 transition">আন্তরিক অভিনন্দন</button>
                            <button type="button" data-badge="স্বাগতম ও কৃতজ্ঞতা" class="badge-btn px-3 py-2 rounded-xl text-xs font-bold border bg-white text-slate-700 border-slate-200 hover:bg-slate-50 transition">স্বাগতম ও কৃতজ্ঞতা</button>
                        </div>
                    </div>

                    <!-- 4. Congratulation Message -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="senderMessage" class="block text-sm font-bold text-slate-800">৫. অভিনন্দন / স্বাগতম বার্তা</label>
                            <span class="text-[11px] text-slate-400" id="msgCharCount">0/180</span>
                        </div>
                        <textarea id="senderMessage" rows="3" maxlength="180"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 outline-none text-sm text-slate-800 leading-relaxed"
                            placeholder="আপনার শুভেচ্ছা বার্তা লিখুন...">ন্যায়বিচার ও মানবাধিকার প্রতিষ্ঠায় আন্তর্জাতিক মানবাধিকার আইন সহায়তাকারী ফাউন্ডেশন-এর অগ্রযাত্রা আরও সমৃদ্ধ ও সফল হোক — জানাই আন্তরিক অভিনন্দন ও শুভেচ্ছা!</textarea>

                        <!-- Quick Presets -->
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            <button type="button" class="preset-msg text-[11px] px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition font-medium"
                                data-msg="ন্যায়বিচার ও মানবাধিকার প্রতিষ্ঠায় আন্তর্জাতিক মানবাধিকার আইন সহায়তাকারী ফাউন্ডেশন-এর অগ্রযাত্রা আরও সমৃদ্ধ ও সফল হোক — জানাই আন্তরিক অভিনন্দন ও শুভেচ্ছা!">
                                বার্তা ১ (অগ্রযাত্রা)
                            </button>
                            <button type="button" class="preset-msg text-[11px] px-2.5 py-1 rounded-lg bg-brand-50 text-brand-800 border border-brand-200 hover:bg-brand-100 transition font-medium"
                                data-msg="মানুষের অধিকার ও আইনি সহায়তায় ফাউন্ডেশনের সকল সম্মানিত সদস্য ও নেতৃবৃন্দকে জানাই উষ্ণ স্বাগতম ও প্রাণঢালা অভিনন্দন!">
                                বার্তা ২ (স্বাগতম)
                            </button>
                            <button type="button" class="preset-msg text-[11px] px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100 transition font-medium"
                                data-msg="মানবতার কল্যাণে ও ন্যায়ের পথে অবিচল থাকার জন্য আন্তর্জাতিক মানবাধিকার আইন সহায়তাকারী ফাউন্ডেশনকে জানাই আন্তরিক শুভেচ্ছা ও শুভকামনা।">
                                বার্তা ৩ (শুভকামনা)
                            </button>
                        </div>
                    </div>

                    <!-- 5. Color Theme -->
                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-2">৬. কার্ডের ডিজাইন থিম বেছে নিন</label>
                        <div class="grid grid-cols-4 gap-2.5" id="themeSelector">
                            <button type="button" data-theme="navy" class="theme-swatch active rounded-xl p-2 border border-slate-200 bg-white text-center">
                                <span class="block w-full h-7 rounded-lg bg-gradient-to-br from-[#081a2b] to-[#0d3b66] border border-amber-400/60 mb-1"></span>
                                <span class="text-[11px] font-bold text-slate-700">রয়েল নেভি</span>
                            </button>
                            <button type="button" data-theme="emerald" class="theme-swatch rounded-xl p-2 border border-slate-200 bg-white text-center">
                                <span class="block w-full h-7 rounded-lg bg-gradient-to-br from-[#022c22] to-[#065f46] border border-amber-400/60 mb-1"></span>
                                <span class="text-[11px] font-bold text-slate-700">এমারেল্ড</span>
                            </button>
                            <button type="button" data-theme="maroon" class="theme-swatch rounded-xl p-2 border border-slate-200 bg-white text-center">
                                <span class="block w-full h-7 rounded-lg bg-gradient-to-br from-[#3b0718] to-[#7f1d1d] border border-amber-400/60 mb-1"></span>
                                <span class="text-[11px] font-bold text-slate-700">রয়েল মেরুন</span>
                            </button>
                            <button type="button" data-theme="pearl" class="theme-swatch rounded-xl p-2 border border-slate-200 bg-white text-center">
                                <span class="block w-full h-7 rounded-lg bg-gradient-to-br from-[#fffbeb] to-[#fef3c7] border border-amber-500 mb-1"></span>
                                <span class="text-[11px] font-bold text-slate-700">ক্লাসিক গোল্ড</span>
                            </button>
                        </div>
                    </div>

                    <!-- Download CTA -->
                    <div class="pt-2">
                        <button type="button" id="downloadCardBtn"
                            class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-slate-950 font-bold text-base shadow-lg shadow-amber-500/25 transition flex items-center justify-center gap-2.5 cursor-pointer">
                            <i class="fa-solid fa-download text-lg"></i>
                            <span>হাই-কোয়ালিটি কার্ড ডাউনলোড করুন (PNG)</span>
                        </button>
                        <p class="text-[11px] text-center text-slate-500 mt-2">
                            <i class="fa-solid fa-circle-check text-emerald-600 mr-1"></i>
                            ফেসবুক, হোয়াটসঅ্যাপ ও প্রিন্টের জন্য উপযোগী (১০৮০ × ১২৬০ পিক্সেল)
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Live Card Preview -->
            <div class="lg:col-span-7 lg:sticky lg:top-24">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 sm:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm sm:text-base font-bold text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-eye text-brand-700"></i>
                            কার্ডের লাইভ প্রিভিউ
                        </h3>
                        <button type="button" id="downloadCardBtnTop" class="px-3.5 py-1.5 rounded-lg bg-brand-900 hover:bg-brand-800 text-amber-300 text-xs font-bold transition flex items-center gap-1.5">
                            <i class="fa-solid fa-download"></i>ডাউনলোড
                        </button>
                    </div>

                    <div class="canvas-wrapper rounded-xl p-3 sm:p-6 flex items-center justify-center border border-slate-200">
                        <canvas id="welcomeCardCanvas" width="1080" height="1260"
                            class="w-full max-w-[520px] h-auto rounded-2xl shadow-2xl border border-slate-300/60 bg-[#081a2b]"></canvas>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('welcomeCardCanvas');
    const ctx = canvas.getContext('2d');

    @php
        $orgNameBn = $siteSettings['org_name_bn'] ?? 'আন্তর্জাতিক মানবাধিকার আইন সহায়তাকারী ফাউন্ডেশন';
        $orgNameEn = $siteSettings['org_name_en'] ?? 'INTERNATIONAL LEGAL AID & HUMAN RIGHTS FOUNDATION';
        $orgSlogan = $siteSettings['site_slogan'] ?? 'ন্যায় বিচার প্রতিষ্ঠায় আপোষহীন';
        $orgPhone = $siteSettings['site_phone'] ?? '01758343597';
        $orgWebsite = str_replace(['https://', 'http://'], '', $siteSettings['site_website'] ?? url('/'));
    @endphp
    const orgConfig = {
        nameBn: @json($orgNameBn),
        nameEn: @json($orgNameEn),
        slogan: @json($orgSlogan),
        phone: @json($orgPhone),
        website: @json($orgWebsite),
        logoUrl: @json($siteLogo),
    };

    const themes = {
        navy: {
            bgTop: '#061526',
            bgMid: '#0d2b45',
            bgBot: '#05101d',
            glow: 'rgba(245, 158, 11, 0.22)',
            borderOuter: '#d97706',
            borderInner: 'rgba(251, 191, 36, 0.45)',
            titleText: '#ffffff',
            subtitleText: '#fcd34d',
            ribbonBg1: '#f59e0b',
            ribbonBg2: '#d97706',
            ribbonText: '#081a2b',
            nameText: '#fbbf24',
            roleText: '#e2e8f0',
            msgBoxBg: 'rgba(255, 255, 255, 0.07)',
            msgBoxBorder: 'rgba(251, 191, 36, 0.35)',
            msgText: '#f8fafc',
            quoteColor: 'rgba(251, 191, 36, 0.35)',
            footerBg: 'rgba(0, 0, 0, 0.35)',
            footerText: '#cbd5e1',
            placeholderBg: '#0f3456',
            placeholderFg: '#94a3b8',
        },
        emerald: {
            bgTop: '#022c22',
            bgMid: '#064e3b',
            bgBot: '#021e17',
            glow: 'rgba(251, 191, 36, 0.2)',
            borderOuter: '#f59e0b',
            borderInner: 'rgba(251, 191, 36, 0.45)',
            titleText: '#ffffff',
            subtitleText: '#fde68a',
            ribbonBg1: '#fbbf24',
            ribbonBg2: '#d97706',
            ribbonText: '#022c22',
            nameText: '#fcd34d',
            roleText: '#d1fae5',
            msgBoxBg: 'rgba(255, 255, 255, 0.08)',
            msgBoxBorder: 'rgba(251, 191, 36, 0.35)',
            msgText: '#ecfdf5',
            quoteColor: 'rgba(251, 191, 36, 0.35)',
            footerBg: 'rgba(0, 0, 0, 0.35)',
            footerText: '#a7f3d0',
            placeholderBg: '#065f46',
            placeholderFg: '#a7f3d0',
        },
        maroon: {
            bgTop: '#330614',
            bgMid: '#580c24',
            bgBot: '#24040e',
            glow: 'rgba(245, 158, 11, 0.22)',
            borderOuter: '#f59e0b',
            borderInner: 'rgba(253, 224, 71, 0.45)',
            titleText: '#ffffff',
            subtitleText: '#fde68a',
            ribbonBg1: '#fbbf24',
            ribbonBg2: '#d97706',
            ribbonText: '#330614',
            nameText: '#fcd34d',
            roleText: '#ffe4e6',
            msgBoxBg: 'rgba(255, 255, 255, 0.08)',
            msgBoxBorder: 'rgba(251, 191, 36, 0.35)',
            msgText: '#fff1f2',
            quoteColor: 'rgba(251, 191, 36, 0.35)',
            footerBg: 'rgba(0, 0, 0, 0.35)',
            footerText: '#fecdd3',
            placeholderBg: '#6b122e',
            placeholderFg: '#fda4af',
        },
        pearl: {
            bgTop: '#fffdf7',
            bgMid: '#fef8e7',
            bgBot: '#fdf2d6',
            glow: 'rgba(217, 119, 6, 0.14)',
            borderOuter: '#b45309',
            borderInner: 'rgba(13, 43, 69, 0.25)',
            titleText: '#0d2b45',
            subtitleText: '#b45309',
            ribbonBg1: '#0d2b45',
            ribbonBg2: '#07457d',
            ribbonText: '#fbbf24',
            nameText: '#0d2b45',
            roleText: '#475569',
            msgBoxBg: 'rgba(255, 255, 255, 0.85)',
            msgBoxBorder: 'rgba(180, 83, 9, 0.3)',
            msgText: '#1e293b',
            quoteColor: 'rgba(217, 119, 6, 0.25)',
            footerBg: '#0d2b45',
            footerText: '#f8fafc',
            placeholderBg: '#e2e8f0',
            placeholderFg: '#64748b',
        }
    };

    const state = {
        theme: 'navy',
        badge: 'শুভেচ্ছা ও অভিনন্দন',
        name: document.getElementById('senderName').value,
        role: document.getElementById('senderRole').value,
        message: document.getElementById('senderMessage').value,
        zoom: 1,
        panX: 0,
        panY: 0,
        userImg: null,
        logoImg: null,
    };

    // Load organization logo
    const logoImage = new Image();
    logoImage.crossOrigin = 'anonymous';
    logoImage.onload = () => {
        state.logoImg = logoImage;
        drawCard();
    };
    logoImage.onerror = () => drawCard();
    logoImage.src = orgConfig.logoUrl;

    // Helper: draw rounded rectangle
    function roundRectPath(x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.lineTo(x + w - r, y);
        ctx.quadraticCurveTo(x + w, y, x + w, y + r);
        ctx.lineTo(x + w, y + h - r);
        ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
        ctx.lineTo(x + r, y + h);
        ctx.quadraticCurveTo(x, y + h, x, y + h - r);
        ctx.lineTo(x, y + r);
        ctx.quadraticCurveTo(x, y, x + r, y);
        ctx.closePath();
    }

    // Helper: wrap text by words
    function wrapText(text, maxWidth, font) {
        ctx.font = font;
        const paragraphs = String(text || '').split('\n');
        const lines = [];
        for (const para of paragraphs) {
            const words = para.trim().split(/\s+/);
            let currentLine = '';
            for (const word of words) {
                const testLine = currentLine ? currentLine + ' ' + word : word;
                if (ctx.measureText(testLine).width > maxWidth && currentLine) {
                    lines.push(currentLine);
                    currentLine = word;
                } else {
                    currentLine = testLine;
                }
            }
            if (currentLine) lines.push(currentLine);
        }
        return lines;
    }

    function drawCornerOrnament(x, y, dx, dy, color) {
        ctx.save();
        ctx.strokeStyle = color;
        ctx.lineWidth = 3;
        ctx.beginPath();
        ctx.moveTo(x, y + dy * 48);
        ctx.lineTo(x, y);
        ctx.lineTo(x + dx * 48, y);
        ctx.stroke();

        ctx.fillStyle = color;
        ctx.beginPath();
        ctx.arc(x + dx * 12, y + dy * 12, 4, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
    }

    function createGoldGrad(x1, y1, x2, y2, isDarkTheme) {
        const g = ctx.createLinearGradient(x1, y1, x2, y2);
        if (isDarkTheme) {
            g.addColorStop(0, '#b45309');
            g.addColorStop(0.25, '#fbbf24');
            g.addColorStop(0.5, '#fef08a');
            g.addColorStop(0.75, '#f59e0b');
            g.addColorStop(1, '#92400e');
        } else {
            g.addColorStop(0, '#92400e');
            g.addColorStop(0.35, '#d97706');
            g.addColorStop(0.55, '#fbbf24');
            g.addColorStop(1, '#78350f');
        }
        return g;
    }

    function drawBackgroundPattern(W, H, strokeColor) {
        ctx.save();
        ctx.strokeStyle = strokeColor;
        ctx.lineWidth = 1;
        const step = 64;
        for (let x = -step; x < W + step; x += step) {
            for (let y = -step; y < H + step; y += step) {
                ctx.beginPath();
                ctx.moveTo(x, y - step / 2);
                ctx.lineTo(x + step / 2, y);
                ctx.lineTo(x, y + step / 2);
                ctx.lineTo(x - step / 2, y);
                ctx.closePath();
                ctx.stroke();
            }
        }
        ctx.restore();
    }

    function drawSparkle(x, y, size, color) {
        ctx.save();
        ctx.fillStyle = color;
        ctx.beginPath();
        ctx.moveTo(x, y - size);
        ctx.quadraticCurveTo(x, y, x + size, y);
        ctx.quadraticCurveTo(x, y, x, y + size);
        ctx.quadraticCurveTo(x, y, x - size, y);
        ctx.quadraticCurveTo(x, y, x, y - size);
        ctx.closePath();
        ctx.fill();
        ctx.restore();
    }

    function drawLaurelWreath(cx, cy, r, goldGrad) {
        ctx.save();
        ctx.fillStyle = goldGrad;
        ctx.strokeStyle = goldGrad;
        const leafCount = 11;
        for (const side of [-1, 1]) {
            for (let i = 0; i < leafCount; i++) {
                const t = i / (leafCount - 1);
                const angle = Math.PI / 2 + side * (0.18 + t * 1.65);
                const lx = cx + Math.cos(angle) * (r + 24);
                const ly = cy + Math.sin(angle) * (r + 24);
                const leafLen = 18 - t * 4;
                const leafWid = 7.5 - t * 1.5;

                ctx.save();
                ctx.translate(lx, ly);
                ctx.rotate(angle + side * 0.45);
                ctx.beginPath();
                ctx.ellipse(0, 0, leafLen, leafWid, 0, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();

                const lx2 = cx + Math.cos(angle) * (r + 13);
                const ly2 = cy + Math.sin(angle) * (r + 13);
                ctx.save();
                ctx.translate(lx2, ly2);
                ctx.rotate(angle - side * 0.25);
                ctx.globalAlpha = 0.85;
                ctx.beginPath();
                ctx.ellipse(0, 0, leafLen * 0.78, leafWid * 0.78, 0, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            }
        }
        ctx.restore();
    }

    function drawCeremonialRibbon(cx, y, w, h, t, isDark, text) {
        const x = cx - w / 2;
        const tailW = 34;
        const tailDrop = 12;

        ctx.save();
        ctx.fillStyle = isDark ? '#92400e' : '#081a2b';
        ctx.beginPath();
        ctx.moveTo(x + 12, y + tailDrop);
        ctx.lineTo(x - tailW, y + tailDrop);
        ctx.lineTo(x - tailW + 16, y + h / 2 + tailDrop);
        ctx.lineTo(x - tailW, y + h + tailDrop);
        ctx.lineTo(x + 16, y + h + tailDrop);
        ctx.closePath();
        ctx.fill();

        ctx.beginPath();
        ctx.moveTo(x + w - 12, y + tailDrop);
        ctx.lineTo(x + w + tailW, y + tailDrop);
        ctx.lineTo(x + w + tailW - 16, y + h / 2 + tailDrop);
        ctx.lineTo(x + w + tailW, y + h + tailDrop);
        ctx.lineTo(x + w - 16, y + h + tailDrop);
        ctx.closePath();
        ctx.fill();

        ctx.shadowColor = 'rgba(0,0,0,0.35)';
        ctx.shadowBlur = 18;
        ctx.shadowOffsetY = 7;
        const ribGrad = ctx.createLinearGradient(x, y, x + w, y + h);
        ribGrad.addColorStop(0, t.ribbonBg1);
        ribGrad.addColorStop(0.5, isDark ? '#fde68a' : t.ribbonBg2);
        ribGrad.addColorStop(1, t.ribbonBg2);
        ctx.fillStyle = ribGrad;
        roundRectPath(x, y, w, h, 14);
        ctx.fill();
        ctx.restore();

        ctx.save();
        ctx.strokeStyle = isDark ? 'rgba(120, 53, 15, 0.35)' : 'rgba(251, 191, 36, 0.45)';
        ctx.lineWidth = 1.5;
        roundRectPath(x + 6, y + 6, w - 12, h - 12, 10);
        ctx.stroke();

        ctx.fillStyle = t.ribbonText;
        ctx.font = '700 26px "Hind Siliguri", sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(text, cx, y + h / 2 + 1);
        ctx.restore();
    }

    function drawCard() {
        const W = canvas.width;
        const H = canvas.height;
        const t = themes[state.theme];
        const isDark = state.theme !== 'pearl';
        const goldGrad = createGoldGrad(0, 0, W, H, isDark);

        ctx.clearRect(0, 0, W, H);

        // 1. Rich Background Gradient & Subtle Lattice Pattern
        const bgGrad = ctx.createLinearGradient(0, 0, 0, H);
        bgGrad.addColorStop(0, t.bgTop);
        bgGrad.addColorStop(0.48, t.bgMid);
        bgGrad.addColorStop(1, t.bgBot);
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, W, H);

        drawBackgroundPattern(W, H, isDark ? 'rgba(251, 191, 36, 0.035)' : 'rgba(180, 83, 9, 0.04)');

        // Top ceremonial spotlight & portrait halo
        const topSpot = ctx.createRadialGradient(W / 2, 0, 20, W / 2, 80, 560);
        topSpot.addColorStop(0, isDark ? 'rgba(251, 191, 36, 0.16)' : 'rgba(251, 191, 36, 0.18)');
        topSpot.addColorStop(1, 'transparent');
        ctx.fillStyle = topSpot;
        ctx.fillRect(0, 0, W, 560);

        const portraitGlow = ctx.createRadialGradient(W / 2, 540, 20, W / 2, 540, 340);
        portraitGlow.addColorStop(0, t.glow);
        portraitGlow.addColorStop(1, 'transparent');
        ctx.fillStyle = portraitGlow;
        ctx.fillRect(0, 220, W, 640);

        // 2. Ornamental Double Metallic Gold Frame
        ctx.strokeStyle = goldGrad;
        ctx.lineWidth = 6;
        roundRectPath(22, 22, W - 44, H - 44, 24);
        ctx.stroke();

        ctx.strokeStyle = t.borderInner;
        ctx.lineWidth = 2;
        roundRectPath(36, 36, W - 72, H - 72, 16);
        ctx.stroke();

        drawCornerOrnament(54, 54, 1, 1, t.borderOuter);
        drawCornerOrnament(W - 54, 54, -1, 1, t.borderOuter);
        drawCornerOrnament(54, H - 54, 1, -1, t.borderOuter);
        drawCornerOrnament(W - 54, H - 54, -1, -1, t.borderOuter);

        // Decorative celebratory sparkles
        drawSparkle(155, 145, 10, isDark ? 'rgba(253, 224, 71, 0.45)' : 'rgba(217, 119, 6, 0.35)');
        drawSparkle(W - 155, 145, 10, isDark ? 'rgba(253, 224, 71, 0.45)' : 'rgba(217, 119, 6, 0.35)');
        drawSparkle(220, 470, 12, isDark ? 'rgba(253, 224, 71, 0.5)' : 'rgba(217, 119, 6, 0.4)');
        drawSparkle(W - 220, 470, 12, isDark ? 'rgba(253, 224, 71, 0.5)' : 'rgba(217, 119, 6, 0.4)');
        drawSparkle(185, 620, 8, isDark ? 'rgba(253, 224, 71, 0.35)' : 'rgba(217, 119, 6, 0.25)');
        drawSparkle(W - 185, 620, 8, isDark ? 'rgba(253, 224, 71, 0.35)' : 'rgba(217, 119, 6, 0.25)');

        // 3. Organization Logo Crest at Top
        const logoCY = 108;
        const logoR = 46;
        ctx.save();
        ctx.shadowColor = 'rgba(0,0,0,0.3)';
        ctx.shadowBlur = 16;
        ctx.beginPath();
        ctx.arc(W / 2, logoCY, logoR + 7, 0, Math.PI * 2);
        ctx.fillStyle = '#ffffff';
        ctx.fill();
        ctx.lineWidth = 4;
        ctx.strokeStyle = goldGrad;
        ctx.stroke();
        ctx.restore();

        ctx.save();
        if (state.logoImg) {
            ctx.beginPath();
            ctx.arc(W / 2, logoCY, logoR, 0, Math.PI * 2);
            ctx.clip();
            const aspect = state.logoImg.width / state.logoImg.height;
            let drawW = logoR * 1.85;
            let drawH = drawW / aspect;
            if (drawH > logoR * 1.85) {
                drawH = logoR * 1.85;
                drawW = drawH * aspect;
            }
            ctx.drawImage(state.logoImg, W / 2 - drawW / 2, logoCY - drawH / 2, drawW, drawH);
        }
        ctx.restore();

        // 4. Organization Name (Bengali + English)
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';

        const orgBnLines = wrapText(orgConfig.nameBn, 880, '700 32px "Hind Siliguri", sans-serif');
        let textY = 192;
        ctx.fillStyle = t.titleText;
        ctx.font = '700 32px "Hind Siliguri", sans-serif';
        orgBnLines.slice(0, 2).forEach((line, idx) => {
            ctx.fillText(line, W / 2, textY + idx * 38);
        });

        const afterBnY = textY + (Math.min(orgBnLines.length, 2) - 1) * 38 + 32;
        ctx.fillStyle = t.subtitleText;
        ctx.font = '700 15px "Plus Jakarta Sans", sans-serif';
        ctx.fillText(orgConfig.nameEn.toUpperCase(), W / 2, afterBnY);

        // 5. Ceremonial 3D Ribbon Badge
        const ribbonY = afterBnY + 34;
        const ribbonH = 56;
        drawCeremonialRibbon(W / 2, ribbonY, 450, ribbonH, t, isDark, state.badge || 'শুভেচ্ছা ও অভিনন্দন');

        // 6. User Circular Portrait with Golden Laurel Wreath
        const photoCY = ribbonY + ribbonH + 195;
        const photoR = 142;

        drawLaurelWreath(W / 2, photoCY, photoR, goldGrad);

        // Outer thin halo ring
        ctx.save();
        ctx.beginPath();
        ctx.arc(W / 2, photoCY, photoR + 12, 0, Math.PI * 2);
        ctx.strokeStyle = t.borderInner;
        ctx.lineWidth = 2.5;
        ctx.stroke();

        // Main metallic gold bezel
        ctx.shadowColor = 'rgba(0,0,0,0.45)';
        ctx.shadowBlur = 26;
        ctx.shadowOffsetY = 8;
        ctx.beginPath();
        ctx.arc(W / 2, photoCY, photoR + 6, 0, Math.PI * 2);
        ctx.fillStyle = goldGrad;
        ctx.fill();
        ctx.restore();

        // Inner clipped photo
        ctx.save();
        ctx.beginPath();
        ctx.arc(W / 2, photoCY, photoR, 0, Math.PI * 2);
        ctx.clip();

        if (state.userImg) {
            const img = state.userImg;
            const boxSize = photoR * 2;
            const scale = Math.max(boxSize / img.width, boxSize / img.height) * state.zoom;
            const drawW = img.width * scale;
            const drawH = img.height * scale;
            const drawX = (W / 2) - drawW / 2 + Number(state.panX);
            const drawY = photoCY - drawH / 2 + Number(state.panY);
            ctx.fillStyle = t.placeholderBg;
            ctx.fillRect(W / 2 - photoR, photoCY - photoR, boxSize, boxSize);
            ctx.drawImage(img, drawX, drawY, drawW, drawH);
        } else {
            ctx.fillStyle = t.placeholderBg;
            ctx.fillRect(W / 2 - photoR, photoCY - photoR, photoR * 2, photoR * 2);

            ctx.fillStyle = t.placeholderFg;
            ctx.beginPath();
            ctx.arc(W / 2, photoCY - 28, 44, 0, Math.PI * 2);
            ctx.fill();

            ctx.beginPath();
            ctx.arc(W / 2, photoCY + 102, 80, Math.PI, 0);
            ctx.fill();

            ctx.fillStyle = t.titleText;
            ctx.font = '600 21px "Hind Siliguri", sans-serif';
            ctx.fillText('আপনার ছবি আপলোড করুন', W / 2, photoCY + 50);
        }
        ctx.restore();

        // Small golden star crest at bottom center of portrait ring
        drawSparkle(W / 2, photoCY + photoR + 6, 13, isDark ? '#fef08a' : '#d97706');

        // 7. "শুভেচ্ছান্তে" label + Sender Name & Role
        const labelY = photoCY + photoR + 74;
        ctx.fillStyle = t.subtitleText;
        ctx.font = '600 19px "Hind Siliguri", sans-serif';
        ctx.fillText('— শুভেচ্ছান্তে —', W / 2, labelY);

        const nameY = labelY + 48;
        ctx.fillStyle = t.nameText;
        ctx.font = '700 42px "Hind Siliguri", sans-serif';
        ctx.fillText(state.name.trim() || 'আপনার নাম এখানে বসবে', W / 2, nameY);

        let roleOffset = 0;
        if (state.role && state.role.trim()) {
            roleOffset = 46;
            ctx.fillStyle = t.roleText;
            ctx.font = '500 23px "Hind Siliguri", sans-serif';
            ctx.fillText(state.role.trim(), W / 2, nameY + roleOffset);
        }

        // 8. Congratulation Message Card with Gold Accent Lines
        const msgBoxY = nameY + roleOffset + 54;
        const msgBoxW = 910;
        const msgBoxH = 204;
        const msgBoxX = (W - msgBoxW) / 2;

        ctx.save();
        ctx.fillStyle = t.msgBoxBg;
        ctx.strokeStyle = t.msgBoxBorder;
        ctx.lineWidth = 2;
        roundRectPath(msgBoxX, msgBoxY, msgBoxW, msgBoxH, 20);
        ctx.fill();
        ctx.stroke();

        ctx.fillStyle = goldGrad;
        roundRectPath(W / 2 - 70, msgBoxY - 2, 140, 4, 2);
        ctx.fill();
        ctx.restore();

        // Decorative Quote Marks
        ctx.fillStyle = t.quoteColor;
        ctx.font = '700 84px Georgia, serif';
        ctx.textAlign = 'left';
        ctx.fillText('“', msgBoxX + 24, msgBoxY + 52);
        ctx.textAlign = 'right';
        ctx.fillText('”', msgBoxX + msgBoxW - 24, msgBoxY + msgBoxH - 4);

        // Message lines centered vertically inside box
        ctx.textAlign = 'center';
        const msgLines = wrapText(state.message, msgBoxW - 110, '500 25px "Hind Siliguri", sans-serif').slice(0, 4);
        const lineHeight = 36;
        const totalTextH = msgLines.length * lineHeight;
        const startMsgY = msgBoxY + (msgBoxH - totalTextH) / 2 + lineHeight / 2;

        ctx.fillStyle = t.msgText;
        ctx.font = '500 25px "Hind Siliguri", sans-serif';
        msgLines.forEach((line, i) => {
            ctx.fillText(line, W / 2, startMsgY + i * lineHeight);
        });

        // 9. Sleek Footer Bar
        const footerH = 66;
        const footerY = H - 38 - footerH;
        ctx.save();
        ctx.fillStyle = t.footerBg;
        roundRectPath(39, footerY, W - 78, footerH, 14);
        ctx.fill();

        ctx.strokeStyle = t.borderInner;
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(60, footerY);
        ctx.lineTo(W - 60, footerY);
        ctx.stroke();
        ctx.restore();

        ctx.fillStyle = t.footerText;
        ctx.font = '600 19px "Hind Siliguri", sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(`${orgConfig.slogan}   •   ${orgConfig.website}`, W / 2, footerY + footerH / 2 + 1);
    }

    // Bind text inputs
    const nameInput = document.getElementById('senderName');
    const roleInput = document.getElementById('senderRole');
    const msgInput = document.getElementById('senderMessage');
    const msgCount = document.getElementById('msgCharCount');

    function updateCharCount() {
        msgCount.textContent = `${msgInput.value.length}/180`;
    }
    updateCharCount();

    nameInput.addEventListener('input', (e) => { state.name = e.target.value; drawCard(); });
    roleInput.addEventListener('input', (e) => { state.role = e.target.value; drawCard(); });
    msgInput.addEventListener('input', (e) => { state.message = e.target.value; updateCharCount(); drawCard(); });

    // Badge buttons
    document.querySelectorAll('.badge-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.badge-btn').forEach(b => {
                b.className = 'badge-btn px-3 py-2 rounded-xl text-xs font-bold border bg-white text-slate-700 border-slate-200 hover:bg-slate-50 transition';
            });
            btn.className = 'badge-btn px-3 py-2 rounded-xl text-xs font-bold border bg-brand-900 text-amber-300 border-brand-900 transition';
            state.badge = btn.dataset.badge;
            drawCard();
        });
    });

    // Preset messages
    document.querySelectorAll('.preset-msg').forEach(btn => {
        btn.addEventListener('click', () => {
            msgInput.value = btn.dataset.msg;
            state.message = btn.dataset.msg;
            updateCharCount();
            drawCard();
        });
    });

    // Theme swatches
    document.querySelectorAll('.theme-swatch').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.theme-swatch').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            state.theme = btn.dataset.theme;
            drawCard();
        });
    });

    // Photo Upload & Drag-Drop
    const photoInput = document.getElementById('photoInput');
    const dropZone = document.getElementById('dropZone');
    const photoAdjustControls = document.getElementById('photoAdjustControls');
    const photoZoom = document.getElementById('photoZoom');
    const photoPanX = document.getElementById('photoPanX');
    const photoPanY = document.getElementById('photoPanY');

    function handlePhotoFile(file) {
        if (!file || !file.type.startsWith('image/')) return;
        document.getElementById('photoFileName').textContent = file.name;
        const reader = new FileReader();
        reader.onload = (ev) => {
            const img = new Image();
            img.onload = () => {
                state.userImg = img;
                state.zoom = 1;
                state.panX = 0;
                state.panY = 0;
                photoZoom.value = 1;
                photoPanX.value = 0;
                photoPanY.value = 0;
                photoAdjustControls.classList.remove('hidden');
                drawCard();
            };
            img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    }

    photoInput.addEventListener('change', (e) => handlePhotoFile(e.target.files[0]));
    dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('border-brand-600', 'bg-brand-50'); });
    dropZone.addEventListener('dragleave', () => { dropZone.classList.remove('border-brand-600', 'bg-brand-50'); });
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-brand-600', 'bg-brand-50');
        if (e.dataTransfer.files.length) handlePhotoFile(e.dataTransfer.files[0]);
    });

    photoZoom.addEventListener('input', (e) => { state.zoom = parseFloat(e.target.value); drawCard(); });
    photoPanX.addEventListener('input', (e) => { state.panX = parseInt(e.target.value, 10); drawCard(); });
    photoPanY.addEventListener('input', (e) => { state.panY = parseInt(e.target.value, 10); drawCard(); });
    document.getElementById('resetPhotoAdjBtn').addEventListener('click', () => {
        state.zoom = 1; state.panX = 0; state.panY = 0;
        photoZoom.value = 1; photoPanX.value = 0; photoPanY.value = 0;
        drawCard();
    });

    // Download PNG
    function downloadCard() {
        drawCard();
        const link = document.createElement('a');
        const safeName = (state.name || 'congratulation-card').trim().replace(/\s+/g, '-').toLowerCase();
        link.download = `welcome-card-${safeName}.png`;
        link.href = canvas.toDataURL('image/png', 1.0);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    document.getElementById('downloadCardBtn').addEventListener('click', downloadCard);
    document.getElementById('downloadCardBtnTop').addEventListener('click', downloadCard);

    // Copy Share Link
    document.getElementById('copyShareLinkBtn').addEventListener('click', async function () {
        const url = window.location.href;
        try {
            await navigator.clipboard.writeText(url);
            const original = this.innerHTML;
            this.innerHTML = '<i class="fa-solid fa-check text-emerald-400"></i><span>লিংক কপি হয়েছে!</span>';
            setTimeout(() => { this.innerHTML = original; }, 2200);
        } catch (err) {
            prompt('নিচের লিংকটি কপি করুন:', url);
        }
    });

    // Wait for Google Fonts to load before initial draw
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(() => drawCard());
    } else {
        drawCard();
    }
});
</script>
@endsection
