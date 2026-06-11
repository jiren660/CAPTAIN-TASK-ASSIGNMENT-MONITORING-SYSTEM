<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Captain | Task Assignment & Monitoring System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-slate-50 text-slate-900 font-sans selection:bg-indigo-500 selection:text-white">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-md shadow-indigo-500/20">
                        <i class='bx bx-compass'></i>
                    </div>
                    <span class="font-bold text-2xl tracking-tight text-slate-900">Captain</span>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Features</a>
                    <a href="#how-it-works" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">How it Works</a>
                    <a href="#use-cases" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Use Cases</a>
                </div>
                <div class="flex items-center gap-4">
                    <a href="/login" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Sign in</a>
                    <a href="/register" class="text-sm font-semibold bg-slate-900 text-white px-5 py-2.5 rounded-full hover:bg-indigo-600 transition-all shadow-md">Get Started</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 overflow-hidden">
        <!-- Abstract Background -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] opacity-20 pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-tr from-indigo-300 to-purple-300 rounded-full blur-[120px] mix-blend-multiply animate-pulse"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 mb-8 text-sm font-medium text-indigo-700 shadow-sm">
                <span class="flex h-2 w-2 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-600"></span>
                </span>
                Captain v1.0 is now live!
            </div>
            
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-8 leading-tight text-slate-900">
                Navigate your team's <br/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500">productivity</span> to new heights.
            </h1>
            
            <p class="mt-4 text-xl md:text-2xl text-slate-600 max-w-3xl mx-auto mb-10 leading-relaxed">
                The ultimate Task Assignment and Monitoring System designed to streamline collaboration, track time, and deliver projects faster.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                <a href="/register" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white rounded-full font-bold text-lg transition-all transform hover:scale-105 shadow-lg shadow-indigo-500/30 flex items-center justify-center gap-2">
                    Start for free <i class='bx bx-right-arrow-alt text-2xl'></i>
                </a>
                <a href="#how-it-works" class="w-full sm:w-auto px-8 py-4 bg-white hover:bg-slate-50 text-slate-800 rounded-full font-bold text-lg transition-all flex items-center justify-center gap-2 border border-slate-200 shadow-sm">
                    <i class='bx bx-play-circle text-2xl text-indigo-600'></i> See how it works
                </a>
            </div>
            
            <!-- Dashboard Preview Graphic with Real Content -->
            <div class="mt-20 relative mx-auto max-w-5xl text-left">
                <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl blur opacity-20"></div>
                <div class="relative rounded-2xl bg-white border border-slate-200 shadow-2xl p-2 overflow-hidden aspect-[16/9] flex flex-col">
                    <!-- Mock Browser Header -->
                    <div class="flex items-center gap-2 px-4 py-3 border-b border-slate-100 bg-slate-50">
                        <div class="w-3 h-3 rounded-full bg-red-400"></div>
                        <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                        <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                        <div class="ml-4 flex-1 flex justify-center">
                            <div class="bg-white border border-slate-200 rounded text-[10px] text-slate-400 px-24 py-1 text-center font-medium shadow-sm">app.captain-tams.com/workspace/dashboard</div>
                        </div>
                    </div>
                    <!-- Mock Content -->
                    <div class="flex-1 bg-slate-50 p-6 flex gap-6">
                        <!-- Sidebar mock -->
                        <div class="w-56 hidden md:flex flex-col gap-2 border-r border-slate-200 pr-4">
                            <div class="flex items-center gap-2 px-3 py-2 mb-4">
                                <div class="w-8 h-8 rounded bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold"><i class='bx bx-compass'></i></div>
                                <span class="font-bold text-slate-800">Acme Corp</span>
                            </div>
                            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider px-3 mb-1 mt-2">Menu</div>
                            <div class="px-3 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-semibold flex items-center gap-2"><i class='bx bx-home-alt'></i> Dashboard</div>
                            <div class="px-3 py-2 text-slate-600 hover:bg-slate-100 rounded-lg text-sm font-medium flex items-center gap-2"><i class='bx bx-task'></i> My Tasks <span class="ml-auto bg-indigo-100 text-indigo-600 py-0.5 px-2 rounded-full text-xs">4</span></div>
                            <div class="px-3 py-2 text-slate-600 hover:bg-slate-100 rounded-lg text-sm font-medium flex items-center gap-2"><i class='bx bx-time'></i> Timesheets</div>
                            <div class="px-3 py-2 text-slate-600 hover:bg-slate-100 rounded-lg text-sm font-medium flex items-center gap-2"><i class='bx bx-bar-chart-square'></i> Reports</div>
                            <div class="px-3 py-2 text-slate-600 hover:bg-slate-100 rounded-lg text-sm font-medium flex items-center gap-2"><i class='bx bx-group'></i> Team</div>
                            <div class="mt-auto px-3 py-2 text-slate-600 hover:bg-slate-100 rounded-lg text-sm font-medium flex items-center gap-2 border border-slate-200 bg-white shadow-sm mt-4"><i class='bx bx-plus'></i> New Project</div>
                        </div>
                        <!-- Main content mock -->
                        <div class="flex-1 flex flex-col gap-6">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h2 class="text-2xl font-bold text-slate-800">Dashboard Overview</h2>
                                    <p class="text-sm text-slate-500">Here's what's happening with your projects today.</p>
                                </div>
                                <div class="bg-indigo-600 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2 shadow-md shadow-indigo-600/20">
                                    <i class='bx bx-plus'></i> Create Task
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="text-slate-500 text-sm font-medium">Tasks Due Today</div>
                                        <div class="w-8 h-8 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center"><i class='bx bx-calendar-exclamation'></i></div>
                                    </div>
                                    <div class="text-3xl font-bold text-slate-800">12</div>
                                    <div class="text-xs text-emerald-500 font-medium mt-2 flex items-center"><i class='bx bx-trending-down mr-1'></i> 4 less than yesterday</div>
                                </div>
                                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="text-slate-500 text-sm font-medium">Completed This Week</div>
                                        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center"><i class='bx bx-check-circle'></i></div>
                                    </div>
                                    <div class="text-3xl font-bold text-slate-800">64</div>
                                    <div class="text-xs text-emerald-500 font-medium mt-2 flex items-center"><i class='bx bx-trending-up mr-1'></i> +12% from last week</div>
                                </div>
                                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="text-slate-500 text-sm font-medium">Time Logged</div>
                                        <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center"><i class='bx bx-time-five'></i></div>
                                    </div>
                                    <div class="text-3xl font-bold text-slate-800">142<span class="text-lg text-slate-500 font-medium">h</span> 30<span class="text-lg text-slate-500 font-medium">m</span></div>
                                    <div class="text-xs text-slate-400 font-medium mt-2">Across 8 active projects</div>
                                </div>
                            </div>
                            <div class="flex-1 bg-white rounded-xl border border-slate-200 shadow-sm p-0 flex flex-col overflow-hidden">
                                <div class="px-5 py-3 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                                    <span class="font-bold text-slate-700">Recent Tasks</span>
                                    <span class="text-sm text-indigo-600 font-medium cursor-pointer">View All</span>
                                </div>
                                <div class="flex flex-col">
                                    <div class="px-5 py-3 border-b border-slate-100 flex items-center gap-4 hover:bg-slate-50">
                                        <div class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center"><i class='bx bx-check text-white text-xs'></i></div>
                                        <div class="flex-1">
                                            <div class="font-semibold text-sm text-slate-800">Design new landing page</div>
                                            <div class="text-xs text-slate-500 mt-0.5">Marketing Site Redesign</div>
                                        </div>
                                        <div class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded text-xs font-semibold">Done</div>
                                        <div class="w-8 h-8 rounded-full bg-slate-200 border-2 border-white overflow-hidden"><img src="https://ui-avatars.com/api/?name=Jane+Doe&background=random" alt="avatar"></div>
                                    </div>
                                    <div class="px-5 py-3 border-b border-slate-100 flex items-center gap-4 hover:bg-slate-50">
                                        <div class="w-5 h-5 rounded-full border-2 border-indigo-400 flex items-center justify-center"><div class="w-2 h-2 rounded-full bg-indigo-500"></div></div>
                                        <div class="flex-1">
                                            <div class="font-semibold text-sm text-slate-800">Implement authentication API</div>
                                            <div class="text-xs text-slate-500 mt-0.5">Backend v2.0</div>
                                        </div>
                                        <div class="px-2 py-1 bg-amber-100 text-amber-700 rounded text-xs font-semibold">In Progress</div>
                                        <div class="w-8 h-8 rounded-full bg-slate-200 border-2 border-white overflow-hidden"><img src="https://ui-avatars.com/api/?name=John+Smith&background=random" alt="avatar"></div>
                                    </div>
                                    <div class="px-5 py-3 flex items-center gap-4 hover:bg-slate-50">
                                        <div class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center"></div>
                                        <div class="flex-1">
                                            <div class="font-semibold text-sm text-slate-800">Write Q3 performance reviews</div>
                                            <div class="text-xs text-slate-500 mt-0.5">HR Operations</div>
                                        </div>
                                        <div class="px-2 py-1 bg-slate-100 text-slate-600 rounded text-xs font-semibold">To Do</div>
                                        <div class="w-8 h-8 rounded-full border-2 border-dashed border-slate-300 flex items-center justify-center text-slate-400"><i class='bx bx-user'></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-white border-t border-slate-200 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-indigo-600 font-bold tracking-wide uppercase text-sm mb-2">Powerful Features</h2>
                <h3 class="text-3xl md:text-5xl font-extrabold text-slate-900 mb-4">Everything you need to manage work</h3>
                <p class="text-xl text-slate-500 max-w-2xl mx-auto">From intuitive task delegation to advanced analytics, Captain gives your team the tools they need to succeed.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-8 hover:shadow-lg transition-all hover:-translate-y-1 group">
                    <div class="w-14 h-14 rounded-xl bg-indigo-100 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class='bx bx-task text-3xl text-indigo-600'></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Task Management</h4>
                    <p class="text-slate-600 leading-relaxed font-medium">Assign, track, and manage tasks effortlessly. Set due dates, priorities, and custom statuses to keep everyone aligned.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-8 hover:shadow-lg transition-all hover:-translate-y-1 group">
                    <div class="w-14 h-14 rounded-xl bg-purple-100 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class='bx bx-time text-3xl text-purple-600'></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Time Tracking</h4>
                    <p class="text-slate-600 leading-relaxed font-medium">Built-in timers and manual entry ensure accurate time logging. Monitor actual minutes spent versus estimates.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-8 hover:shadow-lg transition-all hover:-translate-y-1 group">
                    <div class="w-14 h-14 rounded-xl bg-pink-100 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class='bx bx-bar-chart-alt-2 text-3xl text-pink-600'></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Advanced Monitoring</h4>
                    <p class="text-slate-600 leading-relaxed font-medium">Gain deep insights into your team's performance with comprehensive activity logs and status overviews.</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-8 hover:shadow-lg transition-all hover:-translate-y-1 group">
                    <div class="w-14 h-14 rounded-xl bg-emerald-100 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class='bx bx-buildings text-3xl text-emerald-600'></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Multi-Workspace</h4>
                    <p class="text-slate-600 leading-relaxed font-medium">Create isolated workspaces for different departments or clients. Manage spaces and projects with strict role-based access.</p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-8 hover:shadow-lg transition-all hover:-translate-y-1 group">
                    <div class="w-14 h-14 rounded-xl bg-amber-100 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class='bx bx-message-square-dots text-3xl text-amber-600'></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Seamless Collaboration</h4>
                    <p class="text-slate-600 leading-relaxed font-medium">Communicate effectively via task comments, real-time notifications, and file attachments integrated directly into tasks.</p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-8 hover:shadow-lg transition-all hover:-translate-y-1 group">
                    <div class="w-14 h-14 rounded-xl bg-cyan-100 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class='bx bx-customize text-3xl text-cyan-600'></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3">Extreme Customization</h4>
                    <p class="text-slate-600 leading-relaxed font-medium">Adapt the platform to your workflow using custom fields, unique tags, and complex task dependency management.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How it Works -->
    <section id="how-it-works" class="py-24 bg-slate-50 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-indigo-600 font-bold tracking-wide uppercase text-sm mb-2">Process</h2>
                <h3 class="text-3xl md:text-5xl font-extrabold text-slate-900 mb-4">How Captain Works</h3>
                <p class="text-xl text-slate-500 max-w-2xl mx-auto">Get your team up and running in three simple steps.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
                <!-- Connecting Line (hidden on mobile) -->
                <div class="hidden md:block absolute top-12 left-1/6 right-1/6 h-0.5 bg-gradient-to-r from-indigo-200 via-purple-200 to-pink-200 z-0"></div>

                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full bg-white border-4 border-indigo-100 shadow-xl flex items-center justify-center mb-6">
                        <span class="text-3xl font-black text-indigo-600">1</span>
                    </div>
                    <h4 class="text-2xl font-bold text-slate-900 mb-3">Create Workspaces</h4>
                    <p class="text-slate-600 font-medium">Set up dedicated areas for your teams, departments, or clients. Add members and assign precise roles to maintain security.</p>
                </div>

                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full bg-white border-4 border-purple-100 shadow-xl flex items-center justify-center mb-6">
                        <span class="text-3xl font-black text-purple-600">2</span>
                    </div>
                    <h4 class="text-2xl font-bold text-slate-900 mb-3">Map Out Projects</h4>
                    <p class="text-slate-600 font-medium">Break down large goals into actionable projects and tasks. Set due dates, priorities, dependencies, and assign owners.</p>
                </div>

                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full bg-white border-4 border-pink-100 shadow-xl flex items-center justify-center mb-6">
                        <span class="text-3xl font-black text-pink-600">3</span>
                    </div>
                    <h4 class="text-2xl font-bold text-slate-900 mb-3">Execute & Monitor</h4>
                    <p class="text-slate-600 font-medium">Collaborate in real-time, track time spent on tasks, and use the dashboard to monitor the pulse of your entire organization.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Use Cases -->
    <section id="use-cases" class="py-24 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-12 items-center">
                <div class="lg:w-1/3">
                    <h2 class="text-indigo-600 font-bold tracking-wide uppercase text-sm mb-2">Versatility</h2>
                    <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-6">Built for any team.</h3>
                    <p class="text-lg text-slate-600 mb-8 font-medium">Captain is flexible enough to handle the complex workflows of software teams, while remaining simple enough for marketing and HR.</p>
                    <a href="/register" class="text-indigo-600 font-bold hover:text-indigo-700 flex items-center gap-1 group">
                        See all use cases <i class='bx bx-right-arrow-alt text-xl group-hover:translate-x-1 transition-transform'></i>
                    </a>
                </div>
                
                <div class="lg:w-2/3 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="p-2 bg-indigo-100 text-indigo-600 rounded-lg"><i class='bx bx-code-alt text-xl'></i></div>
                            <h4 class="font-bold text-lg text-slate-900">Engineering Teams</h4>
                        </div>
                        <p class="text-slate-600 text-sm font-medium">Manage sprints, track bugs, and map out product roadmaps with custom fields and task dependencies.</p>
                    </div>
                    
                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="p-2 bg-pink-100 text-pink-600 rounded-lg"><i class='bx bx-palette text-xl'></i></div>
                            <h4 class="font-bold text-lg text-slate-900">Creative Agencies</h4>
                        </div>
                        <p class="text-slate-600 text-sm font-medium">Organize client deliverables, attach design files directly to tasks, and track billable hours seamlessly.</p>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="p-2 bg-emerald-100 text-emerald-600 rounded-lg"><i class='bx bx-line-chart text-xl'></i></div>
                            <h4 class="font-bold text-lg text-slate-900">Marketing</h4>
                        </div>
                        <p class="text-slate-600 text-sm font-medium">Coordinate campaigns, set publication schedules, and collaborate with copywriters and designers in one place.</p>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="p-2 bg-amber-100 text-amber-600 rounded-lg"><i class='bx bx-briefcase text-xl'></i></div>
                            <h4 class="font-bold text-lg text-slate-900">Operations & HR</h4>
                        </div>
                        <p class="text-slate-600 text-sm font-medium">Streamline employee onboarding, manage internal requests, and ensure daily operational tasks aren't missed.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call To Action -->
    <section class="py-20 relative overflow-hidden bg-indigo-600">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600"></div>
        <div class="absolute w-[600px] h-[600px] bg-white/10 rounded-full blur-[80px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-6">Ready to take command?</h2>
            <p class="text-xl text-indigo-100 mb-10 font-medium">Join teams that are already boosting their productivity with Captain. No credit card required.</p>
            <a href="/register" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-indigo-700 rounded-full font-bold text-lg hover:bg-indigo-50 transition-colors shadow-xl shadow-indigo-900/20">
                Create your Workspace <i class='bx bx-rocket text-xl'></i>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold shadow-md">
                        <i class='bx bx-compass'></i>
                    </div>
                    <span class="font-bold text-xl text-slate-900">Captain</span>
                </div>
                
                <div class="flex space-x-6">
                    <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><i class='bx bxl-github text-2xl'></i></a>
                    <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><i class='bx bxl-twitter text-2xl'></i></a>
                    <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><i class='bx bxl-linkedin-square text-2xl'></i></a>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-slate-100 text-center text-slate-500 text-sm font-medium">
                &copy; {{ date('Y') }} Captain TAMS. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
