<h1>Register</h1>
<form action="{{route('regSub')}}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Enter name">
    <input type="email" name="email" placeholder="Enter email">
    <input type="password" name="password" placeholder="Enter password">
    <input type="password" name="password_confirmation" placeholder="Confirm password">
    <button type="submit">Register</button>
</form>