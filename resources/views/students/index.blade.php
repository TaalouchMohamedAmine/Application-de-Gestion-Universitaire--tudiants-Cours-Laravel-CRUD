@extends('layouts.app')

@section('title','Students')

@section('content')
	<h1>Students</h1>

	<a class="btn btn-primary" href="{{ route('students.create') }}">Create Student</a>

	@if(isset($students) && $students->count())
		<table>
			<thead>
				<tr>
					<th>#</th>
					<th>Prenom</th>
					<th>Nom</th>
					<th>Email</th>
					<th>Date de naissance</th>
					<th>Cours ID</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				@foreach($students as $student)
					<tr>
						<td>{{ $student->id }}</td>
						<td>{{ $student->prenom ?? '-' }}</td>
						<td>{{ $student->nom ?? '-' }}</td>
						<td>{{ $student->email ?? '-' }}</td>
						<td>{{ $student->date_de_naissance ?? '-' }}</td>
						<td>{{ $student->cours_id ?? '-' }}</td>
						<td class="actions">
							<a class="btn btn-success" href="{{ route('students.show', $student->id) }}">View</a>
							<a class="btn btn-primary" href="{{ route('students.edit', $student->id) }}">Edit</a>
							<form method="POST" action="{{ route('students.destroy', $student->id) }}" onsubmit="return confirm('Delete this student?')" style="display:inline">
								@csrf
								@method('DELETE')
								<button type="submit" class="btn btn-danger">Delete</button>
							</form>
						</td>
					</tr>
				@endforeach
			</tbody>
		</table>
	@else
		<p>No students found.</p>
	@endif
@endsection
