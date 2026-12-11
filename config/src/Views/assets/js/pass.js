var password = document.getElementById('password')
var confirmation = document.getElementById('confirmation')
function validation_password(){
    if(password.value != confirmation.value){
        confirmation_password.setCustomValidity("different passwords")
    }else{
        confirmation.setCustomValidity("")
    }

}

password.onchange = validation_password
confirmation_password.onkeyup = validation_password


function forcedVerification() {
    var numbers = /([0-9])/;
    var alphabet = /([a-zA-Z])/;
    var Specials = /([~,!,@,#,$,%,^,&,*,-,_,+,=,?,>,<])/;

    if ($('#password').val().length < 6) {
        $('#password-status').html("<span style='color:red'>Weak, insert at least 6 characters</span>");
    } else {
        if ($('#password').val().match(numbers) && $('#password').val().match(alphabet) && $('#password').val().match(Specials)) {
            $('#password-status').html("<span style='color:green'><b>Strong</b></span>");
        } else {
            $('#password-status').html("<span style='color:orange'>,medium, insert a special character</span>");
        }
    }
}