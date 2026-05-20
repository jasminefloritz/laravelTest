<h1>Home</h1>
<!--  THIS FIXES THE ERROR -->
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Log Out</button>
</form>


@foreach($users as $user)
<div>
    <strong>Name:</strong> {{ $user->name }} <br>
    <strong>Email:</strong> {{ $user->email }}
</div>
<a href="{{ route('person.edit', $user->id) }}">Edit</a>
<form action="{{ route('person.destroy', $user->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
</form>
<hr> <!-- Optional: Adds a line between each user -->
@endforeach