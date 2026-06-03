<div class="relative">
    @if('textarea' != $type)
        <input x-ref="input-{{ $name }}" type="{{ $type }}"
               placeholder="{{ $placeholder }}"
               name="{{ $name }}"
               id="{{ $name }}"
               value="{{ old($name, $value) }}"
            @class([
                 'w-full rounded-md border-0 py-1.5 px-2.5 text-sm ring-1 placeholder:text-slate-400 focus:ring-2',
                 'pr-6' => $formRef,
                 'ring-red-300' => $errors->has($name),
                 'ring-slate-300' => !$errors->has($name)
             ])
        />

        @if ($formRef)
            <button type="button" class="absolute top-0 right-0 flex h-full items-center pr-2 "
                    @click="$refs['input-{{ $name }}'].value = ''; $refs['{{ $formRef }}'].submit();" >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor" class="h-4 w-4 text-slate-400 hover:shadow-sm hover:rounded ">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        @endif
    @else
        <textarea id="{{ $name }}" name="{{ $name }}" @class([
            'w-full rounded-md border-0 py-1.5 px-2.5 text-sm ring-1 placeholder:text-slate-400 focus:ring-2',
            'pr-8' => $formRef,
            'ring-slate-300' => !$errors->has($name),
            'ring-red-300' => $errors->has($name),
        ])>{{ old($name, $value) }}</textarea>
    @endif

    @error($name)
    <div class="text-red-500 mt-1 text-xs">{{ $message }}</div>
    @enderror
</div>
