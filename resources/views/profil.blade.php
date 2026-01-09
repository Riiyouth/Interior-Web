<x-layout>
    <section class="relative min-h-screen my-5 py-12 px-4 bg-slate-900 overflow-hidden">
        <!-- Gradient Blob Background -->
        <div class="absolute inset-0">
            <div class="absolute w-96 h-96 bg-gradient-to-br from-cyan-500 to-purple-500 blur-3xl opacity-20 -top-20 -right-20"></div>
            <div class="absolute w-96 h-96 bg-gradient-to-br from-purple-500 to-pink-500 blur-3xl opacity-15 -bottom-20 -left-20"></div>
        </div>

        <div class="relative container mx-auto max-w-4xl">
            <!-- Header Section -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-white mb-2">My Profile</h1>
                <p class="text-gray-400">Manage your account settings and profile information</p>
            </div>

            <!-- Main Profile Card with Crop Modal Container -->
            <div x-data="profilePage('{{ asset('img/guest-profile.webp') }}')">
                <!-- Main Profile Card -->
                <div class="bg-gray-950/50 backdrop-blur-lg border border-gray-800 rounded-2xl shadow-2xl overflow-hidden mb-8 transition-all duration-300 hover:border-gray-700">
                    
                    <!-- Profile Header with Avatar -->
                    <div class="relative h-40 bg-gradient-to-r from-cyan-500/20 to-purple-500/20 flex items-end px-8 pb-8 pt-8">
                    <div class="relative group">
                        <img :src="photoUrl" alt="Profile" class="w-24 h-24 rounded-full border-4 border-gray-950 object-cover shadow-lg transition-transform duration-300 group-hover:scale-105">
                        <div @click="$refs.photoInput.click()" class="absolute inset-0 rounded-full bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center cursor-pointer">
                            <img src="{{ asset('img/svg/camera-icon.svg') }}" alt="Change Photo" class="w-8 h-8">
                        </div>
                        <input 
                            type="file" 
                            x-ref="photoInput" 
                            @change="handleFileChange($event)"
                            accept="image/*" 
                            class="hidden"
                        >
                    </div>

                    <div class="ml-6 flex-1">
                        @php($user = auth()->user())
                        <h2 class="text-2xl font-bold text-white">{{ $user->name }}</h2>
                        <p class="text-gray-400 text-sm mt-1">{{ $user->email }}</p>
                    </div>
                </div>

                <!-- Profile Content -->
                <div class="px-8 py-8 space-y-6">
                    
                    <!-- Quick Stats -->
                    <div class="grid grid-cols-3 gap-4 pb-6 border-b border-gray-800">
                        <div class="text-center p-4 bg-gray-900/50 rounded-lg hover:bg-gray-800/50 transition-colors duration-300">
                            <p class="text-cyan-400 font-semibold text-lg">0</p>
                            <p class="text-gray-400 text-xs mt-1">Orders</p>
                        </div>
                        <div class="text-center p-4 bg-gray-900/50 rounded-lg hover:bg-gray-800/50 transition-colors duration-300">
                            <p class="text-purple-400 font-semibold text-lg">0</p>
                            <p class="text-gray-400 text-xs mt-1">Wishlist</p>
                        </div>
                        <div class="text-center p-4 bg-gray-900/50 rounded-lg hover:bg-gray-800/50 transition-colors duration-300">
                            <p class="text-pink-400 font-semibold text-lg">100%</p>
                            <p class="text-gray-400 text-xs mt-1">Verified</p>
                        </div>
                    </div>

                    <!-- Edit Profile Form -->
                    <div x-data="{ showForm: false }" class="space-y-4">
                        <button @click="showForm = !showForm" class="flex items-center justify-between w-full p-4 bg-gray-900/50 rounded-lg hover:bg-gray-800/50 transition-colors duration-300 group">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('img/svg/edit.svg') }}" alt="Edit" class="w-5 h-5">
                                <span class="text-white font-semibold">Edit Profile</span>
                            </div>
                            <img :class="{ 'rotate-180': showForm }" src="{{ asset('img/svg/chevron.svg') }}" alt="Toggle" class="w-5 h-5 transition-transform duration-300 opacity-70">
                        </button>

                        <!-- Form Content -->
                        <div x-show="showForm" x-transition class="p-6 bg-gray-900/30 rounded-lg border border-gray-800 space-y-4">
                            <!-- Username Field -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-300 mb-2">Username</label>
                                <input type="text" value="{{ $user->name }}" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/30 transition-all duration-300" placeholder="Enter your username">
                            </div>

                            <!-- Email Field -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-300 mb-2">Email Address</label>
                                <input type="email" value="{{ $user->email }}" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/30 transition-all duration-300" placeholder="Enter your email">
                            </div>

                            <!-- Phone Field -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-300 mb-2">Phone Number</label>
                                <input type="tel" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/30 transition-all duration-300" placeholder="Enter your phone number">
                            </div>

                            <!-- Bio Field -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-300 mb-2">Bio</label>
                                <textarea class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/30 transition-all duration-300 resize-none" rows="3" placeholder="Tell us about yourself"></textarea>
                            </div>

                            <!-- Save Button -->
                            <button type="button" class="relative inline-flex w-full items-center justify-center p-0.5 overflow-hidden text-sm font-medium rounded-lg group bg-gradient-to-br from-cyan-500 to-purple-500 group-hover:from-cyan-500 group-hover:to-purple-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-blue-300">
                                <span class="relative w-full px-4 py-2.5 transition-all ease-in duration-75 bg-slate-900 rounded-lg group-hover:bg-transparent leading-5 text-white font-semibold">Save Changes</span>
                            </button>
                        </div>
                    </div>

                    <!-- Change Password Section -->
                    <div x-data="{ showPassword: false }" class="space-y-4">
                        <button @click="showPassword = !showPassword" class="flex items-center justify-between w-full p-4 bg-gray-900/50 rounded-lg hover:bg-gray-800/50 transition-colors duration-300 group">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('img/svg/lock.svg') }}" alt="Password" class="w-5 h-5">
                                <span class="text-white font-semibold">Change Password</span>
                            </div>
                            <img :class="{ 'rotate-180': showPassword }" src="{{ asset('img/svg/chevron.svg') }}" alt="Toggle" class="w-5 h-5 transition-transform duration-300 opacity-70">
                        </button>

                        <!-- Password Form -->
                        <div x-show="showPassword" x-transition class="p-6 bg-gray-900/30 rounded-lg border border-gray-800 space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-300 mb-2">Current Password</label>
                                <input type="password" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500/30 transition-all duration-300" placeholder="Enter current password">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-300 mb-2">New Password</label>
                                <input type="password" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500/30 transition-all duration-300" placeholder="Enter new password">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-300 mb-2">Confirm Password</label>
                                <input type="password" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500/30 transition-all duration-300" placeholder="Confirm new password">
                            </div>

                            <button type="button" class="relative inline-flex w-full items-center justify-center p-0.5 overflow-hidden text-sm font-medium rounded-lg group bg-gradient-to-br from-purple-500 to-pink-500 group-hover:from-purple-500 group-hover:to-pink-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-purple-300">
                                <span class="relative w-full px-4 py-2.5 transition-all ease-in duration-75 bg-slate-900 rounded-lg group-hover:bg-transparent leading-5 text-white font-semibold">Update Password</span>
                            </button>
                        </div>
                    </div>

                    <!-- Danger Zone -->
                    <div class="pt-6 border-t border-gray-800">
                        <h3 class="text-red-400 font-bold mb-4 flex items-center gap-2">
                            <img src="{{ asset('img/svg/danger-zone.svg') }}" alt="Danger" class="w-5 h-5">
                            Danger Zone
                        </h3>
                        <button type="button" class="w-full py-3 border-2 border-red-500/50 text-red-400 font-semibold rounded-lg hover:bg-red-500/10 hover:border-red-500 transition-all duration-300">
                            Delete Account
                        </button>
                    </div>

                </div>
            </div>

            <!-- Last Login Info -->
            <div class="bg-gray-900/50 backdrop-blur-lg border border-gray-800 rounded-lg p-6 text-center">
                <p class="text-gray-400 text-sm">Last login: <span class="text-cyan-400 font-semibold">Today at 10:30 AM</span></p>
            </div>

            <!-- Image Crop Modal -->
            <div x-show="showCropModal" x-transition class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 p-4" role="dialog" aria-modal="true" @keydown.escape.window="closeModal()">
                <div class="bg-gray-950 border border-gray-800 rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                    <!-- Modal Header with Close Button -->
                    <div class="bg-gradient-to-r from-cyan-500/20 to-purple-500/20 px-6 py-4 border-b border-gray-800 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-white">Edit Profile Picture</h3>
                            <p class="text-gray-400 text-sm mt-1">Drag to position, adjust zoom, then confirm</p>
                        </div>
                        <button type="button" @click="closeModal()" class="text-gray-400 hover:text-white transition-colors duration-200 p-2 hover:bg-gray-800 rounded-lg" aria-label="Close">
                            <img src="{{ asset('img/svg/close-gray.svg') }}" alt="Close" class="w-6 h-6">
                        </button>
                    </div>

                    <!-- Modal Content -->
                    <div class="p-8 space-y-6">
                        <!-- Preview Area -->
                        <div class="flex gap-6 items-start flex-wrap">
                            <!-- Image Editor -->
                            <div class="flex-1">
                                <label class="block text-sm font-semibold text-gray-300 mb-3">Position Image</label>
                                <div class="relative w-full aspect-square bg-gray-800 rounded-lg overflow-hidden border border-gray-700">
                                    <img 
                                        :src="tempPhotoUrl" 
                                        :style="transformStyle()"
                                        @mousedown="startDrag($event)"
                                        class="w-full h-full object-cover cursor-move transition-transform duration-100"
                                    >
                                </div>
                            </div>

                            <!-- Preview Circle -->
                            <div class="flex flex-col items-center min-w-[160px]">
                                <label class="block text-sm font-semibold text-gray-300 mb-3">Preview</label>
                                <div class="w-32 h-32 rounded-full border-4 border-cyan-500 overflow-hidden bg-gray-800 shrink-0">
                                    <img 
                                        :src="tempPhotoUrl"
                                        :style="transformStyle()"
                                        class="w-full h-full object-cover"
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Zoom Control -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-300 mb-3">Zoom: <span class="text-cyan-400" x-text="zoom + '%'"></span></label>
                            <input 
                                type="range" 
                                x-model.number="zoom" 
                                min="50" 
                                max="200" 
                                step="10"
                                class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer accent-cyan-500"
                            >
                            <div class="flex justify-between text-xs text-gray-400 mt-2">
                                <span>50%</span>
                                <span>200%</span>
                            </div>
                        </div>

                        <!-- Action Buttons directly under preview -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-6 border-t border-gray-800">
                            <button 
                                type="button"
                                @click="resetTransform()"
                                class="w-full py-3 px-4 bg-gray-800 hover:bg-gray-700 text-gray-300 font-semibold rounded-lg transition-all duration-300 hover:scale-105 active:scale-95"
                            >
                                Revert Position/Zoom
                            </button>
                            <button 
                                type="button"
                                @click="closeModal()"
                                class="w-full py-3 px-4 bg-gray-800 hover:bg-gray-700 text-gray-300 font-semibold rounded-lg transition-all duration-300 hover:scale-105 active:scale-95"
                            >
                                Cancel
                            </button>
                            <button 
                                type="button"
                                @click="confirmPhoto()"
                                class="relative inline-flex w-full items-center justify-center p-0.5 overflow-hidden text-sm font-medium rounded-lg group bg-gradient-to-br from-cyan-500 to-purple-500 group-hover:from-cyan-500 group-hover:to-purple-500 hover:text-white focus:ring-4 focus:outline-none focus:ring-blue-300"
                            >
                                <span class="relative w-full px-4 py-2.5 transition-all ease-in duration-75 bg-slate-900 rounded-lg group-hover:bg-transparent leading-5 text-white font-semibold flex items-center justify-center gap-2">
                                    <img src="{{ asset('img/svg/check.svg') }}" alt="Confirm" class="w-5 h-5">
                                    Confirm & Save
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </section>
</x-layout>