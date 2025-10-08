<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <input class="input" type="text" name="" id="">
    <button class="btn" id="btn">Click me</button>
    <div class="div"></div>

    <script>

    let input = document.querySelector('.input');
    let btn = document.querySelector('.btn');
    let div = document.querySelector('.div');

    const daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    btn.addEventListener('click',(e)=>{
        e.preventDefault();
        let text = input.value;
        let daynum = Number(text);


        if(!isNaN(daynum) && daynum >= 1 && daynum <= 7){
            let day = daysOfWeek[daynum - 1];
            div.innerText = day;1
        }else{
            div.innerText = 'Invalid input, please enter number between 1 to 7';
        }
    })

    </script>

</body>
</html>