<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/bootstrap-5.2.3/css/bootstrap.min.css">
    <style>
        .container {
            width: 300px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .row {
            display: flex;
            width: 100%;
            justify-content: space-around;
        }

        .box {
            width: 40px;
            height: 40px;
            background-color: #0000FF;
            color: white;
            text-align: center;
            font-weight: bold;
            box-sizing: border-box;
            cursor: pointer;
            border-radius: 5px;
            align-items: center;
            display: flex;
            justify-content: center;
        }

        #x {
            visibility: hidden;
        }

        .penumpang {
            background-color: #a5d6a7;
        }
    </style>
</head>

<body>
    <?php
    include 'config/connect.php';
    $query = "SELECT * FROM bus_one";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
       
    }
    ?>
    <div class="container text-center justify-content-center">
        <div class="row">
            <div class="box" id="kernet">K</div>
            <div class="box" id="x"></div>
            <div class="box" id="x"></div>
            <div class="box" id="sopir">S</div>
        </div>
        <div class="row">
            <div class="box penumpang" id="a1">A1</div>
            <div class="box penumpang" id="b1">B1</div>
            <div class="box penumpang" id="c1">C1</div>
            <div class="box penumpang" id="d1">D1</div>
        </div>
        <div class="row">
            <div class="box penumpang" id="a2">A2</div>
            <div class="box penumpang" id="b2">B2</div>
            <div class="box penumpang" id="c2">C2</div>
            <div class="box penumpang" id="d2">D2</div>
        </div>
        <div class="row">
            <div class="box penumpang" id="a3">A3</div>
            <div class="box penumpang" id="b3">B3</div>
            <div class="box penumpang" id="c3">C3</div>
            <div class="box penumpang" id="d3">D3</div>
        </div>
        <div class="row">
            <div class="box penumpang" id="a4">A4</div>
            <div class="box penumpang" id="b4">B4</div>
            <div class="box penumpang" id="c4">C4</div>
            <div class="box penumpang" id="d4">D4</div>
        </div>
        <div class="row">
            <div class="box penumpang" id="a5">A5</div>
            <div class="box penumpang" id="b5">B5</div>
            <div class="box penumpang" id="c5">C5</div>
            <div class="box penumpang" id="d5">D5</div>
        </div>
        <div class="row">
            <div class="box penumpang" id="a6">A6</div>
            <div class="box penumpang" id="b6">B6</div>
            <div class="box penumpang" id="c6">C6</div>
            <div class="box penumpang" id="d6">D6</div>
        </div>
        <div class="row">
            <div class="box penumpang" id="a7">A7</div>
            <div class="box penumpang" id="b7">B7</div>
            <div class="box penumpang" id="c7">C7</div>
            <div class="box penumpang" id="d7">D7</div>
        </div>
        <div class="row">
            <div class="box penumpang" id="a8">A8</div>
            <div class="box penumpang" id="b8">B8</div>
            <div class="box penumpang" id="c8">C8</div>
            <div class="box penumpang" id="d8">D8</div>
        </div>
        <div class="row">
            <div class="box penumpang" id="x">A8</div>
            <div class="box penumpang" id="x">B8</div>
            <div class="box penumpang" id="c9">C9</div>
            <div class="box penumpang" id="d9">D9</div>
        </div>
        <div class="row">
            <div class="box penumpang" id="a10">A10</div>
            <div class="box penumpang" id="b10">B10</div>
            <div class="box penumpang" id="c10">C10</div>
            <div class="box penumpang" id="d10">D10</div>
            <div class="box penumpang" id="e10">E10</div>
        </div>
        <div class="info">
            <p>Kursi Dipilih: <span id="selected-seats">None</span></p>
            <button class="btn btn-primary" id="book-button">Pesan Kursi</button>
        </div>
    </div>
</body>

</html>