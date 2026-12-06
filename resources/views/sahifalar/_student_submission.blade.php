<section class="container py-4">
    <div class="card text-center">
        <div class="card-body">

            <h4>Are you my student?</h4>

            <p>
                If you are my current or former student,
                you can submit your information
                for publication on this website.
            </p>

            <details>
                <summary class="btn btn-primary">
                    Submit your information
                </summary>

                <div class="mt-3">
                    @guest
                    <a href="{{ route('register') }}"
                        class="btn btn-outline-primary">
                        Register
                    </a>
                    <a href="{{ route('student.login') }}"
                        class="btn btn-outline-success">
                        Sign in
                    </a>
                    @endguest
                    @auth

                    @if (in_array(Auth::user()->role,
                    ['standard_user', 'extended_user'], true))

                    <p>
                        Welcome, {{ Auth::user()->name }}!
                    </p>

                    <a href="{{ route('student.form') }}"
                        class="btn btn-primary mb-2">
                        Add / edit my information
                    </a>

                    <form method="POST"
                        action="{{ route('student.logout') }}">

                        @csrf

                        <button type="submit"
                            class="btn btn-outline-danger">
                            Sign out
                        </button>

                    </form>

                    @endif

                    @endauth
                </div>
            </details>

        </div>
    </div>
</section>