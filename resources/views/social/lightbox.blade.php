<dialog
    aria-label="Image preview"
    class="h-dvh max-h-dvh w-screen max-w-none border-0 bg-black/90 p-4 text-white backdrop:bg-black/80"
    data-social-lightbox-dialog
>
    <div class="mx-auto flex h-full max-w-7xl flex-col gap-4">
        <div class="flex justify-end">
            <button
                type="button"
                class="rounded-lg bg-white/10 px-4 py-2 text-sm font-medium text-white transition hover:bg-white/20"
                data-social-lightbox-close
            >
                Close
            </button>
        </div>

        <div class="grid min-h-0 flex-1 grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-2 sm:gap-5">
            <button
                type="button"
                class="rounded-lg bg-white/10 px-3 py-2 text-sm font-medium text-white transition hover:bg-white/20 disabled:cursor-not-allowed disabled:opacity-40 sm:px-4"
                data-social-lightbox-previous
            >
                Previous
            </button>
            <img
                alt=""
                class="max-h-full min-h-0 max-w-full justify-self-center object-contain"
                data-social-lightbox-image
            >
            <button
                type="button"
                class="rounded-lg bg-white/10 px-3 py-2 text-sm font-medium text-white transition hover:bg-white/20 disabled:cursor-not-allowed disabled:opacity-40 sm:px-4"
                data-social-lightbox-next
            >
                Next
            </button>
        </div>

        <p class="min-h-5 text-center text-sm text-white/75" data-social-lightbox-caption></p>
    </div>
</dialog>
