<!DOCTYPE html>
<html>
<head>
    <title>User Search</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }
        .result {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>User Search</h1>
        <input type="text" id="userId" placeholder="Enter User ID">
        <button onclick="searchUser()">Search</button>
        <div id="result" class="result"></div>
    </div>

    <script>
        function searchUser() {
            const userId = document.getElementById('userId').value;
            const resultDiv = document.getElementById('result');

            fetch('/api/get-user', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    user_id: userId
                })
            })
            .then(response => response.json())
            .then(data => {
                resultDiv.style.display = 'block';
                resultDiv.innerHTML = `
                    <p>Name: ${data.name}</p>
                    <p>Phone: ${data.phone}</p>
                `;
            })
            .catch(error => {
                resultDiv.style.display = 'block';
                resultDiv.innerHTML = `<p style="color: red">Error: ${error.message}</p>`;
            });
        }
    </script>
</body>
</html>