<h1>All Registrations</h1>
@include('partials.nav')
<table border="1" cellpadding="8">
    <tr>
        <th>Student Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Action</th>
    </tr>
    @forelse ($registrations as $registration)
        <tr>
            <td>{{ $registration->student_name }}</td>
            <td>{{ $registration->student_email }}</td>
            <td>{{ $registration->course->code }} — {{ $registration->course->title }}</td>
            <td>
                <form method="POST" action="{{ route('registrations.destroy', $registration) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4">No registrations yet.</td></tr>
    @endforelse
</table>