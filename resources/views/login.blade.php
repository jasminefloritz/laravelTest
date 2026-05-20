<h1>Login</h1>
<form action="{{route('loginSub')}}" method="POST">
    @csrf
    <input type="email" name="email" placeholder="Enter email">
    <input type="password" name="password" placeholder="Enter password">
    <button type="submit">Submit</button>

</form>