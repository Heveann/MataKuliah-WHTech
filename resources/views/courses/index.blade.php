@extends('layouts.app')

@section('title', 'Daftar Mata Kuliah')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Page Header -->
    <div class="mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Daftar Mata Kuliah</h1>
        <p class="text-lg text-gray-600">
            Berikut adalah daftar lengkap mata kuliah yang tersedia di program studi kami.
        </p>
    </div>

    <!-- Searchbar with State Visual -->
    <div class="mb-8">
        <div class="relative w-full max-w-lg">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400 pointer-events-none" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input 
                type="text" 
                id="searchInput" 
                placeholder="Cari mata kuliah..." 
                class="w-full px-4 py-3 pl-12 bg-white border-2 border-gray-300 rounded-lg text-sm transition-all duration-200 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 hover:border-gray-400"
            >
        </div>
    </div>

    <!-- Filter Info -->
    <div class="mb-8 flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
        <div class="text-sm text-gray-600">
            Total: <span class="font-bold text-blue-600" id="totalCount">{{ $courses->count() }}</span> Mata Kuliah
            <span id="filteredInfo" class="text-gray-400 hidden"> • <span id="filteredCount">0</span> ditemukan</span>
        </div>
    </div>

    <!-- Desktop View - Table -->
    <div class="hidden lg:block bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Kode</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Nama Mata Kuliah</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold">SKS</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Dosen Pengampu</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Kategori</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200" id="courseTableBody">
                @foreach($courses as $course)
                <tr class="hover:bg-gray-50 transition course-row" data-code="{{ $course->course_code }}" data-name="{{ $course->name }}" data-lecturer="{{ $course->lecturer }}">
                    <td class="px-6 py-4 text-sm font-semibold text-blue-600">
                        {{ $course->course_code }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                        {{ $course->name }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-600 text-sm font-bold">
                            {{ $course->sks }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $course->lecturer }}
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if($course->category === 'Wajib')
                                bg-red-100 text-red-800
                            @else
                                bg-green-100 text-green-800
                            @endif
                        ">
                            {{ $course->category }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Mobile View - Cards -->
    <div class="lg:hidden grid grid-cols-1 md:grid-cols-2 gap-6" id="courseCardsContainer">
        @foreach($courses as $course)
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden course-card" data-code="{{ $course->course_code }}" data-name="{{ $course->name }}" data-lecturer="{{ $course->lecturer }}">
            <!-- Card Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-blue-100">{{ $course->course_code }}</span>
                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold text-white
                        @if($course->category === 'Wajib')
                            bg-red-500
                        @else
                            bg-green-500
                        @endif
                    ">
                        {{ $course->category }}
                    </span>
                </div>
            </div>

            <!-- Card Body -->
            <div class="px-6 py-4">
                <h3 class="text-lg font-bold text-gray-900 mb-4 line-clamp-2">
                    {{ $course->name }}
                </h3>

                <!-- Info Grid -->
                <div class="space-y-3">
                    <div class="flex items-center text-sm">
                        <span class="text-gray-500 w-20">SKS</span>
                        <span class="font-semibold text-gray-900">
                            <span class="inline-flex items-center justify-center h-7 w-7 rounded-full bg-blue-100 text-blue-600 font-bold">
                                {{ $course->sks }}
                            </span>
                        </span>
                    </div>

                    <div class="flex items-start text-sm">
                        <span class="text-gray-500 w-20">Dosen</span>
                        <span class="font-medium text-gray-900">{{ $course->lecturer }}</span>
                    </div>
                </div>
            </div>

            <!-- Card Footer -->
            <div class="bg-gray-50 px-6 py-3 border-t border-gray-200">
                <p class="text-xs text-gray-600 line-clamp-2">
                    {{ $course->description }}
                </p>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Empty State -->
    @if($courses->isEmpty())
    <div class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada mata kuliah</h3>
        <p class="mt-1 text-sm text-gray-500">Data mata kuliah belum tersedia.</p>
    </div>
    @endif

    <!-- No Results Found Message -->
    <div id="noResultsMessage" class="hidden text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada hasil</h3>
        <p class="mt-1 text-sm text-gray-500">Mata kuliah yang Anda cari tidak ditemukan.</p>
    </div>

    <!-- Pagination Section -->
    <div id="paginationContainer" class="mt-12 flex flex-col items-center gap-6">
        <div class="text-sm text-gray-600 text-center">
            Menampilkan <span id="paginationFrom" class="font-semibold">1</span> hingga <span id="paginationTo" class="font-semibold">10</span> dari <span id="paginationTotal" class="font-semibold">{{ $courses->total() }}</span> hasil
        </div>
        <nav class="flex gap-2 flex-wrap justify-center" id="paginationNav">
            <!-- Pagination buttons akan di-generate oleh JavaScript -->
        </nav>
    </div>

    <!-- Server-side Pagination Links (fallback) -->
    @if ($courses->hasPages())
    <div class="mt-12 flex justify-center">
        <div class="flex gap-2 flex-wrap">
            {{ $courses->links('pagination::tailwind') }}
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const courseTableBody = document.getElementById('courseTableBody');
    const courseCardsContainer = document.getElementById('courseCardsContainer');
    const noResultsMessage = document.getElementById('noResultsMessage');
    const filteredInfo = document.getElementById('filteredInfo');
    const filteredCount = document.getElementById('filteredCount');
    const paginationContainer = document.getElementById('paginationContainer');
    const paginationNav = document.getElementById('paginationNav');
    const paginationFrom = document.getElementById('paginationFrom');
    const paginationTo = document.getElementById('paginationTo');
    const paginationTotal = document.getElementById('paginationTotal');
    
    let debounceTimer;
    let currentPage = 1;
    let currentSearch = '';

    // Function to render table rows
    function renderTableRows(courses) {
        courseTableBody.innerHTML = '';
        courses.forEach(course => {
            const categoryClass = course.category === 'Wajib' 
                ? 'bg-red-100 text-red-800' 
                : 'bg-green-100 text-green-800';
            
            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50 transition course-row';
            row.innerHTML = `
                <td class="px-6 py-4 text-sm font-semibold text-blue-600">${course.course_code}</td>
                <td class="px-6 py-4 text-sm text-gray-900 font-medium">${course.name}</td>
                <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-600 text-sm font-bold">
                        ${course.sks}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-700">${course.lecturer}</td>
                <td class="px-6 py-4 text-sm">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${categoryClass}">
                        ${course.category}
                    </span>
                </td>
            `;
            courseTableBody.appendChild(row);
        });
    }

    // Function to render cards
    function renderCards(courses) {
        courseCardsContainer.innerHTML = '';
        courses.forEach(course => {
            const categoryBg = course.category === 'Wajib' ? 'bg-red-500' : 'bg-green-500';
            
            const card = document.createElement('div');
            card.className = 'bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden course-card';
            card.innerHTML = `
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-blue-100">${course.course_code}</span>
                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold text-white ${categoryBg}">
                            ${course.category}
                        </span>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 line-clamp-2">
                        ${course.name}
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center text-sm">
                            <span class="text-gray-500 w-20">SKS</span>
                            <span class="font-semibold text-gray-900">
                                <span class="inline-flex items-center justify-center h-7 w-7 rounded-full bg-blue-100 text-blue-600 font-bold">
                                    ${course.sks}
                                </span>
                            </span>
                        </div>
                        <div class="flex items-start text-sm">
                            <span class="text-gray-500 w-20">Dosen</span>
                            <span class="font-medium text-gray-900">${course.lecturer}</span>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-3 border-t border-gray-200">
                    <p class="text-xs text-gray-600 line-clamp-2">
                        ${course.description}
                    </p>
                </div>
            `;
            courseCardsContainer.appendChild(card);
        });
    }

    // Function to render pagination buttons
    function renderPagination(pagination) {
        paginationNav.innerHTML = '';
        const { current_page, last_page, from, to, total } = pagination;

        paginationFrom.textContent = from || 0;
        paginationTo.textContent = to || 0;
        paginationTotal.textContent = total || 0;

        if (last_page <= 1) {
            paginationContainer.classList.add('hidden');
            return;
        }

        paginationContainer.classList.remove('hidden');

        // Previous button
        if (current_page > 1) {
            const prevBtn = document.createElement('button');
            prevBtn.className = 'px-4 py-2 border-2 border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200';
            prevBtn.textContent = '← Sebelumnya';
            prevBtn.onclick = () => loadPage(current_page - 1);
            paginationNav.appendChild(prevBtn);
        }

        // Page numbers
        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                if (i === current_page - 2 || i === current_page + 2) {
                    const dots = document.createElement('span');
                    dots.className = 'px-2 py-2 text-gray-400';
                    dots.textContent = '...';
                    paginationNav.appendChild(dots);
                }

                const pageBtn = document.createElement('button');
                if (i === current_page) {
                    pageBtn.className = 'px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200';
                } else {
                    pageBtn.className = 'px-4 py-2 border-2 border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200';
                }
                pageBtn.textContent = i;
                pageBtn.onclick = () => loadPage(i);
                paginationNav.appendChild(pageBtn);
            }
        }

        // Next button
        if (current_page < last_page) {
            const nextBtn = document.createElement('button');
            nextBtn.className = 'px-4 py-2 border-2 border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200';
            nextBtn.textContent = 'Berikutnya →';
            nextBtn.onclick = () => loadPage(current_page + 1);
            paginationNav.appendChild(nextBtn);
        }
    }

    // Function to load page
    function loadPage(page) {
        currentPage = page;
        performSearch(currentSearch);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Function to perform search
    function performSearch(searchTerm) {
        currentSearch = searchTerm;
        const url = `/api/courses/search?q=${encodeURIComponent(searchTerm)}&page=${currentPage}`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
                renderTableRows(data.data);
                renderCards(data.data);
                renderPagination(data.pagination);
                
                if (data.data.length === 0) {
                    noResultsMessage.classList.remove('hidden');
                    filteredInfo.classList.add('hidden');
                    paginationContainer.classList.add('hidden');
                } else {
                    noResultsMessage.classList.add('hidden');
                    if (searchTerm !== '') {
                        filteredInfo.classList.remove('hidden');
                        filteredCount.textContent = data.pagination.total;
                    }
                }
            })
            .catch(error => console.error('Error:', error));
    }

    // Add event listener with debounce
    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const searchTerm = this.value.trim();
        currentPage = 1; // Reset to page 1 on new search
        
        debounceTimer = setTimeout(() => {
            performSearch(searchTerm);
        }, 300);
    });
});
</script>
@endsection
