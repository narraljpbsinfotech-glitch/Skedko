@extends('admin.admin_master')
@section('admin')
<div>
  <h2>Add New Class Schedule</h2>
  <form action="{{route('admin.schedule.store')}}" method="POST">
    @csrf
    <div>
      <label for="subject_name">Subject Name:</label><br>
      <input type="text" id="subject_name" name="subject_name" required>
    </div>

    <div>
      <label for="section">Section:</label><br>
      <input type="text" id="section" name="section" required>
    </div>

    <div>
      <label for="day">Day:</label><br>
      <select name="day" id="day" required>
        <option value="">Select Day</option>
        <option value="monday">Monday</option>
        <option value="tuesday">Tuesday</option>
        <option value="wednesday">Wednesday</option>
        <option value="thursday">Thursday</option>
        <option value="friday">Friday</option>
        <option value="saturday">Saturday</option>
        <option value="sunday">Sunday</option>
      </select>
    </div>
    
    <div>
      <label for="start_time">Start Time:</label><br>
      <input type="text" id="start_time" name="start_time" required>
    </div>

    <div>
      <label for="end_time">End Time:</label><br>
      <input type="text" id="end_time" name="end_time" required>
    </div>

    <div>
      <label for="room">Room:</label><br>
      <input type="text" id="room" name="room" required>
    </div>

    <div>
      <label for="teacher_id">Teacher ID:</label><br>
      <input type="text" id="teacher_id" name="teacher_id" required>
    </div>

    <div>
      <label for="student_count">Student Count:</label><br>
      <input type="text" id="student_count" name="student_count" required>
    </div>

    <div>
      <button type="submit">Save Schedule</button>
      <a href="{{route('admin.schedule.index')}}">Cancel</a>
    </div>

  

  </form>
</div>
@endsection