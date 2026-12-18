<div x-data class="relative">
    <div class="flex flex-row flex-wrap justify-between gap-3 mt-5 px-5">
        @foreach($images as $image)
            <button type="button" aria-haspopup="dialog" aria-label="Uvećaj sliku {{ $loop->iteration }}"
                    @click="$refs.preview.src = $el.querySelector('img').src; $refs.viewer.showModal()">
                <img src="{{ asset(ltrim($image, '/')) }}" alt=""
                     class="w-40 rounded-xl cursor-pointer hover:opacity-80 transition h-40 object-cover">
            </button>
        @endforeach
    </div>

    <dialog x-ref="viewer" aria-label="Pregled slike"
            class="m-auto max-w-full max-h-dvh bg-transparent backdrop:bg-black/70">
        <button type="button" aria-label="Zatvori sliku" autofocus
                class="absolute top-3 right-3 size-11 rounded-full bg-black/70 text-white text-3xl cursor-pointer"
                @click="$refs.viewer.close()">
            &times;
        </button>
        <img x-ref="preview" alt="Uvećana slika" class="max-h-dvh max-w-full object-contain rounded-lg">
    </dialog>
</div>
