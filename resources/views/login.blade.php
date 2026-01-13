<form action="" method="">
    <h1>
        @if($name=="ali")
       
            Hello {{$name}}
        @else
            welcome {{$name}}
        @endif
    </h1>
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <input type="submit" value="Login">
</form>