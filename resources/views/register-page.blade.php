<div>
    
     
     <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <label for="name">Name : </label>
            <input name="name" id="name" placeholder="Fullname">
            <br>
            <br>
        <label for="user">Email : </label>
            <input name="user" id="user" placeholder="email"></input>
            <br>
            <br>
        <label for= "pass">Password : </label>
            <input name="pass" id="pass" placeholder="password"></input>
            <br>
            <br>
        <button type="submit">Submit</button>

    </form>
    
</div>
