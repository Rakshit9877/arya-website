<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Arya</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body {
    background: #eee;
    font-family: 'Poppins', sans-serif;
}
.invoice {
    width: 600px;
    margin: auto;
    background: #fff;
    padding: 40px;
    position: relative;
    overflow: hidden;
    border-radius: 10px;
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo img {
    width: 150px;
}

.invoice-title {
    background: #745e47;
    color: #fff;
    padding: 15px 30px;
    font-size: 28px;
    letter-spacing: 2px;
    border-radius: 5px;
}

/* INFO */
.info {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
    font-size: 14px;
}

/* DESCRIPTION */
.description {
    margin-top: 40px;
    font-size: 16px;
    line-height: 1.6;
}

/* TOTAL */
.total {
    margin-top: 30px;
    display: flex;
    justify-content: space-between;
    font-size: 18px;
    font-weight: 600;
    padding: 15px;
    background: #745e47;
    color: #fff;
    border-radius: 5px;
}

/* THANKS */
.thanks {
    margin-top: 40px;
    font-size: 14px;
    text-align: center;
}
</style>
</head>
<body>

<div class="invoice">

    <div class="header">
        <div class="logo">
            <img src="https://arya.org.uk/uploads/BrandMarklifestyle.PNG" alt="Logo">
        </div>
        <div class="invoice-title">{{ ucfirst($type) }}</div>
    </div>

    <div class="info">
        <div class="right-info">
            <strong>Date:</strong><br>
            {{ $date }}<br><br>
        </div>
    </div>

    <div class="description">
        <strong>Description:</strong><br>
        {{ $messageText }}
    </div>

    <div class="total">
        <span>Total Amount:</span>
        <span>${{ $price }}</span>
    </div>

    <div class="thanks">
        Thank you for your visit!
    </div>

</div>

</body>
</html>
