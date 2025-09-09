<!DOCTYPE html>
<html>
<head>
    <title>Nominate</title>
</head>
<body>
    <h1>Submit Nomination</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form action="{{ route('nominate.submit') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="nomination_pdf">Nomination PDF:</label>
        <input type="file" name="nomination_pdf" accept="application/pdf" required>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
