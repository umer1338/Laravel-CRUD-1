<!DOCTYPE html>
<html>

<head>
    <title>Create Employee</title>
</head>

<body>

    <h2>Create Employee</h2>

    <!-- Display Validation Errors -->
    @if ($errors->any())
        <div>
            <strong>Errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('created-employee') }}" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Name"><br>
        @error('name')
            <span>{{ $message }}</span><br>
        @enderror

        <input type="text" name="email" placeholder="Email"><br>
        @error('email')
            <span>{{ $message }}</span><br>
        @enderror

        <input type="text" name="phone" placeholder="Phone"><br>
        @error('phone')
            <span>{{ $message }}</span><br>
        @enderror

        <input type="text" name="designation" placeholder="Designation"><br>
        @error('designation')
            <span>{{ $message }}</span><br>
        @enderror

        <input type="date" name="joining_date" placeholder="Joining Date"><br>
        @error('joining_date')
            <span>{{ $message }}</span><br>
        @enderror

        <br>
        <button type="submit">Submit</button>
    </form>


</body>

</html>