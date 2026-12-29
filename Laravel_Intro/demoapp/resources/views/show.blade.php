<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
User :{{  $username}}
<a href="http://127.0.0.1:8000/about">About</a>
<a href="{{route('about')}}">About</a>
<?php
foreach($numbers as $number){
    echo $number;
}

?>

@foreach($numbers as $number) 

    {{$number}}
 
@endforeach


<!-- Disp number is even or odd -->

 

@foreach($numbers as $number) 

   @if($number%2==0) 
   {{$number}} is even
   @else
   {{$number}} is Odd
   @endif
 
@endforeach

{{--Disp number is even or odd   --}}  
</body>
</html>