<h1>Editor Dashboard</h1>
<p>You can write and edit posts.</p>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn btn-secondary">
        Back to Login
    </button>
</form>
