<h1>User Dashboard</h1>
<p>You can read posts.</p>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn btn-secondary">
        Back to Login
    </button>
</form>
