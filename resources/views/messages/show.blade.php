<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Messages
            </h2>
            <a href="{{ route('bookings.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Back to Bookings</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" x-data="messagesData()" @keydown.escape="pollInterval = null">

            {{-- Booking summary --}}
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            @if (auth()->id() === $booking->client_id)
                                Conversation with {{ $booking->technician->name }}
                            @else
                                Conversation with {{ $booking->client->name }}
                            @endif
                        </p>
                        <p class="text-xs text-gray-500 mt-0.5 line-clamp-1">{{ $booking->description }}</p>
                    </div>
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full
                        {{ $booking->status === 'pending'   ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $booking->status === 'accepted'  ? 'bg-green-100 text-green-700'  : '' }}
                        {{ $booking->status === 'declined'  ? 'bg-red-100 text-red-700'      : '' }}
                        {{ $booking->status === 'completed' ? 'bg-blue-100 text-blue-700'    : '' }}
                    ">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>
            </div>

            {{-- Messages thread --}}
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                <div class="p-5 space-y-4 min-h-64 max-h-[500px] overflow-y-auto" id="messages-container" x-ref="messagesContainer">
                    <template x-if="messages.length === 0">
                        <p class="text-gray-400 text-sm text-center py-10">No messages yet. Start the conversation!</p>
                    </template>

                    <template x-for="message in messages" :key="message.id">
                        <div class="flex" :class="message.sender_id === {{ auth()->id() }} ? 'justify-end' : 'justify-start'">
                            <div class="max-w-xs sm:max-w-md">
                                <template x-if="message.sender_id !== {{ auth()->id() }}">
                                    <p class="text-xs text-gray-500 mb-1 ml-1" x-text="message.sender.name"></p>
                                </template>
                                <div class="px-4 py-2.5 rounded-2xl text-sm" :class="message.sender_id === {{ auth()->id() }} ? 'bg-gray-800 text-white rounded-br-sm' : 'bg-gray-100 text-gray-800 rounded-bl-sm'">
                                    <span x-text="message.body"></span>
                                </div>
                                <p class="text-xs text-gray-400 mt-1" :class="message.sender_id === {{ auth()->id() }} ? 'text-right' : 'text-left'" x-text="formatTime(message.created_at)"></p>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Message input --}}
                <div class="border-t border-gray-100 p-4">
                    <form @submit.prevent="sendMessage" class="flex gap-3">
                        <input type="text" x-model="newMessage" placeholder="Type a message..."
                            class="flex-1 border-gray-300 rounded-full shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            autocomplete="off" />
                        <button type="submit"
                            class="bg-gray-800 text-white px-5 py-2 rounded-full text-sm hover:bg-gray-700 disabled:opacity-50"
                            :disabled="!newMessage.trim() || sending">
                            <span x-show="!sending">Send</span>
                            <span x-show="sending" class="inline-flex items-center gap-1">
                                <i class="fa-solid fa-spinner fa-spin text-xs"></i>
                            </span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
        function messagesData() {
            return {
                messages: {{ json_encode($messages) }},
                newMessage: '',
                sending: false,
                pollInterval: null,
                bookingId: {{ $booking->id }},
                authId: {{ auth()->id() }},

                init() {
                    this.scrollToBottom();
                    this.startPolling();
                    this.$watch('messages', () => this.scrollToBottom(), { deep: true });
                },

                startPolling() {
                    if (this.pollInterval) clearInterval(this.pollInterval);
                    this.pollInterval = setInterval(() => this.fetchMessages(), 1000);
                },

                async fetchMessages() {
                    try {
                        const response = await fetch(`/api/bookings/${this.bookingId}/messages`);
                        if (response.ok) {
                            this.messages = await response.json();
                        }
                    } catch (error) {
                        console.error('Error fetching messages:', error);
                    }
                },

                async sendMessage() {
                    if (!this.newMessage.trim()) return;

                    this.sending = true;
                    try {
                        const response = await fetch(`{{ route('messages.store', $booking) }}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ body: this.newMessage }),
                        });

                        if (response.ok) {
                            this.newMessage = '';
                            await this.fetchMessages();
                        }
                    } catch (error) {
                        console.error('Error sending message:', error);
                    } finally {
                        this.sending = false;
                    }
                },

                scrollToBottom() {
                    this.$nextTick(() => {
                        const container = this.$refs.messagesContainer;
                        container.scrollTop = container.scrollHeight;
                    });
                },

                formatTime(timestamp) {
                    const date = new Date(timestamp);
                    const now = new Date();
                    const diffMs = now - date;
                    const diffSecs = Math.floor(diffMs / 1000);
                    const diffMins = Math.floor(diffSecs / 60);
                    const diffHours = Math.floor(diffMins / 60);
                    const diffDays = Math.floor(diffHours / 24);

                    if (diffSecs < 60) return 'now';
                    if (diffMins < 60) return `${diffMins}m ago`;
                    if (diffHours < 24) return `${diffHours}h ago`;
                    if (diffDays < 7) return `${diffDays}d ago`;

                    return date.toLocaleDateString();
                },
            };
        }
    </script>
</x-app-layout>
