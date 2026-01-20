<el-dialog x-data="reply('{{ route('reply.store') }}')" @modal-reply.window="modalReply(event)">
    <dialog
        class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent"
        id="dialog"
        x-ref="dialog"
        aria-labelledby="dialog-title"
    >
        <el-dialog-backdrop
            class="data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in fixed inset-0 bg-gray-500/75 transition-opacity"
        ></el-dialog-backdrop>

        <div class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0" tabindex="0">
            <el-dialog-panel
                class="data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in data-closed:sm:translate-y-0 data-closed:sm:scale-95 relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg"
            >
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:size-10">
                            <svg
                                class="size-6 text-red-600"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M21 12c0 4-3.8 7-9 7-1.2 0-2.4-.2-3.5-.6L3 20l1.4-3.2C3.5 15.3 3 13.7 3 12c0-4 3.8-7 9-7s9 3 9 7z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                            <h3 class="text-base font-semibold text-gray-900" id="dialog-title">Responder para: <span x-text="replyTo"></span></h3>
                            <div class="mt-2">
                                <p class="mb-3 text-sm text-gray-400">Preencha o campo abaixo com sua resposta</p>
                                <template x-if="error">
                                    <div class="text-sm italic text-red-600" x-text="error"></div>
                                </template>
                                <template x-if="success">
                                    <div class="text-sm italic text-green-600" x-text="success"></div>
                                </template>
                                <textarea
                                    class="min-h-25 max-h-60 w-full resize-none rounded-md border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-300"
                                    x-ref="textarea"
                                    x-model="reply"
                                    rows="8"
                                    placeholder="Escreva sua resposta aqui..."
                                    aria-describedby="reply-desc"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                    <button
                        class="shadow-xs inline-flex w-full cursor-pointer justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-500 sm:ml-3 sm:w-auto"
                        type="button"
                        @click="sendReply"
                    >
                        <span x-show="!loading">Reply</span>
                        <span x-show="loading">Loading...</span>
                    </button>
                    <button
                        class="shadow-xs inset-ring inset-ring-gray-300 mt-3 inline-flex w-full cursor-pointer justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-50 sm:mt-0 sm:w-auto"
                        type="button"
                        command="close"
                        commandfor="dialog"
                    >
                        Close
                    </button>
                </div>
            </el-dialog-panel>
        </div>
    </dialog>
</el-dialog>
