<x-layout>
    <section class="relative min-h-screen my-5 py-12 px-4 bg-slate-900 overflow-hidden">
        <!-- Gradient Blob Background -->
        <div class="absolute inset-0">
            <div class="absolute w-96 h-96 bg-gradient-to-br from-cyan-500 to-purple-500 blur-3xl opacity-20 -top-20 -right-20"></div>
            <div class="absolute w-96 h-96 bg-gradient-to-br from-purple-500 to-pink-500 blur-3xl opacity-15 -bottom-20 -left-20"></div>
        </div>

        <div class="relative container mx-auto max-w-7xl" x-data="{ activeTab: 'dashboard' }">
            <!-- Header Section -->
            <div class="mb-12">
                <h1 class="text-4xl font-bold text-white mb-2">Admin Dashboard</h1>
                <p class="text-gray-400">Manage your website content and settings</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Products -->
                <div class="bg-gray-950/50 backdrop-blur-lg border border-gray-800 rounded-xl p-6 hover:border-cyan-500/50 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-cyan-500/20 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <img src="{{ asset('img/svg/grid.svg') }}" alt="Products" class="w-6 h-6">
                        </div>
                        <span class="text-2xl font-bold text-cyan-400">{{ \App\Models\Product::count() }}</span>
                    </div>
                    <h3 class="text-gray-400 text-sm font-medium">Total Products</h3>
                </div>

                <!-- Total Images -->
                <div class="bg-gray-950/50 backdrop-blur-lg border border-gray-800 rounded-xl p-6 hover:border-purple-500/50 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <img src="{{ asset('img/svg/layers.svg') }}" alt="Images" class="w-6 h-6">
                        </div>
                        <span class="text-2xl font-bold text-purple-400">{{ \App\Models\Image::count() }}</span>
                    </div>
                    <h3 class="text-gray-400 text-sm font-medium">Carousel Images</h3>
                </div>

                <!-- Total Users -->
                <div class="bg-gray-950/50 backdrop-blur-lg border border-gray-800 rounded-xl p-6 hover:border-green-500/50 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <img src="{{ asset('img/svg/profile-icon.svg') }}" alt="Users" class="w-6 h-6">
                        </div>
                        <span class="text-2xl font-bold text-green-400">{{ \App\Models\User::count() }}</span>
                    </div>
                    <h3 class="text-gray-400 text-sm font-medium">Total Users</h3>
                </div>

                <!-- Navigation Links -->
                <div class="bg-gray-950/50 backdrop-blur-lg border border-gray-800 rounded-xl p-6 hover:border-orange-500/50 transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-orange-500/20 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <img src="{{ asset('img/svg/list.svg') }}" alt="Nav Links" class="w-6 h-6">
                        </div>
                        <span class="text-2xl font-bold text-orange-400">{{ \App\Models\Navlink::count() }}</span>
                    </div>
                    <h3 class="text-gray-400 text-sm font-medium">Nav Links</h3>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="bg-gray-950/50 backdrop-blur-lg border border-gray-800 rounded-xl overflow-hidden mb-8">
                <div class="flex flex-wrap border-b border-gray-800">
                    <button @click="activeTab = 'dashboard'" :class="activeTab === 'dashboard' ? 'bg-cyan-500/10 text-cyan-400 border-b-2 border-cyan-500' : 'text-gray-400 hover:text-white'" class="px-6 py-4 font-semibold transition-all duration-300 flex items-center gap-2">
                        <img src="{{ asset('img/svg/activity.svg') }}" alt="Dashboard" class="w-5 h-5">
                        Dashboard
                    </button>
                    <button @click="activeTab = 'products'" :class="activeTab === 'products' ? 'bg-cyan-500/10 text-cyan-400 border-b-2 border-cyan-500' : 'text-gray-400 hover:text-white'" class="px-6 py-4 font-semibold transition-all duration-300 flex items-center gap-2">
                        <img src="{{ asset('img/svg/grid.svg') }}" alt="Products" class="w-5 h-5">
                        Products
                    </button>
                    <button @click="activeTab = 'carousel'" :class="activeTab === 'carousel' ? 'bg-cyan-500/10 text-cyan-400 border-b-2 border-cyan-500' : 'text-gray-400 hover:text-white'" class="px-6 py-4 font-semibold transition-all duration-300 flex items-center gap-2">
                        <img src="{{ asset('img/svg/layers.svg') }}" alt="Carousel" class="w-5 h-5">
                        Carousel
                    </button>
                    <button @click="activeTab = 'navigation'" :class="activeTab === 'navigation' ? 'bg-cyan-500/10 text-cyan-400 border-b-2 border-cyan-500' : 'text-gray-400 hover:text-white'" class="px-6 py-4 font-semibold transition-all duration-300 flex items-center gap-2">
                        <img src="{{ asset('img/svg/list.svg') }}" alt="Navigation" class="w-5 h-5">
                        Navigation
                    </button>
                    <button @click="activeTab = 'users'" :class="activeTab === 'users' ? 'bg-cyan-500/10 text-cyan-400 border-b-2 border-cyan-500' : 'text-gray-400 hover:text-white'" class="px-6 py-4 font-semibold transition-all duration-300 flex items-center gap-2">
                        <img src="{{ asset('img/svg/profile-icon.svg') }}" alt="Users" class="w-5 h-5">
                        Users
                    </button>
                </div>

                <!-- Dashboard Tab Content -->
                <div x-show="activeTab === 'dashboard'" x-transition class="p-8">
                    <h2 class="text-2xl font-bold text-white mb-6">Quick Actions</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <button @click="activeTab = 'products'" class="bg-gradient-to-br from-cyan-500/10 to-purple-500/10 border border-cyan-500/50 rounded-xl p-6 hover:border-cyan-400 transition-all duration-300 group text-left">
                            <div class="w-12 h-12 bg-cyan-500/20 rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                                <img src="{{ asset('img/svg/plus.svg') }}" alt="Add" class="w-6 h-6">
                            </div>
                            <h3 class="text-white font-semibold mb-2">Add New Product</h3>
                            <p class="text-gray-400 text-sm">Create and publish new products</p>
                        </button>

                        <button @click="activeTab = 'carousel'" class="bg-gradient-to-br from-purple-500/10 to-pink-500/10 border border-purple-500/50 rounded-xl p-6 hover:border-purple-400 transition-all duration-300 group text-left">
                            <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                                <img src="{{ asset('img/svg/plus.svg') }}" alt="Add" class="w-6 h-6">
                            </div>
                            <h3 class="text-white font-semibold mb-2">Add Carousel Image</h3>
                            <p class="text-gray-400 text-sm">Upload new carousel slides</p>
                        </button>

                        <button @click="activeTab = 'navigation'" class="bg-gradient-to-br from-green-500/10 to-cyan-500/10 border border-green-500/50 rounded-xl p-6 hover:border-green-400 transition-all duration-300 group text-left">
                            <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                                <img src="{{ asset('img/svg/edit.svg') }}" alt="Edit" class="w-6 h-6">
                            </div>
                            <h3 class="text-white font-semibold mb-2">Edit Navigation</h3>
                            <p class="text-gray-400 text-sm">Manage navigation menu items</p>
                        </button>
                    </div>

                    <!-- Recent Activity -->
                    <div class="mt-12">
                        <h2 class="text-2xl font-bold text-white mb-6">Recent Activity</h2>
                        <div class="space-y-4">
                            @foreach(\App\Models\Product::latest()->take(5)->get() as $product)
                            <div class="bg-gray-900/50 border border-gray-800 rounded-lg p-4 hover:border-gray-700 transition-colors duration-300">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-cyan-500 to-purple-500 rounded-lg flex items-center justify-center">
                                        <img src="{{ asset('img/svg/grid.svg') }}" alt="Product" class="w-6 h-6">
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-white font-semibold">{{ $product->name }}</h4>
                                        <p class="text-gray-400 text-sm">{{ $product->category }} • Updated {{ $product->updated_at->diffForHumans() }}</p>
                                    </div>
                                    <button @click="activeTab = 'products'" class="text-cyan-400 hover:text-cyan-300 font-medium text-sm">
                                        View →
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Products Tab Content -->
                <div x-show="activeTab === 'products'" x-transition class="p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-white">Products Management</h2>
                        <button class="relative inline-flex items-center justify-center p-0.5 overflow-hidden text-sm font-medium rounded-lg group bg-gradient-to-br from-cyan-500 to-purple-500 group-hover:from-cyan-500 group-hover:to-purple-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-blue-300">
                            <span class="relative px-6 py-3 transition-all ease-in duration-75 bg-slate-900 rounded-lg group-hover:bg-transparent leading-5 flex items-center gap-2 font-semibold text-white">
                                <img src="{{ asset('img/svg/plus.svg') }}" alt="Add" class="w-5 h-5">
                                Add Product
                            </span>
                        </button>
                    </div>

                    <div>
                        <form method="POST" action="">
                            @csrf

                            <input type="text" name="name" placeholder="Nama Produk">

                            <input type="file" name="image" placeholder="Gambar Produk">

                            <input type="file" name="gallery[]" multiple placeholder="Gallery Produk">
                            
                            <button type="submit">Add Produk</button>
                        </form>
                    </div>

                    <div class="grid grid-cols-1 gap-4">
                        @foreach(\App\Models\Product::all() as $product)
                        <div class="bg-gray-900/50 border border-gray-800 rounded-lg p-6 hover:border-cyan-500/50 transition-all duration-300">
                            <div class="flex items-center gap-6">
                                <img src="{{ $product->img }}" alt="{{ $product->name }}" class="w-24 h-24 object-cover rounded-lg">
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-white mb-2">{{ $product->name }}</h3>
                                    <p class="text-gray-400 mb-2 line-clamp-2">{{ $product->description }}</p>
                                    <div class="flex items-center gap-4 text-sm">
                                        <span class="text-cyan-400 font-semibold">{{ $product->formatted_price }}</span>
                                        <span class="text-gray-500">•</span>
                                        <span class="text-gray-400">{{ $product->category }}</span>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <button class="px-4 py-2 bg-cyan-500/20 text-cyan-400 rounded-lg hover:bg-cyan-500/30 transition-colors duration-300 flex items-center gap-2">
                                        <img src="{{ asset('img/svg/edit.svg') }}" alt="Edit" class="w-4 h-4">
                                        Edit
                                    </button>
                                    <button class="px-4 py-2 bg-red-500/20 text-red-400 rounded-lg hover:bg-red-500/30 transition-colors duration-300">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Carousel Tab Content -->
                <div x-show="activeTab === 'carousel'" x-transition class="p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-white">Carousel Management</h2>
                        <button class="relative inline-flex items-center justify-center p-0.5 overflow-hidden text-sm font-medium rounded-lg group bg-gradient-to-br from-purple-500 to-pink-500 group-hover:from-purple-500 group-hover:to-pink-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-purple-300">
                            <span class="relative px-6 py-3 transition-all ease-in duration-75 bg-slate-900 rounded-lg group-hover:bg-transparent leading-5 flex items-center gap-2 font-semibold text-white">
                                <img src="{{ asset('img/svg/plus.svg') }}" alt="Add" class="w-5 h-5">
                                Add Slide
                            </span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach(\App\Models\Image::orderBy('position')->get() as $image)
                        <div class="bg-gray-900/50 border border-gray-800 rounded-lg overflow-hidden hover:border-purple-500/50 transition-all duration-300 group">
                            <div class="relative aspect-video">
                                <img src="{{ asset($image->path) }}" alt="{{ $image->title }}" class="w-full h-full object-cover">
                                <div class="absolute top-2 right-2 bg-black/50 px-3 py-1 rounded-full text-white text-sm">
                                    #{{ $image->position }}
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="text-white font-semibold mb-1">{{ $image->title ?? 'Untitled' }}</h3>
                                <p class="text-gray-400 text-sm mb-3">{{ $image->subtitle ?? 'No subtitle' }}</p>
                                <div class="flex gap-2">
                                    <button class="flex-1 px-3 py-2 bg-purple-500/20 text-purple-400 rounded-lg hover:bg-purple-500/30 transition-colors duration-300 text-sm flex items-center justify-center gap-2">
                                        <img src="{{ asset('img/svg/edit.svg') }}" alt="Edit" class="w-4 h-4">
                                        Edit
                                    </button>
                                    <button class="px-3 py-2 bg-red-500/20 text-red-400 rounded-lg hover:bg-red-500/30 transition-colors duration-300 text-sm">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Navigation Tab Content -->
                <div x-show="activeTab === 'navigation'" x-transition class="p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-white">Navigation Links</h2>
                        <button class="relative inline-flex items-center justify-center p-0.5 overflow-hidden text-sm font-medium rounded-lg group bg-gradient-to-br from-green-500 to-cyan-500 group-hover:from-green-500 group-hover:to-cyan-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-green-300">
                            <span class="relative px-6 py-3 transition-all ease-in duration-75 bg-slate-900 rounded-lg group-hover:bg-transparent leading-5 flex items-center gap-2 font-semibold text-white">
                                <img src="{{ asset('img/svg/plus.svg') }}" alt="Add" class="w-5 h-5">
                                Add Link
                            </span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-4">
                        @foreach(\App\Models\Navlink::orderBy('position')->get() as $link)
                        <div class="bg-gray-900/50 border border-gray-800 rounded-lg p-6 hover:border-green-500/50 transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-xl font-bold text-white mb-2">{{ $link->label }}</h3>
                                    <p class="text-gray-400 text-sm">{{ $link->href }}</p>
                                </div>
                                <div class="flex items-center gap-4">
                                    <span class="text-gray-500">Position: <span class="text-white font-semibold">{{ $link->position }}</span></span>
                                    <div class="flex gap-2">
                                        <button class="px-4 py-2 bg-green-500/20 text-green-400 rounded-lg hover:bg-green-500/30 transition-colors duration-300 flex items-center gap-2">
                                            <img src="{{ asset('img/svg/edit.svg') }}" alt="Edit" class="w-4 h-4">
                                            Edit
                                        </button>
                                        <button class="px-4 py-2 bg-red-500/20 text-red-400 rounded-lg hover:bg-red-500/30 transition-colors duration-300">
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Users Tab Content -->
                <div x-show="activeTab === 'users'" x-transition class="p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-white">User Management</h2>
                        <button class="relative inline-flex items-center justify-center p-0.5 overflow-hidden text-sm font-medium rounded-lg group bg-gradient-to-br from-cyan-500 to-purple-500 group-hover:from-cyan-500 group-hover:to-purple-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-blue-300">
                            <span class="relative px-6 py-3 transition-all ease-in duration-75 bg-slate-900 rounded-lg group-hover:bg-transparent leading-5 flex items-center gap-2 font-semibold text-white">
                                <img src="{{ asset('img/svg/plus.svg') }}" alt="Add" class="w-5 h-5">
                                Add User
                            </span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-4">
                        @foreach(\App\Models\User::all() as $user)
                        <div class="bg-gray-900/50 border border-gray-800 rounded-lg p-6 hover:border-cyan-500/50 transition-all duration-300">
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-16 bg-gradient-to-br from-cyan-500 to-purple-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-xl font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <h3 class="text-xl font-bold text-white">{{ $user->name }}</h3>
                                        @if($user->is_admin)
                                        <span class="px-3 py-1 bg-orange-500/20 text-orange-400 rounded-full text-xs font-semibold">Admin</span>
                                        @endif
                                    </div>
                                    <p class="text-gray-400">{{ $user->email }}</p>
                                    <p class="text-gray-500 text-sm mt-1">Joined {{ $user->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="flex gap-2">
                                    <button class="px-4 py-2 bg-cyan-500/20 text-cyan-400 rounded-lg hover:bg-cyan-500/30 transition-colors duration-300 flex items-center gap-2">
                                        <img src="{{ asset('img/svg/edit.svg') }}" alt="Edit" class="w-4 h-4">
                                        Edit
                                    </button>
                                    @if(!$user->is_admin)
                                    <button class="px-4 py-2 bg-red-500/20 text-red-400 rounded-lg hover:bg-red-500/30 transition-colors duration-300">
                                        Delete
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
