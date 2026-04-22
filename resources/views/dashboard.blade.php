<x-app-layout>
    <div class="flex h-[calc(100vh-65px)] bg-gray-50 overflow-hidden">
        
        <aside class="w-64 bg-white border-r border-gray-200 flex flex-col shadow-sm hidden md:flex">
            <div class="p-6">
                <p class="text-xs font-black text-gray-400 uppercase tracking-wider mb-4">Menu</p>
                <nav class="space-y-2">
                    
                    <button onclick="switchTab('overview')" id="btn-overview" class="w-full flex items-center gap-3 px-4 py-3 bg-primary/10 text-primary rounded-xl font-bold transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Inbox & Stats
                        <span id="sidebar-badge" class="ml-auto">
                            @if($unreadCount > 0) 
                                <span class="bg-primary text-white text-xs font-black px-2 py-0.5 rounded-full">{{ $unreadCount }}</span> 
                            @endif
                        </span>
                    </button>

                    <button onclick="switchTab('projects')" id="btn-projects" class="w-full flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-brandDark rounded-xl font-bold transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit Projects
                    </button>

                    <a href="{{ route('projects.create') }}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-brandDark rounded-xl font-bold transition-colors mt-4 border-t border-gray-100 pt-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add New Project
                    </a>
                    
                </nav>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto p-8 relative">
            <div class="max-w-5xl mx-auto">
                
                <div id="tab-overview" class="block">
                    <div class="flex justify-between items-center mb-8">
                        <h1 class="text-3xl font-black text-brandDark">Welcome back, Admin</h1>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-400 uppercase">Total Projects</p>
                                <p class="text-2xl font-black text-brandDark">{{ $totalProjects }}</p>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div id="stat-unread">
                                <p class="text-sm font-bold text-gray-400 uppercase">Unread Messages</p>
                                <p class="text-2xl font-black text-brandDark">{{ $unreadCount }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex h-[600px] mb-12">
                        <div class="w-full md:w-1/3 border-r border-gray-100 flex flex-col bg-white">
                            <div class="p-4 border-b border-gray-100 bg-gray-50/80">
                                <h2 class="font-black text-brandDark">Chats</h2>
                            </div>
                            <div id="contacts-list" class="overflow-y-auto flex-1 divide-y divide-gray-50">
                                @forelse ($conversations as $email => $thread)
                                    @php
                                        $latestMsg = $thread->last(); // Get the newest message
                                        $hasUnread = $thread->where('is_read', false)->count() > 0;
                                    @endphp
                                    <button onclick="openChat({{ $latestMsg->id }})" class="w-full text-left p-4 hover:bg-gray-50 transition-colors focus:bg-primary/5 group {{ $hasUnread ? 'bg-primary/5' : '' }}">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold flex-shrink-0 group-hover:scale-105 transition-transform">
                                                {{ substr($latestMsg->name, 0, 1) }}
                                            </div>
                                            <div class="overflow-hidden flex-1">
                                                <div class="flex justify-between items-center mb-0.5">
                                                    <h3 class="text-sm font-bold text-brandDark truncate {{ $hasUnread ? 'text-primary' : '' }}">{{ $latestMsg->name }}</h3>
                                                    <span class="text-[10px] text-gray-400">{{ $latestMsg->created_at->format('M d') }}</span>
                                                </div>
                                                <p class="text-xs text-gray-500 truncate">{{ $latestMsg->body }}</p>
                                            </div>
                                        </div>
                                    </button>
                                @empty
                                    <div class="p-8 text-center text-gray-400 text-sm">No messages yet.</div>
                                @endforelse
                            </div>
                        </div>

                        <div class="hidden md:flex flex-col w-2/3 bg-gray-50 relative" id="chatContainer">
                            
                            <div id="emptyChat" class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 z-10 bg-gray-50">
                                <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mb-4 text-gray-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                </div>
                                <p class="font-medium text-sm">Select a conversation to start reading</p>
                            </div>

                            @foreach ($conversations as $email => $thread)
                                @php $latestMsg = $thread->last(); @endphp
                                
                                <div id="chat-pane-{{ $latestMsg->id }}" class="chat-pane hidden flex-col h-full z-20 bg-white">
                                    <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-white shadow-sm z-10">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold">
                                                {{ substr($latestMsg->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <h3 class="font-bold text-brandDark text-sm">{{ $latestMsg->name }}</h3>
                                                <a href="mailto:{{ $email }}" class="text-xs text-primary hover:underline">{{ $email }}</a>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="chat-thread-{{ $latestMsg->id }}" class="flex-1 overflow-y-auto p-6 space-y-6 bg-gray-50">
                                        @foreach($thread as $msg)
                                            <div class="flex justify-start">
                                                <div class="bg-white border border-gray-100 text-brandDark px-4 py-3 rounded-2xl rounded-tl-sm text-sm max-w-[85%] shadow-sm">
                                                    {{ $msg->body }}
                                                    <p class="text-[10px] text-gray-400 mt-2">{{ $msg->created_at->diffForHumans() }}</p>
                                                </div>
                                            </div>

                                            @if($msg->admin_reply)
                                                <div class="flex justify-end">
                                                    <div class="bg-primary text-white px-4 py-3 rounded-2xl rounded-tr-sm text-sm max-w-[85%] shadow-sm">
                                                        {{ $msg->admin_reply }}
                                                        <p class="text-[10px] text-primary-200 mt-2 flex items-center justify-end gap-1">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                            Sent
                                                        </p>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>

                                    <div class="p-4 bg-white border-t border-gray-100">
                                        @if(!$latestMsg->admin_reply)
                                            <form method="POST" action="{{ route('messages.reply', $latestMsg->id) }}" class="flex gap-2">
                                                @csrf
                                                <input type="text" name="admin_reply" required placeholder="Type your reply to {{ $latestMsg->name }}..." class="flex-1 bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-full px-5 py-3 text-sm transition-all text-brandDark">
                                                <button type="submit" class="bg-brandDark hover:bg-black text-white p-3 rounded-full transition-colors flex items-center justify-center">
                                                    <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                                </button>
                                            </form>
                                        @else
                                            <div class="text-center text-xs text-gray-400 py-2">
                                                Waiting for {{ $latestMsg->name }} to reply...
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div id="tab-projects" class="hidden">
                    <div class="flex justify-between items-center mb-8">
                        <h1 class="text-3xl font-black text-brandDark">Manage Published Projects</h1>
                    </div>

                    <div class="grid grid-cols-1 gap-6">
                        @forelse($projects as $project)
                            <form method="POST" action="{{ route('projects.updateInline', $project->id) }}" enctype="multipart/form-data" class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col md:flex-row gap-6 items-start">
                                @csrf
                                
                                <div class="w-full md:w-48 shrink-0">
                                    @if($project->image_path)
                                        <img src="{{ asset('storage/' . $project->image_path) }}" class="w-full h-32 object-cover rounded-xl border border-gray-200">
                                    @else
                                        <div class="w-full h-32 bg-gray-50 rounded-xl border border-gray-200 flex items-center justify-center text-xs text-gray-400 font-bold">No Image</div>
                                    @endif
                                    <input type="file" name="image" class="mt-3 w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:font-bold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-colors">
                                </div>

                                <div class="flex-1 space-y-4 w-full">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Project Title</label>
                                        <input type="text" name="title" value="{{ $project->title }}" required class="w-full bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-xl px-4 py-2 text-sm text-brandDark font-bold transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Tech Stack</label>
                                        <input type="text" name="tech_stack" value="{{ $project->tech_stack }}" class="w-full bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-xl px-4 py-2 text-sm text-brandDark transition-all">
                                    </div>
                                    <div class="flex justify-end pt-2">
                                        <button type="submit" class="bg-brandDark text-white px-6 py-2 rounded-lg text-sm font-bold hover:bg-black transition-colors">Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        @empty
                            <div class="bg-white p-12 rounded-2xl border border-gray-100 shadow-sm text-center">
                                <p class="text-gray-400 font-bold">No projects published yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
        let currentActiveChatId = null;

        // --- TAB SWITCHING LOGIC ---
        function switchTab(tabName) {
            // Hide all tabs
            document.getElementById('tab-overview').classList.add('hidden');
            document.getElementById('tab-overview').classList.remove('block');
            document.getElementById('tab-projects').classList.add('hidden');
            document.getElementById('tab-projects').classList.remove('block');
            
            // Reset Sidebar Buttons
            document.getElementById('btn-overview').className = "w-full flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-brandDark rounded-xl font-bold transition-colors";
            document.getElementById('btn-projects').className = "w-full flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-brandDark rounded-xl font-bold transition-colors";

            // Show selected tab & highlight button
            document.getElementById('tab-' + tabName).classList.remove('hidden');
            document.getElementById('tab-' + tabName).classList.add('block');
            document.getElementById('btn-' + tabName).className = "w-full flex items-center gap-3 px-4 py-3 bg-primary/10 text-primary rounded-xl font-bold transition-colors";
        }

        // --- CHAT WINDOW LOGIC ---
        function openChat(id) {
            currentActiveChatId = id; // Remember which chat is open
            
            document.getElementById('emptyChat').classList.add('hidden');
            
            document.querySelectorAll('.chat-pane').forEach(pane => {
                pane.classList.remove('flex');
                pane.classList.add('hidden');
            });
            
            const selectedPane = document.getElementById('chat-pane-' + id);
            if(selectedPane) {
                selectedPane.classList.remove('hidden');
                selectedPane.classList.add('flex');
                
                // Scroll thread to bottom
                const thread = document.getElementById('chat-thread-' + id);
                if(thread) thread.scrollTop = thread.scrollHeight;
            }
        }

        // --- SILENT AUTO-REFRESH (DOM SWAP) ---
        setInterval(async () => {
            try {
                const response = await fetch("{{ route('dashboard') }}");
                const html = await response.text();
                
                const parser = new DOMParser();
                const newDoc = parser.parseFromString(html, 'text/html');

                // Update Unread Badges
                const newBadge = newDoc.getElementById('sidebar-badge');
                if (newBadge) document.getElementById('sidebar-badge').innerHTML = newBadge.innerHTML;
                
                const newStat = newDoc.getElementById('stat-unread');
                if (newStat) document.getElementById('stat-unread').innerHTML = newStat.innerHTML;

                // Update Contacts List
                const newList = newDoc.getElementById('contacts-list');
                if (newList) document.getElementById('contacts-list').innerHTML = newList.innerHTML;

                // Update Active Chat Thread
                if (currentActiveChatId) {
                    const activeThread = document.getElementById('chat-thread-' + currentActiveChatId);
                    const newThread = newDoc.getElementById('chat-thread-' + currentActiveChatId);
                    if (activeThread && newThread) {
                        activeThread.innerHTML = newThread.innerHTML;
                        activeThread.scrollTop = activeThread.scrollHeight; // Auto-scroll down
                    }
                }
            } catch (error) {
                // Ignore errors so the UI doesn't break
            }
        }, 5000); 
    </script>
</x-app-layout>