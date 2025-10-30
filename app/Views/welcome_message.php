<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="Container">
        <div>
            <form action="form-ajout" method="POST">
                <label for="name">Name</label>
                <br>
                <input type="text" placeholder="enter your name">
                <br>
                <label for="forname">Name</label>
                <br>
                <input type="text" placeholder="enter your forname">
                <br>
                <label for="nmbre">Number of person</label>
                <br>
                <input type="text" placeholder="enter your number">
            </form>
        </div>
    </div>
</body>
<style>
    *{
        margin:0;
        padding:0;
    }
    div .container{
        margin-left: 50px;
        display:flex;
        align-items:center;
    }
    form{
        padding:150px;
    }
    label{
        margin-top, margin-bottom: 30px;
    }
</style>
</html>