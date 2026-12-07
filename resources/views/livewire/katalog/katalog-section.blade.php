<div class="flex-1 min-w-0 w-full"
    x-data="{
        currentLimit: window.innerWidth < 768 ? 8 : 9,
        resizeDebounceTimer: null,
        
        init() {
            if (this.currentLimit !== 9) {
                this.$nextTick(() => {
                    $wire.setPerPage(this.currentLimit);
                });
            }
        },
        
        handleResize() {
            // Debounce 200ms: hanya kalkulasi ulang setelah user berhenti resize
            clearTimeout(this.resizeDebounceTimer);
            this.resizeDebounceTimer = setTimeout(() => {
                let newLimit = window.innerWidth < 768 ? 8 : 9;
                if  (this.currentLimit !== newLimit) {
                    this.currentLimit = newLimit;
                    $wire.setPerPage(newLimit);
                }
            }, 200);
        }
    }"
    @resize.window="handleResize()">

    {{-- Header: Status Produk + Active filters --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <p class="text-[14px] text-[#5C3D28]">
            {{ __('messages.showing') }} <strong class="text-[#2C1A0E]">{{ $this->paginatedData['total'] }} {{ __('messages.products') }}</strong>
        </p>
        
    </div>

    {{-- Product Grid --}}
    @if($this->paginatedData['total'] > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6 relative">
            
            {{-- Loading Indicator --}}
            <div wire:loading wire:target="nextPage, previousPage, setPage, setPerPage, resetFilters" class="absolute inset-0 bg-[#D6CFBF]/60 dark:bg-black/60 backdrop-blur-sm z-20 rounded-2xl flex items-center justify-center">
                <span class="w-8 h-8 rounded-full border-4 border-[#A64E2F]/30 border-t-[#A64E2F] animate-spin"></span>
            </div>

            @foreach($this->paginatedData['items'] as $product)
                <a href="{{ route('katalog.detail', ['slug' => $product['slug']]) }}"
                   wire:key="product-{{ $product['id'] }}"
                   class="card-glow bg-[#FDFAF7] dark:bg-[#231811] rounded-2xl overflow-hidden border border-black/5 dark:border-[#b35200]/20 group cursor-pointer flex flex-col">

                    <div class="aspect-[4/3] bg-[#E8E3D8] dark:bg-[#1E140D] relative overflow-hidden shrink-0 z-10">
                        <img src="{{ $product['img'] }}"
                             alt="{{ $product['name'] }}"
                             @if($loop->index < 4)
                                 loading="eager"
                                 fetchpriority="high"
                                 decoding="sync"
                             @else
                                 loading="lazy"
                                 decoding="async"
                             @endif
                             width="400"
                             height="300"
                             class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                        
                        <div class="absolute inset-0 bg-[#2C1A0E]/35 dark:bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-white dark:bg-[#1A120B] text-[#A64E2F] dark:text-[#b35200] font-bold px-4 py-2 rounded-lg text-xs translate-y-3 group-hover:translate-y-0 transition-transform duration-300 shadow-lg">
                                {{ __('messages.view_details') }}
                            </span>
                        </div>
                    </div>

                    <div class="p-4 flex-1 flex flex-col justify-start relative z-10">
                        <p class="text-[10px] font-bold text-[#A64E2F] dark:text-[#b35200] uppercase tracking-wider mb-1 group-hover:text-[#ff9100] dark:group-hover:text-[#b35200] transition-colors duration-200">
                            {{ $product['cat'] }}
                        </p>
                        <p class="text-[13px] font-bold text-[#2C1A0E] dark:text-[#FDF5EC] group-hover:text-[#ff9100] dark:group-hover:text-[#b35200] leading-snug line-clamp-2 transition-colors duration-200">
                            {{ $product['name'] }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($this->paginatedData['totalPages'] > 1)
            <div class="mt-12 flex flex-wrap justify-center items-center gap-1 sm:gap-2">
                
                <button wire:click="previousPage" @if($this->paginatedData['currentPage'] <= 1) disabled @endif
                    class="w-8 h-8 sm:w-10 sm:h-10 text-xs sm:text-base flex items-center justify-center rounded-xl border border-[#A64E2F]/40 text-[#A64E2F] disabled:opacity-30 disabled:cursor-not-allowed hover:bg-[#F5EDE8] transition-colors outline-none font-bold cursor-pointer">
                    &larr;
                </button>

                <div class="hidden sm:flex items-center gap-1">
                    @for($i = 1; $i <= $this->paginatedData['totalPages']; $i++)
                        @if($i == 1 || $i == $this->paginatedData['totalPages'] || abs($i - $this->paginatedData['currentPage']) <= 1)
                            <button wire:key="page-btn-{{ $i }}"
                                    wire:click="setPage({{ $i }})"
                                    class="w-10 h-10 flex items-center justify-center rounded-xl font-bold text-[13px] transition-colors outline-none cursor-pointer
                                    {{ $this->paginatedData['currentPage'] == $i ? 'bg-[#A64E2F] text-white shadow-md shadow-[#A64E2F]/20' : 'border border-[#A64E2F]/20 text-[#A64E2F] hover:bg-[#F5EDE8]' }}">
                                {{ $i }}
                            </button>
                        @elseif(abs($i - $this->paginatedData['currentPage']) == 2)
                            <div wire:key="page-ellipsis-{{ $i }}"
                                 data-total-pages="{{ $this->paginatedData['totalPages'] }}"
                                 data-current-page="{{ $this->paginatedData['currentPage'] }}"
                                 x-data="{
                                     editing: false,
                                     jumpPage: '',
                                     open() {
                                         this.editing = true;
                                         this.jumpPage = '';
                                         this.$nextTick(() => this.$refs.pageInput.focus());
                                     },
                                     close() {
                                         this.editing = false;
                                         this.jumpPage = '';
                                     },
                                     submit() {
                                         const totalPages = parseInt(this.$root.dataset.totalPages, 10) || 1;
                                         const currentPage = parseInt(this.$root.dataset.currentPage, 10) || 1;
                                         let target = parseInt(this.jumpPage, 10);
                                         if (!isNaN(target)) {
                                             target = Math.max(1, Math.min(totalPages, target));
                                             this.close();
                                             if (target !== currentPage) {
                                                 $wire.setPage(target);
                                             }
                                         } else {
                                             this.close();
                                         }
                                     }
                                 }"
                                 @click.outside="close()"
                                 class="inline-flex items-center">
                                <button type="button"
                                        x-show="!editing"
                                        @click="open()"
                                        title="{{ __('messages.jump_to_page') }}"
                                        aria-label="{{ __('messages.jump_to_page') }}"
                                        class="w-10 h-10 flex items-center justify-center rounded-xl font-bold text-[13px] transition-colors outline-none border border-[#A64E2F]/20 text-[#A64E2F] hover:bg-[#F5EDE8] cursor-pointer">
                                    ...
                                </button>
                                <form x-show="editing"
                                      x-cloak
                                      @submit.prevent="submit()"
                                      class="h-10 inline-flex items-center rounded-xl border border-[#A64E2F] bg-white dark:bg-[#231811] overflow-hidden shadow-sm">
                                    <input x-ref="pageInput"
                                           x-model="jumpPage"
                                           type="number"
                                           inputmode="numeric"
                                           min="1"
                                           max="{{ $this->paginatedData['totalPages'] }}"
                                           placeholder="1-{{ $this->paginatedData['totalPages'] }}"
                                           data-msg-min="{{ __('messages.page_min_error') }}"
                                           data-msg-max="{{ __('messages.page_max_error', ['max' => $this->paginatedData['totalPages']]) }}"
                                           data-msg-invalid="{{ __('messages.page_invalid_error') }}"
                                           @invalid="
                                               if ($el.validity.rangeUnderflow) {
                                                   $el.setCustomValidity($el.dataset.msgMin);
                                               } else if ($el.validity.rangeOverflow) {
                                                   $el.setCustomValidity($el.dataset.msgMax);
                                               } else if ($el.validity.badInput) {
                                                   $el.setCustomValidity($el.dataset.msgInvalid);
                                               }
                                           "
                                           @input="$el.setCustomValidity('')"
                                           @keydown.escape.prevent="close()"
                                           aria-label="{{ __('messages.jump_to_page') }}"
                                           class="w-14 h-full px-1.5 text-center text-[13px] font-bold text-[#2C1A0E] dark:text-[#FDF5EC] bg-transparent outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                    <button type="submit"
                                            title="{{ __('messages.jump_to_page') }}"
                                            aria-label="{{ __('messages.jump_to_page') }}"
                                            class="h-full px-2 bg-[#A64E2F] text-white hover:bg-[#8E4025] transition-colors flex items-center justify-center cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endfor
                </div>

                <div class="flex sm:hidden items-center gap-1">
                    @for($i = 1; $i <= $this->paginatedData['totalPages']; $i++)
                        @if($this->paginatedData['totalPages'] <= 4 || $i == 1 || $i == $this->paginatedData['totalPages'] || $i == $this->paginatedData['currentPage'])
                            <button wire:key="mobile-page-btn-{{ $i }}"
                                    wire:click="setPage({{ $i }})"
                                    class="w-8 h-8 flex items-center justify-center rounded-xl font-bold text-[12px] transition-colors outline-none cursor-pointer
                                    {{ $this->paginatedData['currentPage'] == $i ? 'bg-[#A64E2F] text-white shadow-md shadow-[#A64E2F]/20' : 'border border-[#A64E2F]/20 text-[#A64E2F] hover:bg-[#F5EDE8]' }}">
                                {{ $i }}
                            </button>
                        @elseif(($i == $this->paginatedData['currentPage'] - 1 && $this->paginatedData['currentPage'] > 2) || ($i == $this->paginatedData['currentPage'] + 1 && $this->paginatedData['currentPage'] < $this->paginatedData['totalPages'] - 1))
                            <div wire:key="mobile-page-ellipsis-{{ $i }}"
                                 data-total-pages="{{ $this->paginatedData['totalPages'] }}"
                                 data-current-page="{{ $this->paginatedData['currentPage'] }}"
                                 x-data="{
                                     editing: false,
                                     jumpPage: '',
                                     open() {
                                         this.editing = true;
                                         this.jumpPage = '';
                                         this.$nextTick(() => this.$refs.mobilePageInput.focus());
                                     },
                                     close() {
                                         this.editing = false;
                                         this.jumpPage = '';
                                     },
                                     submit() {
                                         const totalPages = parseInt(this.$root.dataset.totalPages, 10) || 1;
                                         const currentPage = parseInt(this.$root.dataset.currentPage, 10) || 1;
                                         let target = parseInt(this.jumpPage, 10);
                                         if (!isNaN(target)) {
                                             target = Math.max(1, Math.min(totalPages, target));
                                             this.close();
                                             if (target !== currentPage) {
                                                 $wire.setPage(target);
                                             }
                                         } else {
                                             this.close();
                                         }
                                     }
                                 }"
                                 @click.outside="close()"
                                 class="inline-flex items-center">
                                <button type="button"
                                        x-show="!editing"
                                        @click="open()"
                                        title="{{ __('messages.jump_to_page') }}"
                                        aria-label="{{ __('messages.jump_to_page') }}"
                                        class="w-8 h-8 flex items-center justify-center rounded-xl font-bold text-[12px] transition-colors outline-none border border-[#A64E2F]/20 text-[#A64E2F] hover:bg-[#F5EDE8] cursor-pointer">
                                    ...
                                </button>
                                <form x-show="editing"
                                      x-cloak
                                      @submit.prevent="submit()"
                                      class="h-8 inline-flex items-center rounded-xl border border-[#A64E2F] bg-white dark:bg-[#231811] overflow-hidden shadow-sm">
                                    <input x-ref="mobilePageInput"
                                           x-model="jumpPage"
                                           type="number"
                                           inputmode="numeric"
                                           min="1"
                                           max="{{ $this->paginatedData['totalPages'] }}"
                                           placeholder="1-{{ $this->paginatedData['totalPages'] }}"
                                           data-msg-min="{{ __('messages.page_min_error') }}"
                                           data-msg-max="{{ __('messages.page_max_error', ['max' => $this->paginatedData['totalPages']]) }}"
                                           data-msg-invalid="{{ __('messages.page_invalid_error') }}"
                                           @invalid="
                                               if ($el.validity.rangeUnderflow) {
                                                   $el.setCustomValidity($el.dataset.msgMin);
                                               } else if ($el.validity.rangeOverflow) {
                                                   $el.setCustomValidity($el.dataset.msgMax);
                                               } else if ($el.validity.badInput) {
                                                   $el.setCustomValidity($el.dataset.msgInvalid);
                                               }
                                           "
                                           @input="$el.setCustomValidity('')"
                                           @keydown.escape.prevent="close()"
                                           aria-label="{{ __('messages.jump_to_page') }}"
                                           class="w-12 h-full px-1 text-center text-[12px] font-bold text-[#2C1A0E] dark:text-[#FDF5EC] bg-transparent outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                    <button type="submit"
                                            title="{{ __('messages.jump_to_page') }}"
                                            aria-label="{{ __('messages.jump_to_page') }}"
                                            class="h-full px-2 bg-[#A64E2F] text-white hover:bg-[#8E4025] transition-colors flex items-center justify-center cursor-pointer">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endfor
                </div>

                <button wire:click="nextPage" @if($this->paginatedData['currentPage'] >= $this->paginatedData['totalPages']) disabled @endif
                    class="w-8 h-8 sm:w-10 sm:h-10 text-xs sm:text-base flex items-center justify-center rounded-xl border border-[#A64E2F]/40 text-[#A64E2F] disabled:opacity-30 disabled:cursor-not-allowed hover:bg-[#F5EDE8] transition-colors outline-none font-bold cursor-pointer">
                    &rarr;
                </button>
            </div>
        @endif

    @else
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center py-24 text-center bg-[#FDFAF7] rounded-3xl border border-dashed border-[#A64E2F]/20">
            <svg class="w-12 h-12 text-[#C4B9A8] mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-[#886852] font-semibold text-[14px]">{{ __('messages.no_products_found') }}</p>
            <button wire:click="resetFilters" class="mt-3 text-[#A64E2F] text-[13px] font-bold hover:underline outline-none">
                {{ __('messages.reset_all_filters') }}
            </button>
        </div>
    @endif


</div>
