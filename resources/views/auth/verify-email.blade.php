<x-userLayout>

<div class="flex justify-center mt-10">
<div class="p-6 border rounded-lg shadow-lg">

<h2 class="text-lg font-bold mb-3">
Verify Your Email
</h2>

<p class="mb-4">
Please verify your email before continuing.
</p>

@if (session('message'))
<div class="text-green-500 mb-3">
{{ session('message') }}
</div>
@endif

<form method="POST" action="{{ route('verification.send') }}">
@csrf

<button 
    id="resendBtn"
    class="bg-blue-500 text-white px-4 py-2 rounded"
>
    Resend Email
</button>

</form>

<form method="POST" action="{{ route('logout') }}" class="mt-3">
@csrf

<button class="bg-red-500 text-white px-4 py-2 rounded">
Logout
</button>

</form>

</div>
</div>

<script>
let timeLeft = 60; // 1 minute
const btn = document.getElementById('resendBtn');

btn.disabled = true;
btn.innerText = `Resend Email (${timeLeft}s)`;

const timer = setInterval(() => {
    timeLeft--;

    btn.innerText = `Resend Email (${timeLeft}s)`;

    if (timeLeft <= 0) {
        clearInterval(timer);
        btn.disabled = false;
        btn.innerText = "Resend Email";
    }
}, 1000);
</script>

</x-userLayout>
