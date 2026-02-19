<!DOCTYPE html>
<html>
<head>
  <title>OpusOne API Test</title>
</head>
<body>

<h1>OpusOne Data</h1>
<div id="result">Loading...</div>

<script>
fetch("https://api.opusone.pro/api/data")
  .then(response => response.json())
  .then(data => {
    document.getElementById("result").innerHTML = data.message;
  })
  .catch(error => {
    document.getElementById("result").innerHTML = "Error connecting to API";
    console.error(error);
  });
</script>

</body>
</html>
