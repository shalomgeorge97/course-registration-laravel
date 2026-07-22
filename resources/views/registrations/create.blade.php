<h1>Register for a Course</h1>
@include('partials.nav')
@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('registrations.store') }}">
    @csrf

    <label for="student_name">Student Name</label><br>
    <input type="text" name="student_name" id="student_name" value="{{ old('student_name') }}"><br>

    <label for="student_email">Student Email</label><br>
    <input type="email" name="student_email" id="student_email" value="{{ old('student_email') }}"><br>

    <label for="course_id">Course</label><br>
    <select name="course_id" id="course_id">
        <option value="">-- Select a course --</option>
        @foreach ($courses as $course)
            <option value="{{ $course->id }}">{{ $course->code }} — {{ $course->title }}</option>
        @endforeach
    </select><br><br>

    <button type="submit">Register</button>
</form>