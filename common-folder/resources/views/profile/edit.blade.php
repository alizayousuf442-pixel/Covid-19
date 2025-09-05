<x-app-layout>
    <!-- Header Slot -->
    <x-slot name="header">
        <h2 class="font-extrabold text-3xl text-indigo-800 tracking-wide leading-tight">
            {{ __('Profile & Vaccine Settings') }}
        </h2>
    </x-slot>

    <!-- Background Wrapper -->
    <div class="profile-bg relative">
        <!-- Overlay for better text readability -->
        <div class="absolute inset-0 bg-black/40"></div>

        <!-- Center Content -->
        <div class="center-container relative z-10">
            <div class="glass-card animate-fade-in">
      <!-- Vaccine Form -->
                <div class="section border-t border-white/20 pt-6">
                    <h3 class="section-title">Vaccine Registration</h3>
                    <p class="text-gray-200 mb-4 text-sm italic">
                        @if($vaccine)
                            Edit your vaccination booking details below.
                        @else
                            You have not registered for vaccination yet. Please register below.
                        @endif
                    </p>

                    <div class="max-w-xl">
                        <form 
                            action="{{ $vaccine ? route('vaccine.update', $vaccine->id) : route('vaccine.store') }}" 
                            method="POST" 
                            enctype="multipart/form-data"
                            class="space-y-4">
                            @csrf
                            @if($vaccine)
                                @method('PUT')
                            @endif

                            <!-- First & Last Name -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <x-input-field label="First Name" name="fname" type="text" value="{{ $vaccine->fname ?? old('fname') }}" required />
                                <x-input-field label="Last Name" name="lname" type="text" value="{{ $vaccine->lname ?? old('lname') }}" required />
                            </div>

                            <!-- CNIC Upload -->
                            <div>
                                <label for="cnic_image" class="form-label">
                                    Upload CNIC Image {{ $vaccine ? '(Leave empty to keep current)' : '' }}
                                </label>
                                <div class="flex items-center space-x-3 mt-1">
                                    @if($vaccine && $vaccine->cnic_image)
                                        <img src="{{ asset($vaccine->cnic_image) }}" width="80" class="rounded shadow border">
                                    @endif
                                    <input type="file" id="cnic_image" name="cnic_image" class="form-input text-sm" accept="image/*">
                                </div>
                            </div>

                            <!-- CNIC -->
                            <x-input-field label="CNIC" name="cnic" type="text" value="{{ $vaccine->cnic ?? old('cnic') }}" required />

                            <!-- Age -->
                            <x-input-field label="Age" name="age" type="number" value="{{ $vaccine->age ?? old('age') }}" required />

                            <!-- Location -->
                            <x-input-field label="Location" name="location" type="text" value="{{ $vaccine->location ?? old('location') }}" required />

                            <!-- Vaccine Type -->
                            <div>
                                <label for="vaccine" class="form-label">Preferred Vaccine</label>
                                <select id="vaccine" name="vaccine" class="form-input" required>
                                    <option value="Pfizer" {{ (isset($vaccine) && $vaccine->vaccine == 'Pfizer') ? 'selected' : '' }}>Pfizer</option>
                                    <option value="Moderna" {{ (isset($vaccine) && $vaccine->vaccine == 'Moderna') ? 'selected' : '' }}>Moderna</option>
                                    <option value="AstraZeneca" {{ (isset($vaccine) && $vaccine->vaccine == 'AstraZeneca') ? 'selected' : '' }}>AstraZeneca</option>
                                    <option value="Sinopharm" {{ (isset($vaccine) && $vaccine->vaccine == 'Sinopharm') ? 'selected' : '' }}>Sinopharm</option>
                                </select>
                            </div>

                            <!-- Date -->
                            <x-input-field label="Preferred Date" name="date" type="date" value="{{ $vaccine->date ?? old('date') }}" required />

                            <!-- Submit Button -->
                            <div>
                                <button type="submit" 
                                    class="btn-gradient mt-4">
                                    {{ $vaccine ? 'Update Vaccine Details' : 'Register for Vaccine' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Profile Info -->
                <div class="section">
                    <h3 class="section-title">Update Profile Information</h3>
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <!-- Change Password -->
                <div class="section border-t border-white/20 pt-6">
                    <h3 class="section-title">Change Password</h3>
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

          
                <!-- Delete Account -->
                <div class="section border-t border-white/20 pt-6">
                    <h3 class="section-title text-red-400">Delete Account</h3>
                    <p class="text-gray-300 mb-4 text-sm">
                        Permanently delete your account and all related data. This action cannot be undone.
                    </p>
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Tailwind Custom Styling -->
    <style>
        .profile-bg {
            background: url('{{ asset("user/images/Covid.jpeg") }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
        }
        .center-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 2rem;
          
            width: 100%;
        }
        .glass-card {
            width: 100%;
            max-width: 720px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            transition: transform 0.3s ease-in-out;
        }
        .glass-card:hover {
            transform: translateY(-3px);
        }
        .section {
            margin-bottom: 2rem;
        }
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #fff;
        }
        .form-label {
            @apply block text-sm font-medium text-white;
        }
        .form-input {
            @apply mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm;
        }
        .btn-gradient {
            @apply w-full bg-gradient-to-r from-indigo-600 to-purple-500 text-white py-2 px-4 rounded-md hover:from-indigo-700 hover:to-purple-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition;
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-app-layout>
