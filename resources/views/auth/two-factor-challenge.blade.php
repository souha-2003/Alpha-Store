<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <style>
        input {
            width: 100%;
            padding: 12px 20px;
            margin: 8px 0;
            box-sizing: border-box;
        }
    </style>
    <div>
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </div>

        @endif
    </div>

    <div class="mb-4 text-sm">
        Admin Login
    </div>
    <form method="POST" action="{{ route('two-factor.login') }}">
        @csrf
        <div class="col-4">
            <input type="text" class="form-control" name="code" placeholder="Enter your authentication code"
                autofocus>
        </div>

        <div class="col-4">
            <input type="text" class="form-control" name="recovery_code" placeholder="Enter your recovery code"
                autofocus>
        </div>
        <div class="col-4">
            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Login
            </button>
        </div>
    </form>
</x-guest-layout>

{{--
SaAZaQ3ejY-mMzWsl1sC6
RQkChVqsrT-DqI1mMaDjb
02n6ILKjAw-IbE3AMNNPk
OIy0rr06zU-ULthGxQool
aAqoeG9veq-u5lfsReDJf
4cQfkmqH4C-oj7FBvtcLd
trakPBmfDQ-8EOfML3u99
zJAcif8btl-cTbQFfQxJD --}}
