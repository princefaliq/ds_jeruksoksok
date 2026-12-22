<!-- Filter Bar -->
<form action="{{ route('public.documents.index') }}" method="GET" class="flex flex-wrap justify-center gap-2 md:gap-3 mb-6 w-full max-w-[800px]">
    
    <!-- Filter Tahun -->
    <select name="year" onchange="this.form.submit()" class="appearance-none bg-white/10 border border-white/30 text-white text-xs md:text-sm font-medium rounded-lg px-4 py-2 pr-8 cursor-pointer backdrop-blur-md focus:outline-none focus:border-[#f7c35c] focus:bg-[#f7c35c]/10" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23f7c35c\' stroke-width=\'2.5\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3e%3cpolyline points=\'6 9 12 15 18 9\'/%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 12px;">
        <option value="" class="bg-[#0b2b4b]">Semua Tahun</option>
        @foreach($years as $year)
            <option value="{{ $year }}" class="bg-[#0b2b4b]" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
        @endforeach
    </select>

    <!-- Filter Jenis Dokumen -->
    <select name="type" onchange="this.form.submit()" class="appearance-none bg-white/10 border border-white/30 text-white text-xs md:text-sm font-medium rounded-lg px-4 py-2 pr-8 cursor-pointer backdrop-blur-md focus:outline-none focus:border-[#f7c35c] focus:bg-[#f7c35c]/10 max-w-[200px] truncate" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23f7c35c\' stroke-width=\'2.5\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3e%3cpolyline points=\'6 9 12 15 18 9\'/%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 12px;">
        <option value="" class="bg-[#0b2b4b]">Semua Jenis</option>
        @foreach($documentTypes as $type)
            <option value="{{ $type->id }}" class="bg-[#0b2b4b]" {{ request('type') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
        @endforeach
    </select>

    <!-- Filter Format -->
    <select name="format" onchange="this.form.submit()" class="appearance-none bg-white/10 border border-white/30 text-white text-xs md:text-sm font-medium rounded-lg px-4 py-2 pr-8 cursor-pointer backdrop-blur-md focus:outline-none focus:border-[#f7c35c] focus:bg-[#f7c35c]/10" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23f7c35c\' stroke-width=\'2.5\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3e%3cpolyline points=\'6 9 12 15 18 9\'/%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 12px;">
        <option value="" class="bg-[#0b2b4b]">Semua Format</option>
        <option value="pdf" class="bg-[#0b2b4b]" {{ request('format') == 'pdf' ? 'selected' : '' }}>PDF</option>
        <option value="docx" class="bg-[#0b2b4b]" {{ request('format') == 'docx' ? 'selected' : '' }}>DOCX</option>
        <option value="xlsx" class="bg-[#0b2b4b]" {{ request('format') == 'xlsx' ? 'selected' : '' }}>XLSX</option>
    </select>

    <!-- Filter Urutkan -->
    <select name="sort" onchange="this.form.submit()" class="appearance-none bg-white/10 border border-white/30 text-white text-xs md:text-sm font-medium rounded-lg px-4 py-2 pr-8 cursor-pointer backdrop-blur-md focus:outline-none focus:border-[#f7c35c] focus:bg-[#f7c35c]/10" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23f7c35c\' stroke-width=\'2.5\' stroke-linecap=\'round\' stroke-linejoin=\'round\'%3e%3cpolyline points=\'6 9 12 15 18 9\'/%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 12px;">
        <option value="terbaru" class="bg-[#0b2b4b]" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
        <option value="populer" class="bg-[#0b2b4b]" {{ request('sort') == 'populer' ? 'selected' : '' }}>Terpopuler</option>
    </select>

</form>