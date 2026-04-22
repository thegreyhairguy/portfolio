<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portfolio | Web Developer</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Smooth SPA fade-in animation */
        .spa-view { animation: fadeIn 0.4s ease-out forwards; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="antialiased bg-white selection:bg-primary selection:text-white overflow-x-hidden">

   <nav class="fixed w-full top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <div class="text-2xl font-black text-brandDark tracking-tighter cursor-pointer" onclick="navigateTo('home')">
                Saqib Hassan<span class="text-primary">.</span>
            </div>
            
            <div class="flex items-center gap-6">
                @auth
                    <a href="{{ url('/dashboard') }}" class="hidden md:block text-sm font-bold text-primary hover:text-primary-dark transition-colors">Admin Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hidden md:block text-sm font-bold text-gray-400 hover:text-primary transition-colors">Admin Login</a>
                @endauth

                <a href="#contact" class="hidden md:block bg-primary hover:bg-primary-dark text-white px-5 py-2.5 rounded-lg font-bold transition-colors shadow-sm">
                    Contact Me
                </a>
            </div>
        </div>
    </nav>

    <div id="spa-container" class="w-full min-h-screen">
        
        <div id="view-home" class="spa-view block">
            
            <section class="relative w-full pt-24 pb-32 flex flex-col justify-center items-center overflow-hidden">
                <div class="w-full max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-start md:items-center relative z-20 mb-8 md:mb-0 md:absolute md:top-32">
                    <div class="text-brandDark font-bold tracking-wide text-xs sm:text-sm bg-brandLight/50 px-4 py-2 rounded-full border border-gray-100 mb-4 md:mb-0 shadow-sm">
                        @saqib_h_a
                    </div>
                    <div class="text-left md:text-right max-w-sm text-gray-500 text-xs sm:text-sm leading-relaxed font-medium">
                        Passionate Full-Stack Web Developer, dedicated to crafting scalable PHP, React, and Laravel solutions.
                    </div>
                </div>

                <div class="absolute top-[40%] md:top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full text-center z-0 pointer-events-none select-none">
                    <marquee class="text-7xl sm:text-9xl md:text-[14vw] font-black text-black leading-none whitespace-nowrap tracking-tighter">
                        Developer Who Loves To Build Ideas
                    </marquee>
                </div>

                <div class="relative z-10 w-[85%] max-w-xs md:max-w-md aspect-[4/5] mt-8 md:mt-20 rounded-[2rem] md:rounded-[3rem] overflow-hidden shadow-2xl border-4 border-white transform hover:-translate-y-2 transition-transform duration-500">
                    <img src="{{ asset('images/your-portrait.png') }}" alt="Portrait" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700" />
                    <div class="absolute inset-0 shadow-[inset_0_-20px_40px_rgba(0,0,0,0.3)] pointer-events-none"></div>
                </div>
            </section>

            <section class="w-full py-16 bg-white border-b border-gray-100 overflow-hidden relative">
                <div class="max-w-7xl mx-auto px-6 mb-8 text-center md:text-left">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-[0.2em]">Technologies & Tools</p>
                    <h3 class="text-2xl font-black text-brandDark mt-2">My Tech Stack</h3>
                </div>

                <div class="absolute left-0 top-0 bottom-0 w-32 bg-gradient-to-r from-white to-transparent z-10 pointer-events-none"></div>
                <div class="absolute right-0 top-0 bottom-0 w-32 bg-gradient-to-l from-white to-transparent z-10 pointer-events-none"></div>

                <div class="flex w-max animate-marquee hover:pause-marquee">
                    @php
                        $techStack = [
                            ['name' => 'HTML5', 'html' => '<span class="text-[#E34F26] font-black text-xs tracking-tighter">HTML</span>'],
                            ['name' => 'CSS3', 'html' => '<span class="text-[#1572B6] font-black text-xs tracking-tighter">CSS</span>'],
                            ['name' => 'JavaScript', 'html' => '<span class="bg-[#F7DF1E] text-black font-black text-[10px] px-1 rounded-sm">JS</span>'],
                            ['name' => 'PHP', 'html' => '<span class="bg-[#777BB4] text-white font-bold text-[9px] px-1.5 py-0.5 rounded-full tracking-widest">php</span>'],
                            ['name' => 'Laravel', 'html' => '<span class="text-[#FF2D20] font-black text-sm">Lvl</span>'],
                            ['name' => 'Python', 'html' => '<span class="text-[#3776AB] font-black text-xs">Py</span>'],
                            ['name' => 'Next.js', 'html' => '<span class="text-white font-black text-[10px]">NEXT</span>'],
                            ['name' => 'React', 'html' => '<span class="text-[#61DAFB] font-black text-xl leading-none pt-1">⚛</span>'],
                            ['name' => 'Tailwind', 'html' => '<span class="text-[#06B6D4] font-black text-xs tracking-tighter">TW</span>'],
                            ['name' => 'MongoDB', 'html' => '<span class="text-[#47A248] font-black text-[10px]">MDB</span>'],
                            ['name' => 'MySQL', 'html' => '<span class="text-[#4479A1] font-black text-[10px]">SQL</span>'],
                        ];
                    @endphp

                    <div class="flex items-center gap-6 px-3">
                        @foreach($techStack as $tech)
                            <div class="flex flex-col items-center gap-2 group cursor-default">
                                <div class="w-12 h-12 rounded-full bg-[#111111] border border-gray-800 flex items-center justify-center shadow-lg transform group-hover:scale-110 group-hover:-translate-y-1 transition-all duration-300">
                                    {!! $tech['html'] !!}
                                </div>
                                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase group-hover:text-primary transition-colors">{{ $tech['name'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-center gap-6 px-3">
                        @foreach($techStack as $tech)
                            <div class="flex flex-col items-center gap-2 group cursor-default">
                                <div class="w-12 h-12 rounded-full bg-[#111111] border border-gray-800 flex items-center justify-center shadow-lg transform group-hover:scale-110 group-hover:-translate-y-1 transition-all duration-300">
                                    {!! $tech['html'] !!}
                                </div>
                                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase group-hover:text-primary transition-colors">{{ $tech['name'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <style>
                    @keyframes marquee { 0% { transform: translateX(0%); } 100% { transform: translateX(-50%); } }
                    .animate-marquee { animation: marquee 25s linear infinite; }
                    .pause-marquee:hover { animation-play-state: paused; }
                </style>
            </section>

            <section id="projects" class="w-full max-w-7xl mx-auto px-6 py-24">
                <div class="flex flex-col md:flex-row justify-between items-start gap-8 pt-16">
                    <h3 class="text-xl md:text-2xl font-bold text-brandDark max-w-2xl leading-snug">
                        Driven by curiosity and a love for design, I create simple, functional, and visually striking digital experiences.
                    </h3>
                    <div class="flex flex-col md:items-end gap-4 max-w-sm mt-4 md:mt-0">
                        <p class="text-sm text-gray-500 text-left md:text-right leading-relaxed">
                            The fusion of my passion for design, development, and seamless user experiences places me at the intersection of creativity and technology in the digital world.
                        </p>
                    </div>
                </div>

                <div class="mt-32 mb-16 flex flex-col md:flex-row justify-between items-start md:items-end gap-6 border-b-2 border-gray-100 pb-16 relative">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-8 h-1 bg-primary/30 rounded-full"></div>
                    <h2 class="text-5xl md:text-7xl font-black text-brandDark tracking-tighter">Impressive Works</h2>
                    <p class="text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest max-w-[280px] md:text-right leading-relaxed">
                        A selection of projects that showcase my passion for design and development.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-16">
                    @forelse ($projects as $project)
                        <a href="{{ $project->live_url ?? $project->github_url ?? '#' }}" target="_blank" class="block group cursor-pointer">
                            <div class="w-full aspect-[4/3] md:aspect-[16/10] bg-brandLight rounded-[2rem] overflow-hidden relative shadow-sm group-hover:shadow-xl transition-all duration-500 transform group-hover:-translate-y-1">
                                @if($project->image_path)
                                    <img src="{{ asset('storage/' . $project->image_path) }}" alt="{{ $project->title }}" class="w-full h-full object-cover" />
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center p-8 bg-gradient-to-br from-gray-50 to-gray-200 text-center">
                                        <div class="text-4xl font-black text-gray-300 mb-2">{{ substr($project->title, 0, 1) }}</div>
                                        <div class="text-xl font-bold text-gray-400">{{ $project->title }}</div>
                                        @if($project->tech_stack)
                                            <span class="mt-4 px-4 py-1 text-xs font-bold bg-white text-gray-500 rounded-full shadow-sm">{{ $project->tech_stack }}</span>
                                        @endif
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-primary/0 group-hover:bg-primary/5 transition-colors duration-300"></div>
                            </div>
                            <div class="mt-6 flex items-center gap-4 px-2">
                                <div class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-500 group-hover:border-primary group-hover:text-primary transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </div>
                                <h4 class="text-xl md:text-2xl font-semibold text-brandDark tracking-tight group-hover:text-primary transition-colors">
                                    {{ $project->title }}
                                </h4>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full py-20 text-center text-gray-400">
                            <p class="text-lg font-medium">No projects added yet.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <div id="view-about" class="spa-view hidden pt-24 min-h-[70vh]">
            <section class="w-full max-w-7xl mx-auto px-6 py-12 md:py-24">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-12 items-start">
                    <div class="md:col-span-5">
                        <p class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-4">About Me</p>
                        <h2 class="text-4xl md:text-5xl font-black text-brandDark tracking-tighter leading-tight">
                            Engineering digital experiences from the ground up.
                        </h2>
                    </div>
                    <div class="md:col-span-7 space-y-6 text-gray-500 leading-relaxed font-medium">
                        <p>
                            I am a full-stack developer who thrives on turning complex problems into elegant, scalable web applications. My journey in tech is driven by a deep curiosity for how things work under the hood, and a passion for building products that offer flawless user experiences.
                        </p>
                        <p>
                            Currently studying at SKAUST, I balance my academic pursuits with hands-on, professional development. I specialize in the MERN stack as well as robust PHP frameworks like Laravel, allowing me to bridge the gap between responsive front-end interfaces and secure, optimized back-end architectures.
                        </p>
                        <p>
                            Whether I am designing database schemas, managing server infrastructure, or writing clean React components, my goal remains the same: writing code that makes a difference.
                        </p>
                    </div>
                </div>
            </section>
        </div>

        <div id="view-experience" class="spa-view hidden pt-24 min-h-[70vh]">
            <section class="w-full max-w-7xl mx-auto px-6 py-12 md:py-24">
                <div class="mb-16">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Work History</p>
                    <h2 class="text-4xl md:text-5xl font-black text-brandDark tracking-tighter">Professional Experience</h2>
                </div>

                <div class="space-y-12">
                    <div class="group relative pl-8 md:pl-0">
                        <div class="md:grid md:grid-cols-4 md:items-baseline md:gap-8">
                            <div class="md:col-span-1 text-sm font-bold text-gray-400 uppercase tracking-wider mb-2 md:mb-0">
                                2024 — 2026
                            </div>
                            <div class="md:col-span-3">
                                <h3 class="text-2xl font-black text-brandDark group-hover:text-primary transition-colors">Web Developer</h3>
                                <h4 class="text-lg font-bold text-gray-500 mb-4">Made-In-Kashmir (MIK)</h4>
                                <p class="text-gray-500 leading-relaxed">
                                    Spearheaded the development and management of the company's product-based platform. Architected the core website utilizing PHP for robust backend processing, while leveraging React and Next.js to deliver a lightning-fast, modern frontend experience for users.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="group relative pl-8 md:pl-0 border-t border-gray-100 pt-12">
                        <div class="md:grid md:grid-cols-4 md:items-baseline md:gap-8">
                            <div class="md:col-span-1 text-sm font-bold text-gray-400 uppercase tracking-wider mb-2 md:mb-0">
                                Sep 2024 — Aug 2025
                            </div>
                            <div class="md:col-span-3">
                                <h3 class="text-2xl font-black text-brandDark group-hover:text-primary transition-colors">IT & Infrastructure Management</h3>
                                <h4 class="text-lg font-bold text-gray-500 mb-4">Campus IT Operations</h4>
                                <p class="text-gray-500 leading-relaxed">
                                    Oversaw comprehensive network infrastructure and campus-wide IT operations. Ensured high availability of critical systems and managed technical resources to support daily institutional operations and data management.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <div id="view-resume" class="spa-view hidden pt-24 min-h-[70vh] pb-24">
            <section class="w-full max-w-5xl mx-auto px-6">
                
                <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6">
                    <div>
                        <p class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Curriculum Vitae</p>
                        <h2 class="text-4xl font-black text-brandDark tracking-tighter">My Resume</h2>
                    </div>
                    
                    <a href="{{ asset('resume.pdf') }}" download="Saqib_Hassan_Resume.pdf" class="flex items-center gap-3 bg-brandDark hover:bg-black text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download PDF
                    </a>
                </div>

                <div class="bg-white border border-gray-200 shadow-2xl rounded-2xl p-8 md:p-16 text-brandDark">
                    
                    <div class="border-b-2 border-gray-100 pb-8 mb-8 text-center md:text-left flex flex-col md:flex-row justify-between items-center md:items-end gap-6">
                        <div>
                            <h1 class="text-4xl md:text-5xl font-black tracking-tighter mb-2">Saqib Hassan</h1>
                            <p class="text-lg font-bold text-primary">Full-Stack Web Developer</p>
                        </div>
                        <div class="text-sm font-medium text-gray-500 text-center md:text-right space-y-1">
                            <p><a href="mailto:saq.has12@gmail.com" class="hover:text-primary transition-colors">saq.has12@gmail.com</a></p>
                            <p>(+91) 7298054925</p>
                            <p>Srinagar, J&K</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                        
                        <div class="md:col-span-2 space-y-10">
                            
                            <div>
                                <h3 class="text-xl font-black uppercase tracking-wider mb-4 text-brandDark flex items-center gap-2">
                                    <span class="w-8 h-1 bg-primary rounded-full"></span> Profile
                                </h3>
                                <p class="text-gray-600 leading-relaxed text-sm">
                                    Passionate Full-Stack Developer with expertise in PHP, React, Next.js, and the MERN stack. Proven track record of architecting scalable database solutions and delivering lightning-fast frontend experiences. Adept at managing end-to-end development lifecycles and optimizing IT infrastructure.
                                </p>
                            </div>

                            <div>
                                <h3 class="text-xl font-black uppercase tracking-wider mb-6 text-brandDark flex items-center gap-2">
                                    <span class="w-8 h-1 bg-primary rounded-full"></span> Experience
                                </h3>
                                
                                <div class="space-y-8">
                                    <div>
                                        <div class="flex flex-col md:flex-row md:justify-between md:items-baseline mb-2">
                                            <h4 class="text-lg font-bold">Web Developer</h4>
                                            <span class="text-xs font-bold text-primary bg-primary/10 px-3 py-1 rounded-full w-max mt-2 md:mt-0">2024 — 2026</span>
                                        </div>
                                        <p class="text-sm font-bold text-gray-400 mb-3">Made-In-Kashmir (MIK)</p>
                                        <ul class="list-disc list-inside text-sm text-gray-600 space-y-2 leading-relaxed">
                                            <li>Spearheaded the development of a product-based e-commerce platform.</li>
                                            <li>Architected core backend logic using PHP and MySQL.</li>
                                            <li>Built responsive, modern frontend interfaces utilizing React and Next.js.</li>
                                        </ul>
                                    </div>

                                    <div>
                                        <div class="flex flex-col md:flex-row md:justify-between md:items-baseline mb-2">
                                            <h4 class="text-lg font-bold">IT & Infrastructure Manager</h4>
                                            <span class="text-xs font-bold text-primary bg-primary/10 px-3 py-1 rounded-full w-max mt-2 md:mt-0">Sep 2024 — Aug 2025</span>
                                        </div>
                                        <p class="text-sm font-bold text-gray-400 mb-3">Campus IT Operations</p>
                                        <ul class="list-disc list-inside text-sm text-gray-600 space-y-2 leading-relaxed">
                                            <li>Oversaw network infrastructure and campus-wide IT operations.</li>
                                            <li>Developed custom internal tools including a merit-based Seat Allocation Engine.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-10">
                            <div>
                                <h3 class="text-xl font-black uppercase tracking-wider mb-4 text-brandDark flex items-center gap-2">
                                    <span class="w-8 h-1 bg-primary rounded-full"></span> Education
                                </h3>
                                <div>
                                    <h4 class="text-base font-bold">Degree Program</h4>
                                    <p class="text-sm text-gray-500 mb-1">SKAUST</p>
                                    <p class="text-xs font-bold text-primary">Expected Graduation</p>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-xl font-black uppercase tracking-wider mb-4 text-brandDark flex items-center gap-2">
                                    <span class="w-8 h-1 bg-primary rounded-full"></span> Skills
                                </h3>
                                <div class="flex flex-wrap gap-2">
                                    <span class="text-xs font-bold bg-gray-100 text-gray-600 px-3 py-1.5 rounded-md">PHP</span>
                                    <span class="text-xs font-bold bg-gray-100 text-gray-600 px-3 py-1.5 rounded-md">Laravel</span>
                                    <span class="text-xs font-bold bg-gray-100 text-gray-600 px-3 py-1.5 rounded-md">React</span>
                                    <span class="text-xs font-bold bg-gray-100 text-gray-600 px-3 py-1.5 rounded-md">Next.js</span>
                                    <span class="text-xs font-bold bg-gray-100 text-gray-600 px-3 py-1.5 rounded-md">JavaScript</span>
                                    <span class="text-xs font-bold bg-gray-100 text-gray-600 px-3 py-1.5 rounded-md">Tailwind CSS</span>
                                    <span class="text-xs font-bold bg-gray-100 text-gray-600 px-3 py-1.5 rounded-md">Python</span>
                                    <span class="text-xs font-bold bg-gray-100 text-gray-600 px-3 py-1.5 rounded-md">MySQL</span>
                                    <span class="text-xs font-bold bg-gray-100 text-gray-600 px-3 py-1.5 rounded-md">MongoDB</span>
                                    <span class="text-xs font-bold bg-gray-100 text-gray-600 px-3 py-1.5 rounded-md">Git / CLI</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>

    </div> <section id="contact" class="w-full relative bg-white pt-12 pb-12 overflow-hidden border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <p class="text-sm font-bold text-gray-500 mb-6 tracking-wide uppercase">That's all for now.</p>
            <h2 class="text-5xl md:text-7xl lg:text-[5.5rem] font-black text-brandDark leading-tight mb-24 tracking-tighter">
                Got a project in mind?<br>Let's talk
            </h2>
            <div class="relative w-full flex items-center mb-16 md:mb-24">
                <div class="absolute left-0 w-full h-[2px] bg-gray-200 z-0"></div>
                <div class="w-full flex justify-end md:pr-32 relative z-10">
                    <a href="mailto:saq.has12@gmail.com" class="w-32 h-32 md:w-40 md:h-40 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm md:text-base hover:scale-110 hover:bg-primary-dark hover:shadow-2xl hover:shadow-primary/30 transition-all duration-300 cursor-pointer text-center px-4">
                        Get in touch
                    </a>
                </div>
            </div>
            <div class="flex flex-col md:flex-row gap-12 md:gap-32 text-brandDark mb-8">
                <div>
                    <p class="text-xs text-gray-400 font-bold mb-2 uppercase tracking-widest">Email</p>
                    <a href="mailto:saq.has12@gmail.com" class="text-lg md:text-xl font-medium hover:text-primary transition-colors">saq.has12@gmail.com</a>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-bold mb-2 uppercase tracking-widest">Phone</p>
                    <a href="tel:+917298054925" class="text-lg md:text-xl font-medium hover:text-primary transition-colors">(+91) 7298054925</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="w-full bg-brandDark text-white pt-16 md:pt-24 pb-8 md:pb-12 px-6 lg:px-8 overflow-hidden relative border-t-4 border-primary">
        <div class="max-w-7xl mx-auto flex flex-col relative z-10">
            <div class="flex justify-between items-end mb-4 md:mb-8">
                <p class="text-2xl md:text-4xl font-light tracking-wide text-gray-300">your friendly code creator</p>
                <button onclick="window.scrollTo(0,0)" class="w-14 h-14 md:w-20 md:h-20 rounded-full bg-white text-brandDark flex items-center justify-center hover:bg-primary hover:text-white transition-colors duration-300 group shadow-lg">
                    <svg class="w-6 h-6 md:w-8 md:h-8 transform group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                </button>
            </div>
            <h1 class="text-[10vw] md:text-[13vw] leading-[0.8] font-black tracking-tighter text-white select-none whitespace-nowrap overflow-hidden">
                SAQIB HASSAN
            </h1>
        </div>
    </footer>


    <div class="fixed bottom-6 md:bottom-10 left-1/2 -translate-x-1/2 z-[55] w-max">
        <div class="bg-[#1a202c]/95 backdrop-blur-md px-3 py-2 rounded-2xl flex items-center gap-3 shadow-2xl border border-gray-700/50">
            
            <button onclick="navigateTo('home')" id="nav-home" class="spa-nav-btn bg-primary text-white p-2.5 rounded-full transition-all" title="Home">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            </button>
            
            <button onclick="navigateTo('experience')" id="nav-experience" class="spa-nav-btn text-gray-400 p-2.5 rounded-full hover:text-white transition-all" title="Experience">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </button>
            
            <button onclick="navigateTo('about')" id="nav-about" class="spa-nav-btn text-gray-400 p-2.5 rounded-full hover:text-white transition-all" title="About Me">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"/></svg>
            </button>
            
     <button onclick="navigateTo('resume')" id="nav-resume" class="spa-nav-btn text-gray-400 p-2.5 rounded-full hover:text-white transition-all" title="Resume">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
</button>
            
            <a href="https://github.com/thegreyhairguy" target="_blank" class="text-gray-400 p-2.5 rounded-full hover:text-white transition-all" title="GitHub">
                 <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
            </a>
        </div>
    </div>

    <button id="chatToggle" class="fixed bottom-6 right-6 md:bottom-10 md:right-10 w-14 h-14 bg-primary text-white rounded-full shadow-2xl flex items-center justify-center hover:scale-110 hover:bg-primary-dark transition-all z-[60] group">
        <svg id="chatIconOpen" class="w-6 h-6 absolute transition-all duration-300 transform scale-100 rotate-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        <svg id="chatIconClose" class="w-6 h-6 absolute transition-all duration-300 transform scale-0 -rotate-90 opacity-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>

    <div id="chatWindow" class="fixed bottom-24 right-6 md:bottom-28 md:right-10 w-[calc(100vw-3rem)] md:w-96 bg-white rounded-2xl shadow-2xl border border-gray-100 z-[60] transform translate-y-10 opacity-0 pointer-events-none transition-all duration-300 overflow-hidden flex flex-col h-[500px] max-h-[70vh]">
        <div class="bg-brandDark px-6 py-4 text-white shrink-0 shadow-sm z-10">
            <h3 class="font-black text-lg">Let's chat!</h3>
            <p class="text-xs text-gray-400 mt-1">I usually respond within a few hours.</p>
        </div>
        <div id="chatContent" class="flex-1 overflow-hidden flex flex-col relative">
            <div id="chatStartMode" class="p-6 overflow-y-auto h-full absolute inset-0 bg-white z-20 transition-opacity duration-300">
                <form id="chatForm" class="space-y-4">
                    @csrf
                    <div><input type="text" id="chatName" name="name" required placeholder="Your Name" class="w-full bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-xl px-4 py-2.5 text-sm transition-all text-brandDark"></div>
                    <div><input type="email" id="chatEmail" name="email" required placeholder="Your Email" class="w-full bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-xl px-4 py-2.5 text-sm transition-all text-brandDark"></div>
                    <div><textarea id="chatBody" name="body" required rows="3" placeholder="How can I help you?" class="w-full bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-xl px-4 py-2.5 text-sm transition-all resize-none text-brandDark"></textarea></div>
                    <button type="submit" id="chatSubmit" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-3 rounded-xl transition-colors flex items-center justify-center gap-2">
                        <span>Send Message</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </form>
            </div>
            <div id="chatActiveMode" class="hidden flex-col h-full bg-gray-50 w-full absolute inset-0 z-10">
                <div id="chatThread" class="flex-1 overflow-y-auto p-4 flex flex-col gap-4"></div>
                <div class="p-3 bg-white border-t border-gray-100 shrink-0">
                    <form id="chatReplyForm" class="flex gap-2 relative">
                        <input type="text" id="chatReplyInput" required placeholder="Type a reply..." autocomplete="off" class="flex-1 bg-gray-50 border-transparent focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-full px-4 py-2.5 text-sm transition-all text-brandDark">
                        <button type="submit" id="chatReplyBtn" class="bg-primary hover:bg-primary-dark text-white w-10 h-10 rounded-full flex items-center justify-center transition-colors shrink-0">
                            <svg class="w-4 h-4 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ==========================================
        // SPA NAVIGATION LOGIC
        // ==========================================
        function navigateTo(viewId) {
            // 1. Hide all views
            document.querySelectorAll('.spa-view').forEach(el => {
                el.classList.add('hidden');
                el.classList.remove('block');
            });

            // 2. Show the requested view
            const target = document.getElementById('view-' + viewId);
            if(target) {
                target.classList.remove('hidden');
                target.classList.add('block');
            }

            // 3. Reset all nav buttons to inactive state
            document.querySelectorAll('.spa-nav-btn').forEach(btn => {
                btn.className = "spa-nav-btn text-gray-400 p-2.5 rounded-full hover:text-white transition-all";
            });

            // 4. Highlight the active button in primary green
            const activeBtn = document.getElementById('nav-' + viewId);
            if(activeBtn) {
                activeBtn.className = "spa-nav-btn bg-primary text-white p-2.5 rounded-full transition-all shadow-lg shadow-primary/30 scale-110";
            }

            // 5. Instantly snap to top of the page so it feels like a fresh page load
            window.scrollTo({ top: 0, behavior: 'auto' });
        }


        // ==========================================
        // EXISTING CHAT LOGIC (Preserved entirely)
        // ==========================================
        const chatToggle = document.getElementById('chatToggle');
        const chatWindow = document.getElementById('chatWindow');
        const chatIconOpen = document.getElementById('chatIconOpen');
        const chatIconClose = document.getElementById('chatIconClose');
        
        const chatStartMode = document.getElementById('chatStartMode');
        const chatActiveMode = document.getElementById('chatActiveMode');
        const chatForm = document.getElementById('chatForm');
        const chatSubmit = document.getElementById('chatSubmit');
        
        const chatThread = document.getElementById('chatThread');
        const chatReplyForm = document.getElementById('chatReplyForm');
        const chatReplyInput = document.getElementById('chatReplyInput');
        const chatReplyBtn = document.getElementById('chatReplyBtn');

        let isChatOpen = false;
        let pollInterval = null; 
        let timeoutTimer = null; 
        let chatName = localStorage.getItem('chat_name') || '';
        let chatEmail = localStorage.getItem('chat_email') || '';

        chatToggle.addEventListener('click', () => {
            isChatOpen = !isChatOpen;
            if (isChatOpen) {
                chatWindow.classList.remove('translate-y-10', 'opacity-0', 'pointer-events-none');
                chatWindow.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');
                chatIconOpen.classList.replace('scale-100', 'scale-0');
                chatIconOpen.classList.replace('rotate-0', 'rotate-90');
                chatIconOpen.classList.replace('opacity-100', 'opacity-0');
                chatIconClose.classList.replace('scale-0', 'scale-100');
                chatIconClose.classList.replace('-rotate-90', 'rotate-0');
                chatIconClose.classList.replace('opacity-0', 'opacity-100');
                scrollToBottom();
            } else {
                chatWindow.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
                chatWindow.classList.add('translate-y-10', 'opacity-0', 'pointer-events-none');
                chatIconOpen.classList.replace('scale-0', 'scale-100');
                chatIconOpen.classList.replace('rotate-90', 'rotate-0');
                chatIconOpen.classList.replace('opacity-0', 'opacity-100');
                chatIconClose.classList.replace('scale-100', 'scale-0');
                chatIconClose.classList.replace('rotate-0', '-rotate-90');
                chatIconClose.classList.replace('opacity-100', 'opacity-0');
            }
        });

        function scrollToBottom() { chatThread.scrollTop = chatThread.scrollHeight; }

        document.addEventListener("DOMContentLoaded", () => {
            const history = localStorage.getItem('chat_history');
            const activeId = localStorage.getItem('active_chat_id');
            if (history && chatName && chatEmail) {
                chatStartMode.classList.add('opacity-0', 'pointer-events-none');
                setTimeout(() => chatStartMode.classList.add('hidden'), 300);
                chatActiveMode.classList.remove('hidden');
                chatActiveMode.classList.add('flex');
                chatThread.innerHTML = history;
                if (activeId) startWaitingForAdmin(activeId);
            }
        });

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault(); 
            chatSubmit.innerHTML = `Sending...`;
            chatSubmit.disabled = true;
            const formData = new FormData(chatForm);
            chatName = formData.get('name');
            chatEmail = formData.get('email');
            const userMessage = formData.get('body');

            try {
                const response = await fetch("{{ route('contact.send') }}", {
                    method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                if (response.ok && data.success) {
                    localStorage.setItem('chat_name', chatName);
                    localStorage.setItem('chat_email', chatEmail);
                    chatStartMode.classList.add('opacity-0', 'pointer-events-none');
                    setTimeout(() => {
                        chatStartMode.classList.add('hidden');
                        chatActiveMode.classList.remove('hidden');
                        chatActiveMode.classList.add('flex');
                        appendUserMessage(userMessage);
                        appendTypingIndicator();
                        saveHistory();
                        startWaitingForAdmin(data.message_id);
                    }, 300);
                }
            } catch (error) {
                chatSubmit.innerHTML = `Error. Try Again`;
                chatSubmit.disabled = false;
            }
        });

        chatReplyForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = chatReplyInput.value.trim();
            if(!message) return;
            chatReplyInput.value = '';
            chatReplyBtn.disabled = true;
            appendUserMessage(message);
            appendTypingIndicator();
            saveHistory();

            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('name', chatName);
            formData.append('email', chatEmail);
            formData.append('body', message);

            try {
                const response = await fetch("{{ route('contact.send') }}", {
                    method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                if (response.ok && data.success) startWaitingForAdmin(data.message_id);
            } catch (error) {
                console.error("Failed to send reply");
            } finally {
                chatReplyBtn.disabled = false;
            }
        });

        function startWaitingForAdmin(messageId) {
            localStorage.setItem('active_chat_id', messageId);
            clearInterval(pollInterval);
            clearTimeout(timeoutTimer);
            pollInterval = setInterval(() => checkForReply(messageId), 3000);
            timeoutTimer = setTimeout(() => {
                clearInterval(pollInterval);
                localStorage.removeItem('active_chat_id');
                removeTypingIndicator();
                chatThread.innerHTML += `<div class="self-start bg-white text-brandDark px-4 py-2 rounded-2xl rounded-tl-sm text-sm max-w-[85%] shadow-sm border border-gray-100 border-l-4 border-l-yellow-400 text-left">Saqib will contact you through email because he is unavailable right now.</div>`;
                saveHistory();
            }, 120000);
        }

        async function checkForReply(messageId) {
            try {
                const response = await fetch(`{{ url('/contact/check') }}/${messageId}`);
                const data = await response.json();
                if (data.replied) {
                    clearInterval(pollInterval);
                    clearTimeout(timeoutTimer);
                    localStorage.removeItem('active_chat_id'); 
                    removeTypingIndicator();
                    chatThread.innerHTML += `<div class="self-start bg-white text-brandDark px-4 py-3 rounded-2xl rounded-tl-sm text-sm max-w-[85%] shadow-sm border border-gray-100 border-l-4 border-l-primary flex flex-col gap-1 text-left"><span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Saqib</span><span>${data.replyText}</span></div>`;
                    saveHistory();
                }
            } catch (error) { console.error("Polling error details:", error); }
        }

        function appendUserMessage(text) {
            chatThread.innerHTML += `<div class="self-end bg-primary text-white px-4 py-2 rounded-2xl rounded-tr-sm text-sm max-w-[85%] shadow-sm text-left">${text}</div>`;
            scrollToBottom();
        }

        function appendTypingIndicator() {
            removeTypingIndicator();
            chatThread.innerHTML += `<div id="adminTyping" class="self-start bg-white text-gray-500 px-4 py-2 rounded-2xl rounded-tl-sm text-sm max-w-[85%] flex gap-1 items-center shadow-sm border border-gray-100"><span class="animate-bounce">•</span><span class="animate-bounce delay-100">•</span><span class="animate-bounce delay-200">•</span><span class="ml-1 text-xs font-medium">Saqib is notified...</span></div>`;
            scrollToBottom();
        }

        function removeTypingIndicator() {
            const indicator = document.getElementById('adminTyping');
            if(indicator) indicator.remove();
        }

        function saveHistory() {
            localStorage.setItem('chat_history', chatThread.innerHTML);
            scrollToBottom();
        }
    </script>
</body>
</html>