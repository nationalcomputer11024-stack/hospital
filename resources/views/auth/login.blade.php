<form method="POST" action="{{ route('login.attempt') }}">@csrf<input name="email"><input type="password" name="password"><button>Login</button></form>
