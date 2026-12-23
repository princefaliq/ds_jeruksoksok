<footer class="bg-dark-950 text-slate-400 pt-16 pb-12 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-slate-800">

            {{-- KOLOM 1: IDENTITAS DESA --}}
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    @php
                        $logoPath = setting('site_logo');
                        $logoUrl = $logoPath ? asset('storage/' . $logoPath) : null;
                    @endphp

                    @if($logoUrl)
                        <div class="w-10 h-10 rounded-xl bg-white border border-slate-700 flex items-center justify-center overflow-hidden p-1">
                            <img src="{{ $logoUrl }}"
                                 alt="Logo {{ setting('village_name', 'Desa') }}"
                                 class="w-full h-full object-contain">
                        </div>
                    @else
                        <div class="w-10 h-10 rounded-xl bg-brand-600 flex items-center justify-center text-white">
                            <i class="fa-solid fa-shield-halved text-lg"></i>
                        </div>
                    @endif

                    <div>
                        <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Pemerintah Desa</span>
                        <span class="text-white font-extrabold">{{ strtoupper(setting('village_name', 'Jeruk SokSok')) }}</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-slate-400 max-w-md">
                    {{ setting('site_description', 'Portal resmi informasi, transparansi anggaran, dan pelayanan publik Pemerintah Desa Jeruk SokSok. Membangun desa yang maju, mandiri, dan sejahtera.') }}
                </p>
            </div>

            {{-- KOLOM 2: CONTACT US --}}
            <div>
                <h3 class="text-white text-sm font-bold uppercase tracking-wider mb-4">Contact Us</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot text-brand-500 mt-1"></i>
                        <div>
                            <span>{{ setting('address', 'Jl. Sumber Tengah, Desa Jeruk SokSok') }}</span>
                            @if(setting('maps_embed'))
                                <button onclick="openMapModal()"
                                        class="mt-2 inline-flex items-center gap-1.5 text-xs font-bold text-brand-400 hover:text-brand-300 transition">
                                    <i class="fa-solid fa-map-location-dot"></i> Lihat Peta Lokasi
                                </button>
                            @endif
                        </div>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-phone text-brand-500"></i>
                        <span>{{ setting('phone', '(000) 000 000') }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-brand-500"></i>
                        <a href="mailto:{{ setting('email', 'jeruksoksok2@gmail.com') }}" class="hover:text-white transition">
                            {{ setting('email', 'jeruksoksok2@gmail.com') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- KOLOM 3: FOLLOW US --}}
            <div>
                <h3 class="text-white text-sm font-bold uppercase tracking-wider mb-4">Follow Us</h3>
                <div class="flex gap-3 flex-wrap">
                    @if(setting('facebook_url'))
                        <a href="{{ setting('facebook_url') }}" target="_blank" rel="noopener"
                           class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-brand-600 hover:text-white flex items-center justify-center transition">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    @endif
                    @if(setting('tiktok_url'))
                        <a href="{{ setting('tiktok_url') }}" target="_blank" rel="noopener"
                           class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-brand-600 hover:text-white flex items-center justify-center transition">
                            <i class="fa-brands fa-tiktok"></i>
                        </a>
                    @endif
                    @if(setting('instagram_url'))
                        <a href="{{ setting('instagram_url') }}" target="_blank" rel="noopener"
                           class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-brand-600 hover:text-white flex items-center justify-center transition">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    @endif
                    @if(setting('youtube_url'))
                        <a href="{{ setting('youtube_url') }}" target="_blank" rel="noopener"
                           class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-brand-600 hover:text-white flex items-center justify-center transition">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- BOTTOM BAR --}}
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
            <p>&copy; {{ date('Y') }} {{ setting('footer_copyright', 'Pemerintah Desa Jeruk SokSok') }}. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="{{ setting('privacy_policy_url', '#') }}" class="hover:text-slate-300 transition">Privacy Policy</a>
                <a href="{{ setting('terms_url', '#') }}" class="hover:text-slate-300 transition">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

@php
    if (!function_exists('safe_maps_embed')) {
        function safe_maps_embed(?string $html): ?string
        {
            if (!$html) return null;

            if (!preg_match('/<iframe[^>]+src=["\']https:\/\/(www\.)?google\.com\/maps[^"\']*["\']/i', $html)) {
                return null;
            }

            $html = preg_replace('/\s+on\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);

            return $html;
        }
    }
@endphp