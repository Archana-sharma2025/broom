function validation(){
    var pass = document.getElementById('pass').value;
    var confpass = document.getElementById('conpass').value;
    
    if(pass!=confpass){
        document.getElementById('passwords').innerHTML = " ** password does not matched";
        return false;
    }

    if(confpass == ""){
        document.getElementById('cofrpassword').innerHTML = " ** please fill the confirm password field";
        return false;
    }
}