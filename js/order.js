function validate(){
    var username= document.getElementById("username");
    var phoneno= document.getElementById("phoneno");
    var addr = document.getElementById("address");
    
      
    if(username.value.trim() == "" || phoneno.value.trim() == "" || addr.value.trim() == ""){
        alert("please fill all the details");
        return false;
     }
     else{
      
        return true;
     }
 }