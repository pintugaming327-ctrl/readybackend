<!DOCTYPE html>
<html>
<head>
    <title>eSign Test</title>
</head>
<body>
    <h1>eSign Test</h1>
    <form action="{{ route('admin.esign.submit') }}" method="POST">
        @csrf
        <button type="submit">Submit for eSign</button>
    </form>

</body>
</html>
