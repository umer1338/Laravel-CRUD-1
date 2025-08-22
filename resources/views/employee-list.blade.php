<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Data</title>
</head>

<body>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Designation</th>
            <th>Joining Date</th>
            <th>Actions</th>
        </tr>

        <!-- // Loop through the employees and display their data -->
        @foreach ($employees as $key)
            <tr>
                <td>{{ $key->name }}</td>
                <td>{{ $key->email }}</td>
                <td>{{ $key->phone }}</td>
                <td>{{ $key->designation }}</td>
                <td>{{ $key->joining_date }}</td>
                <td>
                    <a href="{{ url('edit/' . $key->id) }}">Edit</a>
                    <a href="{{ route('employee.delete', $key->id) }}">Delete</a>

                </td>
            </tr>
        @endforeach
    </table>
</body>

</html>