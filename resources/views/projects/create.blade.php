<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen font-sans">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-gray-100">
                
                <div class="px-8 py-6 border-b border-gray-100 bg-brandLight/30 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-black text-brandDark tracking-tight">Add New Project</h2>
                        <p class="text-sm text-gray-500 font-medium mt-1">Publish your latest work to the portfolio.</p>
                    </div>
                    <a href="{{ route('dashboard') }}" class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-brandDark hover:border-brandDark transition-colors shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    </a>
                </div>

                <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data" class="p-8">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        
                        <div class="col-span-1 md:col-span-2">
                            <label for="title" class="block text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">Project Title</label>
                            <input type="text" id="title" name="title" value="{{ old('title') }}" required autofocus
                                class="block w-full border-gray-200 rounded-xl focus:border-primary focus:ring focus:ring-primary/20 transition-all shadow-sm py-3 px-4 text-brandDark font-medium placeholder-gray-300" 
                                placeholder="e.g., Global Seat Allocation Engine" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label for="description" class="block text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">Description</label>
                            <textarea id="description" name="description" rows="4" required
                                class="block w-full border-gray-200 rounded-xl focus:border-primary focus:ring focus:ring-primary/20 transition-all shadow-sm py-3 px-4 text-brandDark font-medium placeholder-gray-300" 
                                placeholder="Describe the problem you solved and the features you built...">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div>
                            <label for="tech_stack" class="block text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">Tech Stack</label>
                            <input type="text" id="tech_stack" name="tech_stack" value="{{ old('tech_stack') }}"
                                class="block w-full border-gray-200 rounded-xl focus:border-primary focus:ring focus:ring-primary/20 transition-all shadow-sm py-3 px-4 text-brandDark font-medium placeholder-gray-300" 
                                placeholder="PHP, React, Laravel" />
                            <x-input-error :messages="$errors->get('tech_stack')" class="mt-2" />
                        </div>

                        <div>
                            <label for="live_url" class="block text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">Live Demo URL</label>
                            <input type="url" id="live_url" name="live_url" value="{{ old('live_url') }}"
                                class="block w-full border-gray-200 rounded-xl focus:border-primary focus:ring focus:ring-primary/20 transition-all shadow-sm py-3 px-4 text-brandDark font-medium placeholder-gray-300" 
                                placeholder="https://" />
                            <x-input-error :messages="$errors->get('live_url')" class="mt-2" />
                        </div>

                        <div>
                            <label for="github_url" class="block text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">Repository URL</label>
                            <input type="url" id="github_url" name="github_url" value="{{ old('github_url') }}"
                                class="block w-full border-gray-200 rounded-xl focus:border-primary focus:ring focus:ring-primary/20 transition-all shadow-sm py-3 px-4 text-brandDark font-medium placeholder-gray-300" 
                                placeholder="https://github.com/..." />
                            <x-input-error :messages="$errors->get('github_url')" class="mt-2" />
                        </div>

                        <div class="col-span-1 md:col-span-2 mt-4">
                            <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide mb-2">Project Cover Image</label>
                            <div class="relative w-full border-2 border-dashed border-gray-300 rounded-2xl hover:bg-gray-50 hover:border-primary transition-colors group cursor-pointer overflow-hidden">
                                <input type="file" id="image" name="image" accept="image/png, image/jpeg, image/webp" 
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" />
                                
                                <div class="py-10 flex flex-col items-center justify-center pointer-events-none">
                                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary group-hover:scale-110 transition-transform mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <p class="text-sm font-bold text-brandDark">Click to upload or drag and drop</p>
                                    <p class="text-xs text-gray-400 mt-1">PNG, JPG, WebP up to 2MB. Recommended ratio 16:10.</p>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                    </div>

                    <div class="mt-10 pt-6 border-t border-gray-100 flex justify-end">
                        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-8 py-3.5 rounded-full font-bold transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5 flex items-center gap-2">
                            <span>Publish Project</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>

                </form>
            </div>
            
        </div>
    </div>
</x-app-layout>