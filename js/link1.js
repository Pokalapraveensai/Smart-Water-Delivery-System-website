function validate(){
    var username= document.getElementById("username");
    var email= document.getElementById("email");
    var pas1 = document.getElementById("password");
    
      
    if(username.value.trim() == "" || email.value.trim() == "" || pas1.value.trim() == ""){
        alert("please fill all the details");
        return false;
     }
     else{
        return true;
     }
 }