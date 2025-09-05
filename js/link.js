function validate(){
    var username= document.getElementById("username");
    var email= document.getElementById("email");
    var pas1 = document.getElementById("password");
    var pas2 = document.getElementById("conformpassword");
      
    if(username.value.trim() == "" || email.value.trim() == "" || pas1.value.trim() == "" || 
     pas2.value.trim() == ""){
        alert("please fill all the details");
        return false;
     }
    else{
        if(pas1.value.length < 6){
            alert("enter more than 6 letters");
            return false;

        }
        else{ 
            if(pas1.value != pas2.value){
            alert("password do not match ");
              return false;
             }
            else{
                return true;
            }
        }
    } 
}