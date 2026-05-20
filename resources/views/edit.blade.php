<h1>Edit User</h1>
<form action="{{ route('person.update', $person->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $person->name }}" placeholder="Enter name" required>
    <input type="email" name="email" value="{{ $person->email }}" placeholder="Enter email" required>
    <button type="submit">Update</button>
</form>
<a href="{{ route('home') }}">Back to Home</a>