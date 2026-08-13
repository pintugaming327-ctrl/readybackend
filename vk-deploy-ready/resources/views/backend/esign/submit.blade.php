<html>
<head>
    <title>Submitting eSign</title>
</head>
<body>

    <h1>eSign Submission</h1>

    <form action="{{ env('ESIGN_URL') }}" method="POST" id="formid">
        <input type="hidden" id="Content-Type" name="Content-Type" value="application/xml"/>
        <input type="hidden" id="xml" name="xml" value="{{ $signXML }}"/>
        <input type="hidden" id="clientrequestURL" name="clientrequestURL" value="{{ $response_url }}"/>
        <input type="hidden" id="username" name="username" value="Vidyakosh"/>
        <input type="hidden" id="userId" name="userId" value="1"/>
        <input type="hidden" id="clientId" name="clientId" value="2"/>
    </form>

    <script>
        document.getElementById("formid").submit();
    </script>
</body>
</html>
