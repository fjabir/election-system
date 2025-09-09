<!DOCTYPE html>
<html>
<head>
    <title>Vote</title>
</head>
<body>
    <h1>Vote for 9 Candidates</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vote.submit') }}" method="POST">
        @csrf
        @foreach($candidates as $candidate)
            <div>
                <input type="checkbox" name="votes[]" value="{{ $candidate->id }}">
                {{ $candidate->name }}
            </div>
        @endforeach

        <button type="submit">Submit Votes</button>
    </form>

    <script>
        // Allow exactly 9 selections
        document.querySelectorAll('input[type="checkbox"]').forEach(cb => {
            cb.addEventListener('change', function() {
                const checked = document.querySelectorAll('input[type="checkbox"]:checked').length;
                if (checked > 9) {
                    alert('You can only select 9 candidates.');
                    this.checked = false;
                }
            });
        });
    </script>
</body>
</html>
