<x-userLayout>



  <div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-4xl mx-auto">

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8">

            {{-- Header --}}
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    User Information
                </h2>
            
            </div>

    

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    @php
                        $inputClass = "w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5
                                       text-sm text-gray-900 focus:border-green-500
                                       focus:ring-2 focus:ring-green-200 transition";
                        $labelClass = "block mb-1 text-sm font-medium text-gray-700";
                    @endphp

                    <div>
                        <label class="{{ $labelClass }}">First Name</label>
                        <input type="text" name="f_name"
                               value="{{ old('f_name', $user->f_name) }}"
                               class="{{ $inputClass }}" required>
                        @error('f_name')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Last Name</label>
                        <input type="text" name="l_name"
                               value="{{ old('l_name', $user->l_name) }}"
                               class="{{ $inputClass }}">
                    @error('l_name')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Username</label>
                        <input type="email" name="username"
                               value="{{ old('username', $user->username) }}"
                               class="{{ $inputClass }}" required>
                               @error('username')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Address</label>
                        <input type="text" name="phone_number"
                               value="{{ old('phone_number', $user->phone_number) }}"
                               class="{{ $inputClass }}" required>
                               @error('phone_number')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Email</label>
                        <input type="text" name="email"
                               value="{{ old('email', $user->email) }}"
                               class="{{ $inputClass }}" required>
                        @error('email')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                   

                </div>
   
        </div>

  

    </div>
</div>
</x-userLayout>