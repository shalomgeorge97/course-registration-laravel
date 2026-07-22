<h1>Available Courses</h1>
@include('partials.nav')
<table border="1" cellpadding="8">
    <tr>
        <th>Code</th>
        <th>Title</th>
        <th>Instructor</th>
        <th>Credits</th>
    </tr>
    @forelse ($courses as $course)
        <tr>
            <td>{{ $course->code }}</td>
            <td>{{ $course->title }}</td>
            <td>{{ $course->instructor }}</td>
            <td>{{ $course->credits }}</td>
        </tr>
    @empty
        <tr><td colspan="4">No courses available.</td></tr>
    @endforelse
</table>