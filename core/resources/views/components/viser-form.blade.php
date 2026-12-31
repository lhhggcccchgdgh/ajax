<div class="grid grid-cols-12 gap-4">
    @foreach($formData as $data)
        <div class="col-span-12 md:col-span-{{ $data->width === '100' ? '12' : ($data->width === '50' ? '6' : ($data->width === '33' ? '4' : ($data->width === '25' ? '3' : '12'))) }}">
            <div class="mb-3 relative">

                {{-- Label --}}
                <label for="field-{{ $loop->index }}" class="text-[11px] font-black text-gray-500 uppercase tracking-wider mb-2 block">
                    {{ __($data->name) }}
                    @if($data->is_required === 'required')
                        <span class="text-red-400">*</span>
                    @endif
                    @if(!empty($data->instruction))
                        <span class="ml-1 text-pink-400 cursor-pointer" data-bs-toggle="tooltip" data-bs-title="{{ __($data->instruction) }}">
                            <i class="fas fa-info-circle"></i>
                        </span>
                    @endif
                </label>

                {{-- Text --}}
                @if($data->type === 'text')
                    <div class="flex items-center gap-3 bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3 focus-within:border-pink-400 transition-all">
                        <input
                            type="text"
                            class="flex-1 bg-transparent font-bold text-gray-800 outline-none placeholder-gray-300 text-sm"
                            id="field-{{ $loop->index }}"
                            name="{{ $data->label }}"
                            value="{{ old($data->label) }}"
                            placeholder="{{ __($data->name) }}"
                            @if($data->is_required === 'required') required @endif
                        >
                    </div>

                {{-- Textarea --}}
                @elseif($data->type === 'textarea')
                    <textarea
                        class="w-full bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3 font-bold text-gray-800 text-sm outline-none focus:border-pink-400 transition-all min-h-[100px] placeholder-gray-300"
                        id="field-{{ $loop->index }}"
                        name="{{ $data->label }}"
                        placeholder="{{ __($data->name) }}"
                        @if($data->is_required === 'required') required @endif
                    >{{ old($data->label) }}</textarea>

                {{-- Select --}}
                @elseif($data->type === 'select')
                    <div class="relative">
                        <select
                            class="w-full bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3 font-bold text-gray-800 text-sm outline-none focus:border-pink-400 transition-all appearance-none"
                            id="field-{{ $loop->index }}"
                            name="{{ $data->label }}"
                            @if($data->is_required === 'required') required @endif
                        >
                            <option value="">@lang('Select') {{ __($data->name) }}</option>
                            @foreach($data->options as $item)
                                <option value="{{ $item }}" @if($item == old($data->label)) selected @endif>{{ __($item) }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-pink-400">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>

                {{-- Checkbox --}}
                @elseif($data->type === 'checkbox')
                    <div class="flex flex-wrap gap-3 mt-2">
                        @foreach($data->options as $option)
                            <label for="field-{{ $loop->index }}-{{ $loop->iteration }}" class="flex items-center gap-2 cursor-pointer bg-pink-50 border-2 border-pink-100 rounded-xl px-3 py-2 hover:border-pink-300 transition-all">
                                <input
                                    type="checkbox"
                                    name="{{ $data->label }}[]"
                                    value="{{ $option }}"
                                    id="field-{{ $loop->index }}-{{ $loop->iteration }}"
                                    class="w-4 h-4 accent-pink-500"
                                    @if(is_array(old($data->label)) && in_array($option, old($data->label))) checked @endif
                                >
                                <span class="text-sm font-bold text-gray-700">{{ $option }}</span>
                            </label>
                        @endforeach
                    </div>

                {{-- Radio --}}
                @elseif($data->type === 'radio')
                    <div class="flex flex-wrap gap-3 mt-2">
                        @foreach($data->options as $option)
                            <label for="field-{{ $loop->index }}-{{ $loop->iteration }}" class="flex items-center gap-2 cursor-pointer bg-pink-50 border-2 border-pink-100 rounded-xl px-3 py-2 hover:border-pink-300 transition-all">
                                <input
                                    type="radio"
                                    name="{{ $data->label }}"
                                    value="{{ $option }}"
                                    id="field-{{ $loop->index }}-{{ $loop->iteration }}"
                                    class="w-4 h-4 accent-pink-500"
                                    @if($option == old($data->label)) checked @endif
                                >
                                <span class="text-sm font-bold text-gray-700">{{ $option }}</span>
                            </label>
                        @endforeach
                    </div>

                {{-- File Upload --}}
                @elseif($data->type === 'file')
                    <div class="relative group">
                        <label for="field-{{ $loop->index }}"
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-pink-200 border-dashed rounded-2xl cursor-pointer bg-pink-50 hover:bg-pink-100 hover:border-pink-400 transition-all">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center group-hover:bg-pink-200 transition-all">
                                    <i class="fas fa-cloud-upload-alt text-pink-500 text-xl"></i>
                                </div>
                                <p class="text-sm font-bold text-gray-500">
                                    <span class="text-pink-500">@lang('Click to upload')</span> @lang('or drag and drop')
                                </p>
                                <p class="text-[10px] font-bold text-gray-400 uppercase">
                                    {{ collect(explode(',', $data->extensions))->map(fn($ext) => '.' . trim($ext))->implode(', ') }}
                                </p>
                            </div>
                            <input
                                type="file"
                                class="hidden"
                                id="field-{{ $loop->index }}"
                                name="{{ $data->label }}"
                                @if($data->is_required === 'required') required @endif
                                accept="{{ collect(explode(',', $data->extensions))->map(fn($ext) => '.' . trim($ext))->implode(',') }}"
                                onchange="displayFileName(this, 'file-name-{{ $loop->index }}')"
                            >
                        </label>
                        <p id="file-name-{{ $loop->index }}" class="mt-2 text-xs font-black text-green-500 text-center hidden">
                            <i class="fas fa-check-circle mr-1"></i><span></span>
                        </p>
                    </div>

                {{-- Date --}}
                @elseif($data->type === 'date')
                    <div class="flex items-center gap-3 bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3 focus-within:border-pink-400 transition-all">
                        <i class="fas fa-calendar-alt text-pink-400"></i>
                        <input
                            type="date"
                            class="flex-1 bg-transparent font-bold text-gray-800 outline-none text-sm"
                            id="field-{{ $loop->index }}"
                            name="{{ $data->label }}"
                            value="{{ old($data->label) }}"
                            @if($data->is_required === 'required') required @endif
                        >
                    </div>

                {{-- Datetime --}}
                @elseif($data->type === 'datetime')
                    <div class="flex items-center gap-3 bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3 focus-within:border-pink-400 transition-all">
                        <i class="fas fa-clock text-pink-400"></i>
                        <input
                            type="datetime-local"
                            class="flex-1 bg-transparent font-bold text-gray-800 outline-none text-sm"
                            id="field-{{ $loop->index }}"
                            name="{{ $data->label }}"
                            value="{{ old($data->label) }}"
                            @if($data->is_required === 'required') required @endif
                        >
                    </div>

                {{-- Time --}}
                @elseif($data->type === 'time')
                    <div class="flex items-center gap-3 bg-pink-50 border-2 border-pink-100 rounded-2xl px-4 py-3 focus-within:border-pink-400 transition-all">
                        <i class="fas fa-clock text-pink-400"></i>
                        <input
                            type="time"
                            class="flex-1 bg-transparent font-bold text-gray-800 outline-none text-sm"
                            id="field-{{ $loop->index }}"
                            name="{{ $data->label }}"
                            value="{{ old($data->label) }}"
                            @if($data->is_required === 'required') required @endif
                        >
                    </div>
                @endif

                {{-- Error --}}
                @error($data->label)
                    <span class="text-red-500 text-[11px] font-bold mt-1.5 block px-1 flex items-center gap-1">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </span>
                @enderror

            </div>
        </div>
    @endforeach
</div>

@push('script')
    <script>
        function displayFileName(input, outputId) {
            const fileName = input.files[0]?.name;
            const outputElement = document.getElementById(outputId);
            if (fileName) {
                outputElement.querySelector('span').textContent = fileName;
                outputElement.classList.remove('hidden');
            } else {
                outputElement.classList.add('hidden');
            }
        }

        // Initialize tooltips
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            if (typeof bootstrap !== 'undefined') {
                new bootstrap.Tooltip(el);
            }
        });
    </script>
@endpush
