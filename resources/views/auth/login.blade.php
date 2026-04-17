<x-userLayout>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>



<div class="flex justify-center items-center h-screen sm:m-a">
<form action="{{route('login')}}" method="POST" >
  @csrf

  <div class="w-full max-w-md my-3 p-5 m-auto border border-gray-300 rounded-lg shadow-lg ">
<div>
  <input 
    type="email"
    name="email"
    class="w-[300px] sm:w-[300px] md:w-[400px] bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block  p-2.5  mb-3" placeholder="Email address"
    required
    value="{{old('email')}}"
  >
     @error('email')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
            @enderror
  </div>
<div>
  <input 
    type="password"
    name="password"
        class="w-[300px] sm:w-[300px] md:w-[400px]  bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block   p-2.5 mb-3" placeholder="Password"
    required
 
  >
       @error('password')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
            @enderror
  </div>
  
  <div class="flex justify-center mb-3">
    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
</div>

@error('captcha')
<p class="text-red-500 text-sm text-center">{{$message}}</p>
@enderror

<div class="flex justify-center">
<button type="submit" class="w-[200px] sm:w-[250px] md:w-[350px] text-white bg-gradient-to-r from-cyan-400 via-cyan-500 to-cyan-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-cyan-300 dark:focus:ring-cyan-800 font-bold rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Log-in</button>
</div>

  
</form>
<div class="flex justify-center">

</div>

<form action="{{route('show.register')}}" method="GET" class="flex justify-center mt-5">

<button type="submit"class="w-[200px] sm:w-[250px] md:w-[350px] text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-green-300 dark:focus:ring-green-800  font-bold rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 ">Register</button>



</form>
<div class="flex justify-center mt-5">
@if ($errors->has('login'))
    <p class="mt-2 text-sm text-red-600 dark:text-red-500">
        {{ $errors->first('login') }}
    </p>
@endif
</div>
</div>

</div>





</x-userLayout>


<style>
  /* Password requirement style */
  .requirement {
    color: red;
    transition: color 0.2s ease;
  }
  .requirement.met {
    color: green;
  }
</style>

<script>
  const passwordInput = document.querySelector('input[name="password"]');

  // Create a requirement box under password input
  const passwordRequirements = document.createElement('ul');
  passwordRequirements.id = 'login-password-requirements';
  passwordRequirements.classList.add('text-sm', 'mt-1', 'hidden'); // hidden by default
  passwordRequirements.innerHTML = `
    <li class="requirement" id="login-req-length">At least 8 characters</li>
    <li class="requirement" id="login-req-uppercase">At least 1 uppercase letter</li>
    <li class="requirement" id="login-req-number">At least 1 number</li>
    <li class="requirement" id="login-req-special">At least 1 special character (!@#$%^&*_)</li>
  `;
  passwordInput.parentNode.appendChild(passwordRequirements);

  const reqLength = document.getElementById('login-req-length');
  const reqUppercase = document.getElementById('login-req-uppercase');
  const reqNumber = document.getElementById('login-req-number');
  const reqSpecial = document.getElementById('login-req-special');

  // Show requirements while typing
  passwordInput.addEventListener('input', () => {
    passwordRequirements.classList.remove('hidden');

    const value = passwordInput.value;

    reqLength.classList.toggle('met', value.length >= 8);
    reqUppercase.classList.toggle('met', /[A-Z]/.test(value));
    reqNumber.classList.toggle('met', /\d/.test(value));
    reqSpecial.classList.toggle('met', /[!@#$%^&*_]/.test(value));

    // Hide if field is empty
    if(value === '') {
      passwordRequirements.classList.add('hidden');
    }
  });

  // Also hide when leaving the field
  passwordInput.addEventListener('blur', () => {
    passwordRequirements.classList.add('hidden');
  });
</script>
