<div class ="card">
    <h3>{{ $student['name'] }}</h3>
    <p><strong>jurusan:</strong> {{ $student['major'] }}</p>
    <p><strong>umur:</strong> {{ $student['age'] }} tahun</p>

    @if($student['age']>=22)
    <p>status: <span style="color:green;">senior</span></p>
    @else
    <p>status: <span style="color:blue;">junior</span></p>
    @endif

    <h4>mata kuliah</h4>
    @forelse($student['course'] as $course)
        <span class="course"> {{$course}}></span>
        @empty  
        <p>tidak ada mata kuliah</p>
        @endforelse
</div>