<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classic Pinoy Snacks</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff9e6;
            margin: 30px;
        }
        h1 {
            text-align: center;
            color: #d35400;
        }
        .snack-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 25px;
        }
        .snack {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
            text-align: center;
        }
        img {
            width: 200px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }
        input {
            padding: 8px;
            margin: 5px;
            width: 80%;
        }
        button {
            background-color: #e67e22;
            border: none;
            color: white;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #d35400;
        }
        .result {
            margin-top: 10px;
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <h1>Classic Pinoy Snacks Store</h1>

    <div class="snack-container">
        <!-- Snack 1 -->
        <div class="snack">
            <h2>Nestlé Pops</h2>
            <img src="https://i.redd.it/0q4wp1p641x81.jpg" alt="Nestlé Pops">
            <p><strong>₱15.00</strong> per pack</p>
            <form id="form1" class="snackForm" data-snack="Nestlé Pops" data-price="15" onsubmit="processTransaction(event, 'form1')">
                <input type="number" class="cash" placeholder="Enter cash"><br>
                <input type="number" class="quantity" placeholder="Enter quantity"><br>
                <button type="submit">Buy Now</button>
            </form>
            <div class="result"></div>
        </div>

        <!-- Snack 2 -->
        <div class="snack">
            <h2>Monde Tini Wini Cookies</h2>
            <img src="https://subselfie.com/wp-content/uploads/2021/07/1.png?w=1024" alt="Monde Tini Wini Cookies">
            <p><strong>₱10.00</strong> per pack</p>
            <form id="form2" class="snackForm" data-snack="Monde Tini Wini Cookies" data-price="10" onsubmit="processTransaction(event, 'form2')">
                <input type="number" class="cash" placeholder="Enter cash"><br>
                <input type="number" class="quantity" placeholder="Enter quantity"><br>
                <button type="submit">Buy Now</button>
            </form>
            <div class="result"></div>
        </div>

        <!-- Snack 3 -->
        <div class="snack">
            <h2>Granny Goose Kornets</h2>
            <img src="https://georgiafilipino.co.uk/wp-content/uploads/2023/09/granny-goose-kornets.png" alt="Granny Goose Kornets">
            <p><strong>₱12.00</strong> per pack</p>
            <form id="form3" class="snackForm" data-snack="Granny Goose Kornets" data-price="12" onsubmit="processTransaction(event, 'form3')">
                <input type="number" class="cash" placeholder="Enter cash"><br>
                <input type="number" class="quantity" placeholder="Enter quantity"><br>
                <button type="submit">Buy Now</button>
            </form>
            <div class="result"></div>
        </div>
    </div>

    <script>
        async function processTransaction(event, theform) {
            event.preventDefault();

            const form = document.getElementById(theform);

            const snackName = form.dataset.snack;
            const price = parseFloat(form.dataset.price);
            const cash = parseFloat(form.querySelector('.cash').value);
            const quantity = parseInt(form.querySelector('.quantity').value);
            const resultDiv = form.nextElementSibling;
            
            try {
                const response = await fetch('myApi.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ snackName, price, cash, quantity })
                });

                const data = await response.json();

                if (response.ok) {
                    resultDiv.innerHTML = `Transaction successful!<br>
                    Total: ₱${data.total.toFixed(2)}<br>
                    Change: ₱${data.change.toFixed(2)}`;
                } else {
                    resultDiv.innerHTML = `Error: ${data.error}`;
                }
            } catch (error) {
                resultDiv.innerHTML = `Error: ${data.error}`;
            }
        }
    </script>
</body>
</html>